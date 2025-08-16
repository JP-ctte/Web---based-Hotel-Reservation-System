<?php
$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Available Rooms count
$availableRoomsResult = $conn->query("SELECT COUNT(*) AS total FROM rooms WHERE status = 'available'");
$availableRooms = $availableRoomsResult->fetch_assoc()['total'] ?? 0;

// Get Check In & Check Out counts per date
$statsResult = $conn->query("
    SELECT DATE(check_in_exact) AS date, 
           COUNT(*) AS check_in_count, 
           SUM(CASE WHEN check_out_exact IS NOT NULL THEN 1 ELSE 0 END) AS check_out_count
    FROM bookings
    GROUP BY DATE(check_in_exact)
    ORDER BY date ASC
");

$dates = [];
$checkInCounts = [];
$checkOutCounts = [];

while ($row = $statsResult->fetch_assoc()) {
    $dates[] = date("d M", strtotime($row['date']));
    $checkInCounts[] = (int)$row['check_in_count'];
    $checkOutCounts[] = (int)$row['check_out_count'];
}

$conn->close();
