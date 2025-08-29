<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("
    SELECT b.booking_id, b.booking_date, b.booking_status, 
           c.name AS customer_name, e.name AS employee_name
    FROM booking b
    LEFT JOIN customer c ON b.customer_id = c.customer_id
    LEFT JOIN employee e ON b.employee_id = e.employee_id
    ORDER BY b.booking_date DESC
");
?>


    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="titel"><b>ລາຍງານການຈອງຄິວ</b></h3>
        <button onclick="window.print()" class="btn btn-secondary no-print">🖨 Print</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>ລະຫັດຄິວ</th>
                <th>ຄິວ ວັນທີ່</th>
                <th>ສະຖານະ</th>
                <th>ລູກຄ້າ</th>
                <th>ພະນັກງານຮັບຄິວ</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 1 ;
         while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['booking_id'] ?></td>
                <td><?= $row['booking_date'] ?></td>
                <td><?= $row['booking_status'] ?></td>
                <td><?= $row['customer_name'] ?? 'ຍັງບໍ່ມີລູກຄ້າ' ?></td>
                <td><?= $row['employee_name'] ?? 'ຍັງບໍ່ມີພະນັກງານກົດຮັບ' ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div>
</div>
</body>
</html>
