<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $lname = $_POST["lname"];
    $dob = $_POST["date_of_birth"];
    $gender = $_POST["Gender"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $password = $_POST["password"]; // secure hash
    

    $stmt = $conn->prepare("INSERT INTO employee (name, lname, date_of_birth, Gender, email, tel, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $lname, $dob, $gender, $email, $tel, $password);

    if ($stmt->execute()) {
        header("Location: employee.php?added=1");
        exit();
    } else {
        $error = "Failed to add employee.";
    }
}
?>


<div class="container mt-5">
    <h2 class="titel"><b>ເພີ່ມພະນັກງານໃຫມ່</b></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-4 rounded shadow">
        <div class="row">
            <div class="mb-3 col-md-6">
                <label>ຊື່</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3 col-md-6">
                <label>ນາມສະກຸນ</label>
                <input type="text" name="lname" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label>ວັນ ເດືອນ ປີ</label>
                <input type="date" name="date_of_birth" class="form-control" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>ເພດ</label>
                <select name="Gender" class="form-select">
                    <option value="ເພດຊາຍ">ເພດຊາຍ</option>
                    <option value="ເພດຍິງ">ເພດຍິງ</option>
                </select>
            </div>
            <div class="mb-3 col-md-4">
                <label>ເບີໂທ</label>
                <input type="text" name="tel" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>ອີເມວ</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>ລະຫັດເຂົ້າລະບົບ</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn buttonadd">ເພີ່ມພະນັກງານ</button>
        <a href="employee.php" class="btn btnedit">ກັບຄືນ</a>
    </form>
</div>
</div>
</div>
</body>
</html>
