<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["uname"]);
    $password = trim($_POST["password"]);

    // Prepare query
    $stmt = $conn->prepare("SELECT * FROM customer WHERE name = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password); // Plaintext check (not secure)

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['uname'] = $username;
        header("Location: customer_home.php");  // Redirect on success
        exit;
    } else {
        $error = "ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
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

<div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <h3 class="mb-4 text-center font titel"><b>ເຂົ້າສູ່ລະບົບ</b></h3>


                <?php if (!empty($error)) {
                    echo "<div class='alert alert-danger'>$error</div>";
                } ?>
                <form method="POST" action="" class="login_form login_bg p-4 shadow rounded">
                    <div class="mb-3">
                        <label for="username" class="form-label">ຊື່ຜູ້ໃຊ້ງານ</label>
                        <input type="text" class="form-control" name="uname" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">ລະຫັດຜ່ານ</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btnconfirm mt-4 w-100" >ເຂົ້າສູ່ລະບົບ</button>
                    <div class="mt-2">
                    <a class="nav-link"  style="color:blue"href="add_customer.php">ລົງທະບຽນ</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
<?php include 'footer.php';   ?>

     <!-- Bootstrap JS (needed for navbar toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
