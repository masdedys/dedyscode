-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Bulan Mei 2026 pada 11.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `exampledb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `account`
--

CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `purcase` int(11) NOT NULL,
  `sale` int(11) NOT NULL,
  `profit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `account`
--

INSERT INTO `account` (`id`, `year`, `purcase`, `sale`, `profit`) VALUES
(1, 2007, 550000, 600000, 250000),
(2, 2008, 675000, 1066000, 387000),
(3, 2009, 787000, 1276600, 491500);

-- --------------------------------------------------------

--
-- Struktur dari tabel `guestbook`
--

CREATE TABLE `guestbook` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guestbook`
--

INSERT INTO `guestbook` (`id`, `name`, `email`, `message`) VALUES
(1, 'dedy', 'a@gmail.com', 'lorem');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_produk`
--

CREATE TABLE `tbl_produk` (
  `id_produk` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `harga` int(6) NOT NULL,
  `foto` varchar(50) NOT NULL,
  `detail` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_produk`
--

INSERT INTO `tbl_produk` (`id_produk`, `title`, `harga`, `foto`, `detail`) VALUES
(1, 'Espresso', 25000, 'espresso.jpg', 'Espresso adalah minuman kopi pekat yang dibuat dengan cara menyeduh bubuk kopi halus menggunakan tekanan tinggi dan air panas dalam waktu singkat. Hasilnya adalah kopi dengan rasa yang kuat, aroma yang intens, dan lapisan crema (busa tipis berwarna keemasan) di atasnya. Biasanya disajikan dalam porsi kecil, espresso menjadi dasar dari berbagai minuman kopi lain seperti cappuccino dan latte, sekaligus pilihan favorit bagi pecinta kopi yang menginginkan cita rasa murni dan konsentrasi kafein yang tinggi.'),
(2, 'Ice Cream', 15000, 'ice-cream.jpg', 'Ice cream adalah makanan penutup beku yang terbuat dari campuran susu, krim, gula, dan perisa seperti cokelat, vanila, atau buah. Campuran ini diolah dengan cara didinginkan sambil diaduk agar menghasilkan tekstur yang lembut dan creamy. Ice cream memiliki rasa manis dan sensasi dingin yang menyegarkan, sehingga sering dinikmati sebagai camilan saat cuaca panas atau sebagai hidangan penutup. Selain itu, ice cream tersedia dalam berbagai varian rasa dan topping yang membuatnya semakin menarik untuk dinikmati oleh semua kalangan.'),
(3, 'Black Coffee', 20000, 'black-coffee.jpg', 'Black coffee adalah pilihan sempurna bagi pecinta kopi yang menginginkan rasa murni tanpa campuran susu atau gula. Diseduh dari biji kopi pilihan, minuman ini menghadirkan cita rasa yang kuat, aroma khas, dan sensasi pahit yang elegan. Cocok dinikmati kapan saja, black coffee membantu meningkatkan fokus dan energi secara alami. Nikmati kesederhanaan yang berkelas dalam setiap tegukan—kopi hitam yang jujur, berani, dan penuh karakter.');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guestbook`
--
ALTER TABLE `guestbook`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_produk`
--
ALTER TABLE `tbl_produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `account`
--
ALTER TABLE `account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `guestbook`
--
ALTER TABLE `guestbook`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_produk`
--
ALTER TABLE `tbl_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
