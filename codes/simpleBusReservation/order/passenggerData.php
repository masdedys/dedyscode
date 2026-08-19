<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penumpang | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-4">
                <h2 class="text-center mb-3">Pemesanan</h2>
                <form action="" method="post">
                    <input type="text" class="form-control mb-3" name="name" id="name" placeholder="Nama">
                    <input type="text" class="form-control mb-3" name="nik" id="nik" placeholder="NIK">
                    <input type="text" class="form-control mb-3" name="phone" id="phone" placeholder="No. Telepon">
                    <input type="text" class="form-control mb-3" name="email" id="email" placeholder="Email">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="radioDefault1" value="L">
                        <label class="form-check-label" for="radioDefault1">
                            Laki-Laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="radioDefault2" value="P">
                        <label class="form-check-label" for="radioDefault2">
                            Perempuan
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 float-end">Lanjutkan</button>
                </form>
                <?php
                session_start();
                include '../config/connect.php';
                $_SESSION['id_bus_operation'] = $_GET['id'];

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $id = $_GET['id'];
                    $query = "select*from view_bus_seat where id_bus_operation='$id'";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id_bus_operation = $row['id_bus_operation'];
                        }
                    };
                    $_SESSION['name'] = $_POST['name'];
                    $_SESSION['nik'] = $_POST['nik'];
                    $_SESSION['phone'] = $_POST['phone'];
                    $_SESSION['email'] = $_POST['email'];
                    $_SESSION['gender'] = $_POST['gender'];
                    $_SESSION['id_bus_operation'] = $id_bus_operation;

                    header("Location: busSeat.php");
                    exit();
                }
                ?>
            </div>
            <div class="col-md-4 border">
                <?php
                include '../config/connect.php';
                $id = $_GET['id'];
                $query = "select*from view_bus_seat where id_bus_operation='$id'";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <div class="row border bg-danger text-white">
                            <div class="col-md">
                                <div class="py-2">
                                    <h4>Harga Rp. <?php echo number_format($row['harga'], 0, ",", ".");  ?>,-</h4>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md">
                                <div class="py-2">
                                    <span><?php echo date('d-M-Y', strtotime($_SESSION['date'])) ?></span>
                                    <h5><?php echo $row['nama']; ?></h5>
                                    <span><?php echo $row['id_bus_operation']; ?></span><br>
                                    <span><?php echo $row['kelas']; ?></span><br>
                                    <span>1 Kursi</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md">
                                <div class="py-2">
                                    <strong><small><?php echo $row['asal']; ?></small></strong>
                                    <small><?php echo date('H:i', strtotime($row['jam_berangkat'])) ?></small><br>
                                    <span><?php echo date('d-M-Y', strtotime($_SESSION['date'])) ?></span>
                                </div>
                            </div>
                            <div class="col-md">
                                <div class="py-2 text-center">
                                    <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                        <i class="bi bi-arrow-right text-white mx-auto"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md">
                                <div class="py-2">
                                    <strong><small><?php echo $row['tujuan']; ?></small></strong>
                                    <small><?php echo date('H:i', strtotime($row['jam_tiba'])) ?></small><br>
                                    <span><?php echo date('d-M-Y', strtotime('+' . $row['durasi_hari'] . 'days', strtotime($_SESSION['date']))) ?></span>
                                </div>
                            </div>
                        </div><?php }
                        } ?>
            </div>
        </div>
        <div class="row align-items-end">
            <div class="col-md text-dark copyright-item text-center">
                <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
            </div>
        </div>
    </div>
</body>

</html>