<?php
include 'header.php';


$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete logic
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM employee WHERE employee_id = $id");
    header("Location: employee.php");
    exit();
}

$result = $conn->query("SELECT * FROM employee");
?>



<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="titel"><b>ຈັດການຂໍ້ມູນພະນັກງານ</b></h3>
        <a href="add_employee.php" class="btn buttonadd">ເພີ່ມພະນັກງານ</a>
    </div>

    <table class="table table-bordered table-hover bg-white text-center">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>ລະຫັດ</th>
                <th>ຊື່</th>
                <th>ນາມສະກຸນ</th>
                <th>ວ ດ ປ</th>
                <th>ເພດ</th>
                <th>ອີເມວ</th>
                <th>ເບີໂທ</th>
                <th>ລະຫັດເຂົ້າລະບົບ</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php  $i = 1;
        while ($emp = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $emp['employee_id'] ?></td>
                <td><?= $emp['name'] ?></td>
                <td><?= $emp['lname'] ?></td>
                <td><?= $emp['date_of_birth'] ?></td>
                <td><?= $emp['Gender'] ?></td>
                <td><?= $emp['email'] ?></td>
                <td><?= $emp['tel'] ?></td>
                <td><?= $emp['password'] ?></td>
                <td>
                    <a href="edit_employee.php?id=<?= $emp['employee_id'] ?>" class="btn btn-sm btnedit">Edit</a>
                    <a href="employee.php?delete_id=<?= $emp['employee_id'] ?>" class="btn btn-sm btndelete" onclick="return confirm('ທ່ານຕ້ອງການລົບຂໍ້ມູນພະນັກງານ ຫຼື ບໍ່?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div>
</div>
</body>
</html>
