<?php
include 'config/connect.php';
// 1. Ambil data JSON dari Fetch
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$booking_code = $data['bookingCode'];
$bus_name = $data['bus_name'];
$seat_no = $data['seat_no'];
$name = $data['name'];
$nik = $data['nik'];
$phone = $data['phone'];
$gender = $data['gender'];
$price = $data['price'];

$cleanString = str_replace(',', '', $price);
$ticketPrice = (float)$cleanString;

$query = "SELECT seat FROM bus_one where status = 'terisi'";
$status = mysqli_query($conn, $query);
$bookedSeats = array();
if (mysqli_num_rows($status) > 0) {
    while ($row = mysqli_fetch_assoc($status)) {
        $bookedSeats[] = $row['seat'];
    }
}
if ($seat_no === 'K' || $seat_no === 'S') {
    echo "Bukan kursi penumpang";
} elseif (in_array($seat_no, $bookedSeats)) {
    echo "Kursi sudah terisi";
} elseif (!empty($seat_no)) {

    if ($data) {
        // 2. Prepared Statement untuk keamanan (mencegah SQL Injection)
        $stmt = $conn->prepare("UPDATE bus_one SET bus_name=?, name=?, nik=?, gender=?, phone=?,price=?, booking_code=?, status='terisi' WHERE seat=?");
        $stmt->bind_param("sssssiss", $bus_name, $name, $nik, $gender, $phone, $ticketPrice, $booking_code, $seat_no);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            echo "Berhasil";
            session_start();
            session_unset();
            session_destroy();
        } else {
            echo "Gagal mengambil data";
        }
    }
} else {
    echo "Kursi belum dipilih";
}
$conn->close();
