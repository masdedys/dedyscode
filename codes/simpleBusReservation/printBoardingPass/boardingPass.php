<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Boarding Pass | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <script src="../assets/metafloor-bwip-js-617f10b/dist/bwip-js-min.js"></script>
    <style>
        * {
            font-size: 12px;
        }

        .teks-miring {
            transform: rotate(-90deg);
            /* 90 derajat searah jarum jam */
            display: inline-block;
            /* Diperlukan agar rotasi berfungsi pada elemen inline */
            transform-origin: center;
            /* Mengatur titik pusat rotasi */
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                size: 12in;
                size: portrait;
            }

        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md">
                <?php
                include '../config/connect.php';
                $code = $_POST['code'];
                $dataQr = "https://example.com/" . $code;
                if (isset($_POST['code']) && !empty($_POST['code'])) {
                    $search = "SELECT * FROM view_booking_status WHERE kode_pemesanan LIKE '%$code%' AND status_pembayaran='lunas'";
                    $resultsearch = mysqli_query($conn, $search);
                    if (mysqli_num_rows($resultsearch) > 0) {
                        while ($row = mysqli_fetch_assoc($resultsearch)) { ?>
                            <table class="float-end">
                                <tr>
                                    <td></td>
                                    <td>
                                        <p class="pe-5">Logo</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <p class="float-end teks-miring ps-1">kode booking / booking code</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <h3 class="float-end teks-miring ps-1" id="code"><?php echo $row['kode_pemesanan']; ?></h3>
                                    </td>
                                </tr>
                            </table>
            </div>
            <div class="col-md">
                <table>
                    <tr>
                        <td>nama / name</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <h3><?php echo $row['nama_penumpang']; ?></h3>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>nomor identitas / id number</td>
                        <td>tipe penumpang / pax type</td>
                    </tr>
                    <tr>
                        <td>
                            <h5><?php echo $row['id_penumpang']; ?></h5>
                        </td>
                        <td>
                            <h5>UMUM</h5>
                        </td>
                    </tr>
                    <tr>
                        <td>BIS / BUS</td>
                        <td>no. tempat duduk / seat number</td>
                    </tr>
                    <tr>
                        <td>
                            <h5><?php echo $row['nama_bus']; ?></h5>
                        </td>
                        <td>
                            <h5><?php echo $row['kelas_bus']; ?> / <?php echo $row['no_kursi']; ?></h5>
                        </td>
                    </tr>
                    <tr>
                        <td>berangkat / departure</td>
                        <td>perkiraan tiba / eta</td>
                    </tr>
                    <tr>
                        <td>
                            <h5><?php echo $row['asal']; ?></h5>
                            <h6><?php echo date('d-M-Y', strtotime($row['tanggal_perjalanan'])) ?></h6>
                            <h6><?php echo date('H:i', strtotime($row['jam_berangkat'])) ?> WIB</h6>
                        </td>
                        <td>
                            <h5><?php echo $row['tujuan']; ?></h5>
                            <h6><?php echo date('d-M-Y', strtotime('+' . $row['durasi_hari'] . 'days', strtotime($row['tanggal_perjalanan']))) ?></h6>
                            <h6><?php echo date('H:i', strtotime($row['jam_tiba'])) ?> WIB</h6>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md">
                <table class="float-start">
                    <tr>
                        <td>
                            <h5 class="ps-1">BOARDING PASS</h5>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-1">
                            <canvas id="myCanvas" data-kode="<?php echo htmlspecialchars($row['kode pemesanan']); ?>"></canvas>
                        </td>
                    </tr>
                </table>
            <?php }
                    } else { ?>
            <div class="row hidden-xs py-2">
                <div class="col-md-12 text-center py-3 p-3">
                    <p>Data tidak ditemukan</p>
                    <a href="index.php" class="btn btn-danger">Kembali</a>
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

            </div>
        </div>
    </div>
    <script>
        // Ambil elemen canvas dan data kodenya
        var canvas = document.getElementById('myCanvas');
        var kodePemesanan = canvas.getAttribute('data-kode');

        try {
            // Render QR Code menggunakan BWIP-JS
            bwipjs.toCanvas(canvas, {
                bcid: 'qrcode', // Tipe barcode (qr, qrcode, dll)
                text: kodePemesanan, // Data yang akan di-encode
                scale: 5, // Ukuran piksel per modul
                height: 5, // Opsional (diabaikan untuk QR code)
                width: 5, // Opsional (diabaikan untuk QR code)
                includeText: true, // Menampilkan teks kode di bawah QR
                textxalign: 'center', // Posisi teks
            });
        } catch (e) {
            console.error('Error saat membuat QR Code: ', e);
        }
    </script>
</body>

</html>