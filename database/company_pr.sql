-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2025 at 09:24 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_pr`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint UNSIGNED NOT NULL,
  `nameschool` varchar(250) NOT NULL,
  `logoschool` text NOT NULL,
  `bannerschool` varchar(250) NOT NULL,
  `taglineschool` varchar(250) NOT NULL,
  `descriptionschool` text NOT NULL,
  `since` date NOT NULL,
  `address` varchar(250) NOT NULL,
  `create_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `nameschool`, `logoschool`, `bannerschool`, `taglineschool`, `descriptionschool`, `since`, `address`, `create_at`, `update_at`) VALUES
(10, 'SMKN 3 BANJAR', '1756347248_logo.png', '1756347248_banner.png', 'Bersama Kita Bisa', 'SMKN 3 Banjar adalah salah satu Sekolah Menengah Kejuruan unggulan yang berlokasi di Jl. Julaeni, RT/RW 5/2, Dusun Langensari, Kelurahan Langensari, Kecamatan Langensari, Kota Banjar, Jawa Barat 46341.\r\nSejak berdiri pada tahun 2008, sekolah ini berkomitmen untuk mencetak lulusan yang kompeten, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.\r\n\r\nDengan slogan “SMK Bisa, SMK Bisa, SMKN 3 Banjar Bersama Kita Bisa”, sekolah ini menanamkan semangat kebersamaan, kemandirian, serta inovasi kepada seluruh siswa.\r\n\r\nSMKN 3 Banjar memiliki berbagai jurusan yang relevan dengan kebutuhan industri serta didukung fasilitas pembelajaran modern, tenaga pendidik yang profesional, dan lingkungan belajar yang kondusif. Melalui program pendidikan berbasis kejuruan, sekolah ini terus berupaya menjadi pusat pengembangan keahlian dan keterampilan bagi generasi muda di Kota Banjar dan sekitarnya.', '2008-06-01', 'Jl. Julaeni, RT/RW 5/2, Dsn. Langensari, Kel. Langensari, Kec. Langensari, Kota Banjar, Jawa Barat 46341', '2025-08-24 20:23:54', '2025-08-24 20:23:54'),
(12, '111123123wqdwqedqwdqw', '1756103262.png', '1756103262.png', '1112313', '11qweqwe', '1999-11-11', '1qweqwe', '2025-08-24 23:27:42', '2025-08-24 23:27:42'),
(13, 'SMKN 3 BANJAR', '1756347331_logo.png', '1756347331_banner.png', 'Bersama kita bisa', 'SMKN 3 Banjar adalah salah satu Sekolah Menengah Kejuruan Negeri yang berlokasi di Kota Banjar, Jawa Barat. Sekolah ini berkomitmen untuk mencetak lulusan yang kompeten, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi. Dengan tenaga pendidik yang berpengalaman, SMKN 3 Banjar menjadi pilihan tepat bagi siswa yang ingin mengembangkan potensi akademik maupun keterampilan praktis.', '2008-06-01', 'Jl. Julaeni, RT/RW 5/2, Dsn. Langensari, Kel. Langensari, Kec. Langensari, Kota Banjar, Jawa Barat 46341', '2025-08-25 01:17:24', '2025-08-25 01:17:24'),
(16, 'SMKN 3 BANJAR', '1756121920_logo.png', '1756121920_banner.png', 'Bersama kita bisa', 'SMKN 3 Banjar memiliki berbagai program keahlian yang dirancang untuk memenuhi kebutuhan dunia usaha dan dunia industri (DUDI). Beberapa program keahlian unggulan yang tersedia antara lain:\r\n(TKR)\r\n(RPL)\r\n(TSM)\r\n(AKL)\r\n(APHP)\r\n(APAT)', '2008-06-01', 'Jl. Julaeni, RT/RW 5/2, Dsn. Langensari, Kel. Langensari, Kec. Langensari, Kota Banjar, Jawa Barat 46341', '2025-08-25 04:26:28', '2025-08-25 04:26:28'),
(18, 'w2225qwdqwd', '1756175755.png', '1757161300_banner.png', 'ewc2222222', '231dqceqwddw\r\n', '2008-03-22', 'sdc981212222\r\nqwdqwdqd12e21\r\n', '2025-08-25 19:35:55', '2025-08-25 19:35:55');

-- --------------------------------------------------------

--
-- Table structure for table `achivmens`
--

CREATE TABLE `achivmens` (
  `id` int NOT NULL,
  `image` varchar(250) NOT NULL,
  `tittle` varchar(250) NOT NULL,
  `winner` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `achivmens`
--

INSERT INTO `achivmens` (`id`, `image`, `tittle`, `winner`, `description`, `created_at`, `updated_at`) VALUES
(5, '1756261880_image.png', 'Puma Futsal', '1', 'Selamat atas prestasi yang diraih oleh TIM FUTSAL SMKN 3 Banjar sebagai JUARA 1 Puma Futsal', '2025-08-25 00:33:59', '2025-08-25 00:33:59'),
(6, '1756261981_image.png', 'Kapolres Cup X STISIP BP Banjar 2025', '2', 'Selamat atas prestasi yang diraih Tim Bola Voli Putra menjadi Juara 2 Kapolres Cup X STISIP BP Banjar 2025', '2025-08-25 20:12:17', '2025-08-25 20:12:17'),
(7, '1756262377_image.png', 'Juara 1 Lomba Monolog', '1', 'Selamat atas prestasi yang diraih oleh ananda Rifa Nur Rahma - Juara 1 Lomba Monolog Pada Lomba FL3SN Tingkat Kota Banjar Tahun 2025\r\n', '2025-08-25 20:16:34', '2025-08-25 20:16:34'),
(8, '1756262345_image.png', 'Juara 1 Lomba Seni Tari', '1', 'Selamat atas prestasi yang diraih oleh ananda Nur\'aeni Jagadhita & Karina Eka Nasifa - Juara 1 Lomba Seni Tari Pada Lomba FL3SN Tingkat Kota Banjar Tahun 2025\r\n', '2025-08-25 20:16:40', '2025-08-25 20:16:40'),
(9, '1756262437_image.png', 'Juara 1 Lomba Kriya', '1', 'Selamat atas prestasi yang diraih oleh ananda Azril Maulana - Juara 1 Lomba Kriya Pada Lomba FL3SN Tingkat Kota Banjar Tahun 2025', '2025-08-25 20:16:49', '2025-08-25 20:16:49'),
(10, '1756262500.png', 'Juara 3 Lomba Membaca Puisi', '3', 'Selamat atas prestasi yang diraih oleh ananda Neng Tika Andiyanti - Juara 3 Lomba Membaca Puisi Pada Lomba FL3SN Tingkat Kota Banjar Tahun 2025\r\n\r\n  ', '2025-08-26 19:41:40', '2025-08-26 19:41:40'),
(11, '1756262529.png', 'Juara 3 Lomba Menulis Cerpen', '3', 'Selamat atas prestasi yang diraih oleh ananda Septi Anggun Oktavia - Juara 3 Lomba Menulis Cerpen Pada Lomba FL3SN Tingkat Kota Banjar Tahun 2025\r\n', '2025-08-26 19:42:09', '2025-08-26 19:42:09'),
(12, '1756262695_image.png', 'Juara 1 Olahraga beladiri', '1', 'Selamat atas prestasi yang diraih oleh ananda Aldi Ardiansyah - Juara 1 Pada Lomba 02SN Tingkat Kota Banjar Cabang Olahraga Silat\r\n\r\n ', '2025-08-26 19:43:59', '2025-08-26 19:43:59'),
(13, '1756262683.png', 'Juara 2 Olahraga beladiri', '2', 'Selamat atas prestasi yang diraih oleh ananda Jesika Oktaviani - Juara 2\r\n Pada Lomba 02SN Tingkat Kota Banjar Cabang Olahraga Silat\r\n\r\n', '2025-08-26 19:44:43', '2025-08-26 19:44:43'),
(15, '1756262985.png', 'Lomba Online Tingkat Nasional', '3', 'Selamat atas prestasi yang diraih oleh Sinta Dewi Anggraeni (X APAT 3) pada ajang Lomba Online Tingkat Nasional\r\n\r\n\r\n', '2025-08-26 19:49:45', '2025-08-26 19:49:45');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED NOT NULL,
  `action` varchar(50) NOT NULL,
  `description` text,
  `section` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ancements`
--

CREATE TABLE `ancements` (
  `id` bigint UNSIGNED NOT NULL,
  `ac_img` text NOT NULL,
  `ac_tittle` varchar(250) NOT NULL,
  `link` varchar(250) NOT NULL,
  `ac_description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ancements`
--

INSERT INTO `ancements` (`id`, `ac_img`, `ac_tittle`, `link`, `ac_description`, `created_at`, `updated_at`) VALUES
(4, '1756439929_ac_img.png', 'JOB FAIR', 'https://www.instagram.com/p/DNb7MOSyT2J/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==', 'Dalam rangka Hari Kemerdekaan Indonesia ke - 80 Untuk para Alumni segera merapat ke Polres Kota Banjar dan siapkan berkas lamaran kerja kalian ', '2025-08-25 00:34:08', '2025-08-25 00:34:08'),
(5, '1756440218_ac_img.png', 'ANBK', 'https://www.instagram.com/p/DM_prnpBbWP/?utm_source=ig_web_copy_link', 'Pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK)\r\nHari ke-1', '2025-08-25 21:05:48', '2025-08-25 21:05:48'),
(6, '1756440196_ac_img.png', 'ANBK', 'https://www.instagram.com/p/DNCNCHWB64N/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==', 'Pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK)\r\nHari ke-2', '2025-08-25 21:05:55', '2025-08-25 21:05:55'),
(7, '1756440243_ac_img.png', 'MOPK', 'https://www.instagram.com/p/DMnBYiUBrjR/?utm_source=ig_web_copy_link', 'Masa Orientasi Pendidikan Kepramukaan (MOPK)\r\nSMKN 3 Banjar\r\n2025/2026', '2025-08-25 21:06:02', '2025-08-25 21:06:02'),
(8, '1756440280_ac_img.png', 'PENGAMBILAN IJAZAH', 'https://www.instagram.com/p/DMEeK0TB3Vy/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==', 'pengambilan ijazah kepada seluruh alumni smkn 3 banjar untuk mengambil ijazah pada jadwalnya', '2025-08-25 21:06:21', '2025-08-25 21:06:21');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int NOT NULL,
  `img` varchar(250) NOT NULL,
  `tittle` varchar(250) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `img`, `tittle`, `content`, `created_at`, `updated_at`) VALUES
(11, '1757163910_img.png', 'Dirgahayu Republik Indonesia', 'Dirgahayu Republik Indonesia', '2025-08-31 05:53:30', '2025-08-31 05:53:30');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `phone` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
(2, '(0265)2734141', 'smkn3banjar@ymail.com', 'Jl. Julaeni, RT/RW 5/2, Dsn. Langensari, Kel. Langensari, Kec. Langensari, Kota Banjar, Jawa Barat 46341', '2025-08-30 07:21:03', '2025-08-30 07:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `galeris`
--

CREATE TABLE `galeris` (
  `id` int NOT NULL,
  `image` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galeris`
--

INSERT INTO `galeris` (`id`, `image`, `description`, `created_at`, `update_at`) VALUES
(10, '1756863064_image.png', 'Kunjungan Industri Jurusan TKRO ke Balai Yasa PT. KAI dan PT. FUTAKE INDONESIA 2023', '2025-08-31 05:56:38', '2025-08-31 05:56:38'),
(11, '1756863077.png', 'Kunjungan Industri Jurusan TBSM ke BLPT Jogjakarta 2023', '2025-09-02 18:31:17', '2025-09-02 18:31:17'),
(12, '1756863089.png', 'Kunjungan Industri Jurusan APAT ke BPTPB Jogjakarta', '2025-09-02 18:31:29', '2025-09-02 18:31:29'),
(13, '1756863101.png', 'Workshop Implementasi Kurikulum dan Kunjungan Industri 2023', '2025-09-02 18:31:41', '2025-09-02 18:31:41'),
(14, '1756863117.png', 'Foto Bersama Visitasi Akreditasi SMK Negeri 3 Banjar', '2025-09-02 18:31:57', '2025-09-02 18:31:57'),
(15, '1756863132.png', 'Akreditasi SMK Negeri 3 Banjar', '2025-09-02 18:32:12', '2025-09-02 18:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

CREATE TABLE `headmasters` (
  `id` bigint UNSIGNED NOT NULL,
  `hm_name` varchar(250) NOT NULL,
  `hm_photo` text NOT NULL,
  `hm_description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `hm_name`, `hm_photo`, `hm_description`, `created_at`, `updated_at`) VALUES
(5, 'Rusdiharto, S.Pd.', '1756278545_hm_photo.png', 'Alhamdulillahi robbil alamin kami panjatkan kehadlirat Allah SWT, bahwasannya dengan rahmat dan karunia-Nya lah akhirnya Website sekolah ini dengan alamat www.smkn3banjar.sch.id ini dapat kami perbaharui. Kami mengucapkan selamat datang di Website kami Sekolah Menengah Kejuruan Negeri 3 banjar yang saya tujukan untuk seluruh unsur pimpinan, guru, karyawan dan siswa serta khalayak umum guna dapat mengakses seluruh informasi tentang segala profil, aktifitas/kegiatan serta fasilitas sekolah kami. Kami selaku pimpinan sekolah mengucapkan terima kasih kepada tim pembuat Website ini yang telah berusaha untuk dapat lebih memperkenalkan segala perihal yang dimiliki oleh sekolah. \r\n\r\nDan tentunya Website sekolah kami masih terdapat banyak kekurangan, oleh karena itu kepada seluruh civitas akademika dan masyarakat umum dapat memberikan saran dan kritik yang membangun demi kemajuan Website ini lebih lanjut. Saya berharap Website ini dapat dijadikan wahana interaksi yang positif baik antar civitas akademika maupun masyarakat pada umumnya sehingga dapat menjalin silaturahmi yang erat disegala unsur. Mari kita bekerja dan berkarya dengan mengharap ridho sang Kuasa dan keikhlasan yang tulus dijiwa demi anak bangsa. Terima kasih semoga Allah ‘Azza Wa Jalla menyertai doa kita semua……amin.', '2025-08-25 00:34:24', '2025-08-25 00:34:24');

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint UNSIGNED NOT NULL,
  `m_name` varchar(250) NOT NULL,
  `m_image` text NOT NULL,
  `m_description` text NOT NULL,
  `head` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `m_name`, `m_image`, `m_description`, `head`, `created_at`, `update_at`) VALUES
(4, 'RPL (Rekayasa Perangkat Lunak)', '1756260481_m_image.png', 'RPL adalah singkatan dari Rekayasa Perangkat Lunak dan merupakan sebuah jurusan yang ada di Sekolah Menengah Kejuruan (SMK)', 'Yasrifan Mahzar Nurisa, S.Kom.', '2025-08-25 00:34:34', '2025-08-25 00:34:34'),
(5, 'APHP (Agribisnis Pengolahan Hasil Pertanian)', '1756260550_m_image.png', 'Agribisnis Pengolahan Hasil Pertanian atau biasa disingkat dengan APHP merupakan kompetensi keahlian yang mempelajari bagaimana pengolahan hasil tani hingga menjadi suatu produk yang memiliki nilai jual tinggi', 'Dwi Astuti, ST', '2025-08-25 05:14:18', '2025-08-25 05:14:18'),
(6, 'TSM (Teknis Sepeda Motor)', '1756260606_m_image.png', 'Teknik dan Bisnis Sepeda Motor adalah kompetensi keahlian pada Bidang Studi Keahlian Teknologi dan Rekayasa Program Studi Keahlian Teknik Otomotif yang menekankan pada keterampilan pelayanan jasa mekanik kendaraan sepeda motor roda dua', 'Wagino, S.Pd', '2025-08-25 05:18:12', '2025-08-25 05:18:12'),
(7, 'TKR (Teknik Kendaraan Ringan)', '1756260657_m_image.png', 'Teknik Kendaraan Ringan Otomotif (TKRO) merupakan kompetensi keahlian pada rumpun program keahlian teknik otomotif', 'Danu Sujiwa, ST', '2025-08-25 05:18:22', '2025-08-25 05:18:22'),
(8, 'AKL (Akuntansi)', '1756790746_m_image.png', 'Program Keahlian Akuntansi dan Keuangan Lembaga secara umum memberikan keterampilan kepada peserta didik untuk mengelola dan melakukan pencatatan keuangan secara manual maupun komputerisasi', 'Diki Zaitun, M.Pd.', '2025-08-26 19:11:42', '2025-08-26 19:11:42'),
(9, 'APAT (Agribisnis Perikanan Air Tawar)', '1756260752.png', 'Agribisnis Perikanan Air Tawar atau sering juga disebut dengan APAT adalah jurusan yang mempelajari proses pemeliharaan dan pengelolaan ikan air tawar untuk kepentingan usaha', 'Wahyudin Abdul Hadi, STP', '2025-08-26 19:12:32', '2025-08-26 19:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `phone` varchar(250) NOT NULL,
  `subject` varchar(250) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`, `update_at`) VALUES
(23, 'rifki', '11@gmail.com', '34567654', '4rffff', '13132', 1, '2025-09-05 09:31:09', '2025-09-05 09:31:09'),
(24, 'iubevrj', '1@gmail.com', '34567654', 'fef', 'ewef', 1, '2025-09-05 09:31:21', '2025-09-05 09:31:21'),
(25, 'sudah jadi(total projecttidak terlihat di detail)', '1@gmail.com', '11', '9999999', 'e2w', 1, '2025-09-05 09:31:33', '2025-09-05 09:31:33'),
(26, 'iubevrj', 'qwd@gmail.com', '34567654', 'fef', 'wqd', 1, '2025-09-10 06:51:19', '2025-09-10 06:51:19'),
(27, 'ed', 'eovinekv@gmail.com', '34567654', '9999999', 'qweqw', 1, '2025-09-10 06:51:34', '2025-09-10 06:51:34'),
(28, 'guzhao', 'aas@gmail.com', '085225934243', '9999999', 'qwq', 1, '2025-09-10 06:51:56', '2025-09-10 06:51:56'),
(29, 'sudah jadi ', '11@gmail.com', '085225934243', 'wed', 'wed', 1, '2025-09-10 07:10:15', '2025-09-10 07:10:15'),
(30, 'guzhao', '1@gmail.com', '1323', '123', '123', 1, '2025-09-10 07:13:45', '2025-09-10 07:13:45'),
(31, 'qwd', 'eovinekv@gmail.com', '34567654', 'qwd', 'qwd', 1, '2025-09-10 07:17:52', '2025-09-10 07:17:52'),
(32, 'qwd', 'qw@gmail.com', '34567654', 'qwd', 'qwd', 1, '2025-09-10 07:18:02', '2025-09-10 07:18:02'),
(33, 'ed', '1@gmail.com', '34567654', '9999999', 'qws', 1, '2025-09-10 07:18:33', '2025-09-10 07:18:33'),
(34, 'rifki maolana malik', 'rifkimaolana68@gmail.com', '085225934243', '9999999qw', 'qwsqwsws', 1, '2025-09-10 07:18:44', '2025-09-10 07:18:44'),
(35, 'wedwed', 'wed@gmail.com', '34567654', 'wed', 'wqedw', 1, '2025-09-10 07:20:40', '2025-09-10 07:20:40'),
(36, 'guzhao', '1@gmail.com', '085225934243', 'mjihjvbn bjhb', 'wed\r\n\r\n', 1, '2025-09-10 07:20:51', '2025-09-10 07:20:51'),
(37, 'ed', 'eovinekv@gmail.com', '34567654', 'rrttttttttterrte', 'asd', 1, '2025-09-10 07:22:57', '2025-09-10 07:22:57'),
(38, 'iubevrj', 'eovinekv@gmail.com', '34567654', '9999999', 'aedeaaed', 1, '2025-09-10 07:25:51', '2025-09-10 07:25:51'),
(39, 'wedwedwedwe', '11@gmail.com', '34567654', 'wedwd', 'wedwe', 1, '2025-09-10 07:30:02', '2025-09-10 07:30:02'),
(40, 'iubevrj', 'eovinekv@gmail.com', '34567654', 'fef', 'wed', 1, '2025-09-10 07:30:24', '2025-09-10 07:30:24'),
(41, 'iubevrj', 'eovinekv@gmail.com', '34567654', 'mjihjvbn bjhb', 'asdasd', 1, '2025-09-10 07:33:34', '2025-09-10 07:33:34'),
(42, 'guzhao', 'aas@gmail.com', '34567654', 'fef', 'wedwed', 1, '2025-09-10 07:33:45', '2025-09-10 07:33:45'),
(43, 'rifki maolana malik', 'wf@gmail.com', '34567654', 'fef', 'ewd', 1, '2025-09-10 07:35:08', '2025-09-10 07:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `organisasis`
--

CREATE TABLE `organisasis` (
  `id` bigint NOT NULL,
  `name` varchar(250) NOT NULL,
  `advisor` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `organisasis`
--

INSERT INTO `organisasis` (`id`, `name`, `advisor`, `description`, `image`, `created_at`, `updated_at`) VALUES
(5, 'OSIS', 'Apri Nurardiansyah, S.Pd', 'OSIS merupakan kependekan dari Organisasi Siswa Intra Sekolah. Organisasi ini berada di tingkat sekolah dan dibentuk di sekolah menengah yaitu SMP dan SMA. Organisasi ini menjadi wadah berkumpulnya para siswa untuk mencapai tujuan tertentu', '1756261585_img.png', '2025-08-25 07:21:21', '2025-08-25 07:21:21'),
(6, 'PRAMUKA', 'Cipto Rahayu, S.Pd', 'Kegiatan ekstrakurikuler merupakan kegiatan tambahan di luar kegiatan belajar mengajar yang biasanya dilakukan di luar sekolah atau di sekolah yang tentu saja memiliki banyak manfaat', '1756261602_img.png', '2025-08-25 07:32:44', '2025-08-25 07:32:44'),
(7, 'PASKIBRA', 'Andi Kuswandi, S.Pd.', 'Paskibraka adalah singkatan dari Pasukan Pengibar Bendera dengan tugas utamanya untuk mengibarkan dan menurunkan Bendera Merah Putih dalam upacara peringatan Hari Kemerdekaan Republik Indonesia', '1756261614_img.png', '2025-08-25 07:32:51', '2025-08-25 07:32:51'),
(8, 'IRMA', 'Jamaludin, S.Pd.I', 'Irma adalah ikatan remaja masjid, yang mana didalamnya terdapat beberapa program keagamaan yang dirancang oleh pembina Irma untuk memberikan bimbingan khusus kepada seluruh anggota Irma agar dapat memahami dan mengamalkan ajaran islam', '1756261626_img.png', '2025-08-25 07:33:01', '2025-08-25 07:33:01'),
(9, 'PMR', 'Gema Patimah, S.Pd', 'PMR yakni singkatan Palang Merah Remaja adalah wadah pembinaan dan pengembangan anggota remaja PMI, Ekstrakurikuler Palang Merah Remaja (PMR) merupakan salah satu ekstrakurikuler yang bergerak dibidang kesehatan', '1756261170.png', '2025-08-26 19:19:30', '2025-08-26 19:19:30'),
(10, 'MULTIMEDIA', 'Maman Suparman, ST', 'Multiedia adalah ekstrakulikuler untuk mendokumentasikan kegiatan atau acara yang ada di dalam sekolah dan di luar sekolah dan untuk membentuk mental siswa untuk percaya diri di banyak orang orang', '1756261339.png', '2025-08-26 19:22:19', '2025-08-26 19:22:19');

-- --------------------------------------------------------

--
-- Table structure for table `sosmeds`
--

CREATE TABLE `sosmeds` (
  `id` int NOT NULL,
  `icon` varchar(250) NOT NULL,
  `tittle` varchar(250) NOT NULL,
  `link_url` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sosmeds`
--

INSERT INTO `sosmeds` (`id`, `icon`, `tittle`, `link_url`, `created_at`, `updated_at`) VALUES
(2, 'fab fa-youtube', 'YouTube', 'https://www.youtube.com/@smkn3banjar795', '2025-08-25 00:34:41', '2025-08-25 00:34:41'),
(3, 'fab fa-instagram', 'Instagram', 'https://www.instagram.com/smkn3banjar/', '2025-08-25 21:14:54', '2025-08-25 21:14:54'),
(5, 'fab fa-twitter', 'Untuk heroo', 'https://youtu.be/FW1Ywl82DyM', '2025-08-26 04:39:11', '2025-08-26 04:39:11');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint UNSIGNED NOT NULL,
  `tc_name` varchar(250) NOT NULL,
  `tc_photo` text NOT NULL,
  `tc_major` varchar(250) NOT NULL,
  `category` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `tc_name`, `tc_photo`, `tc_major`, `category`, `created_at`, `updated_at`) VALUES
(3, 'Agus Gandi, M.Pd', '1756259357_tc_photo.png', 'TSM', 'L', '2025-08-25 00:34:49', '2025-08-25 00:34:49'),
(4, 'Apri Nurardiansyah, S.Pd', '1756259389_tc_photo.png', 'SEJARAH', 'L', '2025-08-25 06:03:40', '2025-08-25 06:03:40'),
(5, 'Azka Dalila Nurlimatin, S.Pd', '1756259413_tc_photo.png', 'BAHASA JEPANG', 'P', '2025-08-25 06:03:49', '2025-08-25 06:03:49'),
(6, 'Dewi Rahmat Agustini, S.Pd', '1756259452_tc_photo.png', 'PPKN', 'P', '2025-08-25 06:03:55', '2025-08-25 06:03:55'),
(7, 'Dian Dachniar, SH', '1756259478_tc_photo.png', 'PPKN', 'P', '2025-08-25 06:04:02', '2025-08-25 06:04:02'),
(8, 'Dian Nugraha, S.T', '1756259505_tc_photo.png', 'INFORMATIKA', 'L', '2025-08-25 06:04:11', '2025-08-25 06:04:11'),
(9, 'Enceng Asikin, S.Pd', '1756259529_tc_photo.png', 'PJOK', 'L', '2025-08-25 06:04:19', '2025-08-25 06:04:19'),
(10, 'Fitriana Laela, S.Pd', '1756259551.png', 'SEJARAH', 'P', '2025-08-26 18:52:31', '2025-08-26 18:52:31'),
(11, 'Kurnia Iwan Sutisna, S.Pd', '1756259719.png', 'PAI', 'L', '2025-08-26 18:55:19', '2025-08-26 18:55:19'),
(12, 'Maman Suparman, ST', '1756259740.png', 'WEBSITE', 'L', '2025-08-26 18:55:40', '2025-08-26 18:55:40'),
(13, 'Rian Neri, S.Si', '1756259773.png', 'IPAS', 'L', '2025-08-26 18:56:13', '2025-08-26 18:56:13'),
(14, 'Siti Maryam, S.Pd', '1756259816.png', 'BK\r\n', 'P', '2025-08-26 18:56:56', '2025-08-26 18:56:56'),
(15, 'Wahyu Suryaman, SE.,ST', '1756259838.png', 'PPL', 'L', '2025-08-26 18:57:18', '2025-08-26 18:57:18'),
(16, 'Wahidin, M.Pd.I', '1756259865.png', 'PAI', 'L', '2025-08-26 18:57:45', '2025-08-26 18:57:45'),
(17, 'Yusep Yanuar Sanjaya, S.Pd', '1756259889.png', 'BAHASA INGGRIS', 'L', '2025-08-26 18:58:09', '2025-08-26 18:58:09'),
(18, 'Rismayanti Adinda Wiguna, S.Pd', '1756259924.png', 'BAHASA SUNDA', 'P', '2025-08-26 18:58:44', '2025-08-26 18:58:44'),
(19, 'Nina Isnaeni, S.Pd.SI', '1756259953.png', 'IPAS', 'P', '2025-08-26 18:59:13', '2025-08-26 18:59:13'),
(20, 'Yasrifan Mahzar Nurisa, S.Kom', '1756260275.png', 'PBO', 'L', '2025-08-26 19:04:35', '2025-08-26 19:04:35'),
(23, 'Rifqi Junjunan, S.Pd.', '1756865681.png', 'BK', 'L', '2025-09-02 19:14:41', '2025-09-02 19:14:41'),
(24, 'Novita Putri Rusdanti', '1756865731.png', 'BK', 'P', '2025-09-02 19:15:31', '2025-09-02 19:15:31'),
(25, 'Jamaludin, S.Pd.I', '1756865776.png', 'PAI', 'L', '2025-09-02 19:16:16', '2025-09-02 19:16:16'),
(26, 'Indra Irawan, S.Kom', '1756865813.png', 'Informatika', 'L', '2025-09-02 19:16:53', '2025-09-02 19:16:53'),
(27, 'Mochamad Ali Husein, S.Pd.I', '1756865864.png', 'PAI', 'L', '2025-09-02 19:17:44', '2025-09-02 19:17:44'),
(28, 'Arif Rahman Hakim, S.Pd', '1756865996.png', 'BAHASA INGGRIS', 'L', '2025-09-02 19:19:56', '2025-09-02 19:19:56');

-- --------------------------------------------------------

--
-- Table structure for table `testimonis`
--

CREATE TABLE `testimonis` (
  `id` int NOT NULL,
  `name` varchar(250) NOT NULL,
  `img` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testimonis`
--

INSERT INTO `testimonis` (`id`, `name`, `img`, `status`, `rating`, `message`, `created_at`, `updated_at`) VALUES
(2, 'sutarso', '1756821179_img.png', 'alumni', 5, 'Sekolah ini memberikan fondasi yang kuat untuk perjalanan karier saya. Selama di sini, saya belajar banyak hal yang berguna, mulai dari disiplin, kerja keras, hingga cara berkomunikasi dengan baik. Lingkungan sekolah yang suportif dan teman-teman yang solid membuat masa-masa sekolah saya penuh kenangan indah. Terima kasih telah membantu saya tumbuh dan siap menghadapi tantangan dunia nyata.', '2025-08-25 19:19:01', '2025-08-25 19:19:01'),
(3, 'supriatna', '1756821226_img.png', 'alumni', 4, 'Setelah lulus dari sekolah ini, saya benar-benar merasakan manfaat dari ilmu dan pengalaman yang saya dapatkan di sini. Sekolah ini tidak hanya mengajarkan pelajaran akademik, tapi juga membentuk karakter dan kemampuan sosial saya. Guru-gurunya sangat berdedikasi dan selalu memberikan motivasi agar kami bisa meraih cita-cita. Saya bangga menjadi alumni sekolah ini dan selalu merekomendasikannya.', '2025-08-25 19:19:10', '2025-08-25 19:19:10'),
(4, 'supriadi', '1756821464_img.png', 'Pelajar', 5, 'Saya merasa sangat nyaman belajar di sekolah ini karena suasana kelas yang menyenangkan dan guru-guru yang selalu sabar menjelaskan materi. Selain pelajaran, saya juga suka kegiatan ekstrakurikuler yang ada, seperti klub olahraga dan seni. Di sini, saya merasa didukung untuk mengembangkan bakat dan minat saya secara maksimal.', '2025-08-25 19:19:19', '2025-08-25 19:19:19'),
(8, 'sutrisno', '1756821502_img.png', 'pelajar', 4, 'Sekolah ini membuat saya semakin semangat belajar setiap hari. Metode pengajaran yang interaktif dan penggunaan teknologi membantu saya memahami pelajaran dengan lebih mudah. Selain itu, saya juga belajar banyak nilai positif seperti disiplin dan kerja sama dari kegiatan sekolah. Saya senang bisa menjadi bagian dari komunitas yang peduli dan ramah seperti ini.', '2025-09-02 04:11:28', '2025-09-02 04:11:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(250) NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL,
  `role` enum('superadmin','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `update_at`, `role`) VALUES
(30, 'staff', 'staff@gmail.com', NULL, '$2y$10$xWKdwsDWCZucAmGgeYQSge3q7A5ZIV///G7c7bkRjUWUTTQYQiE.m', NULL, '2025-08-31 16:39:16', '2025-09-09 08:28:33', 'admin'),
(32, 'admin', 'admin@gmail.com', '2025-09-02 02:31:30', '$2y$10$C/XRlFuJghrAiTfrH.8V5eVy5sO8l2SaT.Kn9RiQFNQ.2om3YP48O', '', '2025-09-02 02:31:30', '2025-09-09 08:28:47', 'superadmin');

-- --------------------------------------------------------

--
-- Table structure for table `v_missions`
--

CREATE TABLE `v_missions` (
  `id` bigint UNSIGNED NOT NULL,
  `category` enum('visi','misi') NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `update_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `v_missions`
--

INSERT INTO `v_missions` (`id`, `category`, `text`, `created_at`, `update_at`) VALUES
(2, 'misi', 'MENINGKATKAN PROFESIONALITAS GURU DAN TENAGA KEPENDIDIKAN\r\nMENANAMKAN SOFT SKILLS DAN HARD SKILLS PADA PESERTA DIDIK\r\nMENYEDIAKAN FASILITAS PEMBELAJARAN YANG REPRESENTATIF MELALUI PROGRAM REVITALISASI SMK\r\nMENCIPTAKAN LINGKUNGAN YANG SEHAT, AMAN, RINDANG, DAN INDAH\r\nMENJALIN KERJASAMA YANG OPTIMAL DENGAN INDUSTRI DAN DUNIA KERJA\r\n ', '2025-08-25 23:23:11', '2025-08-25 23:23:11'),
(3, 'visi', 'MENGHASILKAN LULUSAN YANG KOMPETITIF DAN BERAKHLAK MULIA', '2025-08-25 23:24:34', '2025-08-25 23:24:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achivmens`
--
ALTER TABLE `achivmens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `ancements`
--
ALTER TABLE `ancements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeris`
--
ALTER TABLE `galeris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headmasters`
--
ALTER TABLE `headmasters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organisasis`
--
ALTER TABLE `organisasis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sosmeds`
--
ALTER TABLE `sosmeds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonis`
--
ALTER TABLE `testimonis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `v_missions`
--
ALTER TABLE `v_missions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `achivmens`
--
ALTER TABLE `achivmens`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ancements`
--
ALTER TABLE `ancements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galeris`
--
ALTER TABLE `galeris`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `headmasters`
--
ALTER TABLE `headmasters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `organisasis`
--
ALTER TABLE `organisasis`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sosmeds`
--
ALTER TABLE `sosmeds`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `testimonis`
--
ALTER TABLE `testimonis`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `v_missions`
--
ALTER TABLE `v_missions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
