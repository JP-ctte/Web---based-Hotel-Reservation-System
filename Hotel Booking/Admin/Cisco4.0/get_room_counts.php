<?php
$conn = new mysqli("localhost", "root", "", "hotel_booking");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Count all rooms
$totalQuery = "SELECT COUNT(*) as total FROM rooms";
$totalResult = $conn->query($totalQuery)->fetch_assoc()['total'];

// Count booked rooms (based on bookings table, latest booking date)
$bookedQuery = "
    SELECT COUNT(*) as booked 
    FROM rooms r
    INNER JOIN (
        SELECT room_id, MAX(id) AS max_booking_id
        FROM bookings
        GROUP BY room_id
    ) lb ON r.id = lb.room_id
";
$bookedResult = $conn->query($bookedQuery)->fetch_assoc()['booked'];

// Available = total - booked
$availableResult = $totalResult - $bookedResult;

return [
  'total' => $totalResult,
  'available' => $availableResult,
  'booked' => $bookedResult
];
