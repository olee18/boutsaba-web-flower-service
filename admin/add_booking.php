<?php
// Connect to MySQL
include 'header.php';
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_date = $_POST["booking_date"];
    $booking_status = 'ວ່າງ';
    $customer_id = 0;
    $employee_id = 0;

    $stmt = $conn->prepare("INSERT INTO booking (booking_date, booking_status, customer_id, employee_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $booking_date, $booking_status, $customer_id, $employee_id);

    if ($stmt->execute()) {
        header("Location: booking.php?added=1");
        exit();
    } else {
        $error = "Failed to add booking.";
    }
}
?>




    <div class="container mt-5">
        <h3 class="titel"><b>ເພີ່ມຄິວໃຫມ່</b></h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="bg-white p-4 rounded shadow">
            <div class="mb-3">
                <label for="booking_date" class="form-label">ວັນ ເດືອນ ປີ</label>
                <input type="date" name="booking_date" id="booking_date" class="form-control" required>
            </div>
            <button type="submit" class="btn buttonadd">ເພີ່ມຄິວ</button>
            <a href="booking.php" class="btn btnedit">ກັບຄືນ</a>
        </form>
    </div>
    </div>
    </div>
</body>

</html>