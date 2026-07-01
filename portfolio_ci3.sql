-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 03:09 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_ci3`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(150) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`, `foto`, `created_at`) VALUES
(3, 'azriladmin', '$2y$10$ZZCXqSisbkbQVIbvpswjoumUixUtBp0/vjk.NV9Yx/iu9l3E3cg/2', 'muhammad azril achdi', NULL, '2025-12-13 08:10:46'),
(6, 'ridwan', '$2y$10$Sxt/JOt2MsnuBsPi3MzST.mxm9LHjVSA5gQmWd22YRtpaBSe0jmqq', NULL, NULL, '2026-03-20 09:53:24');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `judul`, `deskripsi`, `gambar`, `tanggal`, `created_at`) VALUES
(1, 'TOEFL Certificate', 'Sertifikat ini diberikan sebagai bukti kemampuan dalam berbahasa Inggris, mencakup keterampilan membaca, mendengarkan, menulis, dan berbicara sesuai standar internasional TOEFL.', 'certificate_1765640079_693d878f0e1fb.pdf', '2025-11-04', '2025-10-30 02:00:22'),
(2, 'Sertifikat Praktek Kerja Industri (PRAKERIN) PT Adhi Persada Properti', 'Sertifikat ini diberikan sebagai bukti telah melaksanakan kegiatan Praktek Kerja Industri (PRAKERIN) di PT Adhi Persada Properti. Selama pelaksanaan prakerin, peserta terlibat dalam kegiatan di bidang Teknologi Informasi, meliputi pengembangan sistem manajemen aset dan ticketing, konfigurasi jaringan, serta troubleshooting perangkat, dengan disiplin, tanggung jawab, dan kinerja yang baik.', 'certificate_1762231221_690983b554f4d.jpg', '2024-12-30', '2025-11-04 04:40:21'),
(3, 'Data Analyst', 'Sertifikat ini diberikan kepada saya sebagai pengakuan atas keberhasilan dalam menyelesaikan program Data Analyst. Pemegang sertifikat ini telah menunjukkan pemahaman dan kemampuan dalam mengolah, menganalisis, dan menginterpretasikan data untuk mendukung pengambilan keputusan berbasis data', 'certificate_1765628237_693d594d1d74a.pdf', '2025-12-13', '2025-12-13 08:12:52'),
(4, 'Artificial Intelligence (AI)', 'Sertifikat ini diberikan sebagai bukti telah mengikuti dan menyelesaikan pelatihan Artificial Intelligence (AI) yang mencakup konsep dasar AI, Machine Learning, Deep Learning, pengolahan data, serta penerapannya dalam berbagai bidang.', 'certificate_1765767800_693f7a787184f.pdf', '2025-12-15', '2025-12-15 03:03:20');

-- --------------------------------------------------------

--
-- Table structure for table `dev_quotes`
--

CREATE TABLE `dev_quotes` (
  `id` int(11) NOT NULL,
  `team_member_id` int(11) NOT NULL,
  `quote` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `urutan` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dev_quotes`
--

INSERT INTO `dev_quotes` (`id`, `team_member_id`, `quote`, `is_active`, `urutan`, `created_at`) VALUES
(2, 1, 'Kami tidak hanya membangun website — kami membangun fondasi digital untuk bisnis Anda berkembang.', 1, 1, '2026-03-20 08:44:04');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subjek` varchar(200) DEFAULT NULL,
  `pesan` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('baru','dibaca') DEFAULT 'baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `nama`, `email`, `subjek`, `pesan`, `lampiran`, `tanggal`, `status`) VALUES
(21, 'Muhammad Azril Achdi', 'muhammad.azril.achdi@gmail.com', 'Sistem Web Custom', 'apage', NULL, '2026-03-20 08:50:12', 'dibaca');

-- --------------------------------------------------------

--
-- Table structure for table `pricing`
--

CREATE TABLE `pricing` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` varchar(50) DEFAULT NULL COMMENT 'e.g. Rp 500K',
  `harga_note` varchar(100) DEFAULT 'mulai dari',
  `fitur` text DEFAULT NULL COMMENT 'JSON array of {text, included} objects',
  `is_featured` tinyint(1) DEFAULT 0,
  `badge` varchar(100) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pricing`
--

INSERT INTO `pricing` (`id`, `nama_paket`, `deskripsi`, `harga`, `harga_note`, `fitur`, `is_featured`, `badge`, `urutan`, `is_active`, `created_at`) VALUES
(1, 'Landing Page', 'Cocok untuk promosi produk, event, atau personal branding.', 'Rp 500K', 'mulai dari', '[{\"text\":\"1 halaman single-page\",\"included\":true},{\"text\":\"Desain responsif mobile\",\"included\":true},{\"text\":\"Form kontak + WhatsApp\",\"included\":true},{\"text\":\"SEO basic\",\"included\":true},{\"text\":\"Gratis revisi 2x\",\"included\":true},{\"text\":\"Panel admin\",\"included\":true},{\"text\":\"Domain & hosting\",\"included\":true}]', 0, 'Starter', 1, 1, '2026-03-19 10:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `nama_bisnis` varchar(150) DEFAULT NULL,
  `tagline` varchar(200) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_inisial` varchar(5) DEFAULT 'W',
  `tahun_berdiri` year(4) DEFAULT NULL,
  `total_project` int(11) DEFAULT 0,
  `hero_badge` varchar(150) DEFAULT 'Terbuka untuk Project Baru',
  `hero_title_1` varchar(200) DEFAULT 'Kami Bangun Website yang',
  `hero_title_2` varchar(200) DEFAULT 'Menghasilkan',
  `hero_desc` text DEFAULT NULL,
  `hero_btn_primary` varchar(100) DEFAULT 'Mulai Project Sekarang',
  `hero_btn_secondary` varchar(100) DEFAULT 'Lihat Portfolio',
  `hero_trust_text` varchar(200) DEFAULT '50+ klien puas mempercayakan bisnis mereka kepada kami',
  `stat_project` varchar(20) DEFAULT '50+',
  `stat_klien` varchar(20) DEFAULT '98%',
  `stat_pengalaman` varchar(20) DEFAULT '3th',
  `stat_respon` varchar(20) DEFAULT '24h',
  `about_title_1` varchar(200) DEFAULT 'Tim Developer',
  `about_title_2` varchar(200) DEFAULT 'Berpengalaman & Terpercaya',
  `cta_title` varchar(200) DEFAULT 'Wujudkan Website Impian Bisnis Anda Hari Ini',
  `cta_desc` text DEFAULT NULL,
  `why_title` varchar(200) DEFAULT 'Kenapa Memilih Kami?',
  `why_1_icon` varchar(80) DEFAULT 'fas fa-medal',
  `why_1_judul` varchar(150) DEFAULT 'Kualitas Tanpa Kompromi',
  `why_1_desc` text DEFAULT NULL,
  `why_2_icon` varchar(80) DEFAULT 'fas fa-clock',
  `why_2_judul` varchar(150) DEFAULT 'Tepat Waktu, Selalu',
  `why_2_desc` text DEFAULT NULL,
  `why_3_icon` varchar(80) DEFAULT 'fas fa-headset',
  `why_3_judul` varchar(150) DEFAULT 'Support Responsif',
  `why_3_desc` text DEFAULT NULL,
  `why_4_icon` varchar(80) DEFAULT 'fas fa-shield-alt',
  `why_4_judul` varchar(150) DEFAULT 'Harga Transparan',
  `why_4_desc` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `cv_file` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nama_bisnis_1` varchar(100) DEFAULT NULL,
  `nama_bisnis_2` varchar(100) DEFAULT NULL,
  `stat_project_lbl` varchar(80) DEFAULT 'Project Selesai',
  `stat_klien_lbl` varchar(80) DEFAULT 'Klien Puas',
  `stat_pengalaman_lbl` varchar(80) DEFAULT 'Pengalaman',
  `stat_respon_lbl` varchar(80) DEFAULT 'Waktu Respon',
  `logo_lebar` int(11) DEFAULT 36,
  `logo_radius` int(11) DEFAULT 9,
  `logo_tampil_teks` tinyint(1) DEFAULT 1,
  `trust_avatar_count` int(11) DEFAULT 50,
  `trust_tampil` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `nama_lengkap`, `nama_bisnis`, `tagline`, `logo`, `logo_inisial`, `tahun_berdiri`, `total_project`, `hero_badge`, `hero_title_1`, `hero_title_2`, `hero_desc`, `hero_btn_primary`, `hero_btn_secondary`, `hero_trust_text`, `stat_project`, `stat_klien`, `stat_pengalaman`, `stat_respon`, `about_title_1`, `about_title_2`, `cta_title`, `cta_desc`, `why_title`, `why_1_icon`, `why_1_judul`, `why_1_desc`, `why_2_icon`, `why_2_judul`, `why_2_desc`, `why_3_icon`, `why_3_judul`, `why_3_desc`, `why_4_icon`, `why_4_judul`, `why_4_desc`, `deskripsi`, `email`, `telepon`, `alamat`, `website`, `cv_file`, `foto`, `updated_at`, `nama_bisnis_1`, `nama_bisnis_2`, `stat_project_lbl`, `stat_klien_lbl`, `stat_pengalaman_lbl`, `stat_respon_lbl`, `logo_lebar`, `logo_radius`, `logo_tampil_teks`, `trust_avatar_count`, `trust_tampil`) VALUES
(1, '2Arah Tech', 'Tech', 'Jasa Pembuatan Website ', 'logo_1773916669.png', 'w', 2025, NULL, 'Terbuka untuk Project Baru', 'Kami Bangun Website yang', 'Menghasilkan', 'Dari landing page hingga sistem web kompleks...', 'Mulai Project Sekarang', 'Lihat Portfolio', '10+ klien puas mempercayakan bisnis mereka kepada kami', '50+', '98%', '3th', '24h', 'Tim Developer', 'Berpengalaman & Terpercaya', 'Wujudkan Website Impian Bisnis Anda Hari Ini', 'Konsultasi pertama GRATIS. Ceritakan kebutuhan Anda dan kami akan siapkan solusi terbaik.', 'Kenapa Memilih Kami?', 'fas fa-medal', 'Kualitas Tanpa Kompromi', 'Setiap baris kode ditulis dengan standar tinggi untuk performa dan keamanan optimal. Tidak ada jalan pintas dalam kualitas.', 'fas fa-clock', 'Tepat Waktu, Selalu', 'Deadline adalah komitmen kami. Setiap project diselesaikan sesuai timeline yang disepakati bersama.', 'fas fa-headset', 'Support Responsif', 'Tim kami siap membantu via WhatsApp & email dengan respon cepat di jam kerja. Anda tidak akan dibiarkan bingung sendirian.', 'fas fa-shield-alt', 'Harga Transparan', 'Tidak ada biaya tersembunyi. Semua biaya sudah tercantum jelas di proposal sebelum pekerjaan dimulai.', 'Seorang Mahasiswa Universitas Ahmad Dahlan yang masih aktif', 'muhammad.azril.achdi@gmail.com', '+6281282150702', 'Bekasi, Indonesia', '', 'cv_1762233790.pdf', 'profile_1761816337.jpeg', '2026-03-20 10:41:21', '', 'Tech', 'Project Selesai', 'Klien Puas', 'Pengalaman', 'Waktu Respon', 120, 9, 0, 50, 0);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `client_name` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `teknologi` varchar(150) DEFAULT NULL,
  `link_demo` varchar(255) DEFAULT NULL,
  `link_github` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'published',
  `urutan` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `judul`, `client_name`, `deskripsi`, `gambar`, `kategori`, `teknologi`, `link_demo`, `link_github`, `featured`, `status`, `urutan`, `created_at`) VALUES
(2, 'MoneyGe Application', NULL, 'Money Ge adalah aplikasi mobile yang dirancang khusus untuk anak kos dalam mengatur keuangan harian. Aplikasi ini membantu mencatat pemasukan dan pengeluaran, menetapkan batas pengeluaran harian, serta memantau kondisi keuangan agar hidup hemat dan teratur tanpa khawatir kehabisan uang di akhir bulan.', 'project_1761930969_6904eed9142e6.jpeg', 'Mobile Application', 'Flutter ', '', 'https://github.com/muhammadazrilachdi/moneyge.git', 0, 'published', 0, '2025-10-30 05:31:40'),
(4, 'Aplikasi Ticketing Layanan Internal, PT Adhi Persada Properti', NULL, 'Sistem Ticketing Layanan Terintegrasi adalah aplikasi berbasis web yang digunakan untuk mencatat, memantau, dan mengelola laporan pengguna secara efisien dan terstruktur, sehingga proses penanganan masalah menjadi lebih cepat dan transparan.', 'project_1762230315_6909802be68dc.jpeg', 'Web Application', 'Codeighniter 3', '', 'https://github.com/muhammadazrilachdi/APP-Ticketing.git', 0, 'published', 0, '2025-11-04 04:25:15'),
(5, 'Aplikasi Asseting Layanan Internal, PT Adhi Persada Properti', NULL, 'Sistem ini mengelola data aset secara terpusat dan terhubung dengan ticketing. Setiap aset memiliki QR Code unik untuk mempermudah pelacakan dan perawatan secara efisien.', 'project_1762230921_69098289db144.jpeg', 'Web Application', 'Codeighniter 3', '', 'https://github.com/muhammadazrilachdi/APP-Asseting.git', 0, 'published', 0, '2025-11-04 04:35:21');

-- --------------------------------------------------------

--
-- Table structure for table `project_details`
--

CREATE TABLE `project_details` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `fitur` text DEFAULT NULL,
  `tantangan` text DEFAULT NULL,
  `solusi` text DEFAULT NULL,
  `hasil` text DEFAULT NULL,
  `gambar_tambahan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_details`
--

INSERT INTO `project_details` (`id`, `project_id`, `content`, `fitur`, `tantangan`, `solusi`, `hasil`, `gambar_tambahan`, `created_at`, `updated_at`) VALUES
(2, 2, '<p data-start=\"312\" data-end=\"705\"><span data-start=\"312\" data-end=\"324\" style=\"font-weight: bolder;\">Money Ge</span> adalah aplikasi manajemen keuangan sederhana yang dirancang khusus untuk anak kos yang ingin mengatur keuangannya secara lebih terarah dan efisien. Aplikasi ini membantu pengguna mencatat setiap pemasukan dan pengeluaran, baik secara <span data-start=\"559\" data-end=\"575\" style=\"font-weight: bolder;\">tunai (cash)</span> maupun <span data-start=\"583\" data-end=\"607\" style=\"font-weight: bolder;\">non-tunai (cashless)</span>, serta memberikan fitur <span data-start=\"632\" data-end=\"661\" style=\"font-weight: bolder;\">target pengeluaran harian</span> agar keuangan tetap stabil sepanjang bulan.</p><p></p><p data-start=\"707\" data-end=\"1176\">Sebagai anak kos, sering kali sulit menjaga keseimbangan antara kebutuhan harian dan dana yang terbatas. Money Ge hadir sebagai solusi praktis untuk membantu pengguna memahami pola pengeluaran, menahan diri dari pemborosan, dan mengatur sisa uang agar cukup hingga akhir bulan. Dengan antarmuka yang ringan, interaktif, dan mudah digunakan, Money Ge menjadi teman finansial yang ideal untuk kehidupan anak kos yang serba cepat namun tetap ingin disiplin dalam keuangan.</p>', '<ol><li data-start=\"1205\" data-end=\"1471\"><p data-start=\"1208\" data-end=\"1471\"><strong data-start=\"1208\" data-end=\"1246\">Pencatatan Pemasukan & Pengeluaran</strong><br data-start=\"1246\" data-end=\"1249\">\r\nCatat semua transaksi harian secara cepat, baik uang tunai maupun cashless (e-wallet, transfer, debit, dll).<br data-start=\"1360\" data-end=\"1363\">\r\nPengguna juga dapat menambahkan deskripsi dan kategori seperti makan, transportasi, hiburan, dan lainnya.</p>\r\n</li>\r\n<li data-start=\"1473\" data-end=\"1637\">\r\n<p data-start=\"1476\" data-end=\"1637\"><strong data-start=\"1476\" data-end=\"1505\">Target Pengeluaran Harian</strong><br data-start=\"1505\" data-end=\"1508\">\r\nFitur ini membantu pengguna menetapkan batas maksimal pengeluaran per hari agar tidak boros dan tetap sesuai rencana keuangan.</p>\r\n</li>\r\n<li data-start=\"1639\" data-end=\"1811\">\r\n<p data-start=\"1642\" data-end=\"1811\"><strong data-start=\"1642\" data-end=\"1679\">Laporan Keuangan Harian & Bulanan</strong><br data-start=\"1679\" data-end=\"1682\">\r\nMenampilkan ringkasan keuangan berdasarkan tanggal atau bulan, lengkap dengan total pemasukan, pengeluaran, dan saldo tersisa.</p>\r\n</li>\r\n<li data-start=\"1813\" data-end=\"1980\">\r\n<p data-start=\"1816\" data-end=\"1980\"><strong data-start=\"1816\" data-end=\"1849\">Statistik dan Grafik Keuangan</strong><br data-start=\"1849\" data-end=\"1852\">\r\nMenyediakan visualisasi berupa grafik batang atau lingkaran untuk membantu pengguna melihat pola keuangan secara lebih jelas.</p>\r\n</li>\r\n<li data-start=\"1982\" data-end=\"2159\">\r\n<p data-start=\"1985\" data-end=\"2159\"><strong data-start=\"1985\" data-end=\"2022\">Kategori Transaksi yang Fleksibel</strong><br data-start=\"2022\" data-end=\"2025\">\r\nPengguna dapat menambah, mengedit, dan menghapus kategori sesuai kebutuhan hidup anak kos (makan, laundry, listrik, internet, dll).</p>\r\n</li>\r\n<li data-start=\"2161\" data-end=\"2339\">\r\n<p data-start=\"2164\" data-end=\"2339\"><strong data-start=\"2164\" data-end=\"2197\">Mode Cash & Cashless Terpisah</strong><br data-start=\"2197\" data-end=\"2200\">\r\nFitur ini memisahkan transaksi tunai dan non-tunai, sehingga pengguna tahu berapa sisa uang di dompet fisik dan di saldo digital mereka.</p>\r\n</li>\r\n<li data-start=\"2341\" data-end=\"2509\">\r\n<p data-start=\"2344\" data-end=\"2509\"><strong data-start=\"2344\" data-end=\"2381\">Antarmuka Sederhana dan Responsif</strong><br data-start=\"2381\" data-end=\"2384\">\r\nTampilan dirancang agar mudah dipahami, ringan, dan nyaman digunakan di berbagai perangkat, baik smartphone maupun laptop.</p></li></ol>', '<ol><li data-start=\"2550\" data-end=\"2660\"><p data-start=\"2553\" data-end=\"2660\"><strong data-start=\"2553\" data-end=\"2607\">Kurangnya kesadaran finansial di kalangan anak kos</strong> yang sering kali tidak mencatat pengeluaran kecil.</p>\r\n</li>\r\n<li data-start=\"2661\" data-end=\"2783\">\r\n<p data-start=\"2664\" data-end=\"2783\"><strong data-start=\"2664\" data-end=\"2713\">Kesulitan membedakan antara cash dan cashless</strong>, sehingga pengguna sering bingung menghitung total uang sebenarnya.</p>\r\n</li>\r\n<li data-start=\"2784\" data-end=\"2892\">\r\n<p data-start=\"2787\" data-end=\"2892\"><strong data-start=\"2787\" data-end=\"2839\">Keterbatasan waktu dan kebiasaan mencatat manual</strong> yang membuat pencatatan keuangan sering diabaikan.</p>\r\n</li>\r\n<li data-start=\"2893\" data-end=\"3000\">\r\n<p data-start=\"2896\" data-end=\"3000\"><strong data-start=\"2896\" data-end=\"2955\">Tantangan dalam menjaga konsistensi penggunaan aplikasi</strong> agar data keuangan tetap lengkap dan akurat.</p></li></ol>', '<ol><li data-start=\"3039\" data-end=\"3168\"><p data-start=\"3042\" data-end=\"3168\"><strong data-start=\"3042\" data-end=\"3069\">Sistem pencatatan cepat</strong> dengan tampilan intuitif yang memudahkan pengguna menambah transaksi hanya dalam beberapa detik.</p>\r\n</li>\r\n<li data-start=\"3169\" data-end=\"3301\">\r\n<p data-start=\"3172\" data-end=\"3301\"><strong data-start=\"3172\" data-end=\"3216\">Fitur target pengeluaran harian otomatis</strong> yang memberi notifikasi atau peringatan saat pengguna mendekati batas pengeluaran.</p>\r\n</li>\r\n<li data-start=\"3302\" data-end=\"3381\">\r\n<p data-start=\"3305\" data-end=\"3381\"><strong data-start=\"3305\" data-end=\"3335\">Pemantauan saldo real-time</strong> baik untuk uang tunai maupun saldo digital.</p>\r\n</li>\r\n<li data-start=\"3382\" data-end=\"3482\">\r\n<p data-start=\"3385\" data-end=\"3482\"><strong data-start=\"3385\" data-end=\"3420\">Visualisasi keuangan interaktif</strong> agar pengguna lebih mudah memahami kondisi keuangan mereka.</p>\r\n</li>\r\n<li data-start=\"3483\" data-end=\"3590\">\r\n<p data-start=\"3486\" data-end=\"3590\"><strong data-start=\"3486\" data-end=\"3520\">Desain minimalis dan responsif</strong>, cocok untuk anak kos dengan perangkat sederhana dan kebutuhan cepat.</p></li></ol>', '<ul><li data-start=\"3622\" data-end=\"3737\"><p data-start=\"3624\" data-end=\"3737\"><strong data-start=\"3624\" data-end=\"3659\">Peningkatan kesadaran finansial</strong> di kalangan anak kos karena setiap pengeluaran dapat dipantau dengan mudah.</p>\r\n</li>\r\n<li data-start=\"3738\" data-end=\"3854\">\r\n<p data-start=\"3740\" data-end=\"3854\"><strong data-start=\"3740\" data-end=\"3775\">Kedisiplinan keuangan meningkat</strong>, pengguna menjadi lebih teratur dan mampu menahan pengeluaran tidak penting.</p>\r\n</li>\r\n<li data-start=\"3855\" data-end=\"3976\">\r\n<p data-start=\"3857\" data-end=\"3976\"><strong data-start=\"3857\" data-end=\"3891\">Pengelolaan uang lebih efisien</strong>, karena pengguna tahu batas pengeluaran harian dan saldo aktual (cash & cashless).</p>\r\n</li>\r\n<li data-start=\"3977\" data-end=\"4107\">\r\n<p data-start=\"3979\" data-end=\"4107\"><strong data-start=\"3979\" data-end=\"4023\">Data keuangan terdokumentasi dengan baik</strong>, sehingga mudah untuk melakukan evaluasi bulanan atau perencanaan jangka panjang.</p>\r\n</li>\r\n<li data-start=\"4108\" data-end=\"4254\">\r\n<p data-start=\"4110\" data-end=\"4254\"><strong data-start=\"4110\" data-end=\"4157\">Money Ge menjadi solusi finansial sederhana</strong> yang membantu anak kos belajar mengatur uang sejak dini dengan cara yang menyenangkan dan mudah.</p></li></ul>', '[\"detail_1761930943_0_6904eebf7bf84.jpeg\",\"detail_1761930943_1_6904eebf7e32d.jpeg\",\"detail_1761930943_2_6904eebf81fb1.jpeg\"]', '2025-10-31 17:10:02', '2025-10-31 17:15:43'),
(3, 4, '<p data-start=\"215\" data-end=\"543\"><b>Sistem Ticketing</b> Layanan Terintegrasi merupakan aplikasi berbasis web yang dirancang untuk mempermudah proses pelaporan, penanganan, dan pemantauan masalah di lingkungan kerja. Sistem ini memungkinkan setiap laporan atau permintaan pengguna tercatat secara otomatis sebagai tiket yang dapat dilacak statusnya secara real-time.</p><p>\r\n</p><p data-start=\"545\" data-end=\"857\">Dengan sistem yang terintegrasi, koordinasi antara pengguna dan tim teknis menjadi lebih efisien, sehingga setiap permasalahan dapat ditangani secara cepat, terstruktur, dan terdokumentasi dengan baik. Sistem ini juga dilengkapi dengan tampilan modern dan responsif agar mudah diakses melalui berbagai perangkat.</p>', '<ul><li data-start=\"890\" data-end=\"976\"><p data-start=\"892\" data-end=\"976\"><strong data-start=\"895\" data-end=\"924\">Pembuatan Tiket Otomatis:</strong> Laporan pengguna langsung tercatat sebagai tiket.</p>\r\n</li>\r\n<li data-start=\"977\" data-end=\"1082\">\r\n<p data-start=\"979\" data-end=\"1082\"><strong data-start=\"982\" data-end=\"1009\">Pelacakan Status Tiket:</strong> Pengguna dapat memantau progres penyelesaian laporan secara real-time.</p>\r\n</li>\r\n<li data-start=\"1083\" data-end=\"1171\">\r\n<p data-start=\"1085\" data-end=\"1171\"><strong data-start=\"1088\" data-end=\"1119\">Manajemen Pengguna &amp; Admin:</strong> Pengaturan peran dan akses untuk setiap pengguna.</p>\r\n</li>\r\n<li data-start=\"1172\" data-end=\"1260\">\r\n<p data-start=\"1174\" data-end=\"1260\"><strong data-start=\"1177\" data-end=\"1195\">Riwayat Tiket:</strong> Menyimpan seluruh aktivitas dan penyelesaian tiket sebelumnya.</p>\r\n</li>\r\n<li data-start=\"1261\" data-end=\"1339\">\r\n<p data-start=\"1263\" data-end=\"1339\"><strong data-start=\"1266\" data-end=\"1290\">Notifikasi Otomatis:</strong> Pemberitahuan saat ada pembaruan status tiket.</p>\r\n</li>\r\n<li data-start=\"1340\" data-end=\"1442\">\r\n<p data-start=\"1342\" data-end=\"1442\"><strong data-start=\"1345\" data-end=\"1370\">Dashboard Interaktif:</strong> Menampilkan ringkasan tiket masuk, proses, dan selesai secara visual.</p>\r\n</li>\r\n<li data-start=\"1443\" data-end=\"1526\">\r\n<p data-start=\"1445\" data-end=\"1526\"><strong data-start=\"1448\" data-end=\"1469\">Desain Responsif:</strong> Dapat diakses melalui laptop, tablet, maupun smartphone.</p></li></ul>', '<p>Sebelum sistem ini diterapkan, proses pelaporan masalah sering dilakukan secara manual melalui chat atau lisan, sehingga banyak laporan yang tidak terdokumentasi dan sulit dilacak. Koordinasi antara pengguna dan tim teknis pun menjadi tidak efisien karena tidak ada sistem yang memantau status setiap laporan secara terpusat.</p>', '<p data-start=\"1910\" data-end=\"2234\">Dengan mengembangkan Sistem Ticketing Layanan Terintegrasi, seluruh laporan kini dikelola dalam satu platform terpusat. Setiap tiket memiliki identitas unik, status yang dapat dilacak, serta notifikasi otomatis bagi pengguna dan admin. Hal ini menjadikan proses pelaporan dan tindak lanjut lebih cepat, rapi, dan transparan.</p>', '<p>Penerapan sistem ini memberikan peningkatan signifikan dalam efisiensi kerja dan kualitas pelayanan internal. Pengguna dapat dengan mudah melaporkan kendala, sementara admin dapat menindaklanjuti laporan dengan lebih teratur. Dokumentasi laporan menjadi lebih lengkap, proses komunikasi lebih lancar, dan tingkat kepuasan pengguna meningkat karena setiap tiket dapat dipantau hingga selesai secara transparan.</p>', '[\"detail_1762230510_0_690980eed1c05.jpeg\",\"detail_1762230524_0_690980fc49419.jpeg\",\"detail_1762230524_1_690980fc4c0ea.jpeg\"]', '2025-11-04 04:28:30', '2025-11-04 04:30:33'),
(4, 5, '<p data-start=\"123\" data-end=\"366\"><b>Sistem Asset</b> Management Terintegrasi dengan Ticketing adalah aplikasi berbasis web yang dirancang untuk membantu perusahaan dalam mengelola data aset secara menyeluruh serta mempermudah proses pelaporan dan pemeliharaan melalui sistem tiket.</p><p data-start=\"368\" data-end=\"662\">Sistem ini menggabungkan manajemen aset dan ticketing dalam satu platform terintegrasi, di mana setiap aset memiliki kode QR unik yang dicetak langsung dari sistem. Saat kode QR dipindai, pengguna dapat melihat detail lengkap aset seperti nama, lokasi, status, kondisi, dan riwayat perawatan.</p><p>\r\n\r\n</p><p data-start=\"664\" data-end=\"916\">Apabila aset mengalami kerusakan, pengguna dapat langsung membuat tiket laporan melalui halaman detail aset yang terhubung dengan sistem ticketing. Integrasi ini menjadikan proses perawatan aset lebih cepat, terstruktur, dan terdokumentasi dengan baik.</p>', '<ul><li data-start=\"946\" data-end=\"1062\"><p data-start=\"948\" data-end=\"1062\">Manajemen data aset: menyimpan informasi lengkap seperti kode, nama, kategori, lokasi, status, dan kondisi aset.</p>\r\n</li>\r\n<li data-start=\"1063\" data-end=\"1197\">\r\n<p data-start=\"1065\" data-end=\"1197\">Integrasi dengan sistem ticketing: laporan kerusakan atau perawatan aset otomatis menghasilkan tiket yang dapat dilacak statusnya.</p>\r\n</li>\r\n<li data-start=\"1198\" data-end=\"1322\">\r\n<p data-start=\"1200\" data-end=\"1322\">Pelacakan aset dengan QR Code: setiap aset memiliki QR unik untuk menampilkan detail aset secara langsung saat dipindai.</p>\r\n</li>\r\n<li data-start=\"1323\" data-end=\"1410\">\r\n<p data-start=\"1325\" data-end=\"1410\">Riwayat perawatan aset: mencatat seluruh aktivitas perbaikan dan pemeliharaan aset.</p>\r\n</li>\r\n<li data-start=\"1411\" data-end=\"1525\">\r\n<p data-start=\"1413\" data-end=\"1525\">Dashboard monitoring: menampilkan statistik jumlah aset, kondisi terkini, tiket aktif, dan progres penanganan.</p>\r\n</li>\r\n<li data-start=\"1526\" data-end=\"1633\">\r\n<p data-start=\"1528\" data-end=\"1633\">Notifikasi otomatis: memberikan pemberitahuan untuk tiket baru, aset bermasalah, atau pembaruan status.</p>\r\n</li>\r\n<li data-start=\"1634\" data-end=\"1748\">\r\n<p data-start=\"1636\" data-end=\"1748\">Laporan dan rekap data: menyediakan rekap aset, status pemakaian, dan riwayat perawatan untuk kebutuhan audit.</p>\r\n</li>\r\n<li data-start=\"1749\" data-end=\"1827\">\r\n<p data-start=\"1751\" data-end=\"1827\">Desain responsif: dapat diakses melalui komputer, tablet, maupun smartphone.</p></li></ul>', '<p>Sebelum sistem ini diterapkan, pencatatan aset masih dilakukan secara manual, sehingga sering terjadi kehilangan data, kesulitan dalam pelacakan aset, serta tidak adanya dokumentasi riwayat perawatan. Selain itu, proses pelaporan kerusakan berlangsung lambat karena tidak terhubung langsung dengan data aset.</p>', '<p>Sistem ini menghadirkan platform terpusat untuk pengelolaan aset yang terhubung langsung dengan sistem ticketing. Fitur QR Code memudahkan pengguna dalam menampilkan detail aset dan membuat tiket laporan dengan cepat, sehingga proses pelacakan dan penanganan menjadi lebih efisien dan transparan.</p>', '<p>Penerapan sistem ini meningkatkan efisiensi dalam pendataan dan pemeliharaan aset perusahaan. Setiap aset kini memiliki identitas digital yang mudah dilacak, proses perawatan menjadi lebih cepat, dan seluruh aktivitas terdokumentasi dengan baik. Integrasi dengan ticketing juga menjadikan proses penanganan laporan lebih terstruktur, terkontrol, dan dapat dipantau secara real-time.</p>', '[\"detail_1762230986_0_690982cadab02.jpeg\",\"detail_1762230986_1_690982cadd518.jpeg\",\"detail_1762230986_2_690982cadf911.jpeg\"]', '2025-11-04 04:36:26', '2025-11-04 04:36:26');

-- --------------------------------------------------------

--
-- Table structure for table `rate_limit`
--

CREATE TABLE `rate_limit` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `action` varchar(50) NOT NULL,
  `attempts` int(11) DEFAULT 0,
  `last_attempt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `blocked_until` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT 'fas fa-code',
  `fitur` text DEFAULT NULL COMMENT 'JSON array of feature strings',
  `urutan` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `nama`, `slug`, `deskripsi`, `icon`, `fitur`, `urutan`, `is_active`, `created_at`) VALUES
(1, 'Landing Page', 'landing-page', 'Halaman promosi berkonversi tinggi yang dirancang untuk mengubah pengunjung menjadi leads atau pelanggan aktif.', 'fas fa-mobile-alt', '[\"Desain high-converting\",\"Form & CTA optimal\",\"Integrasi WhatsApp\",\"Loading super cepat\",\"Gratis revisi 2x\"]', 1, 1, '2026-03-19 10:08:15'),
(2, 'Website Company Profile', 'company-profile', 'Tampilkan bisnis Anda dengan website profesional yang membangun kepercayaan dan meningkatkan kredibilitas.', 'fas fa-laptop-code', '[\"5-7 halaman lengkap\",\"Desain premium custom\",\"Panel admin konten\",\"SEO on-page lengkap\",\"Domain & hosting 1 tahun\"]', 2, 1, '2026-03-19 10:08:15'),
(3, 'Toko Online / E-Commerce', 'ecommerce', 'Mulai berjualan online dengan platform e-commerce yang stabil, aman, dan mudah dikelola.', 'fas fa-store', '[\"Manajemen produk & stok\",\"Integrasi payment gateway\",\"Panel admin lengkap\",\"Notifikasi order otomatis\",\"Laporan penjualan\"]', 3, 1, '2026-03-19 10:08:15'),
(4, 'Sistem Web Custom', 'sistem-web', 'Aplikasi web berbasis kebutuhan spesifik bisnis Anda — dari sistem manajemen internal hingga platform SaaS.', 'fas fa-cogs', '[\"Analisis kebutuhan mendalam\",\"Database terstruktur\",\"Dashboard & laporan\",\"API integration\",\"Maintenance & support\"]', 4, 1, '2026-03-19 10:08:15'),
(6, 'Optimasi & Maintenance', 'maintenance', 'Pastikan website Anda selalu performa optimal — dari optimasi kecepatan, keamanan, hingga update konten.', 'fas fa-search', '[\"Optimasi PageSpeed\",\"Security hardening\",\"Backup rutin\",\"Update konten\",\"Laporan bulanan\"]', 6, 1, '2026-03-19 10:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `nama_skill` varchar(100) NOT NULL,
  `kategori` enum('technical','soft') DEFAULT 'technical',
  `persen` int(3) DEFAULT 0,
  `icon` varchar(100) DEFAULT 'fas fa-code',
  `warna` varchar(20) DEFAULT '#2563eb',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `nama_skill`, `kategori`, `persen`, `icon`, `warna`, `is_active`, `created_at`) VALUES
(1, 'PHP', 'technical', 80, 'fas fa-code', '#2563eb', 1, '2025-10-30 02:00:22'),
(2, 'CodeIgniter 3', 'technical', 80, 'fas fa-code', '#2563eb', 1, '2025-10-30 02:00:22'),
(3, 'Networking', 'technical', 75, 'fas fa-code', '#2563eb', 1, '2025-10-30 02:00:22'),
(4, 'HTML/CSS', 'technical', 90, 'fas fa-code', '#2563eb', 1, '2025-10-30 02:00:22'),
(5, 'Troubleshooting', 'soft', 80, 'fas fa-code', '#2563eb', 1, '2025-10-30 02:00:22'),
(6, 'C++', 'technical', 70, 'fas fa-code', '#2563eb', 1, '2025-10-30 05:47:03');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT 'fab fa-globe',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `platform`, `url`, `icon`, `created_at`) VALUES
(1, 'LinkedIn', 'https://linkedin.com/in/muhammadazrilachdi', 'fab fa-linkedin', '2025-10-30 02:00:22'),
(2, 'GitHub', 'https://github.com/muhammadazrilachdi', 'fab fa-github', '2025-10-30 02:00:22'),
(3, 'Instagram', 'https://www.instagram.com/emyouuuu_/', 'fab fa-instagram', '2025-10-30 02:00:22'),
(4, 'WhatsApp', 'https://wa.me/6281282150702', 'fab fa-whatsapp', '2025-10-30 02:00:22');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `role` varchar(150) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `statement` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `total_project` int(11) DEFAULT 0,
  `skills_json` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `user_id`, `nama`, `role`, `foto`, `deskripsi`, `statement`, `email`, `tahun_mulai`, `total_project`, `skills_json`, `urutan`, `is_active`, `created_at`) VALUES
(1, NULL, 'Muhammad Azril Achdi', 'Lead Developer & Founder', '00b7ae3cd1878b639612aec34554c50b.jpg', 'Berpengalaman 3+ tahun dalam pengembangan web. Spesialisasi pada backend PHP/CodeIgniter dan desain sistem yang scalable.', 'Setiap baris kode yang saya tulis adalah bentuk komitmen untuk memberikan yang terbaik.', NULL, 2022, 0, '[\"PHP\",\"CodeIgniter 3\",\"MySQL\",\"HTML/CSS\",\"JavaScript\"]', 1, 1, '2026-03-19 10:57:28'),
(6, 6, 'Muhammad Ridwan Kusumahania', 'Lead Developer & Founder', '99cac07fac2ef57a557535e016e742b3.jpg', '----', 'aaaa', 'ridwan@gmail.com', 2024, 10, '[\"cyber\"]', 2, 1, '2026-03-20 09:53:24');

-- --------------------------------------------------------

--
-- Table structure for table `tech_stack`
--

CREATE TABLE `tech_stack` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `icon` varchar(100) DEFAULT NULL COMMENT 'FontAwesome class, e.g. fab fa-php',
  `warna` varchar(20) DEFAULT '#64748b' COMMENT 'Warna hex icon',
  `urutan` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tech_stack`
--

INSERT INTO `tech_stack` (`id`, `nama`, `icon`, `warna`, `urutan`, `is_active`, `created_at`) VALUES
(1, 'HTML5', 'fab fa-html5', '#e44d26', 1, 1, '2026-03-19 16:44:55'),
(2, 'CSS3', 'fab fa-css3-alt', '#264de4', 2, 1, '2026-03-19 16:44:55'),
(3, 'JavaScript', 'fab fa-js-square', '#f7df1e', 3, 1, '2026-03-19 16:44:55'),
(4, 'PHP', 'fab fa-php', '#8892be', 4, 1, '2026-03-19 16:44:55'),
(5, 'React', 'fab fa-react', '#61dbfb', 5, 1, '2026-03-19 16:44:55'),
(6, 'Laravel', 'fab fa-laravel', '#ff2d20', 6, 1, '2026-03-19 16:44:55'),
(7, 'MySQL', 'fas fa-database', '#00758f', 7, 1, '2026-03-19 16:44:55'),
(10, 'Bootstrap', 'fab fa-bootstrap', '#7952b3', 10, 1, '2026-03-19 16:44:55'),
(17, 'TailwindCSS', 'devicon-tailwindcss-plain', '#61dbfb', 2, 1, '2026-03-20 10:33:59');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(150) DEFAULT NULL,
  `perusahaan` varchar(150) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `isi` text NOT NULL,
  `rating` tinyint(1) DEFAULT 5,
  `is_active` tinyint(1) DEFAULT 1,
  `urutan` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dev_quotes`
--
ALTER TABLE `dev_quotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_team_member` (`team_member_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pricing`
--
ALTER TABLE `pricing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_details`
--
ALTER TABLE `project_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `rate_limit`
--
ALTER TABLE `rate_limit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ip_action` (`ip_address`,`action`),
  ADD KEY `blocked_until` (`blocked_until`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_team_user` (`user_id`);

--
-- Indexes for table `tech_stack`
--
ALTER TABLE `tech_stack`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dev_quotes`
--
ALTER TABLE `dev_quotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pricing`
--
ALTER TABLE `pricing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `project_details`
--
ALTER TABLE `project_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rate_limit`
--
ALTER TABLE `rate_limit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tech_stack`
--
ALTER TABLE `tech_stack`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dev_quotes`
--
ALTER TABLE `dev_quotes`
  ADD CONSTRAINT `fk_team_member` FOREIGN KEY (`team_member_id`) REFERENCES `team_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `project_details`
--
ALTER TABLE `project_details`
  ADD CONSTRAINT `project_details_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
