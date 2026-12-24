-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Apr 2026 pada 18.09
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
-- Database: `webgis_ternak_brebes`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kecamatan`
--

CREATE TABLE `kecamatan` (
  `id` int(11) NOT NULL,
  `nama_kecamatan` varchar(100) DEFAULT NULL,
  `kode_geojson` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kecamatan`
--

INSERT INTO `kecamatan` (`id`, `nama_kecamatan`, `kode_geojson`) VALUES
(1, 'Salem', 'Salem'),
(2, 'Bantarkawung', 'Bantarkawung'),
(3, 'Bumiayu', 'Bumiayu'),
(4, 'Paguyangan', 'Paguyangan'),
(5, 'Sirampog', 'Sirampog'),
(6, 'Tonjong', 'Tonjong'),
(7, 'Jatibarang', 'Jatibarang'),
(8, 'Wanasari', 'Wanasari'),
(9, 'Brebes', 'Brebes'),
(10, 'Songgom', 'Songgom'),
(11, 'Kersana', 'Kersana'),
(12, 'Losari', 'Losari'),
(13, 'Tanjung', 'Tanjung'),
(14, 'Bulakamba', 'Bulakamba'),
(15, 'Larangan', 'Larangan'),
(16, 'Ketanggungan', 'Ketanggungan'),
(17, 'Banjarharjo', 'Banjarharjo');

-- --------------------------------------------------------

--
-- Struktur dari tabel `populasi_ternak`
--

CREATE TABLE `populasi_ternak` (
  `id` int(11) NOT NULL,
  `kecamatan_id` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `kuda` int(11) DEFAULT NULL,
  `sapi` int(11) DEFAULT NULL,
  `kerbau` int(11) DEFAULT NULL,
  `kambing` int(11) DEFAULT NULL,
  `domba` int(11) DEFAULT NULL,
  `ayam_petelur` int(11) DEFAULT NULL,
  `ayam_pedaging` int(11) DEFAULT NULL,
  `ayam_kampung` int(11) DEFAULT NULL,
  `itik` int(11) DEFAULT NULL,
  `puyuh` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `populasi_ternak`
--

INSERT INTO `populasi_ternak` (`id`, `kecamatan_id`, `tahun`, `kuda`, `sapi`, `kerbau`, `kambing`, `domba`, `ayam_petelur`, `ayam_pedaging`, `ayam_kampung`, `itik`, `puyuh`, `total`) VALUES
(1, 1, 2024, 0, 1875, 794, 7527, 8493, 12300, 120054, 91790, 12175, 0, 255008),
(2, 2, 2024, 2, 5239, 1433, 10181, 3702, 50000, 423462, 103934, 875, 0, 598828),
(3, 3, 2024, 9, 408, 71, 2571, 1817, 152000, 456637, 48285, 13364, 0, 675162),
(4, 4, 2024, 0, 625, 44, 10196, 19569, 887000, 428458, 22918, 8488, 67000, 1444298),
(5, 5, 2024, 1, 411, 111, 4352, 17460, 7500, 283463, 24551, 1822, 0, 339671),
(6, 6, 2024, 14, 690, 765, 5034, 5494, 200009, 415758, 30840, 0, 70, 658674),
(7, 7, 2024, 11, 71, 1, 676, 2919, 0, 809448, 13324, 1379, 0, 827829),
(8, 8, 2024, 11, 113, 5, 1680, 10203, 0, 188461, 45393, 2598, 0, 248464),
(9, 9, 2024, 2, 107, 42, 2770, 6627, 0, 121237, 41724, 84482, 0, 256991),
(10, 10, 2024, 12, 117, 157, 591, 2716, 900, 201760, 58869, 1358, 2625, 269105),
(11, 11, 2024, 12, 245, 49, 1892, 3065, 0, 119562, 14123, 1587, 0, 140535),
(12, 12, 2024, 14, 28, 0, 801, 8730, 0, 879131, 25316, 24630, 1761, 940411),
(13, 13, 2024, 0, 46, 0, 318, 13764, 0, 546990, 9967, 9441, 265, 580791),
(14, 14, 2024, 21, 97, 51, 957, 9913, 0, 253470, 9779, 10200, 4720, 289208),
(15, 15, 2024, 23, 4054, 1383, 4018, 4935, 0, 222776, 44312, 18706, 283, 300490),
(16, 16, 2024, 0, 1923, 7, 1192, 1815, 0, 233457, 11285, 90, 0, 249769),
(17, 17, 2024, 0, 2852, 141, 1846, 5305, 700, 164802, 24824, 0, 0, 200470),
(18, 1, 2025, 1, 1825, 779, 7576, 8753, 13200, 28970, 102570, 12222, 0, 175895),
(19, 2, 2025, 2, 5218, 1437, 10299, 3669, 62500, 270000, 103914, 575, 0, 457614),
(20, 3, 2025, 23, 728, 101, 3077, 3243, 130000, 420000, 101231, 19799, 0, 678202),
(21, 4, 2025, 0, 554, 26, 10071, 19899, 877200, 243500, 22139, 8331, 71000, 1252720),
(22, 5, 2025, 0, 197, 62, 3714, 16066, 7500, 280000, 23482, 1786, 0, 332807),
(23, 6, 2025, 8, 594, 721, 5082, 5567, 205009, 346876, 29840, 0, 70, 593767),
(24, 7, 2025, 11, 71, 1, 761, 3399, 0, 1502000, 13084, 1399, 0, 1520726),
(25, 8, 2025, 8, 91, 5, 1933, 10871, 0, 139000, 42208, 2456, 0, 196572),
(26, 9, 2025, 2, 124, 42, 2656, 6236, 0, 180000, 42585, 84261, 0, 315906),
(27, 10, 2025, 12, 112, 157, 674, 2650, 900, 105910, 56752, 1335, 2625, 171127),
(28, 11, 2025, 0, 52, 40, 2266, 3402, 0, 48888, 14146, 1613, 0, 70407),
(29, 12, 2025, 14, 70, 0, 1013, 9299, 0, 1040000, 24050, 10852, 1761, 1087059),
(30, 13, 2025, 0, 124, 0, 329, 13195, 0, 105244, 10721, 9441, 265, 139319),
(31, 14, 2025, 21, 99, 40, 985, 11226, 0, 850400, 10779, 10200, 4720, 888470),
(32, 15, 2025, 22, 4084, 1397, 4083, 4997, 0, 129808, 44403, 18744, 300, 207838),
(33, 16, 2025, 0, 2236, 7, 1397, 2101, 0, 140000, 11195, 88, 0, 157024),
(34, 17, 2025, 0, 3543, 126, 1966, 5367, 700, 20440, 24824, 0, 0, 56966);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'f865b53623b121fd34ee5426c792e5c33af8c227');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `populasi_ternak`
--
ALTER TABLE `populasi_ternak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kecamatan_id` (`kecamatan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `populasi_ternak`
--
ALTER TABLE `populasi_ternak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `populasi_ternak`
--
ALTER TABLE `populasi_ternak`
  ADD CONSTRAINT `populasi_ternak_ibfk_1` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
