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

    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark header">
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

   



<div class="login_bg d-flex justify-content-center align-items-center vh-100 img_bg" style="background-color: floralwhite;">
<div class="text-center">
    <h1 class="mb-4 " ><b>ຍິນດີຕ້ອນຮັບສູ່ລະບົບຈອງຄິວຮ້ານດອກໄມ້</b></h1>
    <a href="customer_login.php" class="btn buttonadd btn-lg me-3">ເຂົ້າສູ່ລະບົບ</a>
    <a href="add_customer.php" class="btn btnedit btn-lg">ລົງທະບຽນ</a>
</div>

</div>


<?php include 'footer.php';   ?>


 <!-- Bootstrap JS (needed for navbar toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
