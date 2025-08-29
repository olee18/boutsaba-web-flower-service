<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ສະບົບຈອງຄິວຮ້ານດອກໄມ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
</head>

<body class="dashboard dashboard_1">

    <?php
    session_start();

    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }

    $username = $_SESSION['username'];

    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $dbname = "project";

    // Create connection
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    ?>

    <div class="full_container">
        <div class="inner_container">
           
            <div class="d-flex">
                <div class="header textfont p-3" style="width: 260px;height: 100vh ;">
                    <div class="">
                        <h3 class="text-center  admin"> <img src="img/logo.jpeg" width="70px" style="border-radius: 50%;" alt=""></h3>
                    </div>
                    <ul class="nav flex-column mt-4">
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-house-door-fill" href="index.php"> ໜ້າຫຼັກ </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-calendar-check" href="booking.php"> ຈັດການຂໍ້ມູນຈອງຄິວ </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-person-gear" href="employee.php"> ຈັດການຂໍ້ມູນພະນັກງານ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-file-earmark-bar-graph " href="booking_report.php"> ລາຍງານຂໍ້ມູນຈອງຄິວ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-file-earmark-bar-graph" href="employee_report.php"> ລາຍງານຂໍ້ມູນພະນັກງານ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link textfont bi bi-file-earmark-bar-graph" href="customer_report.php"> ລາຍງານຂໍ້ມູນລູກຄ້າ</a>
                        </li>


                    </ul>

                </div>

                
                <div class=" w-100">
                    <nav class="navbar  navbar-expand-lg navbar-light navbar nav text-white mb-4 ">
                        <div class="container-fluid">
                            <a class="navbar-brand  textfont" style="font-size: 30px ;" href="#"><b>ລະບົບຈອງຄິວຮ້ານດອກໄມ້</b></a>
                            <div class="d-flex">
                                <span class="me-3 textfont bi bi-person-circle"> <?php echo htmlspecialchars($username); ?></span>
                                <a href="logout.php" class="btn btn-outline-light btn-sm textfont">ອອກຈາກລະບົບ</a>
                            </div>
                        </div>
                    </nav>

    <!-- Bootstrap JS Bundle -->






                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>