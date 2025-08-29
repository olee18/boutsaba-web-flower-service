<?php
session_start();
if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM employee WHERE name = ?");
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['name'] = $user['name'];
        $_SESSION['employee_id'] = $user['employee_id'];
        header("Location: index.php");
        exit();
    }
}

//header("Location: login.php?error=Invalid name or password");
