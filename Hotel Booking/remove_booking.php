<?php
$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$roomId = intval($_POST['roomId'] ?? 0);

if ($roomId > 0) {
    $stmt = $conn->prepare("DELETE FROM bookings WHERE room_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $roomId);

    if ($stmt->execute()) {
        echo "Booking cancelled successfully.";
    } else {
        echo "Error cancelling booking.";
    }

    $stmt->close();
} else {
    echo "Invalid room ID.";
}

$conn->close();
