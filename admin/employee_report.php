<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM employee");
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
        <h3 class="titel"><b>ລາຍງານຂໍ້ມູນພະນັກງານ</b></h3>
        <button onclick="window.print()" class="btn btn-secondary no-print">🖨 Print</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>ລະຫັດ</th>
                <th>ຊື່</th>
                <th>ນາມສະກຸນ</th>
                <th>DOB</th>
                <th>ເພດ</th>
                <th>ອີເມວ</th>
                <th>ເບີໂທ</th>
                <!-- <th>Password</th> optional -->
            </tr>
        </thead>
        <tbody>
        <?php $i = 1 ;
        while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['employee_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['lname'] ?></td>
                <td><?= $row['date_of_birth'] ?></td>
                <td><?= $row['Gender'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['tel'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div>
</div>
</body>
</html>
