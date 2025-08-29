<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Prepare query
    $stmt = $conn->prepare("SELECT * FROM employee WHERE name = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password); // Plaintext check (not secure)

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['username'] = $username;
        header("Location: index.php");  // Redirect on success
        exit;
    } else {
        $error = "ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ";
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="login_bg">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <h3 class="mb-4 titel text-center"><b>ເຂົ້າສູ່ລະບົບ</b></h3>


                <?php if (!empty($error)) {
                    echo "<div class='alert alert-danger'>$error</div>";
                } ?>
                <form method="POST" action="" class="login_form p-4 shadow rounded">
                    <div class="mb-3">
                        <label for="username" class="form-label">ຊື່ຜູ້ໃຊ້ງານ</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">ລະຫັດຜ່ານ</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn buttonadd mt-4 w-100">ເຂົ້າສູ່ລະບົບ</button>
                </form>

            </div>
        </div>
    </div>

</body>

</html>