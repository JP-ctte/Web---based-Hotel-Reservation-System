<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture POST data
$roomName     = $_POST['roomName'] ?? '';
$roomType     = $_POST['roomType'] ?? '';
$facility     = $_POST['facility'] ?? '';
$priceFromPost = $_POST['price'] ?? 0;
$image        = $_POST['image'] ?? '';
$checkInDate  = $_POST['checkInDate'] ?? '';
$checkOutDate = $_POST['checkOutDate'] ?? '';
$bookedDate   = $_POST['bookedDate'] ?? '';
$roomCount    = intval($_POST['roomCount'] ?? 1);
$adultCount   = intval($_POST['adultCount'] ?? 0);
$childCount   = intval($_POST['childCount'] ?? 0);

$username = $_SESSION['username'] ?? null;

if (!$username) {
    echo "You must be logged in to book.";
    exit;
}

// Get room ID, floor, and exact price from DB
$stmt = $conn->prepare("SELECT id, room_floor, price FROM rooms WHERE name = ? LIMIT 1");
$stmt->bind_param("s", $roomName);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $roomID = $row['id'];
    $roomFloor = $row['room_floor'];
    $exactPrice = $row['price'];

    // ✅ Insert booking with guest counts
    $insert = $conn->prepare("
        INSERT INTO bookings 
        (username, room_id, room_name, room_type, room_floor, facility, booked_date, check_in_exact, check_out_exact, price, image_url, room_count, adult_count, child_count) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param(
        "sisssssssssiii",
        $username,
        $roomID,
        $roomName,
        $roomType,
        $roomFloor,
        $facility,
        $bookedDate,
        $checkInDate,
        $checkOutDate,
        $exactPrice,
        $image,
        $roomCount,
        $adultCount,
        $childCount
    );

    if ($insert->execute()) {
        // ✅ Update room status to 'Booked'
        $updateRoomStatus = $conn->prepare("UPDATE rooms SET status = 'Booked' WHERE id = ?");
        $updateRoomStatus->bind_param("i", $roomID);
        $updateRoomStatus->execute();
        $updateRoomStatus->close();

        // ✅ Update guests table
        $checkGuest = $conn->prepare("SELECT id FROM guests WHERE name = ? LIMIT 1");
        $checkGuest->bind_param("s", $username);
        $checkGuest->execute();
        $guestResult = $checkGuest->get_result();

        if ($guestRow = $guestResult->fetch_assoc()) {
            $guestID = $guestRow['id'];
            $updateGuest = $conn->prepare("
            UPDATE guests SET
                room_type = ?,
                room_floor = ?,
                facility = ?,
                stay_date = ?,
                image_url = ?,
                room_count = ?,
                adult_count = ?,
                child_count = ?
            WHERE id = ?
        ");
            $updateGuest->bind_param(
                "sssssiiii",
                $roomType,
                $roomFloor,
                $facility,
                $bookedDate,
                $image,
                $roomCount,
                $adultCount,
                $childCount,
                $guestID
            );
            $updateGuest->execute();
            $updateGuest->close();
        } else {
            $insertGuest = $conn->prepare("
            INSERT INTO guests (name, room_type, room_floor, facility, stay_date, image_url, room_count, adult_count, child_count)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
            $insertGuest->bind_param(
                "ssssssiii",
                $username,
                $roomType,
                $roomFloor,
                $facility,
                $bookedDate,
                $image,
                $roomCount,
                $adultCount,
                $childCount
            );
            $insertGuest->execute();
            $insertGuest->close();
        }

        $checkGuest->close();

        echo "Booking confirmed!";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Room not found.";
}

$conn->close();
