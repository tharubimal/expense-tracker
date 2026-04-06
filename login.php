<?php
session_start();
include 'db.php';

if (!isset($_POST['username'], $_POST['password'])) {
    die("Invalid request");
}

$username = trim($_POST['username']);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, first_name, last_name, password FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['first_name'] . " " . $user['last_name'];

        header("Location: ../Frontend/dashboard.php");
        exit;
    }
}

echo "Invalid email or password";
?>