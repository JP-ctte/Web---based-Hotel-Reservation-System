<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "hotel_booking";

// Connect to database
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit;
}

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(["status" => "error", "message" => "You must be logged in to update your account."]);
    exit;
}

// Get and sanitize inputs
$currentUsername = $_SESSION['username'];
$newUsername = trim($_POST['name']);
$newEmail = trim($_POST['email']);
$newPhone = trim($_POST['phone']);
$newPassword = trim($_POST['password']);

// Check if username or email already exists (for other users)
$check = $conn->prepare("
    SELECT id FROM users 
    WHERE (username = ? OR email = ?) AND username != ?
");
$check->bind_param("sss", $newUsername, $newEmail, $currentUsername);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Username or email already exists."]);
    exit;
}

// Prepare update query for users table
if (!empty($newPassword)) {
    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("
        UPDATE users 
        SET username = ?, email = ?, phone = ?, password = ? 
        WHERE username = ?
    ");
    $stmt->bind_param("sssss", $newUsername, $newEmail, $newPhone, $hashed_password, $currentUsername);
} else {
    $stmt = $conn->prepare("
        UPDATE users 
        SET username = ?, email = ?, phone = ? 
        WHERE username = ?
    ");
    $stmt->bind_param("ssss", $newUsername, $newEmail, $newPhone, $currentUsername);
}

// Execute user update
if ($stmt->execute()) {

    // Update guests table name
    $stmtGuest = $conn->prepare("UPDATE guests SET name = ? WHERE name = ?");
    $stmtGuest->bind_param("ss", $newUsername, $currentUsername);
    $stmtGuest->execute();

    // Update bookings table (assuming column is 'username')
    $stmtBooking = $conn->prepare("UPDATE bookings SET username = ? WHERE username = ?");
    $stmtBooking->bind_param("ss", $newUsername, $currentUsername);
    $stmtBooking->execute();

    // Update session variables
    $_SESSION['username'] = $newUsername;
    $_SESSION['user_email'] = $newEmail;

    echo json_encode(["status" => "success", "message" => "Account updated successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update account."]);
}

$conn->close();
