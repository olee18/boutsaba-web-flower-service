<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");

if (!isset($_SESSION['uname'])) {
    echo "Please login first.";
    exit;
}

$customer_name = $_SESSION['uname'];

// Get customer ID from name
$customer_sql = "SELECT customer_id FROM customer WHERE name = ?";
$stmt = $conn->prepare($customer_sql);
$stmt->bind_param("s", $customer_name);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$customer_id = $customer['customer_id'] ?? 0;

// Get bookings
$sql = "SELECT booking_id, booking_date, booking_status FROM booking WHERE customer_id = ? ORDER BY booking_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$bookings = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h3 class="mb-4 titel"><b>ຄິວຂອງ (<?= htmlspecialchars($customer_name) ?>)</b></h3>

        <?php if ($bookings->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($row = $bookings->fetch_assoc()): ?>
                    <div class="col-md-2">
                        <div class="card  shadow " style="height: 200px;">
                            <div class="card-body">


                                <p class="card-title"> ລະຫັດຄິວ <?= $row['booking_id'] ?></p>
                                <p class="card-text"> ວັນທີ່ <?= $row['booking_date'] ?></p>
                                <?php if($row['booking_status'] != 'ບໍ່ວ່າງ'){ ?>
                                <p>
                                    <span class="badge bg-<?= $row['booking_status'] == 'confirm' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($row['booking_status']) ?>
                                    </span>
                                </p>
                                <?php } else {?>
                                        <a href="delete_booking.php?id=<?= $row['booking_id'] ?>" class="btn btndelete" onclick="return confirm('ທ່ານຕ້ອງຍົກເລີກຄິວນີ້ ຫຼື ບໍ່?')">ຍົກເລີກຄິວ</a>
                                <?php  } ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
            </div>

    </div>
<?php else: ?>
    <div class="alert alert-warning">ບໍ່ມີຄິວຂອງທ່ານ ກະລຸນາຈອງຄິວກ່ອນ.</div>
<?php endif; ?>

</div>

<?php include 'footer.php';   ?>

</body>

</html>