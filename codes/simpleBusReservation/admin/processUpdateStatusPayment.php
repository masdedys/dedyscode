<?php
    include '../config/connect.php';
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $status = $_POST['status'];
        $update = "UPDATE transaction SET status='$status' WHERE id_transaction='$id'";
        $result = mysqli_query($conn, $update);
        if ($result) {
            echo "<script>alert('Data berhasil diupdate');window.location='updatePayment.php';</script>";
        } else {
            echo "<script>alert('Data gagal diupdate');window.location='updatePayment.php';</script>";
        }
    }
    ?>