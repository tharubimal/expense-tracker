<?php
include 'db.php';

if (!isset($_POST['first_name'], $_POST['last_name'], $_POST['username'], $_POST['password'], $_POST['confirm_password'])) {
    die("Invalid request");
}

$firstName = trim($_POST['first_name']);
$lastName  = trim($_POST['last_name']);
$username  = trim($_POST['username']);
$password  = $_POST['password'];
$confirm   = $_POST['confirm_password'];

// Validation
if ($firstName === '' || $lastName === '') {
    die("First and Last name are required");
}

if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters");
}

if ($password !== $confirm) {
    die("Passwords do not match");
}

// Check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("User already exists");
}
$stmt->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, username, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $firstName, $lastName, $username, $hashedPassword);

if ($stmt->execute()) {
    header("Location: ../Frontend/login.html?success=1");
    exit;
} else {
    echo "Error creating account";
}
?>