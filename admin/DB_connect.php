<?php
$servername = "localhost";  // or your server IP
$username = "root";         // change this if your username is different
$password = "";             // change this if your password is set
$dbname = "project";        // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>