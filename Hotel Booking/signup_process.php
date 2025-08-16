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

// Get and sanitize inputs
$username = $_POST['new_username'];
$email = $_POST['email'];
$hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

// Check if username or email already exists
$check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
$check->bind_param("ss", $username, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Username or email already exists."]);
} else {
    // Insert into users table
    $stmtUser = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmtUser->bind_param("sss", $username, $email, $hashed_password);

    // Insert into guests table (only username)
    $stmtGuest = $conn->prepare("INSERT INTO guests (name) VALUES (?)");
    $stmtGuest->bind_param("s", $username);

    if ($stmtUser->execute() && $stmtGuest->execute()) {
        $_SESSION['signup_success'] = true;
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to register user."]);
    }
}

// Close connection
$conn->close();
