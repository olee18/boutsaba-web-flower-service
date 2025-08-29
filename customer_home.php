<?php

    include 'header.php';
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
    <title>ລະບົບຈອງຄິວອອນລາຍຮ້ານດອກໄມ້ </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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



    <div class="bg-light d-flex justify-content-center align-items-center vh-100" style="background-color: floralwhite;">
        <div class="text-center">
            <h1 class="mb-4 titel"><b>ຍິນດີຕ້ອນຮັບສູ່ລະບົບຈອງຄິວຮ້ານດອກໄມ້</b></h1>
            <img class="img" src="img/bg.jpeg" alt="" width="300px">
        </div>

    </div>

<?php include 'footer.php';   ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>