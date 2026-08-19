<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilkan Bus | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-12">
                <h2 class="text-center mb-3">Daftar Bus</h2>
                <form action="" method="post">
                    <div class="head-data bg-primary text-white text-center mb-2">
                        <div class="row hidden-xs py-2">
                            <div class="col-md-3 col-sm-3">
                                <div class="">
                                    Bus
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-3">
                                <div class="ps-3">
                                    Berangkat
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-3">
                                <div class="ps-3">
                                    Durasi
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-1">
                                <div class="ps-3">
                                    Tiba
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-5 center">
                                <div class="ps-3">
                                    Harga
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    session_start();
                    include '../config/connect.php';
                    $asal = $_POST['asal'];
                    $tujuan = $_POST['tujuan'];
                    $date = $_POST['date'];
                    // Menyimpan data ke dalam session
                    $_SESSION['date'] = $date;
                    $dateFinal = date('Y-m-d', strtotime($date));
                    if (
                        isset($_POST['asal']) && !empty($_POST['asal']) && isset($_POST['tujuan'])
                        && !empty($_POST['tujuan']) && isset($_POST['date'])
                        && !empty($_POST['date'])
                    ) {
                        $query = "SELECT * FROM view_bus_seat WHERE asal LIKE '%$asal%' and tujuan LIKE '%$tujuan%' and date(tanggal_perjalanan) LIKE '%$dateFinal%'";
                        include '../config/connect.php';
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) { ?>
                                <div class="main-data bg-primary text-white text-center">
                                    <div class="row hidden-xs py-2">
                                        <div class="col-md-3 col-sm-3 col-xs-12">
                                            <div class="ps-3 my-3">
                                                <div class="name">
                                                    <?php echo $row['nama']; ?>
                                                </div>
                                                <span>( <?php echo $row['id_bus']; ?> )</span>
                                                <div class="bus_class">
                                                    <?php echo $row['kelas']; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3 col-xs-12">
                                            <div class="ps-3 my-3">
                                                <div class="name">
                                                    <?php echo $row['asal']; ?>
                                                </div>
                                                <span><?php echo date('H:i', strtotime($row['jam_berangkat'])) ?></span>
                                                <div class="bus_class">
                                                    <?php echo date('d-M-Y', strtotime($date)) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3 col-xs-12 text-center">
                                            <div class="ps-3 my-3">
                                                <div class="durasi my-1">
                                                    <div class="bg-danger rounded-circle d-inline-flex align-items-center" style="width: 42px; height: 42px;">
                                                        <i class="bi bi-arrow-right mx-auto"></i>
                                                    </div>
                                                </div>
                                                <span><?php echo date('H:i', strtotime($row['durasi_waktu'])) ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-1 col-xs-12">
                                            <div class="ps-3 my-3">
                                                <div class="tujuan">
                                                    <?php echo $row['tujuan']; ?>
                                                </div>
                                                <span><?php echo date('H:i', strtotime($row['jam_tiba'])) ?></span>
                                                <div class="bus_class">
                                                    <?php echo date('d-M-Y', strtotime('+' . $row['durasi_hari'] . 'days', strtotime($date))) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-5 center col-xs-12">
                                            <div class="ps-3 my-3">
                                                <div class="name">
                                                    RP. <?php echo number_format($row['harga'], 0, ",", ".");  ?>,-
                                                </div>
                                                <div class="bus_class">
                                                    <a href="passenggerData.php?id=<?php echo $row['id_bus_operation']; ?>" class="btn btn-danger">PESAN</a>
                                                </div>
                                                <span>Tersedia: <?php echo $row['sisa_kursi']; ?> Kursi</span>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                <?php }
                        } else { ?>
                                <div class="row hidden-xs py-2">
                                    <div class="col-md-12 text-center py-3 ps-3">
                                        <p class="">Maaf Bus Belum Tersedia</p>
                                        <a href="../index.php" class="btn btn-danger">Kembali</a>
                                    </div>
                                </div>
                            <?php
                        }
                    } else { ?>
                            <div class="row hidden-xs py-2">
                                <div class="col-md-12 text-center py-3 p-3">
                                    <p>Data tidak ditemukan</p>
                                    <a href="../index.php" class="btn btn-danger">Kembali</a>
                                </div>
                            </div>
                        <?php } ?>
                                </div>
                </form>
            </div>
        </div>
        <div class="row align-items-end">
            <div class="col-md text-dark copyright-item text-center">
                <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
            </div>
        </div>
    </div>
    <script src="../assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>