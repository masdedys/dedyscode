<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Bus | masdedys.github.io</title>
    <link rel="shortcut icon" href="assets/img/logo.png" />
    <link rel="stylesheet" href="assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-4">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                PEMESANAN TIKET
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <form action="order/showBus.php" method="post">
                                    <label for="exampleDataList" class="form-label"></label>
                                    <input class="form-control mb-3" list="terminalAsal" name="asal" id="exampleDataList" placeholder="Terminal Asal">
                                    <datalist id="terminalAsal">
                                        <?php
                                        include 'config/connect.php';
                                        $query = "SELECT DISTINCT asal FROM view_bus_seat ORDER BY asal ";
                                        $result = mysqli_query($conn, $query);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value=\"$row[asal]\">";
                                        };
                                        ?>
                                    </datalist>
                                    <input class="form-control mb-3" list="terminalTujuan" name="tujuan" id="exampleDataList" placeholder="Terminal Tujuan">
                                    <datalist id="terminalTujuan">
                                        <?php
                                        include 'config/connect.php';
                                        $query = "SELECT DISTINCT tujuan FROM view_bus_seat ORDER BY tujuan";
                                        $result = mysqli_query($conn, $query);
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<option value=\"$row[tujuan]\">";
                                        };
                                        ?>
                                    </datalist>
                                    <input type="date" class="form-control mb-3" name="date" id="date">
                                    <!-- <input type="text" class="form-control mb-3" name="date" placeholder="Tanggal Berangkat" onfocus="(this.type='date')" onblur="(this.value ? this.type='date' : this.type='text')" id="date"> -->
                                    <!-- <input class="form-control mb-3" list="datalistOptions" id="exampleDataList" placeholder="Penumpang Dewasa">
                                    <datalist id="datalistOptions">
                                        <option value="1">
                                        <option value="2">
                                        <option value="3">
                                        <option value="4">
                                    </datalist> -->
                                    <button type="submit" class="btn btn-danger mt-3 w-100">Pesan & Cari Bus</button>
                                    <small>note: hanya dapat membeli 1 tiket / proses.</small>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                CEK KODE PEMESANAN
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <form action="bookingCodeCheck/bookingCodeCheck.php" method="post">
                                    <input type="text" class="form-control mb-3" name="code" placeholder="Kode Pemesanan">
                                    <input type="text" class="form-control mb-3" name="nik" placeholder="Id Penumpang">
                                    <button type="submit" class="btn btn-danger mt-3 w-100">Tampilkan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-end">
            <div class="col-md text-dark copyright-item text-center">
                <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
            </div>
        </div>
    </div>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script>
        //$('.select2').select2();
        // 1. Ambil elemen input
        // 1. Mendapatkan tanggal hari ini
        // var date = new Date();
        // var tglHariIni = date.toISOString().split('T')[0];

        // 2. Mendapatkan tanggal 10 hari ke depan
        // date.setDate(date.getDate() + 3);
        // var tglMax = date.toISOString().split('T')[0];

        // // 3. Set atribut min dan max pada input
        // var inputDate = document.getElementById('date');
        // inputDate.min = tglHariIni;
        // inputDate.max = tglMax;

        // Opsional: Set nilai default ke hari ini
        // inputDate.value = tglHariIni;
    </script>
    <script src="assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
</body>

</html>