<?php
session_start();

if (!isset($_SESSION['uname'])) {
    header("Location: customer_login.php");
    exit;
}
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$uname = $_SESSION['uname'];
echo $uname;
$stmt = $conn->prepare("SELECT * FROM customer WHERE name = ?");
$stmt->bind_param("s", $uname);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$customer_id = $row['customer_id'];

if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE booking SET booking_status = 'ບໍ່ວ່າງ', customer_id = $customer_id WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        header("Location: show_booking.php?success=confirmed");
        exit();
    } else {
        echo "Error updating booking.";
    }
} else {
    echo "Invalid booking ID.";
}
?>