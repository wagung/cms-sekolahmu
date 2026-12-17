-- CMS Sekolahmu v1.0.0 - Database Bawaan (Siap Impor phpMyAdmin / cPanel)
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: cms_sekolahmu (cPanel / phpMyAdmin Ready)
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `alumni`
--

DROP TABLE IF EXISTS `alumni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumni` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `nis` varchar(40) DEFAULT NULL,
  `gender` enum('L','P') NOT NULL DEFAULT 'L',
  `birth_place` varchar(80) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `graduation_year` year(4) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `address` text DEFAULT NULL,
  `current_activity` varchar(180) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumni`
--

LOCK TABLES `alumni` WRITE;
/*!40000 ALTER TABLE `alumni` DISABLE KEYS */;
/*!40000 ALTER TABLE `alumni` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `username` varchar(60) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1,1,'admin','SYSTEM_INIT','Inisialisasi database dan data awal website SMA Negeri 9 Balikpapan.','127.0.0.1','CLI Seeder','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Berita','berita','Berita terbaru kegiatan sekolah','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'Pengumuman','pengumuman','Pengumuman resmi akademik & SPMB','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(3,'Sekilas Info','sekilas-info','Informasi singkat untuk warga sekolah','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(4,'Prestasi','prestasi','Catatan prestasi guru, tendik, dan murid','2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(11) unsigned NOT NULL,
  `author_name` varchar(120) NOT NULL,
  `author_email` varchar(120) NOT NULL,
  `content` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_post_id_foreign` (`post_id`),
  CONSTRAINT `comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES
(1,9,'Budi Santoso','budi.ortu@example.com','Terima kasih atas informasinya, sangat membantu orang tua calon siswa baru untuk mempersiapkan berkas daftar ulang.','approved','127.0.0.1','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,9,'Siti Rahmawati','siti.r@example.com','Alhamdulillah anak saya diterima di SMAN 9 Balikpapan. Sukses terus untuk Botanical Garden Leadership School!','approved','127.0.0.1','2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gtk_directory`
--

DROP TABLE IF EXISTS `gtk_directory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gtk_directory` (
  `nik` varchar(20) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `gender` enum('L','P') NOT NULL DEFAULT 'L',
  `gtk_type` enum('Guru','Tenaga Kependidikan') NOT NULL DEFAULT 'Guru',
  `subject_or_role` varchar(150) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`nik`),
  KEY `gtk_type_is_active` (`gtk_type`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gtk_directory`
--

LOCK TABLES `gtk_directory` WRITE;
/*!40000 ALTER TABLE `gtk_directory` DISABLE KEYS */;
INSERT INTO `gtk_directory` VALUES
('6471014501750001','Hj. Dayang Suriani, M.Pd., M.MPd.','P','Guru','Kepala Sekolah / Biologi','assets/img/kepala-sekolah.svg',1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471021208820002','Drs. Ahmad Fauzi, M.Pd.','L','Guru','Matematika',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471035403860003','Nurul Hidayah, S.Pd., Gr.','P','Guru','Bahasa Indonesia',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471042107880004','Rizky Pratama, S.Kom.','L','Guru','Informatika',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471056109840005','Indah Cahyani, S.E.','P','Tenaga Kependidikan','Kepala Tata Usaha',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471061511900006','Bagus Wijaya, S.I.Pust.','L','Tenaga Kependidikan','Pustakawan (Botanical Library)',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
('6471072804920007','Dwi Saputra, A.Md.','L','Tenaga Kependidikan','Operator Dapodik & IT',NULL,1,'2026-12-17 13:54:02','2026-12-17 13:54:02');
/*!40000 ALTER TABLE `gtk_directory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `links`
--

DROP TABLE IF EXISTS `links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `links` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `url` varchar(255) NOT NULL,
  `group_name` varchar(40) NOT NULL DEFAULT 'tautan',
  `sort_order` int(5) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `links`
--

LOCK TABLES `links` WRITE;
/*!40000 ALTER TABLE `links` DISABLE KEYS */;
INSERT INTO `links` VALUES
(1,'Disdikbud Provinsi Kalimantan Timur','https://disdikbud.kaltimprov.go.id','tautan',1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'Pemerintah Provinsi Kalimantan Timur','https://kaltimprov.go.id','tautan',2,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(3,'Kemendikdasmen RI','https://www.kemdikbud.go.id','tautan',3,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(4,'Portal Rumah Belajar','https://belajar.kemdikbud.go.id','tautan',4,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(5,'Deteksi Dini Perundungan','https://cerdasberkarakter.kemdikbud.go.id','tautan',5,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(6,'Pengumuman Kelulusan','http://pengumuman.sman9-bpp.sch.id','portal_siswa',1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(7,'Portal Ujian Berbasis Komputer (CBT)','https://portal.sman9-bpp.sch.id','portal_siswa',2,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(8,'E-Rapor SMAN 9 Balikpapan','http://erapor.sman9-bpp.sch.id:8239','portal_guru',1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(9,'Ruang Guru dan Tenaga Kependidikan','https://guru.kemendikdasmen.go.id','portal_guru',2,1,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) unsigned DEFAULT NULL,
  `title` varchar(120) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon` varchar(60) DEFAULT NULL,
  `target` enum('_self','_blank') NOT NULL DEFAULT '_self',
  `sort_order` int(5) NOT NULL DEFAULT 0,
  `status` enum('active','hidden','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id_sort_order` (`parent_id`,`sort_order`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES
(1,NULL,'Beranda','/','bi-house-door-fill','_self',1,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(2,NULL,'Profil','read/profil',NULL,'_self',2,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(3,NULL,'Visi dan Misi','read/visi-dan-misi',NULL,'_self',3,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(4,NULL,'Direktori GTK','direktori-guru-dan-tenaga-kependidikan',NULL,'_self',4,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(5,NULL,'Direktori Prestasi','#',NULL,'_self',5,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(6,5,'Prestasi Guru','read/prestasi-guru',NULL,'_self',1,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(7,5,'Prestasi Tenaga Kependidikan','read/prestasi-tenaga-kependidikan',NULL,'_self',2,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(8,5,'Prestasi Murid','read/prestasi-murid',NULL,'_self',3,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(9,NULL,'Botanical Library & Alumni','pendaftaran-alumni',NULL,'_self',6,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(10,NULL,'Portal Siswa','#',NULL,'_self',7,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(11,10,'Pengumuman Kelulusan','http://pengumuman.sman9-bpp.sch.id',NULL,'_blank',1,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(12,10,'Portal Ujian Berbasis Komputer (CBT)','https://portal.sman9-bpp.sch.id',NULL,'_blank',2,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(13,NULL,'Portal Guru','#',NULL,'_self',8,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(14,13,'E-Rapor Sekolah','http://erapor.sman9-bpp.sch.id:8239',NULL,'_blank',1,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(15,13,'Ruang Guru dan Tenaga Kependidikan','https://guru.kemendikdasmen.go.id',NULL,'_blank',2,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(16,NULL,'Galeri','#',NULL,'_self',9,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(17,16,'Galeri Foto','galeri-foto','bi-images','_self',1,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(18,16,'Galeri Video','galeri-video','bi-play-btn','_self',2,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(19,16,'Media Sosial','galeri-media-sosial','bi-share-fill','_self',3,'active','2026-12-17 13:54:01','2026-12-17 13:54:01'),
(20,NULL,'Hubungi Kami','hubungi-kami',NULL,'_self',10,'active','2026-12-17 13:54:01','2026-12-17 13:54:01');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-12-07-000001','App\\Database\\Migrations\\CreateSchoolSchema','default','App',1797486840,1),
(2,'2026-12-07-000002','App\\Database\\Migrations\\CreateGtkDirectoryTable','default','App',1797486840,1),
(3,'2026-12-10-000001','App\\Database\\Migrations\\CreateSocialPostsTable','default','App',1797486840,1),
(4,'2026-12-13-000001','App\\Database\\Migrations\\CreateMenusTable','default','App',1797486840,1),
(5,'2026-12-13-000002','App\\Database\\Migrations\\AddShowTextToSliders','default','App',1797486840,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photo_albums`
--

DROP TABLE IF EXISTS `photo_albums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `photo_albums` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `author_id` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `photo_albums_author_id_foreign` (`author_id`),
  CONSTRAINT `photo_albums_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photo_albums`
--

LOCK TABLES `photo_albums` WRITE;
/*!40000 ALTER TABLE `photo_albums` DISABLE KEYS */;
INSERT INTO `photo_albums` VALUES
(1,'SERTIJAB KEPALA SEKOLAH & KEGIATAN ADIWIYATA SMAN 9 BALIKPAPAN','sertijab-kepala-sekolah-sman9','Dokumentasi kegiatan resmi serah terima jabatan kepala sekolah serta penghijauan lingkungan Botanical Garden School.','assets/img/slider-2.svg',1,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `photo_albums` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `album_id` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `image` varchar(255) NOT NULL,
  `caption` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photos_album_id_foreign` (`album_id`),
  CONSTRAINT `photos_album_id_foreign` FOREIGN KEY (`album_id`) REFERENCES `photo_albums` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photos`
--

LOCK TABLES `photos` WRITE;
/*!40000 ALTER TABLE `photos` DISABLE KEYS */;
INSERT INTO `photos` VALUES
(1,1,'Struktur Pimpinan & Manajemen Sekolah','assets/img/slider-1.svg','Jajaran pimpinan SMA Negeri 9 Balikpapan periode berjalan.','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,1,'Lingkungan Botanical Garden School','assets/img/slider-2.svg','Kawasan hijau asri penunjang kegiatan pembelajaran siswa.','2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(220) NOT NULL,
  `slug` varchar(240) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `post_type` enum('post','page') NOT NULL DEFAULT 'post',
  `category_id` int(11) unsigned DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `author_id` int(11) unsigned NOT NULL,
  `status` enum('published','draft') NOT NULL DEFAULT 'published',
  `views` int(11) unsigned NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `posts_category_id_foreign` (`category_id`),
  KEY `posts_author_id_foreign` (`author_id`),
  KEY `post_type_status_published_at` (`post_type`,`status`,`published_at`),
  CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES
(1,'Profil SMA Negeri 9 Balikpapan','profil','Profil lengkap SMA Negeri 9 Balikpapan sebagai The Botanical Garden Leadership School.','<h3>The Botanical Garden Leadership School</h3><p>SMA Negeri 9 Balikpapan merupakan salah satu sekolah menengah atas negeri unggulan di Kota Balikpapan, Kalimantan Timur yang berlokasi di Jl. Soekarno Hatta Km. 16,5, Kelurahan Karang Joang, Kecamatan Balikpapan Utara.</p><p>Dengan mengusung konsep <strong>Botanical Garden School</strong>, lingkungan belajar di SMA Negeri 9 Balikpapan dirancang asri, hijau, dan mendukung pembelajaran berbasis lingkungan serta kepemimpinan siswa.</p><ul><li><strong>NPSN:</strong> 30404584</li><li><strong>Akreditasi:</strong> A (Unggul)</li><li><strong>Kurikulum:</strong> Kurikulum Merdeka</li><li><strong>Status:</strong> Sekolah Negeri / Adiwiyata Mandiri</li></ul>','page',NULL,'Profil,Sekolah','assets/img/slider-2.svg',1,'published',412,'2026-01-10 08:00:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'Visi dan Misi','visi-dan-misi','Visi dan Misi SMA Negeri 9 Balikpapan dalam membentuk pemimpin masa depan.','<h3>Visi</h3><p><em>\"Terwujudnya Peserta Didik yang Beriman, Berkarakter Kepemimpinan, Berprestasi, dan Berwawasan Lingkungan menuju The Botanical Garden Leadership School.\"</em></p><h3>Misi</h3><ol><li>Menumbuhkembangkan penghayatan dan pengamalan nilai-nilai keimanan dan ketakwaan terhadap Tuhan Yang Maha Esa.</li><li>Melaksanakan pembelajaran berbasis Kurikulum Merdeka yang inovatif, kolaboratif, dan berorientasi pada Profil Pelajar Pancasila.</li><li>Mengembangkan jiwa kepemimpinan, kemandirian, dan daya saing global peserta didik melalui kegiatan akademik maupun ekstrakurikuler.</li><li>Mewujudkan budaya sekolah ramah lingkungan, hijau, bersih, dan berkelanjutan sebagai sekolah Adiwiyata.</li><li>Meningkatkan profesionalisme pendidik dan tenaga kependidikan melalui pemanfaatan teknologi digital secara optimal.</li></ol>','page',NULL,'Visi,Misi','assets/img/slider-2.svg',1,'published',385,'2026-01-10 08:15:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(3,'Prestasi Guru SMA Negeri 9 Balikpapan','prestasi-guru','Direktori prestasi pendidik SMA Negeri 9 Balikpapan di tingkat kota, provinsi, dan nasional.','<p>Berikut adalah daftar prestasi membanggakan yang diraih oleh Bapak/Ibu Guru SMA Negeri 9 Balikpapan:</p><ul><li><strong>Juara 1 GTK Inovatif Tingkat Provinsi Kalimantan Timur 2026</strong> — Bidang Pembelajaran Berbasis Lingkungan.</li><li><strong>Finalis Apresiasi Guru dan Tenaga Kependidikan Nasional</strong> — Kemendikdasmen RI.</li><li><strong>Guru Penggerak &amp; Fasilitator Kurikulum Merdeka</strong> — Kota Balikpapan.</li></ul>','page',4,'Prestasi,Guru','assets/img/news-default.svg',1,'published',218,'2026-02-14 09:00:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(4,'Prestasi Tenaga Kependidikan SMA Negeri 9 Balikpapan','prestasi-tenaga-kependidikan','Direktori prestasi tenaga kependidikan SMA Negeri 9 Balikpapan.','<p>Tenaga Kependidikan SMA Negeri 9 Balikpapan aktif berinovasi dalam layanan administrasi dan perpustakaan digital:</p><ul><li><strong>Juara 2 Pustakawan Berprestasi Tingkat Kota Balikpapan</strong> — Pengelolaan Botanical Library.</li><li><strong>Penghargaan Tata Usaha Digital Terbaik</strong> — Dinas Pendidikan dan Kebudayaan Provinsi Kalimantan Timur.</li></ul>','page',4,'Prestasi,Tendik','assets/img/news-default.svg',1,'published',164,'2026-02-14 09:10:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(5,'Prestasi Murid SMA Negeri 9 Balikpapan','prestasi-murid','Direktori prestasi siswa SMA Negeri 9 Balikpapan di bidang sains, seni, dan olahraga.','<p>Peserta didik SMA Negeri 9 Balikpapan terus mengukir prestasi membanggakan di berbagai ajang kompetisi:</p><ul><li><strong>Medali Emas Olimpiade Sains Nasional (OSN) Tingkat Kota</strong> — Bidang Biologi &amp; Kebumian.</li><li><strong>Juara 1 Lomba Karya Tulis Ilmiah Lingkungan Hidup Kaltim</strong> — Tim Riset Adiwiyata SMAN 9.</li><li><strong>Juara Umum Lomba Paskibra &amp; Pramuka Penegak</strong> — Tingkat Provinsi Kalimantan Timur.</li></ul>','page',4,'Prestasi,Murid','assets/img/news-default.svg',1,'published',295,'2026-02-14 09:20:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(6,'Tingkatkan Kompetensi Kepedulian Lingkungan, SMAN 9 Balikpapan Gelar Workshop Climate Change Education di IKN','workshop-climate-change-education-ikn','Sebagai langkah strategis dalam meningkatkan wawasan, pengetahuan, dan kepedulian terhadap perubahan iklim, SMA Negeri 9 Balikpapan menggelar Workshop Climate Change Education bersama praktisi lingkungan di kawasan IKN.','<p>Sebagai langkah strategis dalam meningkatkan wawasan, pengetahuan, dan kepedulian terhadap perubahan iklim, <strong>SMA Negeri 9 Balikpapan</strong> sukses menggelar kegiatan <em>Workshop Climate Change Education</em> di kawasan Ibu Kota Nusantara (IKN).</p><p>Kegiatan ini diikuti oleh perwakilan guru, pengurus OSIS, dan duta Adiwiyata sekolah. Para peserta mendapatkan materi praktis mengenai konservasi keanekaragaman hayati Kalimantan, pengelolaan sampah zero waste, serta integrasi pendidikan iklim dalam proyek P5 Kurikulum Merdeka.</p><p>Kepala SMA Negeri 9 Balikpapan menyampaikan bahwa kolaborasi ini sejalan dengan visi sekolah sebagai <em>The Botanical Garden Leadership School</em>.</p>','post',1,'Berita,Adiwiyata,Sekilas Info','assets/img/news-default.svg',2,'published',328,'2026-12-03 10:30:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(7,'Guru dan Tenaga Kependidikan SMAN 9 Balikpapan Raih Penghargaan GTK Awards Kalimantan Timur 2026','penghargaan-gtk-awards-kaltim-2026','Prestasi membanggakan kembali diraih civitas akademika SMA Negeri 9 Balikpapan dalam ajang Kaltim GTK Awards 2026 kategori inovasi pembelajaran digital dan lingkungan.','<p>Prestasi membanggakan kembali ditorehkan oleh jajaran pendidik dan tenaga kependidikan SMA Negeri 9 Balikpapan pada ajang <strong>Kaltim GTK Awards 2026</strong> yang diselenggarakan oleh Dinas Pendidikan dan Kebudayaan Provinsi Kalimantan Timur.</p><p>Inovasi pembelajaran kolaboratif berbasis kebun botani sekolah dan integrasi literasi digital berhasil memukau dewan juri. Pencapaian ini diharapkan menjadi inspirasi bagi seluruh warga sekolah untuk terus berkarya.</p>','post',4,'Berita,Prestasi,GTK','assets/img/news-default.svg',1,'published',274,'2026-11-25 14:15:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(8,'Upacara Peringatan HUT Kemerdekaan RI ke-81 Berlangsung Khidmat di Lapangan SMAN 9 Balikpapan','upacara-hut-ri-81-sman9-balikpapan','Seluruh guru, staf tata usaha, dan peserta didik mengikuti upacara bendera peringatan HUT RI ke-81 dengan penuh semangat kebangsaan dan kedisiplinan.','<p>SMA Negeri 9 Balikpapan melaksanakan upacara peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-81 di lapangan utama sekolah dengan penuh khidmat.</p><p>Pasukan Pengibar Bendera (Paskibra) SMAN 9 Balikpapan tampil memukau menjalankan tugas pengibaran Sang Saka Merah Putih. Acara dilanjutkan dengan penyerahan penghargaan bagi siswa berprestasi dan lomba kreativitas antar kelas.</p>','post',1,'Berita,Sekilas Info','assets/img/news-default.svg',2,'published',410,'2026-08-17 11:00:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(9,'Pengumuman Jadwal Daftar Ulang SPMB Tahun Pelajaran 2026/2027','pengumuman-daftar-ulang-spmb-2026','Informasi lengkap mengenai jadwal, persyaratan berkas, dan tata cara daftar ulang bagi calon peserta didik baru yang dinyatakan diterima melalui jalur SPMB 2026.','<p>Selamat kepada seluruh calon peserta didik baru yang telah dinyatakan <strong>DITERIMA</strong> di SMA Negeri 9 Balikpapan melalui Seleksi Penerimaan Murid Baru (SPMB) Tahun Pelajaran 2026/2027.</p><p>Harap mempersiapkan berkas berikut saat melakukan daftar ulang di aula sekolah:</p><ol><li>Bukti cetak hasil seleksi SPMB 2026.</li><li>Fotokopi Ijazah / Surat Keterangan Lulus yang dilegalisir.</li><li>Fotokopi Kartu Keluarga dan Akta Kelahiran.</li><li>Pas foto berwarna ukuran 3x4 sebanyak 4 lembar.</li></ol>','post',2,'Pengumuman,SPMB,Sekilas Info','assets/img/news-default.svg',1,'published',892,'2026-07-04 08:00:00','2026-12-17 13:54:00','2026-12-17 13:54:00'),
(10,'Hasil Seleksi SPMB 2026 Tahap II Jalur Domisili dan Prestasi Resmi Diumumkan','hasil-seleksi-spmb-2026-tahap-2','Calon peserta didik baru dapat mengecek hasil seleksi SPMB 2026 Tahap II secara daring melalui portal resmi sekolah maupun papan pengumuman.','<p>Panitia SPMB SMA Negeri 9 Balikpapan mengumumkan hasil seleksi Tahap II untuk jalur domisili, afirmasi, dan prestasi akademik/non-akademik.</p><p>Peserta didik yang dinyatakan lolos diwajibkan mengikuti tahapan verifikasi berkas dan Masa Pengenalan Lingkungan Sekolah (MPLS) sesuai jadwal yang telah ditetapkan.</p>','post',2,'Pengumuman,SPMB','assets/img/news-default.svg',1,'published',765,'2026-06-28 09:00:00','2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotes`
--

DROP TABLE IF EXISTS `quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `quote_text` text NOT NULL,
  `author_name` varchar(120) NOT NULL DEFAULT 'Anonim',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotes`
--

LOCK TABLES `quotes` WRITE;
/*!40000 ALTER TABLE `quotes` DISABLE KEYS */;
INSERT INTO `quotes` VALUES
(1,'Agama tanpa ilmu pengetahuan adalah buta. Dan ilmu pengetahuan tanpa agama adalah lumpuh.','Albert Einstein',1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'Pendidikan adalah senjata paling ampuh yang dapat kamu gunakan untuk mengubah dunia.','Nelson Mandela',1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(3,'Ing ngarso sung tulodo, ing madyo mangun karso, tut wuri handayani.','Ki Hajar Dewantara',1,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `quotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(40) NOT NULL DEFAULT 'general',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'school_name','SMA NEGERI 9 BALIKPAPAN','general','2026-12-17 13:54:00'),
(2,'school_tagline','Where Tomorrow\'s Leaders Come Together','general','2026-12-17 13:54:00'),
(3,'school_npsn','30404584','general','2026-12-17 13:54:00'),
(4,'school_accreditation','A (Unggul)','general','2026-12-17 13:54:00'),
(5,'school_logo','assets/img/logo-sman9.svg','general','2026-12-17 13:54:00'),
(6,'school_address','Jl. Soekarno Hatta Km. 16,5 Kel. Karang Joang, Kec. Balikpapan Utara, Kota Balikpapan, Kalimantan Timur','contact','2026-12-17 13:54:00'),
(7,'school_phone','(0542) 860099','contact','2026-12-17 13:54:00'),
(8,'school_email','taruna.adiwiyata@gmail.com','contact','2026-12-17 13:54:00'),
(9,'principal_name','Hj. Dayang Suriani, M.Pd., M.MPd.','principal','2026-12-17 13:54:00'),
(10,'principal_title','Kepala Sekolah','principal','2026-12-17 13:54:00'),
(11,'principal_photo','assets/img/kepala-sekolah.svg','principal','2026-12-17 13:54:00'),
(12,'principal_excerpt','Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di website resmi SMA Negeri 9 Balikpapan, The Botanical Garden Leadership School. Melalui media digital ini kami berkomitmen menghadirkan informasi pendidikan yang transparan, cepat, dan inspiratif.','principal','2026-12-17 13:54:00'),
(13,'principal_welcome','<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera untuk kita semua.</p><p>Puji syukur ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya sehingga website resmi <strong>SMA Negeri 9 Balikpapan</strong> hadir sebagai jendela informasi bagi seluruh civitas akademika, orang tua peserta didik, alumni, dan masyarakat luas.</p><p>Sebagai <em>The Botanical Garden Leadership School</em> yang berakreditasi A dan menerapkan Kurikulum Merdeka, SMA Negeri 9 Balikpapan terus berinovasi dalam membentuk generasi muda yang beriman, berkarakter kepemimpinan, unggul dalam prestasi akademik maupun non-akademik, serta peduli terhadap kelestarian lingkungan hidup.</p><p>Semoga kehadiran portal ini dapat mempererat sinergi antara sekolah, orang tua, dan masyarakat. Terima kasih.</p><p>Wassalamu\'alaikum Warahmatullahi Wabarakatuh.</p>','principal','2026-12-17 13:54:00'),
(14,'social_facebook','https://facebook.com','social','2026-12-17 13:54:00'),
(15,'social_instagram','https://instagram.com','social','2026-12-17 13:54:00'),
(16,'social_youtube','https://youtube.com','social','2026-12-17 13:54:00'),
(17,'footer_copyright','Copyright © 2020 - 2026 SMA NEGERI 9 BALIKPAPAN. All rights reserved.','general','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sliders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(5) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_text` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
INSERT INTO `sliders` VALUES
(1,'Struktur Organisasi SMA Negeri 9 Balikpapan','Sinergi Pimpinan, Pendidik, dan Tenaga Kependidikan SMA Negeri 9 Balikpapan','assets/img/slider-1.svg','/read/profil',1,1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'The Botanical Garden Leadership School','Sekolah Adiwiyata Mandiri • Akreditasi A • Kurikulum Merdeka','assets/img/slider-2.svg','/read/visi-dan-misi',2,1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_posts`
--

DROP TABLE IF EXISTS `social_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_posts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `platform` enum('Instagram','TikTok','Facebook','YouTube') NOT NULL DEFAULT 'Instagram',
  `title` varchar(180) NOT NULL,
  `post_url` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `posted_at` date DEFAULT NULL,
  `author_id` int(11) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_is_active` (`platform`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_posts`
--

LOCK TABLES `social_posts` WRITE;
/*!40000 ALTER TABLE `social_posts` DISABLE KEYS */;
INSERT INTO `social_posts` VALUES
(1,'Instagram','Aksi Penanaman Pohon Adiwiyata Botanical Garden School','https://www.instagram.com/sman9balikpapan/','assets/img/slider-2.svg','Dokumentasi kegiatan penghijauan dan edukasi lingkungan hidup bersama duta Adiwiyata SMA Negeri 9 Balikpapan.','2026-12-05',1,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
(2,'TikTok','Keseruan Class Meeting & Pentas Seni Pelajar SMAN 9 Balikpapan','https://www.tiktok.com/@sman9balikpapan','assets/img/news-default.svg','Cuplikan video pendek kreativitas ekstrakurikuler, seni tari, dan semangat kolaborasi siswa SMAN 9 Balikpapan.','2026-12-04',1,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
(3,'Instagram','Apresiasi Prestasi Guru & Murid Berprestasi Tingkat Provinsi','https://www.instagram.com/sman9balikpapan/','assets/img/slider-1.svg','Selamat kepada Bapak/Ibu Guru dan siswa-siswi SMAN 9 Balikpapan atas raihan prestasi membanggakan tahun 2026.','2026-12-01',1,1,'2026-12-17 13:54:02','2026-12-17 13:54:02'),
(4,'TikTok','Tour Singkat Botanical Library & Fasilitas Kampus Hijau SMAN 9','https://www.tiktok.com/@sman9balikpapan','assets/img/slider-2.svg','Mengintip suasana asri perpustakaan Botanical Library dan ruang belajar terbuka SMA Negeri 9 Balikpapan.','2026-11-28',1,1,'2026-12-17 13:54:02','2026-12-17 13:54:02');
/*!40000 ALTER TABLE `social_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `email` varchar(120) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','admin@sman9-bpp.sch.id','Administrator Utama','$2y$12$AMPCCa3nz6CY04quigMXceEFaFMY1lnPUE0ZwrKFuBX9jnF6S8Kc2','admin',1,NULL,NULL,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'pengelola','pengelola@sman9-bpp.sch.id','Pengelola Web & Humas','$2y$12$YV5dJvJy7b4L/DXHgM8Rn.uPyUDheqBOcTwduhCQt1qCFNQHY8iN.','editor',1,NULL,NULL,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `videos` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `youtube_id` varchar(40) NOT NULL,
  `description` text DEFAULT NULL,
  `author_id` int(11) unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `videos_author_id_foreign` (`author_id`),
  CONSTRAINT `videos_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
INSERT INTO `videos` VALUES
(1,'Profil SMA Negeri 9 Balikpapan - The Botanical Garden Leadership School','2AYRAsqoNhU','Video profil resmi dan kegiatan unggulan SMA Negeri 9 Balikpapan.',1,1,'2026-12-17 13:54:00','2026-12-17 13:54:00'),
(2,'Dokumentasi Kegiatan Siswa & Adiwiyata SMAN 9 Balikpapan','dLu7Np15khA','Rangkaian dokumentasi kegiatan lingkungan dan prestasi peserta didik.',2,1,'2026-12-17 13:54:00','2026-12-17 13:54:00');
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 13:54:03
