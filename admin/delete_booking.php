<?php
// Connect to database
session_start();

    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if booking_id is passed
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input

    // Delete query
    $sql = "DELETE FROM booking WHERE booking_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: booking.php?deleted=1");
        exit();
    } else {
        echo "Error deleting booking.";
    }
} else {
    echo "Invalid request.";
}
?>
