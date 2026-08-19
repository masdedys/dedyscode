<?php
session_start();
include '../config/connect.php';
// 1. Ambil data JSON dari Fetch
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$booking_code = $data['bookingCode'];
$_SESSION['bo'] = $booking_code;
$bus_name = $data['bus_name'];
$seat_no = $data['seat_no'];
$name = $data['name'];
$nik = $data['nik'];
$email = $data['email'];
$phone = $data['phone'];
$id_bus_operation = $data['id_bus_operation'];
$gender = $data['gender'];
$price = $data['price'];
$ticket_qty = '1';

$cleanString = str_replace(',', '', $price);
$ticketPrice = (float)$cleanString;
$grandtotal = $ticket_qty * $ticketPrice;

$query = "SELECT seat_no FROM reservation where status = 'terisi' and id_bus_operation ='$id_bus_operation' ";
$status = mysqli_query($conn, $query);

$bookedSeats = array();
if (mysqli_num_rows($status) > 0) {
    while ($row = mysqli_fetch_assoc($status)) {
        $bookedSeats[] = $row['seat_no'];
    }
}
if ($seat_no === 'K' || $seat_no === 'S') {
    echo "Bukan kursi penumpang";
} elseif (in_array($seat_no, $bookedSeats)) {
    echo "Kursi sudah terisi";
} elseif (!empty($seat_no)) {

    if ($data) {
        //save passengger
        $passengersData = "INSERT INTO passengers (name,nik,gender,phone,email) VALUES ('$name','$nik','$gender','$phone','$email')";
        $resultpassengersData = $conn->query($passengersData);
        //mysqli_query($conn, $passengersData);
        $idPassengger = mysqli_insert_id($conn);

        //save reservation
        $reservationData = "INSERT INTO reservation (id_passenger,id_bus_operation,seat_no,status,booking_code) VALUES ('$idPassengger', '$id_bus_operation', '$seat_no', 'terisi', '$booking_code')";
        $resultreservationData = $conn->query($reservationData);
        //mysqli_query($conn, $reservationData);
        $idReservation = mysqli_insert_id($conn);

        //save transaction
        $transactionData = "INSERT INTO transaction (id_reservation,ticket_qty,price,grandtotal,status) VALUES ('$idReservation','$ticket_qty', '$ticketPrice', '$grandtotal','belum bayar')";
        $resulttransactionData = $conn->query($transactionData);
        //mysqli_query($conn, $transactionData);

        $_SESSION['your_id_transaction'] = $resulttransactionData;
        if ($resultpassengersData and $resultreservationData and $resulttransactionData) {
            echo "Berhasil, silahkan catat/sreenshoot/simpan kode pemesanan!.";
        } else {
            echo "Gagal mengambil data";
        }
    }
} else {
    echo "Kursi belum dipilih";
}
$conn->close();
