<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT booking_id, booking_date, booking_status FROM booking ORDER BY booking_date DESC";
$result = $conn->query($sql);

include 'header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>ລະບົບຈອງຄິວອອນລາຍຮ້ານດອກໄມ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login_bg">

<div class="container mt-5">
    <h3 class="mb-4 titel"><b>ລາຍການຄິວ</b></h3>

    <div class="row g-4">
        <?php while ($row = $result->fetch_assoc()) {  
            if($row['booking_status'] != "ກົດຮັບຄິວແລ້ວ"){?>
            <div class="col-md-2">
                <div class="card  shadow " style="height: 200px;">
                    <div class="card-body">
                        <h5 class="card-title">ລະຫັດຄິວ: <?= $row['booking_id'] ?></h5>
                        <p class="card-text">
                            <strong>ວັນທີ່:</strong> <?= ($row['booking_date'])?><br>
                            <strong>ສະຖານະ:</strong> 
                            <span class="badge bg-<?= $row['booking_status'] == 'confirm' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($row['booking_status']) ?>
                            </span>
                        </p>
                        <?php if($row['booking_status'] != "ບໍ່ວ່າງ") { ?>
                        <a href="confirm_booking.php?id=<?= $row['booking_id'] ?>" class="btn buttonadd" onclick="return confirm('ທ່ານຕ້ອງການຈອງຄິວນີ້ ຫຼື ບໍ່?')">ຈອງຄິວ</a>
                        <?php } ?>
                        </div>
                </div>
            </div>
        <?php } }?>
    </div>
</div>
<?php include 'footer.php';   ?>

</body>
</html>
