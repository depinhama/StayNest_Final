-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 15, 2026 at 08:42 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `staynest`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking_survey`
--

CREATE TABLE `booking_survey` (
  `id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `owner_id` bigint UNSIGNED NOT NULL,
  `penyewa_id` bigint UNSIGNED NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `status` enum('diajukan','dikonfirmasi','ditolak','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_survey`
--

INSERT INTO `booking_survey` (`id`, `unit_id`, `owner_id`, `penyewa_id`, `scheduled_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 2, 6, '2026-08-19 03:41:18', 'diajukan', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(2, 8, 2, 5, '2026-08-17 03:41:18', 'dikonfirmasi', '2026-08-14 20:41:18', '2026-08-14 20:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `name`) VALUES
(2, 'AC'),
(14, 'Air Panas'),
(12, 'CCTV'),
(8, 'Dapur Bersama'),
(3, 'Kamar Mandi Dalam'),
(4, 'Kamar Mandi Luar'),
(5, 'Kasur'),
(13, 'Keamanan 24 Jam'),
(11, 'Laundry'),
(6, 'Lemari'),
(15, 'Listrik Token'),
(7, 'Meja Belajar'),
(10, 'Parkir Mobil'),
(9, 'Parkir Motor'),
(1, 'WiFi');

-- --------------------------------------------------------

--
-- Table structure for table `facility_unit`
--

CREATE TABLE `facility_unit` (
  `unit_id` bigint UNSIGNED NOT NULL,
  `facility_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facility_unit`
--

INSERT INTO `facility_unit` (`unit_id`, `facility_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(6, 1),
(7, 1),
(9, 1),
(10, 1),
(11, 1),
(2, 2),
(3, 2),
(6, 2),
(7, 2),
(10, 2),
(3, 3),
(6, 3),
(7, 3),
(1, 4),
(2, 4),
(9, 4),
(10, 4),
(11, 4),
(1, 5),
(2, 5),
(3, 5),
(6, 5),
(9, 5),
(10, 5),
(11, 5),
(1, 6),
(2, 6),
(3, 6),
(6, 6),
(9, 6),
(10, 6),
(11, 6),
(3, 7),
(4, 8),
(8, 8),
(11, 8),
(1, 9),
(4, 9),
(5, 9),
(8, 9),
(5, 10),
(7, 10),
(8, 10),
(7, 11),
(4, 12),
(5, 12),
(6, 13),
(7, 13),
(4, 14),
(5, 14),
(8, 14),
(4, 15),
(5, 15),
(8, 15);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_08_14_163653_create_properti_table', 1),
(5, '2026_08_14_163654_create_properti_photos_table', 1),
(6, '2026_08_14_163655_create_units_table', 1),
(7, '2026_08_14_163656_create_unit_photos_table', 1),
(8, '2026_08_14_163657_create_facilities_table', 1),
(9, '2026_08_14_163658_create_facility_unit_table', 1),
(10, '2026_08_14_163659_create_pengajuan_sewa_table', 1),
(11, '2026_08_14_163700_create_pengajuan_sewa_status_logs_table', 1),
(12, '2026_08_14_163701_create_booking_survey_table', 1),
(13, '2026_08_14_163702_create_reviews_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_sewa`
--

CREATE TABLE `pengajuan_sewa` (
  `id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `owner_id` bigint UNSIGNED NOT NULL,
  `penyewa_id` bigint UNSIGNED NOT NULL,
  `status` enum('diajukan','ditinjau','disetujui','ditolak','menunggu_pembayaran','aktif','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `message` text COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuan_sewa`
--

INSERT INTO `pengajuan_sewa` (`id`, `unit_id`, `owner_id`, `penyewa_id`, `status`, `message`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, 'selesai', 'Mau sewa untuk 1 tahun ke depan, sudah lihat langsung.', NULL, '2026-04-14 20:41:18', '2026-04-14 20:41:18'),
(2, 6, 2, 5, 'aktif', 'Butuh unit siap huni akhir bulan ini.', NULL, '2026-07-25 20:41:18', '2026-07-25 20:41:18'),
(3, 4, 1, 6, 'diajukan', 'Apakah bisa nego harga untuk kontrak 1 tahun?', NULL, '2026-08-12 20:41:18', '2026-08-12 20:41:18'),
(4, 9, 1, 4, 'ditolak', 'Ingin pindah dari kos sebelumnya.', 'Kamar sudah ada penyewa lain yang lebih dulu konfirmasi.', '2026-08-04 20:41:18', '2026-08-04 20:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_sewa_status_logs`
--

CREATE TABLE `pengajuan_sewa_status_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_sewa_id` bigint UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuan_sewa_status_logs`
--

INSERT INTO `pengajuan_sewa_status_logs` (`id`, `pengajuan_sewa_id`, `status`, `changed_by`, `created_at`) VALUES
(1, 1, 'diajukan', 4, '2026-04-14 20:41:18'),
(2, 1, 'selesai', 1, '2026-04-15 20:41:18'),
(3, 2, 'diajukan', 5, '2026-07-25 20:41:18'),
(4, 2, 'aktif', 2, '2026-07-26 20:41:18'),
(5, 3, 'diajukan', 6, '2026-08-12 20:41:18'),
(6, 4, 'diajukan', 4, '2026-08-04 20:41:18'),
(7, 4, 'ditolak', 1, '2026-08-05 20:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `properti`
--

CREATE TABLE `properti` (
  `id` bigint UNSIGNED NOT NULL,
  `owner_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properti`
--

INSERT INTO `properti` (`id`, `owner_id`, `name`, `description`, `address`, `city`, `lat`, `lng`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kos Melati Jl. Kaliurang', 'Kos putri 2 lantai, dekat kampus UGM dan UNY, lingkungan aman dengan penjaga 24 jam.', 'Jl. Kaliurang KM 5 No. 12', 'Yogyakarta', -7.7597000, 110.3733000, '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(2, 1, 'Kontrakan Griya Asri', 'Kontrakan keluarga 1 lantai, halaman luas, cocok untuk pekerja maupun keluarga kecil.', 'Jl. Dago Asri No. 45', 'Bandung', -6.8951000, 107.6134000, '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(3, 2, 'Apartemen Kenanga', 'Apartemen dekat perkantoran Sudirman, akses mudah ke MRT dan pusat perbelanjaan.', 'Jl. Jend. Sudirman Kav. 25', 'Jakarta Selatan', -6.2246000, 106.8006000, '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(4, 2, 'Rumah Kontrakan Mawar', 'Rumah kontrakan sejuk di kawasan Ijen, cocok untuk keluarga, dekat sekolah dan pasar.', 'Jl. Ijen No. 8', 'Malang', -7.9722000, 112.6178000, '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(5, 1, 'Kos Anggrek', 'Kos campur dekat kawasan kampus dan perkantoran, fasilitas lengkap, siap huni.', 'Jl. Diponegoro No. 67', 'Surabaya', -7.2839000, 112.7378000, '2026-08-14 20:41:17', '2026-08-14 20:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `properti_photos`
--

CREATE TABLE `properti_photos` (
  `id` bigint UNSIGNED NOT NULL,
  `properti_id` bigint UNSIGNED NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properti_photos`
--

INSERT INTO `properti_photos` (`id`, `properti_id`, `photo_url`, `created_at`, `updated_at`) VALUES
(1, 1, 'demo/properti/properti-1.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(2, 1, 'demo/properti/properti-2.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(3, 2, 'demo/properti/properti-3.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(4, 2, 'demo/properti/properti-4.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(5, 3, 'demo/properti/properti-5.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(6, 3, 'demo/properti/properti-6.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(7, 4, 'demo/properti/properti-7.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(8, 4, 'demo/properti/properti-8.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(9, 5, 'demo/properti/properti-9.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(10, 5, 'demo/properti/properti-10.jpg', '2026-08-14 20:41:17', '2026-08-14 20:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `penyewa_id` bigint UNSIGNED NOT NULL,
  `pengajuan_sewa_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('D18YmAGy6BT4neYNrmTB1k20V9Tw7jWQdJSJuNdw', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiI2R2R5QmFPMFgwWTFsT0ZkdHJSdzY4QllBdExjTkl5bFpVWE1VR05tIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3RcL3VuaXQiLCJyb3V0ZSI6InVuaXQuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1786765350),
('F31rTG2YmuqxjQLkZji20mFds2R2BELn7PzZr0iX', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiIyWkx5RTdydlhlU01QWWRkNmpQcmNWaVppTlZZMmxUZzdkTFVKR25QIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3RcL3VuaXRcLzEiLCJyb3V0ZSI6InVuaXQuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1786765351),
('Glz82gO2CN9pECKtz5K3svD72Gl5ITA9A3Ih6gGD', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJsd0JPbHk0M0Q5Q25JT0w2WDY0WTkwQngyc210aW1TUmk4TnBRYk92IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3RcL3VuaXQiLCJyb3V0ZSI6InVuaXQuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1786765464),
('shHQvXQebtNbQESRai8xVrgbzolupUKuqtNoYaXj', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJtd0xXeFJxek1odG9qcDVrbVRCNEkzSmhzMXBHaGZjSXpJM0VRQk9PIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3RcL3VuaXRcLzYiLCJyb3V0ZSI6InVuaXQuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1786765352),
('sray9RdpWnzLVxosNqQ4ZTOdPW24BJAlXiEvoHHF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:153.0) Gecko/20100101 Firefox/153.0', 'eyJfdG9rZW4iOiI3Mmx3OVRTaldGYlJ1M2dBWnlNSlBURDlXa2dBeWJ3WmJ3V0dCMk1xIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3RcL3VuaXRcLzEwIiwicm91dGUiOiJ1bml0LnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1786765797),
('UKRIeP7PBp0gXE7Nay7vjHEdJzzFBD964gDlW30f', NULL, '127.0.0.1', 'curl/8.19.0', 'eyJfdG9rZW4iOiJaZ1B3WDlGemZjbG5IbktROXZ2Z21oMFZxclZVUGtpcXE2d3lxYXpJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3N0YXluZXN0LnRlc3QiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1786765350);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint UNSIGNED NOT NULL,
  `properti_id` bigint UNSIGNED NOT NULL,
  `owner_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `price_unit` enum('bulan','tahun') COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('tersedia','tidak_tersedia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `properti_id`, `owner_id`, `name`, `description`, `price`, `price_unit`, `room_size`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Kamar 1', 'Kamar kos putri lantai 1, dekat dengan area parkir dan dapur bersama.', 800000.00, 'bulan', '3x3 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(2, 1, 1, 'Kamar 2', 'Kamar kos putri lantai 2, view ke arah taman kecil, sirkulasi udara baik.', 850000.00, 'bulan', '3x3 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(3, 1, 1, 'Kamar 3', 'Kamar kos putri paling luas, sudah termasuk meja belajar.', 900000.00, 'bulan', '3x4 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(4, 2, 1, 'Unit A', 'Kontrakan 1 kamar tidur, ruang tamu terpisah, dapur pribadi.', 1500000.00, 'bulan', '4x5 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(5, 2, 1, 'Unit B', 'Kontrakan 1 kamar tidur, kondisi baru direnovasi.', 1600000.00, 'bulan', '4x5 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(6, 3, 2, 'Unit Studio', 'Apartemen tipe studio, fully furnished, siap huni.', 3000000.00, 'bulan', '24 m²', 'tidak_tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(7, 3, 2, 'Unit 2BR', 'Apartemen 2 kamar tidur, cocok untuk keluarga kecil, akses lift langsung.', 5000000.00, 'bulan', '45 m²', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(8, 4, 2, 'Rumah Utama', '2 kamar tidur, 1 kamar mandi dalam, dapur luas, dan halaman depan.', 12000000.00, 'tahun', '6x10 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(9, 5, 1, 'Kamar A1', 'Kos campur lantai 1, dekat pintu masuk dan area parkir.', 700000.00, 'bulan', '3x3 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(10, 5, 1, 'Kamar A2', 'Kos campur lantai 2, tenang dan jauh dari jalan raya.', 750000.00, 'bulan', '3x3 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(11, 5, 1, 'Kamar A3', 'Kos campur lantai 2, dekat dengan dapur bersama.', 720000.00, 'bulan', '3x3 m', 'tersedia', '2026-08-14 20:41:18', '2026-08-14 20:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `unit_photos`
--

CREATE TABLE `unit_photos` (
  `id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unit_photos`
--

INSERT INTO `unit_photos` (`id`, `unit_id`, `photo_url`, `created_at`, `updated_at`) VALUES
(1, 1, 'demo/units/unit-1.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(2, 1, 'demo/units/unit-2.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(3, 2, 'demo/units/unit-3.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(4, 2, 'demo/units/unit-4.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(5, 3, 'demo/units/unit-5.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(6, 3, 'demo/units/unit-6.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(7, 4, 'demo/units/unit-7.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(8, 4, 'demo/units/unit-8.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(9, 5, 'demo/units/unit-9.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(10, 5, 'demo/units/unit-10.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(11, 6, 'demo/units/unit-11.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(12, 6, 'demo/units/unit-12.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(13, 7, 'demo/units/unit-13.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(14, 7, 'demo/units/unit-14.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(15, 8, 'demo/units/unit-15.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(16, 8, 'demo/units/unit-16.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(17, 9, 'demo/units/unit-1.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(18, 9, 'demo/units/unit-2.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(19, 10, 'demo/units/unit-3.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(20, 10, 'demo/units/unit-4.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(21, 11, 'demo/units/unit-5.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18'),
(22, 11, 'demo/units/unit-6.jpg', '2026-08-14 20:41:18', '2026-08-14 20:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('penyewa','pemilik') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penyewa',
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_status` enum('belum_verifikasi','menunggu_verifikasi','terverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_verifikasi',
  `verification_ktp_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_certificate_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `photo_url`, `verification_status`, `verification_ktp_url`, `verification_certificate_url`, `verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', 'budi@staynest.test', NULL, '$2y$12$1gT04/vm.ubrX2bzlSkrKORJxWJw4AdD2IiHoy1.nBq9Qs6SrIRWO', '6281234567891', 'pemilik', NULL, 'terverifikasi', NULL, NULL, '2026-05-14 20:41:14', NULL, '2026-08-14 20:41:14', '2026-08-14 20:41:14'),
(2, 'Siti Rahma', 'siti@staynest.test', NULL, '$2y$12$OO5NFDVZ945fGAW2aTuaguTo637rDU79cNF.n.ReHWSdNxfQJqXSW', '6281234567892', 'pemilik', NULL, 'terverifikasi', NULL, NULL, '2026-06-14 20:41:14', NULL, '2026-08-14 20:41:15', '2026-08-14 20:41:15'),
(3, 'Andi Wijaya', 'andi@staynest.test', NULL, '$2y$12$MnBc/WRecu.ERSOcI7/CiONhRh6XkgllOgS.hlNHWQjrF/6mDviZG', '6281234567893', 'pemilik', NULL, 'menunggu_verifikasi', 'demo/verifikasi/ktp-andi.jpg', NULL, NULL, NULL, '2026-08-14 20:41:16', '2026-08-14 20:41:16'),
(4, 'Dewi Lestari', 'dewi@staynest.test', NULL, '$2y$12$hGD27p/yliovLu7Ipo/XgOQJfALOjBl6H1/f0YFHH7mvPtEBduP.S', '6281234567894', 'penyewa', NULL, 'belum_verifikasi', NULL, NULL, NULL, NULL, '2026-08-14 20:41:16', '2026-08-14 20:41:16'),
(5, 'Rian Pratama', 'rian@staynest.test', NULL, '$2y$12$S6ozMGQ/POJ0NLAPnz8fuuJh6KMDDcfyZ/0F6AoIAhRgn4fZ4d9rC', '6281234567895', 'penyewa', NULL, 'belum_verifikasi', NULL, NULL, NULL, NULL, '2026-08-14 20:41:17', '2026-08-14 20:41:17'),
(6, 'Nadia Putri', 'nadia@staynest.test', NULL, '$2y$12$eOChlAsQqMjmr255f5x0geqEprv.RRAaC9KF9psnhwPScbyRQ3LgW', '6281234567896', 'penyewa', NULL, 'belum_verifikasi', NULL, NULL, NULL, NULL, '2026-08-14 20:41:17', '2026-08-14 20:41:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking_survey`
--
ALTER TABLE `booking_survey`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_survey_unit_id_foreign` (`unit_id`),
  ADD KEY `booking_survey_owner_id_status_index` (`owner_id`,`status`),
  ADD KEY `booking_survey_penyewa_id_index` (`penyewa_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `facilities_name_unique` (`name`);

--
-- Indexes for table `facility_unit`
--
ALTER TABLE `facility_unit`
  ADD PRIMARY KEY (`unit_id`,`facility_id`),
  ADD KEY `facility_unit_facility_id_foreign` (`facility_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_sewa_unit_id_foreign` (`unit_id`),
  ADD KEY `pengajuan_sewa_owner_id_status_index` (`owner_id`,`status`),
  ADD KEY `pengajuan_sewa_penyewa_id_index` (`penyewa_id`);

--
-- Indexes for table `pengajuan_sewa_status_logs`
--
ALTER TABLE `pengajuan_sewa_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_sewa_status_logs_pengajuan_sewa_id_foreign` (`pengajuan_sewa_id`),
  ADD KEY `pengajuan_sewa_status_logs_changed_by_foreign` (`changed_by`);

--
-- Indexes for table `properti`
--
ALTER TABLE `properti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `properti_owner_id_foreign` (`owner_id`),
  ADD KEY `properti_city_index` (`city`);

--
-- Indexes for table `properti_photos`
--
ALTER TABLE `properti_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `properti_photos_properti_id_foreign` (`properti_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_unit_id_foreign` (`unit_id`),
  ADD KEY `reviews_penyewa_id_foreign` (`penyewa_id`),
  ADD KEY `reviews_pengajuan_sewa_id_foreign` (`pengajuan_sewa_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `units_properti_id_foreign` (`properti_id`),
  ADD KEY `units_owner_id_foreign` (`owner_id`),
  ADD KEY `units_status_index` (`status`),
  ADD KEY `units_price_index` (`price`);

--
-- Indexes for table `unit_photos`
--
ALTER TABLE `unit_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unit_photos_unit_id_foreign` (`unit_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking_survey`
--
ALTER TABLE `booking_survey`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengajuan_sewa_status_logs`
--
ALTER TABLE `pengajuan_sewa_status_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `properti`
--
ALTER TABLE `properti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `properti_photos`
--
ALTER TABLE `properti_photos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `unit_photos`
--
ALTER TABLE `unit_photos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_survey`
--
ALTER TABLE `booking_survey`
  ADD CONSTRAINT `booking_survey_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_survey_penyewa_id_foreign` FOREIGN KEY (`penyewa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_survey_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `facility_unit`
--
ALTER TABLE `facility_unit`
  ADD CONSTRAINT `facility_unit_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `facility_unit_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  ADD CONSTRAINT `pengajuan_sewa_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_sewa_penyewa_id_foreign` FOREIGN KEY (`penyewa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_sewa_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengajuan_sewa_status_logs`
--
ALTER TABLE `pengajuan_sewa_status_logs`
  ADD CONSTRAINT `pengajuan_sewa_status_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_sewa_status_logs_pengajuan_sewa_id_foreign` FOREIGN KEY (`pengajuan_sewa_id`) REFERENCES `pengajuan_sewa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `properti`
--
ALTER TABLE `properti`
  ADD CONSTRAINT `properti_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `properti_photos`
--
ALTER TABLE `properti_photos`
  ADD CONSTRAINT `properti_photos_properti_id_foreign` FOREIGN KEY (`properti_id`) REFERENCES `properti` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_pengajuan_sewa_id_foreign` FOREIGN KEY (`pengajuan_sewa_id`) REFERENCES `pengajuan_sewa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_penyewa_id_foreign` FOREIGN KEY (`penyewa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `units_properti_id_foreign` FOREIGN KEY (`properti_id`) REFERENCES `properti` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `unit_photos`
--
ALTER TABLE `unit_photos`
  ADD CONSTRAINT `unit_photos_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
