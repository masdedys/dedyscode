<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md">
                <h3 class="text-center mb-4">Update Payment Status</h3>
                <?php
                session_start();
                include '../config/connect.php';
                $code = $_POST['code'];
                $query = "SELECT * FROM view_booking_status WHERE kode_pemesanan ='$code'";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <table class="table table-striped">
                            <tr>
                                <td>Nama Penumpang</td>
                                <td><?php echo $row['nama_penumpang']; ?></td>
                            </tr>
                        </table>
                        <form action="processUpdateStatusPayment.php" method="post">
                            <input type="text" name="id" id="" value="<?php echo $row['id_transaction']; ?>" hidden>
                            <table class="table table-striped">
                                <tr>
                                    <td>Nama Bus</td>
                                    <td>Kelas / No. Kursi</td>
                                    <td>Tanggal Berangkat</td>
                                    <td>Jam Berangkat</td>
                                    <td>Proses</td>
                                </tr>
                                <tr>
                                    <td><?php echo $row['nama_bus']; ?></td>
                                    <td><?php echo $row['kelas_bus'] . ' / ' . $row['no_kursi']; ?></td>
                                    <td><?php echo $row['tanggal_perjalanan']; ?></td>
                                    <td><?php echo $row['jam_berangkat']; ?></td>
                                    <td>
                                        <select name="status" id="" class="form-control">
                                            <option class="form-control" value="<?php echo $row['status_pembayaran']; ?>"><?php echo $row['status_pembayaran']; ?></option>
                                            <option class="form-control" value="lunas">lunas</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            <button type="submit" class="btn btn-primary float-end" name="update">Update</button>
                        </form>
            </div>
        </div>
    <?php }
                } else { ?>
    <div class="row hidden-xs py-2">
        <div class="col-md-12 text-center py-3 p-3">
            <p>Data tidak ditemukan</p>
            <a href="index.php" class="btn btn-danger">Kembali</a>
        </div>
    </div>
<?php } ?>
<div class="row align-items-end">
    <div class="col-md text-dark copyright-item text-center">
        <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
    </div>
</div>
    </div>
    <script src="../assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>