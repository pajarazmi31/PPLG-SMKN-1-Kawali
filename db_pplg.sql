-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 12, 2026 at 12:48 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pplg`
--

-- --------------------------------------------------------

--
-- Table structure for table `berandas`
--

CREATE TABLE `berandas` (
  `id` bigint UNSIGNED NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `socials` json DEFAULT NULL,
  `logo_navbar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_footer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `footer_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `footer_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `berandas`
--

INSERT INTO `berandas` (`id`, `content`, `hero_image`, `created_at`, `updated_at`, `is_active`, `socials`, `logo_navbar`, `logo_footer`, `title`, `hero_title`, `hero_subtitle`, `about`, `footer_address`, `footer_email`, `footer_phone`) VALUES
(1, '<div class=\"container\"><h2>Visi</h2><p>Menjadi jurusan unggulan dalam menghasilkan tenaga profesional di bidang pengembangan perangkat lunak dan game yang kompeten, kreatif, dan berakhlak mulia.</p><h2>Misi</h2><ul><li>Menyelenggarakan pendidikan berbasis industri dengan kurikulum yang selalu update mengikuti perkembangan teknologi</li><li>Memfasilitasi siswa dengan laboratorium dan perangkat modern untuk praktik langsung</li><li>Membangun kemitraan dengan industri IT untuk program magang dan penempatan kerja</li><li>Mengembangkan softskill dan karakter siswa melalui berbagai kegiatan ekstrakurikuler</li></ul><h2>Program Keahlian</h2><p>Jurusan PPLG menawarkan pembelajaran komprehensif dalam:</p><ul><li><strong>Web Development</strong> - HTML, CSS, JavaScript, PHP, Laravel, React, Vue.js</li><li><strong>Mobile Development</strong> - Android Native, Flutter, React Native</li><li><strong>Game Development</strong> - Unity, Unreal Engine, Game Design</li><li><strong>Database Management</strong> - MySQL, PostgreSQL, MongoDB</li><li><strong>UI/UX Design</strong> - Figma, Adobe XD, User Research</li></ul></div>', 'profiles/rROCDAB31Iw3WCTI83TYmViUfpMZ5hzNg89YbTX8.png', '2025-12-29 07:51:07', '2026-02-06 23:21:26', 1, '{\"tiktok\": \"@smkn1kawali\", \"youtube\": \"@SMKN1Kawali\", \"instagram\": \"smkn1kawali_pplg\"}', 'profiles/wfYF9FbVrFc22QGMDz664nDfFaCmJOOgh99siVJu.png', 'profiles/6QCNAvWoul4Xa7QOKdTn2f8Jh7SnS7SOdHCJorX8.png', 'Jurusan PPLG', 'Selamat Datang di Jurusan Rekayasa Perangkat Lunak', 'Membentuk masa depan teknologi melalui inovasi dan pendidikan berkualitasss', 'Jurusan Pengembangan Perangkat Lunak dan Gim menggabungkan disiplin ilmu komputer dengan kreativitas industri kreatif untuk mencetak arsitek solusi digital. Melalui kurikulum berbasis proyek nyata, kolaborasi industri, dan bimbingan praktisi, mahasiswa dibekali keterampilan mengembangkan perangkat lunak mutakhir dan gim imersif. Lulusannya tidak hanya siap menjadi software engineer atau game developer unggul, tetapi juga mampu menciptakan dampak sosial melalui teknologi yang memadukan presisi kode dengan imajinasi tak terbatas terbatas.', 'SMKN 1 Kawali, Jalan Talagasari No. 35, Kawalimukti, Kawali, Ciamis 46253, Jawa Barat, Indonesia', 'info@smkn1kawali.sch.id', '(0265) 791234');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `photo_landscape` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_square` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `title`, `slug`, `content`, `description`, `photo_landscape`, `photo_square`, `thumbnail`, `featured`, `created_at`, `updated_at`) VALUES
(6, 'Belajar Ngoding, Merancang Masa Depan', 'belajar-ngoding-merancang-masa-depan', '<p>Jurusan <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong> semakin menjadi primadona di sekolah kejuruan seiring dunia bergerak cepat ke arah digital. Di kelas-kelas PPLG, siswa tidak hanya belajar menulis baris kode, tetapi juga memahami cara merancang aplikasi, membangun website, mengelola database, hingga menciptakan gim interaktif. Kurikulumnya dirancang dekat dengan kebutuhan industri teknologi, sehingga peserta didik terbiasa berpikir logis, memecahkan masalah, dan bekerja layaknya software engineer muda. Dari Laravel sampai JavaScript, dari UI/UX sampai sistem backend, semua menjadi “alat berpikir” sehari-hari.</p><p><br></p><p>Perkembangan jurusan ini membuka peluang besar bagi lulusan untuk langsung terjun ke dunia kerja maupun melanjutkan pendidikan ke jenjang lebih tinggi. Banyak perusahaan rintisan hingga korporasi besar kini melirik siswa PPLG untuk magang dan rekrutmen awal karena skill mereka dinilai siap pakai. Di tengah revolusi industri digital, PPLG bukan sekadar jurusan komputer, melainkan bengkel tempat lahirnya arsitek teknologi masa depan—orang-orang yang akan membangun aplikasi, sistem, dan gim yang membentuk cara kita hidup esok hari.</p>', '<p>Jurusan <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong> semakin menjadi primadona di sekolah kejuruan seiring dunia bergerak cepat ke arah digital. Di kelas-kelas PPLG, siswa tidak hanya belajar menulis baris kode, tetapi juga memahami cara merancang aplikasi, membangun website, mengelola database, hingga menciptakan gim interaktif. Kurikulumnya dirancang dekat dengan kebutuhan industri teknologi, sehingga peserta didik terbiasa berpikir logis, memecahkan masalah, dan bekerja layaknya software engineer muda. Dari Laravel sampai JavaScript, dari UI/UX sampai sistem backend, semua menjadi “alat berpikir” sehari-hari.</p><p><br></p><p>Perkembangan jurusan ini membuka peluang besar bagi lulusan untuk langsung terjun ke dunia kerja maupun melanjutkan pendidikan ke jenjang lebih tinggi. Banyak perusahaan rintisan hingga korporasi besar kini melirik siswa PPLG untuk magang dan rekrutmen awal karena skill mereka dinilai siap pakai. Di tengah revolusi industri digital, PPLG bukan sekadar jurusan komputer, melainkan bengkel tempat lahirnya arsitek teknologi masa depan—orang-orang yang akan membangun aplikasi, sistem, dan gim yang membentuk cara kita hidup esok hari.</p>', 'berita/ONpPgYwQssXlqLJVoWNujwNVJ3YwHEoANCGuwqwH.png', 'berita/5XIEf6zdZmVh0oV2QRllDMvsSxGhajTn70f89NZp.png', 'berita/ONpPgYwQssXlqLJVoWNujwNVJ3YwHEoANCGuwqwH.png', 1, '2026-02-02 00:46:18', '2026-02-02 00:46:29'),
(7, 'Serunya Belajar dan Ngoding di Jurusan RPL', 'serunya-belajar-dan-ngoding-di-jurusan-rpl', '<p>Jurusan Rekayasa Perangkat Lunak (RPL) merupakan jurusan <strong>yang berfokus pada pengembangan teknologi dan perangkat lunak</strong>. Melalui pembelajaran berbasis praktik, siswa dibekali kemampuan pemrograman, pembuatan website dan aplikasi, desain antarmuka, serta pengelolaan basis data yang relevan dengan kebutuhan dunia industri dan perkembangan teknologi digital.</p><p><br></p><p>Selain pembelajaran di kelas, jurusan RPL juga mendorong siswa untuk aktif menghasilkan karya dan proyek nyata sebagai portofolio digital. Karya-karya tersebut dapat dipublikasikan melalui website jurusan sebagai wadah untuk menampilkan kreativitas dan kompetensi siswa, sekaligus menjadi bekal penting dalam melanjutkan pendidikan maupun memasuki dunia kerja di bidang teknologi informasi.</p>', '<p>Jurusan Rekayasa Perangkat Lunak (RPL) merupakan jurusan <strong>yang berfokus pada pengembangan teknologi dan perangkat lunak</strong>. Melalui pembelajaran berbasis praktik, siswa dibekali kemampuan pemrograman, pembuatan website dan aplikasi, desain antarmuka, serta pengelolaan basis data yang relevan dengan kebutuhan dunia industri dan perkembangan teknologi digital.</p><p><br></p><p>Selain pembelajaran di kelas, jurusan RPL juga mendorong siswa untuk aktif menghasilkan karya dan proyek nyata sebagai portofolio digital. Karya-karya tersebut dapat dipublikasikan melalui website jurusan sebagai wadah untuk menampilkan kreativitas dan kompetensi siswa, sekaligus menjadi bekal penting dalam melanjutkan pendidikan maupun memasuki dunia kerja di bidang teknologi informasi.</p>', 'berita/yOegJD1moPJO0e2VsCEXsSwBfOMLEiDJJThviWyE.jpg', 'berita/fH1bv7JrgjyY22dtLyZZ93gM2wuKbvsRtt4NyNmi.jpg', 'berita/yOegJD1moPJO0e2VsCEXsSwBfOMLEiDJJThviWyE.jpg', 1, '2026-02-02 00:52:45', '2026-02-02 00:52:45'),
(8, 'Cetak Siswa Kreatif dan Melek Teknologi', 'cetak-siswa-kreatif-dan-melek-teknologi', '<p>Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) menjadi salah satu jurusan unggulan yang<em> fokus pada bidang teknologi dan pemrograman</em>. Jurusan ini membekali siswa dengan keterampilan membuat aplikasi, website, hingga gim yang kreatif dan inovatif.</p><p><br></p><p>Dalam kegiatan pembelajaran sehari-hari, siswa PPLG tidak hanya mempelajari teori, tetapi juga langsung praktik menggunakan berbagai bahasa pemrograman seperti HTML, CSS, JavaScript, dan bahasa pemrograman lainnya. Selain itu, siswa juga dilatih untuk bekerja secara tim, berpikir logis, serta memecahkan masalah layaknya seorang programmer profesional.Berbagai proyek telah dihasilkan oleh siswa PPLG, mulai dari website sekolah, aplikasi sederhana, hingga game edukatif. Hal ini menunjukkan bahwa jurusan PPLG mampu mencetak lulusan yang siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.</p><p><br></p>', '<p>Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) menjadi salah satu jurusan unggulan yang<em> fokus pada bidang teknologi dan pemrograman</em>. Jurusan ini membekali siswa dengan keterampilan membuat aplikasi, website, hingga gim yang kreatif dan inovatif.</p><p><br></p><p>Dalam kegiatan pembelajaran sehari-hari, siswa PPLG tidak hanya mempelajari teori, tetapi juga langsung praktik menggunakan berbagai bahasa pemrograman seperti HTML, CSS, JavaScript, dan bahasa pemrograman lainnya. Selain itu, siswa juga dilatih untuk bekerja secara tim, berpikir logis, serta memecahkan masalah layaknya seorang programmer profesional.Berbagai proyek telah dihasilkan oleh siswa PPLG, mulai dari website sekolah, aplikasi sederhana, hingga game edukatif. Hal ini menunjukkan bahwa jurusan PPLG mampu mencetak lulusan yang siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.</p><p><br></p>', 'berita/AoECqFulCd0FQdUG8ZevFqsBkyTFdxTJSTrO58oH.jpg', 'berita/0kFNeDbytdgfBmad7lqnd27FpZ13HJM4XVxSJZyc.jpg', 'berita/AoECqFulCd0FQdUG8ZevFqsBkyTFdxTJSTrO58oH.jpg', 1, '2026-02-02 00:54:58', '2026-02-02 00:54:58'),
(9, 'WEBSITE PROFIL JURUSAN', 'website-profil-jurusan', '<p>Website Profil Jurusan RPL merupakan <strong>media informasi resmi untuk memperkenalkan program keahlian Rekayasa Perangkat Lunak kepada masyarakat.</strong> Website ini menyediakan informasi kurikulum, daftar proyek siswa, galeri kegiatan, serta berita terbaru jurusan.</p><p>Tampilan dirancang responsif agar nyaman diakses melalui berbagai perangkat. Admin jurusan dapat mengelola seluruh konten melalui dashboard sehingga <strong>informasi selalu diperbarui secara cepat dan terstruktur.</strong></p><p>Ringkas, fungsional, dan terasa seperti sistem profesional persis karakter software yang baik: jelas, efisien, dan hidup.</p>', '<p>Website Profil Jurusan RPL merupakan <strong>media informasi resmi untuk memperkenalkan program keahlian Rekayasa Perangkat Lunak kepada masyarakat.</strong> Website ini menyediakan informasi kurikulum, daftar proyek siswa, galeri kegiatan, serta berita terbaru jurusan.</p><p>Tampilan dirancang responsif agar nyaman diakses melalui berbagai perangkat. Admin jurusan dapat mengelola seluruh konten melalui dashboard sehingga <strong>informasi selalu diperbarui secara cepat dan terstruktur.</strong></p><p>Ringkas, fungsional, dan terasa seperti sistem profesional persis karakter software yang baik: jelas, efisien, dan hidup.</p>', 'berita/5RWib9iLtvF2to23hd8hl1YcnfkD9ANezSismz9d.jpg', 'berita/Fo6NdSZDiGpmbXM5XFQMJmYiijggluKb9VlUgzry.jpg', 'berita/5RWib9iLtvF2to23hd8hl1YcnfkD9ANezSismz9d.jpg', 0, '2026-02-02 01:30:22', '2026-02-02 01:34:03'),
(10, 'APLIKASI ABSENSI BERBASIS QR', 'aplikasi-absensi-berbasis-qr', '<p>Aplikasi absensi berbasis QR Code karya siswa RPL diuji coba untuk mempercepat pencatatan dan rekap kehadiran.</p><p>Aplikasi ini menggunakan teknologi pemindaian QR Code untuk <strong>mencatat kehadiran siswa secara otomatis dan real-time</strong>. Seluruh data langsung tersimpan dalam sistem dan ditampilkan melalui dashboard rekap yang menampilkan statistik harian, mingguan, hingga bulanan. <strong>Guru dapat mengekspor laporan absensi ke format PDF dan Excel untuk kebutuhan administrasi.</strong></p><p>Uji coba dilakukan di beberapa kelas guna mengukur kestabilan sistem, kecepatan proses input, serta kemudahan penggunaan sebelum diterapkan secara lebih luas di lingkungan sekolah.</p><p><br></p>', '<p>Aplikasi absensi berbasis QR Code karya siswa RPL diuji coba untuk mempercepat pencatatan dan rekap kehadiran.</p><p>Aplikasi ini menggunakan teknologi pemindaian QR Code untuk <strong>mencatat kehadiran siswa secara otomatis dan real-time</strong>. Seluruh data langsung tersimpan dalam sistem dan ditampilkan melalui dashboard rekap yang menampilkan statistik harian, mingguan, hingga bulanan. <strong>Guru dapat mengekspor laporan absensi ke format PDF dan Excel untuk kebutuhan administrasi.</strong></p><p>Uji coba dilakukan di beberapa kelas guna mengukur kestabilan sistem, kecepatan proses input, serta kemudahan penggunaan sebelum diterapkan secara lebih luas di lingkungan sekolah.</p><p><br></p>', 'berita/qBinjexxOrR3paPTH9Mur18s6ocTwCuQHUxxsBXT.jpg', 'berita/qYb5NWdgRqroK05EjIMiva802v7dMAPFaxO87N9Z.jpg', 'berita/qBinjexxOrR3paPTH9Mur18s6ocTwCuQHUxxsBXT.jpg', 0, '2026-02-02 01:38:25', '2026-02-02 01:38:25'),
(11, 'PPDB Online Permudah Proses Pendaftaran Siswa Baru', 'ppdb-online-permudah-proses-pendaftaran-siswa-baru', '<p>Sistem pendaftaran online<strong> mempermudah proses PPDB </strong>agar lebih cepat, rapi, dan transparan.</p><p> Aplikasi ini memungkinkan calon <strong>siswa mengisi formulir pendaftaran serta mengunggah dokumen persyaratan secara online tanpa harus datang ke sekolah</strong>. Seluruh data masuk ke dashboard admin untuk proses verifikasi dan seleksi. Setelah diverifikasi, sistem secara otomatis menampilkan dan mengumumkan hasil seleksi, sehingga proses penerimaan siswa baru menjadi efisien, akurat, dan mudah dipantau.</p>', '<p>Sistem pendaftaran online<strong> mempermudah proses PPDB </strong>agar lebih cepat, rapi, dan transparan.</p><p> Aplikasi ini memungkinkan calon <strong>siswa mengisi formulir pendaftaran serta mengunggah dokumen persyaratan secara online tanpa harus datang ke sekolah</strong>. Seluruh data masuk ke dashboard admin untuk proses verifikasi dan seleksi. Setelah diverifikasi, sistem secara otomatis menampilkan dan mengumumkan hasil seleksi, sehingga proses penerimaan siswa baru menjadi efisien, akurat, dan mudah dipantau.</p>', 'berita/CFKiCdD6oXAZ4K1Pu9gxSrwmplnUxZpmWxpslvDK.png', 'berita/iC7tLEffkly5ramVQRHYKPXtcsKSUItiinMeKgKI.jpg', 'berita/CFKiCdD6oXAZ4K1Pu9gxSrwmplnUxZpmWxpslvDK.png', 0, '2026-02-02 01:49:33', '2026-02-02 01:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-&#039;1&#039;=&#039;1|127.0.0.1', 'i:1;', 1770446866),
('laravel-cache-&#039;1&#039;=&#039;1|127.0.0.1:timer', 'i:1770446866;', 1770446866),
('laravel-cache-232410224|127.0.0.1', 'i:1;', 1769359061),
('laravel-cache-232410224|127.0.0.1:timer', 'i:1769359061;', 1769359061),
('laravel-cache-2324445|127.0.0.1', 'i:1;', 1770090992),
('laravel-cache-2324445|127.0.0.1:timer', 'i:1770090992;', 1770090992),
('laravel-cache-admin&#039;|127.0.0.1', 'i:1;', 1770446893),
('laravel-cache-admin&#039;|127.0.0.1:timer', 'i:1770446893;', 1770446893),
('laravel-cache-alfin|127.0.0.1', 'i:2;', 1769359042),
('laravel-cache-alfin|127.0.0.1:timer', 'i:1769359042;', 1769359042),
('laravel-cache-dimas|127.0.0.1', 'i:1;', 1769744862),
('laravel-cache-dimas|127.0.0.1:timer', 'i:1769744862;', 1769744862);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `content_blocks`
--

CREATE TABLE `content_blocks` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('kegiatan','prestasi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `category`, `description`, `created_at`, `updated_at`) VALUES
(6, 'APEL PAGI', 'galleries/8ajgEQileSb7rd8tyGZoxmvDMxQyLN46h4d7Avyq.jpg', 'kegiatan', 'Bangun semangat dari pagi!!\r\nyuk, kita mulai hari dengan kegiatan positif yang membentuk karakter dan kedisiplinan!', '2026-02-01 23:45:18', '2026-02-01 23:45:18'),
(7, 'JALAN SEHAT', 'galleries/3T8APvziSmc1eXFjXP1E1cBCUbykhqKkwGcQBBjw.jpg', 'kegiatan', 'Langkah kecil untuk hidup yang lebih sehat! \r\nAyoo meriahkan kegiatan jalan sehat bersama PPLG SMKN 1 KAWALI!\r\n\r\nselain bikin badan makin segar, kegiatan ini juga jadi ajang kebersamaan yang seru!', '2026-02-01 23:48:23', '2026-02-01 23:48:23'),
(8, 'OPERASI KEBERSIHAN', 'galleries/nzlGryAHGnzI37pHPr8bQZBSGHa01TC5VZx07UYb.jpg', 'kegiatan', 'OPERASI KEBERSIHAN PPLG \r\nLingkungan bersih, hati pun nyaman! teman teman dari pplg melaksanakan operasi kebersihan sebagai bentuk kepedulian terhadap sekolah dan lingkungan sekitar.\r\n\r\ndengan menjaga kebersihan, kita juga menjaga kenyamanan dan menciptakan suasana yang lebih sehat. karena kebersihan adalah cerminan dari kedisiplinan dan tanggung jawab kita!', '2026-02-01 23:52:59', '2026-02-01 23:52:59'),
(9, 'Sehat bareng, semangat bareng!', 'galleries/MXvzZzcA6lEMk9rPrsDtXgGOsX4veeVXqrRLZClb.jpg', 'kegiatan', 'Himpunan PPLG SMKN 1 Kawali mengadakan kegiatan Senam Pagi Bersama untuk menjaga kesehatan fisik sekaligus membangun kebersamaan. Karena tubuh yang sehat akan membuat otak lebih fresh untuk terus berkarya di dunia Pengembangan Perangkat Lunak dan Gim!', '2026-02-01 23:56:02', '2026-02-01 23:56:02'),
(10, 'Uji Kompetensi Keahlian RPL 2025', 'galleries/0Fwi7a6DmpPHMj40PC0S1rVANp4IRhjQWBnomjqD.jpg', 'kegiatan', 'Setiap siswa RPL kini berada di tahap akhir untuk membuktikan hasil belajarnya.\r\n\r\nMelalui Ujikom, mereka menunjukkan:\r\n\r\nKemampuan coding & logika pemrograman\r\n\r\nKeterampilan membuat aplikasi sesuai kebutuhan nyata\r\n\r\nProfesionalisme dalam penyusunan laporan & presentasi\r\n\r\nDengan semangat kerja keras dan doa, mari kita dukung bersama siswa RPL agar sukses melewati ujian ini.\r\n\r\nKarena RPL bukan hanya tentang menulis kode, tetapi juga tentang membangun solusi nyata untuk masa depan.', '2026-02-02 00:04:48', '2026-02-02 00:04:48'),
(11, 'Juara 1 Lomba Desain Grafis', 'galleries/qcCoPkuS1j1bvPoy1v986wWTJT3YAMTVW8WkJrtR.jpg', 'prestasi', 'Selamat & Sukses!\r\n\r\nUcapan selamat kepada\r\n\r\nNelistri Nuraini\r\n\r\nKelas X RPL 2 - PPLG SMK Negeri 1 Kawali\r\n\r\nAtas prestasinya meraih\r\nJuara 1 Lomba Desain Grafis\r\n\r\nKarya dan kreativitasmu membuktikan bahwa semangat, ketekunan, dan ide brilian akan selalu membawa hasil terbaik!\r\n\r\nTerus berkarya, terus berprestasi, dan jadilah inspirasi bagi teman-teman lainnya!', '2026-02-02 00:07:01', '2026-02-02 00:07:01'),
(12, 'Juara 2 Lomba Desain Grafis', 'galleries/FKieGrJE2Eh40HraoweQSw9XAK4X0KfisYBrUO6c.jpg', 'prestasi', 'Selamat & Sukses!\r\n\r\nUcapan selamat kepada\r\n\r\nIbnu Fatah\r\n\r\nKelas X RPL 2 - PPLG SMK Negeri 1 Kawali\r\n\r\nAtas prestasinya meraih\r\n\r\nJuara 2 Lomba Desain Grafis\r\n\r\nKerja keras, kreativitas, dan dedikasi yang luar biasa telah membuahkan hasil yang membanggakan! ++\r\n\r\nTeruslah berkarya, berinovasi, dan jadilah inspirasi bagi teman-teman lainnya\r\n\r\nBangga atas pencapaianmu, Ibnu!', '2026-02-02 00:09:54', '2026-02-02 00:09:54'),
(13, 'Juara 3 Lomba Video Kreatif', 'galleries/7pwXI6ULXJpntEGZIRh6dBUbQMQROyFNFurQOdjV.jpg', 'prestasi', 'Selamat & Sukses!\r\n\r\nUcapan selamat kepada\r\n\r\nKelas XI RPL 2 - PPLG SMK Negeri 1 Kawali\r\n\r\nAtas prestasinya meraih\r\n\r\nJuara 3 Lomba Video Kreatif\r\n\r\nKreativitas, kekompakan, dan kerja keras kalian luar biasa!+t\r\n\r\nTerus berkarya, berinovasi, dan jadilah inspirasi bagi generasi muda vokasi!\r\n\r\nBangga atas semangat dan dedikasi kalian!', '2026-02-02 00:14:21', '2026-02-02 00:14:21'),
(14, 'lomba Adzan kegiatan Maulid Nabi', 'galleries/lz8jDQ7hPmMLOQKWWXaVDdbCnnQNnTHKjtIRPvQY.jpg', 'prestasi', 'Selamat kepada Pemenang.\r\n\r\nlomba Adzan kegiatan Maulid Nabi di Sekolah smkn1kawali.\r\n\r\nSaudara: Moch. Lucky Maulana Fauzi\r\n\r\nKelas : X RPL 1\r\n\r\nSemoga menjadi Motivasi untuk semangat belajar.', '2026-02-02 00:18:19', '2026-02-02 00:18:19'),
(15, 'Selamat kepada, Fakih Sebagai ketua OSIS dan Maheswari Wakil Ketua OSIS periode 2025/2026.', 'galleries/dYXkllhdP0rAhKq5ArIEQ7Mg97KEyfcyxzr0ZtHr.jpg', 'prestasi', 'Kemarin kita telah melakukan pesta demokrasi pemilihan Ketua dan Wakil Ketua OSIS Periode 2025/2026 SMKN 1 Kawali+\r\n\r\nDengan hasil, PASLON No Urut 3 unggul dengan jumlah 978 suara Selamat kepada, Fakih Sabikul Hoer (XI RPL 1) Sebagai ketua OSIS periode 2025/2026 dan Maheswari Rihadatul Aisy (XI RPL1) Sebagai Wakil Ketua OSIS periode 2025/2026. Semoga dapat mengemban tugas dengan baik, serta dapat amanah menjaga kepercayaan seluruh Siswa/i SMKN 1 Kawali++\r\n\r\nBergerak dengan Nurani, Bertindak demi Aspirasi\r\n\r\nMPK BERSATU, BERJUANG, UNTUK CITA CITA BERSAMA', '2026-02-02 00:19:56', '2026-02-02 00:23:45'),
(16, 'Juara 2 Lomba Voli', 'galleries/8cj8upltLLGz6Mgi7BJZgrwj3RLgLu1hB8DW4439.jpg', 'prestasi', 'Juara 2 Lomba Voli \r\nKelas XII PPLG 1 berhasil meraih Juara 2 dalam perlombaan voli yang diselenggarakan. Prestasi ini diraih berkat kerja sama tim, kedisiplinan, serta semangat juang yang tinggi selama pertandingan berlangsung.', '2026-02-02 00:29:43', '2026-02-02 00:29:43'),
(17, 'Juara 3 Lomba Desain Grafis', 'galleries/uOR6y17jDHUolSauD5JhOvzDTfNtP5XMoH1E7jmF.jpg', 'prestasi', 'Juara 3 Lomba Desain Grafis\r\n ALFIN MUHAMMAD REVA Pada lomba desain grafis,  berhasil meraih Juara 3. Prestasi ini mencerminkan kreativitas, kemampuan teknis, serta inovasi dalam menghasilkan karya desain yang berkualitas.', '2026-02-02 00:30:19', '2026-02-02 00:30:19'),
(18, 'Juara 1 Lomba Tarik Tambang', 'galleries/9IlTKFe7UbiUeYl72BnOonSNTEVDubP67VcFH3ox.jpg', 'prestasi', 'Juara 1 Lomba Tarik Tambang\r\nKelas XII PPLG 1   berhasil meraih Juara 1 setelah menunjukkan kekompakan dan kekuatan yang solid. Keberhasilan ini menjadi bukti kerja sama tim yang baik serta persiapan yang matang.', '2026-02-02 00:30:55', '2026-02-02 00:30:55'),
(19, 'Juara 1 Lomba Video Kreatif', 'galleries/j3TYFgnIKhRmXlNZdCLfxNKIGJJv1QbTXyaQF5WF.jpg', 'prestasi', 'Prestasi membanggakan kembali diraih oleh XI PPLG 1 dengan meraih Juara 1 Lomba Video Kreatif pada kegiatan GEMARAYA yang diselenggarakan di SMKN 1 Kawali. Penghargaan ini menjadi bukti kreativitas, kerja sama tim, dan kemampuan siswa dalam mengolah ide menjadi karya video yang inovatif dan inspiratif. Semoga prestasi ini menjadi motivasi untuk terus berkarya dan berprestasi.', '2026-02-02 00:32:49', '2026-02-02 00:33:00'),
(20, 'LITERASI', 'galleries/CFAh7kaNIOO3knlrQwv90zvfDikPcahXr8LFbdsx.jpg', 'kegiatan', 'Literasi merupakan kemampuan memahami, mengolah, dan menggunakan informasi secara kritis, baik melalui membaca, menulis, maupun media digital. Keterampilan ini membantu seseorang berpikir logis, mengambil keputusan tepat, serta beradaptasi dengan perkembangan teknologi dan pengetahuan.', '2026-02-02 01:53:35', '2026-02-02 01:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(7, 'XII RPL 1', '2025-12-29 07:41:16', '2025-12-29 07:41:16'),
(8, 'XII RPL 2', '2025-12-29 07:41:16', '2025-12-29 07:41:16'),
(9, 'XII RPL 3', '2025-12-29 07:41:16', '2025-12-29 07:41:16'),
(11, 'X PPLG 1', '2026-01-18 21:22:01', '2026-01-18 21:22:01'),
(12, 'X PPLG 2', '2026-01-18 21:22:15', '2026-01-18 21:22:15'),
(13, 'X PPLG 3', '2026-01-18 21:22:29', '2026-01-18 21:22:29'),
(14, 'XI PPLG 1', '2026-01-18 21:22:43', '2026-01-18 21:22:43'),
(15, 'XI PPLG 2', '2026-01-18 21:22:56', '2026-01-18 21:22:56'),
(16, 'XI PPLG 3', '2026-01-18 21:23:05', '2026-01-18 21:23:05');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `about` longtext COLLATE utf8mb4_unicode_ci,
  `hero_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision` longtext COLLATE utf8mb4_unicode_ci,
  `mission` longtext COLLATE utf8mb4_unicode_ci,
  `goal` longtext COLLATE utf8mb4_unicode_ci,
  `prospects_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prospects_subtitle` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `staff_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `about`, `hero_image`, `vision`, `mission`, `goal`, `prospects_title`, `prospects_subtitle`, `created_at`, `updated_at`, `staff_title`, `staff_subtitle`) VALUES
(1, 'Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) di SMKN 1 Kawali adalah program keahlian yang fokus pada pengembangan perangkat lunak dan gim. Program ini membekali siswa dengan kompetensi di bidang teknologi informasi, khususnya dalam pembuatan aplikasi dan gim. Siswa akan belajar tentang konsep dasar pemrograman, pemrograman berorientasi objek, basis data, pengembangan aplikasi web, pengembangan aplikasi mobile, dan pengembangan perangkat lunak.\r\n\r\n\r\nDalam proses belajar, siswa akan dibimbing oleh guru-guru yang berpengalaman di bidangnya, yang akan membantu mereka memahami konsep-konsep dasar dan lanjutan dalam pengembangan perangkat lunak dan gim. Selain itu, sisw akan melakukan praktek kerja lapangan (PKL) selama 6 bulan untuk mengaplikasikan ilmu yang telah dipelajari. Dengan demikian, siswa akan memiliki pengalaman dan siap untuk bekerja di industri setelah lulus.', 'profile/TVwlgzNbBwPfkBQotJUtepbj5iwctBrg26FXcBwB.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.dolore eu fugiat nulla pariatur.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.dolore eu fugiat nulla pariatur. misi', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.dolore eu fugiat nulla pariatur. tujuan', 'Prospek Lulusan', 'Lulusan PPLG memiliki prospek karir beragam di berbagai bidang industri teknologi terdepan.', '2025-12-29 01:52:03', '2026-01-18 19:49:23', 'Staf Pengajar & Tenaga Kependidikan', 'Kenali tim yang berdedikasi di Jurusan PPLG');

-- --------------------------------------------------------

--
-- Table structure for table `proyek`
--

CREATE TABLE `proyek` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `catatan_admin` text,
  `thumbnail` varchar(255) DEFAULT NULL,
  `deskripsi_singkat` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `link_demo` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `proyek`
--

INSERT INTO `proyek` (`id`, `user_id`, `judul`, `slug`, `nama_siswa`, `kelas`, `nis`, `status`, `catatan_admin`, `thumbnail`, `deskripsi_singkat`, `deskripsi`, `link_demo`, `is_published`, `created_at`, `updated_at`) VALUES
(16, NULL, 'Sistem Absensi Siswa Berbasis QR Code', 'sistem-absensi-siswa-berbasis-qr-code', 'Alfin Muhamad Reva', 'XII RPL 1', '2324004', 'diterima', NULL, 'proyek/SYqrNrOllpQE5j1vMpJyoa0mWD7H7V2fATPTGF68.jpg', 'Platform input dan monitoring nilai siswa berbasis web secara real-time.', '<p>Aplikasi ini <strong>memudahkan guru dalam menginput nilai tugas, ujian, dan sikap siswa secara online</strong>. Siswa dapat langsung melihat perkembangan nilai mereka melalui dashboard pribadi.</p><p> Tersedia fitur rekap nilai per semester, grafik performa akademik, serta export laporan. Sistem dirancang dengan keamanan role access antara admin, guru, dan siswa.</p><p> Dibangun menggunakan Laravel, REST API, MySQL, dan frontend responsive.</p>', NULL, 1, '2026-02-02 01:03:32', '2026-02-02 01:09:37'),
(18, NULL, 'Aplikasi Kasir Kantin Sekolah', 'aplikasi-kasir-kantin-sekolah', 'Alis Sopiatul alis', 'XII RPL 1', '2324006', 'diterima', NULL, 'proyek/NsOJeJCRX80YprTYSHEqPikySOqFgIlVwgv8Q3V3.jpg', 'Aplikasi kasir digital untuk transaksi di kantin sekolah.', '<p>Aplikasi Kasir Kantin Sekolah <strong>membantu pengelolaan transaksi penjualan makanan dan minuman di kantin</strong>. Fitur utama meliputi input produk, pencatatan transaksi, perhitungan total otomatis, dan laporan penjualan harian. Aplikasi ini juga dapat menampilkan stok barang sehingga memudahkan pengelola kantin memantau persediaan dan keuntungan.</p>', NULL, 1, '2026-02-02 01:11:20', '2026-02-02 01:11:20'),
(20, NULL, 'Aplikasi Manajemen Jadwal Pelajaran', 'aplikasi-manajemen-jadwal-pelajaran', 'Dimas', 'XII RPL 1', '2324001', 'diterima', NULL, 'proyek/2FN7G27ii0x9Oj48bZP5tI7cKuNkmR2wSBJZzG4q.jpg', 'Aplikasi untuk mengatur jadwal pelajaran dan guru.', '<p>Aplikasi ini membantu pihak sekolah dalam <strong>menyusun dan mengelola jadwal pelajaran setiap kelas</strong>. Fitur yang tersedia meliputi input data guru, mata pelajaran, ruang kelas, serta jadwal mingguan. Sistem ini dapat mengurangi bentrok jadwal dan memudahkan perubahan jadwal jika terjadi pergantian guru atau kegiatan khusus di sekolah.</p>', NULL, 1, '2026-02-02 01:15:19', '2026-02-02 01:15:19'),
(21, NULL, 'Aplikasi To-Do List Tugas Siswa', 'aplikasi-to-do-list-tugas-siswa', 'yoga', 'XII RPL 1', '2324002', 'diterima', NULL, 'proyek/M2YFL3DHlAm6dELof8xtv9b2NYiVEgR9nqHBYsI7.jpg', 'Aplikasi pengingat tugas untuk siswa.', '<p>Aplikasi To-Do List Tugas Siswa membantu siswa mencatat dan mengatur tugas sekolah mereka. Fitur <strong>meliputi penambahan tugas, pengingat deadline, kategori mata pelajaran, serta notifikas</strong>i. Aplikasi ini bertujuan meningkatkan kedisiplinan dan manajemen waktu siswa agar tidak lupa mengerjakan tugas.</p>', NULL, 1, '2026-02-02 01:16:48', '2026-02-02 01:16:48'),
(22, NULL, 'Website PPDB Online', 'website-ppdb-online', 'Wulan', 'XII RPL 1', '2324005', 'diterima', NULL, 'proyek/1yvnGgX4l8EXJqFDL5sg79C3msU94hVD8HoGXzqp.jpg', 'Website pendaftaran siswa baru secara online.', '<p>Website PPDB Online memfasilitasi <strong>proses pendaftaran siswa baru secara digital.</strong> Calon siswa dapat mengisi formulir, mengunggah berkas persyaratan, dan memantau status pendaftaran. Admin sekolah dapat memverifikasi data pendaftar, mencetak laporan, serta mengumumkan hasil seleksi. Sistem ini membuat proses PPDB lebih efisien, transparan, dan mudah diakses.</p>', NULL, 1, '2026-02-02 01:23:24', '2026-02-02 01:23:24'),
(23, NULL, 'Sistem Informasi Perpustakaan Sekolah', 'sistem-informasi-perpustakaan-sekolah', 'Salsabila', 'XII RPL 2', '2324003', 'diterima', NULL, 'proyek/xZlVvzAmNZFvCzjYdBQVq52TBheLFbhM8pnb7Lcg.png', 'Aplikasi web untuk mengelola peminjaman dan pengembalian buku.', '<p>Sistem Informasi Perpustakaan Sekolah adalah aplikasi berbasis web yang digunakan untuk <strong>membantu petugas perpustakaan dalam mengelola data buku, anggota, peminjaman, dan pengembalian</strong>. Aplikasi ini menyediakan fitur pencarian buku, riwayat peminjaman siswa, notifikasi keterlambatan, serta laporan bulanan. Dengan sistem ini, proses administrasi perpustakaan menjadi lebih cepat, rapi, dan minim kesalahan pencatatan manual.</p>', NULL, 1, '2026-02-02 01:25:04', '2026-02-02 01:25:04'),
(24, 20, 'Membuat crud', 'membuat-crud', 'Alfin Muhamad Reva', 'XII RPL 1', '2324004', 'diterima', NULL, 'proyek_thumbnails/bMMEFsBydfhnTjXzJtRXSymqUljJN84WxuHXVFZ1.png', 'saya membuat crud', '<p>saya membuat crud&nbsp;</p>', 'https://test.com', 1, '2026-02-09 00:39:40', '2026-02-11 01:20:14'),
(25, 27, 'test', 'test', 'Yoga', 'XII RPL 1', '2324002', 'ditolak', 'Terlalu Jelek dan ga berguna', 'proyek_thumbnails/SNfP9ZFkJrdPDgn8ePZP5Ofxx7vi4UQaRWYzk9Of.png', 'test', '<p><strong><em>test v3</em></strong></p>', 'http://127.0.0.1:8000/', 0, '2026-02-11 01:23:13', '2026-02-11 19:33:44'),
(28, 27, 'Dudung', 'dudung', 'Yoga', 'XII RPL 1', '2324002', 'pending', NULL, 'proyek_thumbnails/kAKDjLdLMvZZMsPbhq4kcr2GLPJIqTUi8KOPRqdb.png', 'Ini adalah deskripsi singkat', '<p>Tes, ini adalah proyek proyek ini adalah proyek</p>', 'https://music.youtube.com/watch?v=n2KBmgnXS_M&list=RDAMVMngam3hAnnYk', 0, '2026-02-11 18:58:19', '2026-02-11 19:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `proyek_pengaturan`
--

CREATE TABLE `proyek_pengaturan` (
  `id` bigint UNSIGNED NOT NULL,
  `hero_judul` varchar(255) NOT NULL,
  `hero_subjudul` varchar(255) DEFAULT NULL,
  `hero_background` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `proyek_pengaturan`
--

INSERT INTO `proyek_pengaturan` (`id`, `hero_judul`, `hero_subjudul`, `hero_background`, `created_at`, `updated_at`) VALUES
(1, 'Proyek Pembuatan Aplikasi dan Website Siswa PPLG SMKN 1 Kawali V2', 'Proyek ini bertujuan mengembangkan aplikasi dan website sebagai implementasi kompetensi siswa PPLG SMKN 1 Kawali dalam bidang teknologi.', 'hero_proyek/OtwYsf6PmHf8nkwvi0diFA8t6zcFG2jCv2G4GCIR.png', '2025-12-29 02:03:11', '2026-02-01 19:50:22');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('l3IxAVRHL3yywIyV512x7z3isp876akktnCdbrMw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDFIVlV0VkJjRDAwVVk4a3prV3I3aWN5dkZ2UTdvOWxTb3NYWFc1aiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1770871731),
('LMHTUxa0nLaJrFUP8nzMZy2W1nbUdjdrYYhKx9oC', 16, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTWw2YnlobjJCeTFLa09MNWFuZHJ6VmJ3N3lKTTBjak41TlByTk9oeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTY7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzcwODYxNDE0O319', 1770865735),
('n2BWigYdwNUEMvlOuVxpprZI3usGmn6wixhK5i5O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiajdQVkV3Z29DUmtwYWVzNTZSUEF1ZlVoV25RejlQMHZxN2JjeHZ3cyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770871494);

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `nip`, `name`, `position`, `photo`, `created_at`, `updated_at`) VALUES
(1, '198307112011011002', 'Yanto Supriyanto, S.Kom.', 'Ketua Program Keahlian Pengembangan Perangkat Lunak dan Gim', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(2, '199006112022211012', 'Ulus Lusdiana, S.Pd.', 'Wali Kelas X PPLG 2', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(3, '0149767668130313', 'Rd. Gilang Yudiaputra, S.Kom.', 'Wali Kelas X PPLG 3', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(4, '198504032024212008', 'Yanti Apriliani, S.Pd.', 'Wali Kelas XI RPL 1', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(5, '198704292024212014', 'Suci Ramdania, S.Pd.', 'Wali Kelas XI RPL 2', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(6, '197611102008012008', 'Teti Novianti, S.Pd.', 'Wali Kelas XII RPL 2', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(7, '0545772673230243', 'Kokom Komalasari, S.Pd.', 'Wali Kelas XII RPL 3', NULL, '2026-01-22 20:48:21', '2026-01-22 20:48:21'),
(19, '2663765668300002', 'Heni Sri Hartati,S.Pd.', 'WALI KELAS X PPLG 1', NULL, '2026-02-01 23:33:34', '2026-02-01 23:33:34'),
(20, '7547771672130283', 'Aceng Taofik, S.Kom', 'WALI KELAS XI PG', NULL, '2026-02-01 23:37:31', '2026-02-01 23:37:31'),
(21, '8140769670230323', 'Ade Popon Nurlela, S.T', 'WALI KELAS XII RPL 1', NULL, '2026-02-01 23:38:29', '2026-02-01 23:38:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default_password` tinyint(1) NOT NULL DEFAULT '1',
  `role` enum('admin','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `kelas_id` bigint UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `kelas`, `password`, `is_default_password`, `role`, `kelas_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(16, 'admin', 'Administrator', NULL, '$2y$12$nKMbzU.ZwnvQWLCqV6Hiu.ne68sJ0hfhZMYs1fRbB2B2crlcB7Ssy', 1, 'admin', NULL, NULL, '2026-01-21 00:05:44', '2026-01-21 00:27:54'),
(17, '2324001', 'Dimas', 'XII RPL 1', '$2y$12$ZjoL8LhFC6DkCII61vagmOVj0pyF2cSm9JaOENYKoZsWAivfMON6m', 1, 'siswa', NULL, NULL, '2026-01-21 00:05:44', '2026-01-21 00:28:58'),
(19, '2324003', 'Salsabila', 'XII RPL 2', '$2y$12$PD6CAeuR0TZDqi5iVCiIW.pY6IeXigsHWuaBjDJi5xW.4L5Z8r2we', 1, 'siswa', NULL, NULL, '2026-01-21 00:05:45', '2026-01-22 23:49:49'),
(20, '2324004', 'Alfin Muhamad Reva', 'XII RPL 1', '$2y$12$GW2JCgCHj3TreEHo7oka9uBLVfafZccjhSUmqj41sw4xkaMvSHqOG', 1, 'siswa', NULL, NULL, '2026-01-21 00:05:46', '2026-01-25 21:30:32'),
(22, '2324006', 'Alis Sopiatul alis', 'XII RPL 1', '$2y$12$KqUMpIPNASqSLF77mm/lbet2qpzXEZtpdXGbiagBjbSZsEmj/v3We', 1, 'siswa', NULL, NULL, '2026-01-21 00:05:46', '2026-01-25 21:22:47'),
(27, '2324002', 'Yoga', 'XII RPL 1', '$2y$12$rBhcDIc5wrPjmzHN8lUvg.V42OQnlrm2Gou6QUHN702IkYPe7RwQS', 1, 'siswa', NULL, NULL, '2026-01-21 00:27:55', '2026-02-11 19:33:44'),
(28, '2324005', 'Wulan', 'XII RPL 1', '$2y$12$ecVgCde8.CIbdfybNlHmoeicObB131r6opdV1ZEsMQPXWv7jwacju', 1, 'siswa', NULL, NULL, '2026-01-21 00:27:56', '2026-01-22 23:50:00'),
(32, '2324445', 'budiman', 'X PPLG 1', '$2y$12$LRaYMSgWXMq3JSIcddJzl.IefwLSvjdlYVdksYEASEK7Gl7SydOk.', 1, 'siswa', NULL, NULL, '2026-02-01 19:44:55', '2026-02-01 19:44:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berandas`
--
ALTER TABLE `berandas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `berita_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `content_blocks_key_unique` (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`);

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
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_nama_unique` (`nama`);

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
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `proyek_user_id_foreign` (`user_id`);

--
-- Indexes for table `proyek_pengaturan`
--
ALTER TABLE `proyek_pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staffs_nip_unique` (`nip`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_kelas` (`kelas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berandas`
--
ALTER TABLE `berandas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `proyek_pengaturan`
--
ALTER TABLE `proyek_pengaturan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staffs`
--
ALTER TABLE `staffs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `proyek`
--
ALTER TABLE `proyek`
  ADD CONSTRAINT `proyek_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
