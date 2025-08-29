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

// Check if booking_id is passed
if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']); // Sanitize input

$sql = "
SELECT b.*, 
       c.name AS customer_name, 
       c.lname AS customer_lname, 
       c.tel AS customer_tel, 
       c.email AS customer_email, 
       e.name AS employee_name 
FROM booking b
LEFT JOIN customer c ON b.customer_id = c.customer_id
LEFT JOIN employee e ON b.employee_id = e.employee_id
WHERE b.booking_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

$booking = $result->fetch_assoc();
?>


 
    <!DOCTYPE html>
<html>
<head>
    <title>ລະບົບຈອງຄິວຮ້ານດອກໄມ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
       <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
<div class="container mt-5" style="width: 500px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="titel"><b>ລາຍລະອຽດຂອງຄິວ</b></h3>
        <button onclick="window.print()" class="btn btn-secondary no-print">🖨 Print</button>
    </div>
    
        <div class="">
            <div class="">
                <h5 class="card-title">ລະຫັດຄິວ: <?= $booking['booking_id'] ?></h5>
                <p><strong>ຄິວ ວັນທີ່:</strong> <?= $booking['booking_date'] ?></p>
                <p><strong>ສະຖານະ:</strong> <?= $booking['booking_status'] ?></p>
                <p><strong>ລູກຄ້າ: </strong></p>
                <p>ຊື່ ແລະ ນາມສະກຸນ : <?= $booking['customer_name'] ?>  <?= $booking['customer_lname'] ?></p>
                <p>ເບີໂທ : <?= $booking['customer_tel'] ?></p>
                <p>ອີເມວ : <?= $booking['customer_email'] ?></p>
                <p><strong>ພະນັກງານຮັບຄິວ:</strong> <?= $booking['employee_name']  ?></p>
                <a href="booking.php" class="btn btnedit mt-3">ກັບຄືນ</a>
            </div>
        </div>
    <?php } else{ ?>
        <div class="alert alert-danger">Booking not found.</div>
    <?php }; ?>
</div>

</body>
</html>
