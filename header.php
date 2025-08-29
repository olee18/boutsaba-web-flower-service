<?php
session_start();

if (!isset($_SESSION['uname'])) {
    header("Location: customer_login.php");
    exit;
}
$uname = $_SESSION['uname'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>ລະບົບຈອງຄິວອອນລາຍຮ້ານດອກໄມ້</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
          <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        footer {
            margin-top: auto;
            background: #343a40;
            color: #fff;
        }
    </style>
</head>

<body>



    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bavbar">
        <div class="container-fluid">
            <a class="navbar-brand index"><img src="img/logo.jpeg" width="60px" style="border-radius: 50%;" alt=""><span> ລະບົບຈອງຄິວອອນລາຍຮ້ານດອກໄມ້</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active texfont bi bi-house-door-fill" href="customer_home.php"> ໜ້າຫຼັກ</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link textfont bi bi-calendar-check" href="booking_list.php"> ຈອງຄິວ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link textfont bi bi-eye" href="show_booking.php"> ເບິ່ງຄິວຂອງທ່ານ</a>
                    </li>
                </ul>

                <!-- Right-side items -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link textfont bi bi-person-circle" href="#"> : <?php echo htmlspecialchars($uname); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link textfont" href="customer_logout.php" class="btn btn-outline-light btn-sm" onclick="return confirm('ທ່ານຕ້ອງການອອກຈາກລະບົບ ຫຼື ບໍ່?')">ອອກຈາກລະບົບ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS (needed for navbar toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

