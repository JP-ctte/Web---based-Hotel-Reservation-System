<?php
// delete_guest.php
session_start();

$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => $conn->connect_error]));
}

if (!empty($_POST['guest_name'])) {
    $guestName = $_POST['guest_name'];

    // Delete all bookings
    $stmt = $conn->prepare("DELETE FROM bookings WHERE username = ?");
    $stmt->bind_param("s", $guestName);
    $stmt->execute();
    $stmt->close();

    // Delete guest record
    $stmt = $conn->prepare("DELETE FROM guests WHERE name = ?");
    $stmt->bind_param("s", $guestName);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'No guest name provided']);
}

$conn->close();
