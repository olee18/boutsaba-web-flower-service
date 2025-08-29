<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Load employee data
if (!isset($_GET['id'])) {
    die("Employee ID is required.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM employee WHERE employee_id = $id");
if ($result->num_rows !== 1) {
    die("Employee not found.");
}
$emp = $result->fetch_assoc();

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $lname = $_POST["lname"];
    $dob = $_POST["date_of_birth"];
    $gender = $_POST["Gender"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];

    // Optional: Update password only if filled
    if (!empty($_POST["password"])) {
        $password = $_POST["password"];
        $stmt = $conn->prepare("UPDATE employee SET name=?, lname=?, date_of_birth=?, Gender=?, email=?, tel=?, password=? WHERE employee_id=?");
        $stmt->bind_param("sssssssi", $name, $lname, $dob, $gender, $email, $tel, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE employee SET name=?, lname=?, date_of_birth=?, Gender=?, email=?, tel=? WHERE employee_id=?");
        $stmt->bind_param("ssssssi", $name, $lname, $dob, $gender, $email, $tel, $id);
    }

    if ($stmt->execute()) {
        header("Location: employee.php?updated=1");
        exit();
    } else {
        $error = "Failed to update employee.";
    }
}
?>



<div class="container mt-5">
    <h2 class="titel"><b>ແກ້ໄຂຂໍ້ມູນພະນັກງານ ID: <?= $emp['employee_id'] ?></b></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <div class="row">
            <div class="mb-3 col-md-6">
                <label>ຊື່</label>
                <input type="text" name="name" class="form-control" value="<?= $emp['name'] ?>" required>
            </div>
            <div class="mb-3 col-md-6">
                <label>ນາມສະກຸນ</label>
                <input type="text" name="lname" class="form-control" value="<?= $emp['lname'] ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label>ວັນ ເດືອນ ປີ</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?= $emp['date_of_birth'] ?>" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>ເພດ</label>
                <select name="Gender" class="form-select">
                    <option value="ເພດຊາຍ" <?= $emp['Gender'] == 'Male' ? 'selected' : '' ?>>ເພດຊາຍ</option>
                    <option value="ເພດຍິງ" <?= $emp['Gender'] == 'Female' ? 'selected' : '' ?>>ເພດຍິງ</option>
                   
                </select>
            </div>
            <div class="mb-3 col-md-4">
                <label>ເບີໂທ</label>
                <input type="text" name="tel" class="form-control" value="<?= $emp['tel'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label>ອີເມວ</label>
            <input type="email" name="email" class="form-control" value="<?= $emp['email'] ?>" required>
        </div>

        <div class="mb-3">
            <label>ລະ​ຫັດ​ຜ່ານ​ໃຫມ່ (ປະ​ໄວ້​ເປົ່າວ່າງ​ເພື່ອ​ຮັກ​ສາລະຫັດ​ປະ​ຈຸ​ບັນ​)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn buttonadd">ອັບເດດຂໍ້ມູນພະນັກງານ</button>
        <a href="employee.php" class="btn btnedit">ກັບຄືນ</a>
    </form>
</div>
</div>
</div>

</body>
</html>
