<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pemesanan | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* * {
            font-size: 12px;
            font-weight: 500;
        } */

        p {
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-md text-center py-4">
                <h1>INFO PENUMPANG</h1>
            </div>
        </div>
        <?php
        include '../config/connect.php';
        $code = $_POST['code'];
        $nik = $_POST['nik'];
        if (isset($_POST['code']) && !empty($_POST['code']) && isset($_POST['nik']) && !empty($_POST['nik'])) {
            $searchOrder = "SELECT * FROM view_booking_status WHERE kode_pemesanan LIKE '%$code%' and id_penumpang LIKE '%$nik%'";
            $resultsearchOrder = mysqli_query($conn, $searchOrder);
            if (mysqli_num_rows($resultsearchOrder) > 0) {
                while ($row = mysqli_fetch_assoc($resultsearchOrder)) { ?>
                    <div class="row bg-primary text-white py-3">
                        <div class="col-md fw-bold fs-4">
                            Pembayaran
                        </div>
                    </div>
                    <div class="row mb-5">
                        <div class="col-md">
                            <p>Status Bayar</p>
                            <?php echo $row['status_pembayaran']; ?>
                        </div>
                        <div class="col-md">
                            <p>Total Bayar</p>
                            RP. <?php echo number_format($row['harga'], 0, ",", ".");  ?>,-
                        </div>
                    </div>
                    <div class="row bg-primary text-white py-3">
                        <div class="col-md fw-bold fs-4">
                            Info Perjalanan
                        </div>
                    </div>
                    <div class="row mb-5">
                        <div class="col-md">
                            <p>Nama Bus</p>
                            <?php echo $row['nama_bus']; ?>
                        </div>
                        <div class="col-md">
                            <p>Kelas</p>
                            <?php echo $row['kelas_bus']; ?>
                        </div>
                        <div class="col-md">
                            <p>Berangkat</p>
                            <?php echo date('d-M-Y', strtotime($row['tanggal_perjalanan'])) ?> <?php echo date('H:i', strtotime($row['jam_berangkat'])) ?> WIB <br>
                            <?php echo $row['asal']; ?>
                        </div>
                        <div class="col-md">
                            <p>Tiba</p>
                            <?php echo date('d-M-Y', strtotime('+' . $row['durasi_hari'] . 'days', strtotime($row['tanggal_perjalanan']))) ?> <?php echo date('H:i', strtotime($row['jam_tiba'])) ?> WIB <br>
                            <?php echo $row['tujuan']; ?>
                        </div>
                    </div>
                    <div class="row bg-primary text-white py-3">
                        <div class="col-md fw-bold fs-4">
                            Info Penumpang
                        </div>
                    </div>
                    <div class="row mb-5">
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <p>Nama</p>
                            <?php echo $row['nama_penumpang']; ?>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <p>No. Identitas</p>
                            <td><?php echo $row['id_penumpang']; ?></td>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-12 text-center">
                            <p>Tempat Duduk</p>
                            <?php echo $row['no_kursi']; ?>
                        </div>
                        <div class="col-md-3 col-sm-1 col-xs-12">
                            <p>No. Tiket</p>
                            <?php echo $row['kode_pemesanan']; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md">
                            <a href="../index.php" class="btn btn-primary float-end my-3">Kembali</a>
                        </div>
                    </div><?php }
                    } else { ?>
                <div class="row hidden-xs py-2">
                    <div class="col-md-12 text-center py-3 p-3">
                        <p>Data tidak ditemukan</p>
                        <a href="../index.php" class="btn btn-danger">Kembali</a>
                    </div>
                </div>
            <?php }
                } else { ?>
            <div class="row hidden-xs py-2">
                <div class="col-md-12 text-center py-3 p-3">
                    <p>Data tidak ditemukan!</p>
                    <a href="../index.php" class="btn btn-danger">Kembali</a>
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
    <!-- <script>
        window.print();
    </script> -->
</body>

</html>