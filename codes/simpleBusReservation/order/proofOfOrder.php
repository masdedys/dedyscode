<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pemesanan | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        * {
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }

            .bg-primary {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* @page {
                size: 2in;
                size: landscape;
            } */
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md">
                Logo
            </div>
            <div class="col-md">
            </div>
            <div class="col-md">
                Logo
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <?php
                session_start();
                include '../config/connect.php';
                $bo = $_SESSION['bo'];
                $query = "SELECT * FROM view_booking_status WHERE kode_pemesanan ='$bo'";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <p>
                            Hello, <?php echo $row['nama_penumpang']; ?> <br>
                            <b>Pesanan Anda <?php echo $row['status_pembayaran']; ?></b>
                        </p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <p>Detail Penumpang:</p>
                <table class="table table-striped">
                    <tr>
                        <td><b>Nama Penumpang</b></td>
                        <td><?php echo $row['nama_penumpang']; ?></td>
                    </tr>
                    <tr>
                        <td><b>Id Penumpang</b></td>
                        <td><?php echo $row['id_penumpang']; ?></td>
                    </tr>
                    <tr>
                        <td><b>No. Kursi</b></td>
                        <td><?php echo $row['no_kursi']; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <p>Detail Bus:</p>
            </div>
        </div>
        <div class="row bg-primary text-white py-3">
            <div class="col-md-3 col-sm-3 col-xs-12">
                <div class="ps-3 my-3">
                    <div class="name">
                        <?php echo $row['nama_bus']; ?>
                    </div>
                    <div class="bus_class">
                        <?php echo $row['kelas_bus']; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3 col-xs-12">
                <div class="ps-3 my-3">
                    <div class="name">
                        <?php echo $row['asal']; ?>
                    </div>
                    <span><?php echo date('H:i', strtotime($row['jam_berangkat'])) ?></span>
                    <div class="bus_class">
                        <?php echo date('d-M-Y', strtotime($row['tanggal_perjalanan'])) ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3 col-xs-12 text-center">
                <div class="ps-3 my-3">
                    <div class="durasi my-1">
                        <div class="bg-danger rounded-circle d-inline-flex align-items-center" style="width: 42px; height: 42px;">
                            <i class="bi bi-arrow-right mx-auto"></i>
                        </div>
                    </div>
                    <span><?php echo date('H:i', strtotime($row['durasi_waktu'])) ?></span>
                </div>
            </div>
            <div class="col-md-3 col-sm-1 col-xs-12">
                <div class="ps-3 my-3">
                    <div class="tujuan">
                        <?php echo $row['tujuan']; ?>
                    </div>
                    <span><?php echo date('H:i', strtotime($row['jam_tiba'])) ?></span>
                    <div class="bus_class">
                        <?php echo date('d-M-Y', strtotime('+' . $row['durasi_hari'] . 'days', strtotime($row['tanggal_perjalanan']))) ?>
                    </div>
                </div>
            </div>
        </div><br>
        <div class="row">
            <div class="col-md-4">
                <p>Detail transaksi anda:</p>
                <table class="table table-striped">
                    <tr>
                        <td><b>Status</b></td>
                        <td><?php echo $row['status_pembayaran']; ?></td>
                    </tr>
                    <tr>
                        <td><b>Kode Pemesanan</b></td>
                        <td><?php echo $row['kode_pemesanan']; ?></td>
                    </tr>
                    <tr>
                        <td><b>Waktu Akhir Pembayaran</b></td>
                        <td><?php echo date("Y-m-d H:i:s", strtotime($row['waktusimpan'] . " + 3 hours")); ?></td>
                    </tr>
                </table>
                <br>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <p>Silahkan lakukan pembayaran ke:</p>
                <table class="table table-striped">
                    <tr>
                        <td><b>No. Rekening</b></td>
                        <td>5049 4836 0031 7028</td>
                    </tr>
                    <tr>
                        <td><b>Atas Nama</b></td>
                        <td>PT. PULU PULU</td>
                    </tr>
                    <tr>
                        <td><b>Nominal Pembayaran</b></td>
                        <td>Rp. <?php echo number_format($row['harga'], 0, ",", ".");  ?>,-</td>
                    </tr>
                </table>
            </div>
        </div>
<?php }
                } ?>
<div class="row">
    <div class="col-md">
        <p>
            Setelah melakukan pembayaran, lakukan konfirmasi pembayaran dengan melampirkan bukti transfer dan kode pemesanan ke:
        </p>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <table class="table table-striped">
            <tr>
                <td><b>No. Whatsapp</b></td>
                <td>0857 112 406 93</td>
            </tr>
        </table>
        <p>
            Terima kasih.
        </p>
    </div>
</div>
<div class="row">
    <div class="col-md no-print">
        <a href='../index.php' class="btn btn-primary">Kembali</a>
    </div>
</div>
    </div>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js"></script>
    <script>
        window.print();
    </script>
</body>

</html>