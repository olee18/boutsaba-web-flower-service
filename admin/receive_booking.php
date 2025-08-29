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
$username = $_SESSION['username'];
echo $username;
$stmt = $conn->prepare("SELECT * FROM employee WHERE name = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$employee_id = $row['employee_id'];

if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE booking SET booking_status = 'ກົດຮັບຄິວແລ້ວ', employee_id = $employee_id WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        header("Location: booking.php?success=confirmed");
        exit();
    } else {
        echo "Error updating booking.";
    }
} else {
    echo "Invalid booking ID.";
}
?>
