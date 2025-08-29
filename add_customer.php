<?php

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST["name"];
    $lname    = $_POST["lname"];
    $email    = $_POST["email"];
    $tel      = $_POST["tel"];
    $password = $_POST["password"]; // secure hash

    $stmt = $conn->prepare("INSERT INTO customer (name, lname, email, tel, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $lname, $email, $tel, $password);

    if ($stmt->execute()) {
        header("Location: customer_login.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
          <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light font">

<!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark ">
        <div class="container-fluid">
            <a class="navbar-brand index"><img src="img/logo.jpeg" width="60px" style="border-radius: 50%;" alt=""><span> ລະບົບຈອງຄິວອອນລາຍຮ້ານດອກໄມ້</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active texfont bi bi-house-door-fill" href="index.php"> ໜ້າຫຼັກ</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link textfont bi bi-calendar-check" href="customer_login.php"> ຈອງຄິວ</a>
                    </li>
                    <li class="nav-item"> 
                        <a class="nav-link textfont bi bi-eye" href="customer_login.php"> ເບິ່ງຄິວຂອງທ່ານ</a>
                    </li>
                </ul>

                
            </div>
        </div>
    </nav>

    <div class="bg-light d-flex justify-content-center align-items-center m-4">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="bg-white p-4 shadow rounded" style="width: 500px">
            <div class="tex-center">
            <h3 class="mb-4 titel text-ecnter"><b>ລົງທະບຽນສະມາຊິກໃຫມ່</b></h3>
            </div>
            <div class="mb-3">
                <label>ປ່ອນຊື່</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ປ່ອນນາມສະກຸນ</label>
                <input type="text" name="lname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ປ່ອນອີເມວ</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ປ່ອນເບີໂທ</label>
                <input type="text" name="tel" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ປ່ອນລະຫັດຜ່ານ</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btnconfirm" type="submit">ຕົກລົງ</button>
            <a href="index.php" class="btn btnedit">ກັບຄືນ</a>
        </form>
    </div>
    <?php include 'footer.php';   ?>


     <!-- Bootstrap JS (needed for navbar toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>