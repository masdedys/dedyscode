<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <!-- Sweetalert2 -->
    <link rel="stylesheet" type="text/css" href="assets/sweetalert2/sweetalert2.css">
    <script type="text/javascript" src="assets/sweetalert2/sweetalert2.min.js"></script>
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-4">
                <h2 class="text-center mb-3">Data Penumpang</h2>
                <form action="" method="post">
                    <input type="text" class="form-control mb-3" name="name" id="name" placeholder="Nama">
                    <input type="text" class="form-control mb-3" name="nik" id="nik" placeholder="NIK">
                    <input type="text" class="form-control mb-3" name="phone" id="phone" placeholder="No. Telepon">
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
                session_start(); // Wajib di paling atas [2]
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Simpan data ke session [7]
                    $_SESSION['name'] = $_POST['name'];
                    $_SESSION['nik'] = $_POST['nik'];
                    $_SESSION['phone'] = $_POST['phone'];
                    $_SESSION['gender'] = $_POST['gender'];

                    // Lanjut ke halaman berikutnya [13]
                    header("Location: seat.php");
                    exit();
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>