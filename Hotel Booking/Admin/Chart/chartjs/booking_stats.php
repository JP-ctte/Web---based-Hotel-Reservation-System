<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Count all bookings
$newBookingCount = $conn->query("
    SELECT COUNT(*) AS total 
    FROM bookings
")->fetch_assoc()['total'];

// Scheduled Rooms (future check-in)
$scheduleRoomCount = $conn->query("
    SELECT COUNT(*) AS total 
    FROM bookings 
    WHERE DATE(check_in_exact) > CURDATE()
")->fetch_assoc()['total'];

// Check In (today or currently staying)
$checkInCount = $conn->query("
    SELECT COUNT(*) AS total 
    FROM bookings 
    WHERE CURDATE() BETWEEN DATE(check_in_exact) AND DATE(check_out_exact)
")->fetch_assoc()['total'];

// Check Out (exactly today)
$checkOutCount = $conn->query("
    SELECT COUNT(*) AS total 
    FROM bookings 
    WHERE DATE(check_out_exact) = CURDATE()
")->fetch_assoc()['total'];

$conn->close();
