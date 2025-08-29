<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM customer");
?>

    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>


<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="titel"><b>ລາຍງານຂໍ້ມູນລູກຄ້າ</b></h3>
        <button class="btn btn-secondary no-print" onclick="window.print()">🖨 Print</button>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>ລະຫັດ</th>
                <th>ຊື່</th>
                <th>ນາມສະກຸນ</th>
                <th>ອີເມວ</th>
                <th>ເບີໂທ</th>
                <th>ສະຫັດເຂົ້າລະບົບ</th> <!-- Optional: you might want to hide this in production -->
            </tr>
        </thead>
        <tbody>
            <?php $i = 1 ;
             while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $row['customer_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['lname']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['tel']) ?></td>
                    <td><?= htmlspecialchars($row['password']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</div>
</div>
</body>
</html>
