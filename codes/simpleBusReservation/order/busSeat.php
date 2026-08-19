<?php
session_start(); // Wajib untuk mengakses session [2]
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi Bus | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <style>
        .hide {
            display: none;
        }

        .container {
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .rowy {
            display: grid;
            grid-template-columns: repeat(2, 45px);
            justify-content: space-between;
            gap: 175px;
        }

        .rowx {
            display: grid;
            grid-template-columns: repeat(5, 45px);
            /* 4 kursi + 1 koridor */
            gap: 10px;
        }

        #x {
            visibility: hidden;
        }

        .box {
            width: 40px;
            height: 40px;
            color: white;
            text-align: center;
            font-weight: bold;
            box-sizing: border-box;
            border-radius: 5px;
            align-items: center;
            display: flex;
            justify-content: center;
            cursor: pointer;
        }

        .box-auto {
            width: auto;
            color: white;
            font-weight: bold;
            box-sizing: border-box;
            border-radius: 5px;
            align-items: center;
            display: flex;
            justify-content: center;
            cursor: pointer;
        }

        .boxx {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            /* 2 kursi kiri, 2 kanan */
            gap: 10px;
            justify-items: center;
        }

        /* Mengatur jarak antara kursi kiri dan kanan */
        .boxx div:nth-child(2n) {
            margin-right: 15px;
        }

        .boxx div:nth-child(4n) {
            margin-right: 0;
        }

        .kernet,
        .sopir {
            background-color: #0000FF;
            cursor: not-allowed;
        }

        .tersedia {
            background-color: #a5d6a7;
            cursor: pointer;
        }

        .terisi {
            background-color: #ff0000;
            cursor: not-allowed;
        }

        .box.selected {
            background-color: #ff9800;
            color: white;
        }

        .aisle {
            width: 50%;
        }
    </style>
</head>

<body>
    <?php
    include '../config/connect.php';
    $id = $_SESSION['id_bus_operation'];
    $query = "SELECT *FROM view_bus_seat WHERE id_bus_operation='$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id_bus = $row['id_bus'];
            $dep_date = $row['tanggal_perjalanan'];
        }
    };
    $query1 = "SELECT no_kursi FROM view_booking_seat where id_bus='$id_bus' and tanggal_perjalanan='$dep_date' and status = 'terisi'";
    $result1 = mysqli_query($conn, $query1);
    $bookedSeats = array();
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            $bookedSeats[] = $row['no_kursi'];
            // Memasukkan baris data ke dalam array
        }
    }
    ?>
    <div class="container">
        <div class="rowy">
            <div class="box kernet" id="">K</div>
            <div class="box sopir" id="">S</div>
        </div>
        <div class="rowx">
            <?php
            $totalKursi = 40;
            $kursiPerBaris = 4; // Konfigurasi 2x2
            for ($i = 1; $i <= $totalKursi; $i++) {
                // Tentukan label kursi, misal: 1A, 1B, 2A, dst.
                $row = ceil($i / $kursiPerBaris);
                $col = ($i - 1) % $kursiPerBaris + 1;
                $seatLabel = $row . chr(64 + $col); // 1A, 1B...
                // Logika warna kursi

                $status = in_array($seatLabel, $bookedSeats) ? 'terisi' : 'tersedia';
                $isHidden = ($seatLabel === '9A' || $seatLabel === '9B');
                $style = $isHidden ? 'style="visibility: hidden;"' : '';
                echo "<div class='box " . $status . "' id='kursi' " . $style . " >$seatLabel</div>";

                if ($col == 2) {
                    echo "<div class='aisle'></div>";
                }
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md">
                <form action="" id="form">
                    <label for="" style="width: 100px;" class="mt-1">Kode Booking</label>: <span id="bookingCode"></span><br>
                    <label for="" style="width: 100px;" class="mt-1">Nama bus</label>: <span id="busName">
                        <?php
                        include '../config/connect.php';
                        $id = $_SESSION['id_bus_operation'];
                        $query = "select*from view_bus_seat where id_bus_operation='$id'";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo $row['nama'];
                            }
                        }
                        ?>
                    </span><br>
                    <label for="" style="width: 100px;" class="mt-1">Kursi Dipilih</label>: <span id="selected-seats"></span><br>
                    <label for="" style="width: 100px;" class="mt-1">Nama</label>: <span id="passengerName"><?php echo $_SESSION['name']; ?></span><br>
                    <label for="" style="width: 100px;" class="mt-1 hide">NIK</label><span id="nik" class="hide"><?php echo $_SESSION['nik']; ?></span>
                    <label for="" style="width: 100px;" class="mt-1 hide">Email</label><span id="email" class="hide"><?php echo $_SESSION['email']; ?></span>
                    <label for="" style="width: 100px;" class="mt-1 hide">Gender</label><span id="gender" class="hide"><?php echo $_SESSION['gender']; ?></span>
                    <label for="" style="width: 100px;" class="mt-1 hide">id_bus_operation</label><span id="id_bus_operation" class="hide"><?php echo $_SESSION['id_bus_operation']; ?></span>
                    <label for="" style="width: 100px;" class="mt-1">No. Telp</label>: <span id="phone"><?php echo $_SESSION['phone']; ?></span><br>
                    <?php
                    include '../config/connect.php';
                    $id = $_SESSION['id_bus_operation'];
                    $query = "select*from bus_operation where id_bus_operation='$id'";
                    $hasil = mysqli_query($conn, $query);
                    if (mysqli_num_rows($hasil) > 0) {
                        while ($row = mysqli_fetch_array($hasil)) {
                            echo "<label for=\"\" style=\"width: 100px;\" class=\"mt-1\">Harga</label>: Rp.  <span id=\"price\">" . number_format($row['price'], 0, ',', ',') . "</span>";
                        }
                    }
                    ?>
                    <button id="saveBtn" class="btn btn-primary mt-1 float-end">Lanjutkan</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('saveBtn').addEventListener('click', function() {
            // 1. Ambil data dari input
            const bookingCode = document.getElementById('bookingCode').textContent;
            const busName = document.getElementById('busName').textContent;
            const seatNo = document.getElementById('selected-seats').innerText;
            const passengerName = document.getElementById('passengerName').textContent;
            const nik = document.getElementById('nik').textContent;
            const email = document.getElementById('email').textContent;
            const phone = document.getElementById('phone').textContent;
            const id_bus_operation = document.getElementById('id_bus_operation').textContent;
            const gender = document.getElementById('gender').textContent;
            const price = document.getElementById('price').textContent;

            // 2. Buat objek data
            const dataToSend = {
                bookingCode: bookingCode,
                bus_name: busName,
                seat_no: seatNo,
                name: passengerName,
                nik: nik,
                email: email,
                phone: phone,
                id_bus_operation: id_bus_operation,
                gender: gender,
                price: price
            };

            fetch('savingData.php', {
                    method: 'POST',
                    headers: {
                        // 'Content-Type': 'application/x-www-form-urlencoded',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(dataToSend) // Ubah objek ke JSON string
                    //body: 'seat_no=${seatNo}'
                })
                .then(response => response.text())
                .then(data => {
                    alert(data); // Tampilkan respon dari php
                    window.location.href = 'proofOfOrder.php';
                    // if (data.includes("1")) {
                    //     document.getElementById('selected-seats').innerText = 'None';
                    //     totalPriceSpan.innerText = '0';
                    // }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
    <script>
        const selectedSeatsSpan = document.getElementById('selected-seats');
        const totalPriceSpan = document.getElementById('total-price');
        const seatPrice = 150000;

        const boxes = document.querySelectorAll('.box');
        boxes.forEach(box => {
            box.addEventListener('click', function() {
                // Hapus class 'selected' dari semua box terlebih dahulu
                boxes.forEach(b => b.classList.remove('selected'));

                // Tambahkan class 'selected' ke box yang diklik
                this.classList.add('selected');
                updateSelectedCount();
            });
        });


        // Update Hitungan Kursi
        function updateSelectedCount() {
            const selectedSeats = document.querySelectorAll('.box.selected');
            const selectedSeatsCount = selectedSeats.length;
            const seatNumbers = Array.from(selectedSeats).map(seat => seat.innerText);

            selectedSeatsSpan.innerText = seatNumbers.join(', ');
            totalPriceSpan.innerText = (selectedSeatsCount * seatPrice).toLocaleString('id-ID'); // Format harga dalam Rupiah
        }
    </script>
    <script>
        function generateRandomPassword(length) {
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
            let password = "";
            for (let i = 0; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * charset.length);
                password += charset.charAt(randomIndex);
            }
            return password;
        }

        const randomPassword = generateRandomPassword(7);
        console.log(randomPassword);
        document.getElementById("bookingCode").textContent = randomPassword;
    </script>
</body>

</html>