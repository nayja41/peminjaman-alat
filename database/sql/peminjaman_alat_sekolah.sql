-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Mar 2026 pada 05.17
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
-- Database: `peminjaman_alat_sekolah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat`
--

CREATE TABLE `alat` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `kondisi` varchar(50) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat`
--

INSERT INTO `alat` (`id`, `kategori_id`, `nama_alat`, `stok`, `kondisi`, `gambar`) VALUES
(3, 3, 'Raket', 3, NULL, 'gambar_alat/owv67nvcyp5lCHtSEqbkEc3wPzrlQhmhOfFxCW8W.png'),
(4, 3, 'Bola futsal', 1, NULL, 'gambar_alat/EBYsWp7gNavXKBhEeGc4MwTMga3SqbRnY1CxsEPT.jpg'),
(5, 5, 'Tenda', 4, NULL, 'gambar_alat/MqTCi3x4jwbpbZjIWqKt6F5eCRDI2kEBVoUr6laI.png'),
(6, 4, 'Sapu', 3, NULL, 'gambar_alat/TnXOzvxJ6slWgn9igqOhoKfiNSjGQkLB6HwDLzww.jpg'),
(7, 1, 'laptop', 1, NULL, 'gambar_alat/PtTGpYbbg0U2UpddYjBgFvnqr4kAdSGIkNftDmmL.png'),
(8, 1, 'kamera', 5, NULL, 'gambar_alat/9bqAoOSJ82mncCO1YNpapEwuCzq7um2X7Wg2l6rD.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id`, `peminjaman_id`, `alat_id`, `jumlah`) VALUES
(37923, 3435, 5, 1),
(37925, 3437, 4, 1),
(37926, 3438, 3, 2),
(37928, 3440, 7, 1),
(37929, 3441, 5, 1),
(37930, 3442, 6, 2),
(37931, 3443, 4, 1),
(37932, 3444, 6, 2),
(37933, 3445, 3, 2),
(37934, 3446, 6, 2),
(37935, 3447, 8, 1),
(37936, 3448, 4, 1),
(37937, 3449, 7, 1),
(37938, 3450, 3, 4),
(37939, 3451, 3, 2),
(37940, 3452, 7, 4),
(37941, 3453, 8, 2),
(37942, 3454, 3, 10),
(37943, 3455, 6, 1),
(37944, 3456, 8, 1),
(37945, 3457, 4, 1),
(37946, 3458, 5, 1),
(37947, 3459, 3, 5),
(37948, 3460, 5, 2),
(37949, 3461, 3, 1),
(37950, 3462, 4, 2),
(37951, 3463, 6, 1),
(37952, 3464, 7, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Alat Elektronik'),
(3, 'Alat Olahraga'),
(4, 'Alat Kebersihan'),
(5, 'Alat Kegiatan / Event'),
(6, 'Alat Kesehatan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aktivitas`, `waktu`) VALUES
(6543, 5, 'bnbnbiij', '2026-02-12 01:41:07'),
(6544, 5, 'Mengajukan peminjaman alat', '2026-02-16 02:25:23'),
(6545, 3, 'Menyetujui peminjaman alat', '2026-02-16 02:32:24'),
(6546, 5, 'Mengajukan peminjaman alat', '2026-02-16 04:51:06'),
(6547, 3, 'Menyetujui peminjaman alat', '2026-02-16 04:57:23'),
(6548, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-15 23:46:58'),
(6549, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-16 00:24:09'),
(6550, 6, 'Mengajukan peminjaman alat', '2026-02-19 06:11:01'),
(6551, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-23 00:36:34'),
(6552, 5, 'Mengajukan peminjaman alat', '2026-02-24 01:18:57'),
(6553, 5, 'Mengajukan peminjaman alat', '2026-02-24 01:52:46'),
(6554, 5, 'Mengajukan peminjaman alat', '2026-02-24 02:01:07'),
(6555, 5, 'Mengajukan peminjaman alat', '2026-02-24 02:16:55'),
(6556, 3, 'Menyetujui peminjaman alat', '2026-02-24 06:47:18'),
(6557, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-23 23:47:50'),
(6558, 3, 'Memproses pengembalian alat', '2026-02-23 23:49:58'),
(6559, 5, 'Mengajukan peminjaman alat', '2026-02-24 06:51:43'),
(6560, 3, 'Menyetujui peminjaman alat', '2026-02-24 06:52:19'),
(6561, 5, 'Mengajukan peminjaman alat', '2026-02-24 06:59:30'),
(6562, 5, 'Mengajukan peminjaman alat', '2026-02-24 06:59:46'),
(6563, 3, 'Menyetujui peminjaman alat', '2026-02-24 07:00:17'),
(6564, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 00:00:36'),
(6565, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 00:00:45'),
(6566, 5, 'Mengajukan peminjaman alat', '2026-02-24 07:00:56'),
(6567, 3, 'Memproses pengembalian alat', '2026-02-24 00:01:25'),
(6568, 3, 'Memproses pengembalian alat', '2026-02-24 00:26:52'),
(6569, 3, 'Menyetujui peminjaman alat', '2026-02-24 08:20:18'),
(6570, 5, 'Mengajukan peminjaman alat', '2026-02-25 03:26:03'),
(6571, 5, 'Mengajukan peminjaman alat', '2026-02-25 03:26:27'),
(6572, 3, 'Menyetujui peminjaman alat', '2026-02-25 03:26:53'),
(6573, 3, 'Menyetujui peminjaman alat', '2026-02-25 03:26:58'),
(6574, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 20:35:16'),
(6575, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 20:35:22'),
(6576, 3, 'Memproses pengembalian alat', '2026-02-24 20:36:02'),
(6577, 5, 'Mengajukan peminjaman alat', '2026-02-25 04:13:55'),
(6578, 3, 'Menyetujui peminjaman alat', '2026-02-25 04:16:08'),
(6579, 3, 'Memproses pengembalian alat', '2026-02-24 21:17:01'),
(6580, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 21:25:04'),
(6581, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:20:16'),
(6582, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:20:26'),
(6583, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:20:36'),
(6584, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:20:47'),
(6585, 3, 'Menyetujui peminjaman alat', '2026-02-25 05:21:21'),
(6586, 3, 'Menyetujui peminjaman alat', '2026-02-25 05:21:27'),
(6587, 3, 'Menyetujui peminjaman alat', '2026-02-25 05:21:31'),
(6588, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 22:21:58'),
(6589, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 22:22:02'),
(6590, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 22:22:07'),
(6591, 3, 'Memproses pengembalian alat', '2026-02-24 22:22:36'),
(6592, 3, 'Memproses pengembalian alat', '2026-02-24 22:23:21'),
(6593, 3, 'Memproses pengembalian alat', '2026-02-24 22:23:56'),
(6594, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:25:46'),
(6595, 7, 'Mengajukan peminjaman alat', '2026-02-25 05:27:19'),
(6596, 3, 'Menyetujui peminjaman alat', '2026-02-25 05:27:41'),
(6597, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 22:32:35'),
(6598, 3, 'Memproses pengembalian alat', '2026-02-24 22:32:58'),
(6599, 8, 'Mengajukan peminjaman alat', '2026-02-25 06:19:38'),
(6600, 3, 'Menyetujui peminjaman alat', '2026-02-25 06:20:57'),
(6601, 8, 'Mengajukan peminjaman alat', '2026-02-25 06:21:35'),
(6602, 8, 'Mengajukan peminjaman alat', '2026-02-25 06:21:48'),
(6603, 8, 'Mengajukan peminjaman alat', '2026-02-25 06:22:01'),
(6604, 8, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 23:22:38'),
(6605, 3, 'Menyetujui peminjaman alat', '2026-02-25 06:23:14'),
(6606, 3, 'Menyetujui peminjaman alat', '2026-02-25 06:23:23'),
(6607, 3, 'Memproses pengembalian alat', '2026-02-24 23:23:44'),
(6608, 8, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 23:30:28'),
(6609, 8, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-24 23:30:32'),
(6610, 3, 'Memproses pengembalian alat', '2026-02-24 23:31:13'),
(6611, 3, 'Memproses pengembalian alat', '2026-02-24 23:31:28'),
(6612, 8, 'Mengajukan peminjaman alat', '2026-02-25 08:21:53'),
(6613, 3, 'Menyetujui peminjaman alat', '2026-02-25 08:22:59'),
(6614, 8, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-25 01:23:29'),
(6615, 3, 'Memproses pengembalian alat', '2026-02-25 01:24:08'),
(6616, 3, 'Memproses pengembalian alat', '2026-02-25 01:24:31'),
(6617, 8, 'Mengajukan peminjaman alat', '2026-02-25 09:04:31'),
(6618, 3, 'Menyetujui peminjaman alat', '2026-02-25 09:04:57'),
(6619, 8, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-25 02:05:26'),
(6620, 3, 'Memproses pengembalian alat', '2026-02-25 02:06:56'),
(6621, 7, 'Mengajukan peminjaman alat', '2026-02-26 04:38:17'),
(6622, 7, 'Mengajukan peminjaman alat', '2026-02-26 04:38:35'),
(6623, 3, 'Menyetujui peminjaman alat', '2026-02-26 04:39:39'),
(6624, 7, 'Mengajukan peminjaman alat', '2026-02-26 04:41:58'),
(6625, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-02-25 21:42:04'),
(6626, 3, 'Memproses pengembalian alat', '2026-02-25 21:42:37'),
(6627, 8, 'Mengajukan peminjaman alat', '2026-02-26 05:52:31'),
(6628, 10, 'Mengajukan peminjaman alat', '2026-03-01 13:59:52'),
(6629, 10, 'Mengajukan peminjaman alat', '2026-03-01 14:00:16'),
(6630, 3, 'Menyetujui peminjaman alat', '2026-03-01 14:00:50'),
(6631, 3, 'Menyetujui peminjaman alat', '2026-03-01 14:00:56'),
(6632, 10, 'Mengajukan pengembalian alat (lebih awal)', '2026-03-01 07:01:22'),
(6633, 7, 'Mengajukan pengembalian alat (lebih awal)', '2026-03-01 07:01:42'),
(6634, 5, 'Mengajukan pengembalian alat (lebih awal)', '2026-03-01 07:03:31'),
(6635, 10, 'Mengajukan peminjaman alat', '2026-03-01 15:15:59'),
(6636, 3, 'Menyetujui peminjaman alat', '2026-03-01 15:16:34'),
(6637, 10, 'Mengajukan pengembalian alat (lebih awal)', '2026-03-01 08:19:50'),
(6638, 3, 'Memproses pengembalian alat', '2026-03-01 08:20:35'),
(6639, 10, 'Mengajukan peminjaman alat', '2026-03-01 15:24:50'),
(6640, 3, 'Menyetujui peminjaman alat', '2026-03-01 15:25:22'),
(6641, 10, 'Mengajukan peminjaman alat', '2026-03-02 01:18:23'),
(6642, 11, 'Mengajukan peminjaman alat', '2026-03-02 02:03:49'),
(6643, 3, 'Menyetujui peminjaman alat', '2026-03-02 02:04:56'),
(6644, 11, 'Mengajukan pengembalian alat (lebih awal)', '2026-03-01 19:05:46'),
(6645, 3, 'Memproses pengembalian alat', '2026-03-01 19:06:25'),
(6646, 11, 'Mengajukan peminjaman alat', '2026-03-02 02:25:04'),
(6647, 11, 'Mengajukan peminjaman alat', '2026-03-02 02:25:18'),
(6648, 11, 'Mengajukan peminjaman alat', '2026-03-02 02:25:30'),
(6649, 11, 'Mengajukan peminjaman alat', '2026-03-02 02:25:42'),
(6650, 3, 'Menyetujui peminjaman alat', '2026-03-02 02:26:28'),
(6651, 3, 'Menyetujui peminjaman alat', '2026-03-02 02:26:39'),
(6652, 3, 'Menyetujui peminjaman alat', '2026-03-02 02:26:45'),
(6653, 3, 'Menyetujui peminjaman alat', '2026-03-02 02:26:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('menunggu','disetujui','dipinjam','minta_kembali','ditolak','selesai') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`) VALUES
(3435, 5, '2026-02-24', '2026-02-27', 'minta_kembali'),
(3437, 5, '2026-02-25', '2026-02-28', 'selesai'),
(3438, 5, '2026-02-25', '2026-02-28', 'menunggu'),
(3440, 7, '2026-02-25', '2026-02-28', 'selesai'),
(3441, 7, '2026-02-25', '2026-02-28', 'selesai'),
(3442, 7, '2026-02-25', '2026-02-28', 'ditolak'),
(3443, 7, '2026-03-04', '2026-03-07', 'menunggu'),
(3444, 7, '2026-02-25', '2026-02-28', 'selesai'),
(3445, 8, '2026-02-25', '2026-02-28', 'selesai'),
(3446, 8, '2026-02-25', '2026-02-28', 'selesai'),
(3447, 8, '2026-02-25', '2026-02-28', 'ditolak'),
(3448, 8, '2026-02-25', '2026-02-28', 'selesai'),
(3449, 8, '2026-02-25', '2026-02-28', 'selesai'),
(3450, 8, '2026-02-25', '2026-02-28', 'selesai'),
(3451, 7, '2026-02-26', '2026-03-01', 'selesai'),
(3452, 7, '2026-02-26', '2026-03-01', 'ditolak'),
(3453, 7, '2026-02-26', '2026-03-01', 'minta_kembali'),
(3454, 8, '2026-02-26', '2026-03-01', 'menunggu'),
(3455, 10, '2026-03-01', '2026-03-04', 'menunggu'),
(3456, 10, '2026-03-01', '2026-03-04', 'minta_kembali'),
(3457, 10, '2026-03-01', '2026-03-04', 'selesai'),
(3458, 10, '2026-03-01', '2026-03-04', 'disetujui'),
(3459, 10, '2026-03-02', '2026-03-05', 'menunggu'),
(3460, 11, '2026-03-02', '2026-03-05', 'selesai'),
(3461, 11, '2026-03-02', '2026-03-05', 'disetujui'),
(3462, 11, '2026-03-02', '2026-03-05', 'disetujui'),
(3463, 11, '2026-03-02', '2026-03-05', 'disetujui'),
(3464, 11, '2026-03-02', '2026-03-05', 'disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `kondisi` varchar(20) DEFAULT NULL,
  `denda` int(20) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `peminjaman_id`, `tanggal_kembali`, `kondisi`, `denda`) VALUES
(23317, 3441, '2026-02-25', 'baik', 2000),
(23318, 3440, '2026-02-25', 'rusak', 20000),
(23320, 3444, '2026-02-25', 'baik', 0),
(23321, 3445, '2026-02-25', 'baik', 2000),
(23322, 3448, '2026-02-25', 'rusak', 20000),
(23323, 3446, '2026-02-25', 'rusak', 22000),
(23324, 3449, '2026-02-25', 'rusak', 22000),
(23325, 3437, '2026-02-25', 'baik', 0),
(23326, 3450, '2026-02-25', 'rusak', 20000),
(23327, 3451, '2026-02-26', 'rusak', 44000),
(23328, 3457, '2026-03-01', 'rusak', 22000),
(23329, 3460, '2026-03-02', 'baik', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'user1', 'user', 'User123', 'peminjam', '2026-02-03 03:23:30', '2026-02-03 03:23:30'),
(2, 'Admin UKK', 'admin', '$2y$12$RGXGKsRYz03thgiIt72x/e8Z3x91JbLpZdAcsuQxyHVNRM99nf54e', 'admin', '2026-02-09 20:02:48', '2026-02-09 20:02:48'),
(3, 'Petugas UKK', 'petugas', '$2y$12$UBHnPXG5CCNebmHLhYeZaOOP519PROLRIDMi4FlvCU5c16WfV8uRu', 'petugas', '2026-02-09 20:04:02', '2026-02-09 20:04:02'),
(4, 'nayja raudhatur', 'nayja', '$2y$12$oFIjzs.P8D15Z0LT7E5I/OAHSAvWyI2.OoFFtlD45USQihYXXsUja', 'peminjam', '2026-02-09 21:16:54', '2026-02-09 21:16:54'),
(5, 'Utari amelia', 'utari', '$2y$12$qFN/5bSKv7rqrWmJs8RVy.hzuqG.EGYaFPqqPdgT9gp/rqsKCM7c.', 'peminjam', '2026-02-10 18:17:06', '2026-02-10 18:17:06'),
(6, 'zizi', 'zizi', '$2y$12$aW8az8mb7wQLv4Amq2KYl.Z1pEmfR0cYDw2cSrjUjo89RmzS.SRLO', 'peminjam', '2026-02-18 22:56:31', '2026-02-18 22:56:31'),
(7, 'nisa', 'nisa', '$2y$12$N7xHMKjqyoMBaWCwrf9KyetTVKuAwxjssmeAwcpPtseQlAUhyWknm', 'peminjam', '2026-02-24 22:19:35', '2026-02-24 22:19:35'),
(8, 'diana', 'diana', '$2y$12$4sqrIk3zgq8ZOJrUKk.vouaJ4rPW9gGH9gfVFoDoI.Njj3wezv/aG', 'peminjam', '2026-02-24 23:18:39', '2026-02-24 23:18:39'),
(9, 'jojo', 'jojo', '$2y$12$xgv9T0TM7lXjubZCHKe3aOKTMqwlL6pv.rZIcq41.U13Yiybbj0l2', 'peminjam', '2026-02-28 03:35:51', '2026-02-28 03:35:51'),
(10, 'Luna', 'Luna', '$2y$12$5IMaW3/YmjhRIq6XEFQuF.oseI/L2n1aK/NoVMvStAacu.C9UZLPO', 'peminjam', '2026-03-01 06:59:02', '2026-03-01 06:59:02'),
(11, 'rafi', 'rafi', '$2y$12$GeXGjR8ZS2.aLN05knvhE.GmCBqnhfDcMUQLvswZ2dYyJ2H9ZJKH.', 'peminjam', '2026-03-01 19:02:44', '2026-03-01 19:02:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_id` (`peminjaman_id`),
  ADD KEY `alat_id` (`alat_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_id` (`peminjaman_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alat`
--
ALTER TABLE `alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37953;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6654;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3465;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23330;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_ibfk_2` FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
