<?php
$username = $_SESSION['username'] ?? null;

$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user bookings
$bookings = [];
if ($username) {
    $stmt = $conn->prepare("
        SELECT * 
        FROM bookings 
        WHERE username = ? 
        ORDER BY booked_date DESC
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    $stmt->close();
}

$conn->close();
