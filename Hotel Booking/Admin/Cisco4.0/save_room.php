<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "hotel_booking";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$roomNumber = $_POST['roomNumber'];
$roomFloor = $_POST['roomFloor'];
$name = $_POST['name'];
$roomType = $_POST['roomType'];
$roomDescription = $_POST['roomDescription'];
$price = $_POST['price'];
$facility = $_POST['facility'];
$imageData = $_POST['imageURL'];

// Validate base64 image
if (strpos($imageData, 'data:image') === false) {
    die("Invalid image data");
}

// Insert into database (with facility)
$sql = "INSERT INTO rooms (room_number, room_floor, name, room_type, room_description, facility, price, image_url, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Available')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $roomNumber, $roomFloor, $name, $roomType, $roomDescription, $facility, $price, $imageData);

if ($stmt->execute()) {
    header("Location: /Admin/Room.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
