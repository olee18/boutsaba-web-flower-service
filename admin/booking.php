<?php
include 'header.php';
// DB connection
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



// Handle status update
if (isset($_POST['update_status'])) {
    $id = $_POST['booking_id'];
    $status = $_POST['booking_status'];
    $stmt = $conn->prepare("UPDATE booking SET booking_status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

// Fetch bookings
$result = $conn->query("SELECT * FROM booking ORDER BY booking_date DESC");


?>



<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="titel"><b>ຈັດການຂໍ້ມູນຈອງຄິວ</b></h3>
        <a href="add_booking.php" class="btn buttonadd">ເພີ່ມຄິວໃຫມ່</a>
    </div>
    <table class="table table-bordered table-hover  text-center">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>ລະຫັດຄິວ</th>
                <th>ວັນ ເດືອນ ປີ</th>
                <th>ສະຖານະ</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php
        $i = 1;
         while ($row = $result->fetch_assoc()) { 
            $con = $row['booking_status'];
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['booking_id'] ?></td>
                <td><?= $row['booking_date'] ?></td>
                <td><?= $row['booking_status'] ?></td>
                <td class="text-center">
                    <a href="booking_detail.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btnedit">ລາຍລະອຽດຂອງຄິວ</a>
                    <?php  if($con != "ສຳເລັດແລ້ວ" ) {  ?>
                    <a href="delete_booking.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btndelete" onclick="return confirm('ທ່ານຕ້ອງການຍົກເລີກຄິວ ຫຼື ບໍ່?')">ຍົກເລີກຄິວ</a>
                    <?php if($con != "ກົດຮັບຄິວແລ້ວ" ) {?>
                    
                    <?php if($con != "ວ່າງ" ) {?>
                        <a href="receive_booking.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btnconfirm" onclick="return  confirm('ທ່ານຕ້ອງການຮັບຄິວ ຫຼື ບໍ່?')">ກົດຮັບຄິວ</a>
                        
                      <?php } } ?>
                    <?php if($con === "ກົດຮັບຄິວແລ້ວ" ) {?>
                        <a href="confirm_booking.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btn-primary" onclick="return  confirm('ຄິວສຳເລັດແລ້ວ ຫຼື ບໍ່?')">ຈັດສົ່ງສຳເລັດ</a>
                        <?php } }   ?>

                    
                </td>
               
                
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div> 

</div>
</body>
</html>
