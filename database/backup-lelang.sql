/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.9-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: siswa
-- ------------------------------------------------------
-- Server version	10.11.9-MariaDB-ubu2204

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
-- Table structure for table `tb_level`
--

DROP TABLE IF EXISTS `tb_level`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_level` (
  `id_level` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `level` enum('administrator','petugas') NOT NULL,
  PRIMARY KEY (`id_level`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_level`
--

LOCK TABLES `tb_level` WRITE;
/*!40000 ALTER TABLE `tb_level` DISABLE KEYS */;
INSERT INTO `tb_level` VALUES
(1,'administrator'),
(2,'petugas');
/*!40000 ALTER TABLE `tb_level` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_petugas`
--

DROP TABLE IF EXISTS `tb_petugas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_petugas` (
  `id_petugas` int(11) NOT NULL AUTO_INCREMENT,
  `nama_petugas` varchar(25) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_level` tinyint(3) unsigned NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_petugas`),
  UNIQUE KEY `tb_petugas_username_unique` (`username`),
  KEY `tb_petugas_id_level_foreign` (`id_level`),
  CONSTRAINT `tb_petugas_id_level_foreign` FOREIGN KEY (`id_level`) REFERENCES `tb_level` (`id_level`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_petugas`
--

LOCK TABLES `tb_petugas` WRITE;
/*!40000 ALTER TABLE `tb_petugas` DISABLE KEYS */;
INSERT INTO `tb_petugas` VALUES
(1,'Administrator','admin','$2y$12$NO0wBKuQqAnaAWOQJ3WyRO6vrMeq.3Pq7vvmb7jO736oluH/8u7aG',1,NULL,NULL,NULL),
(2,'Petugas Satu','petugas1','$2y$12$N80l3vjfaNb9f3RT9..Tfe.2s3i11RBrReXObODEEPZON1BafNViC',2,NULL,NULL,NULL);
/*!40000 ALTER TABLE `tb_petugas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_masyarakat`
--

DROP TABLE IF EXISTS `tb_masyarakat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_masyarakat` (
  `id_user` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(25) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `blocked_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `tb_masyarakat_username_unique` (`username`),
  UNIQUE KEY `tb_masyarakat_email_unique` (`email`),
  KEY `tb_masyarakat_is_blocked_index` (`is_blocked`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_masyarakat`
--

LOCK TABLES `tb_masyarakat` WRITE;
/*!40000 ALTER TABLE `tb_masyarakat` DISABLE KEYS */;
INSERT INTO `tb_masyarakat` VALUES
(1,'Budi Santoso','budi','$2y$12$B7fVmm592sLJ3VAEs60X/em9TiMnOjJalTnnYbUEVecdoR2EereDm','budi@example.com',NULL,'2026-05-26 13:34:36','2026-05-26 13:34:36',0,NULL),
(2,'Siti Rahmawati','siti','$2y$12$rjky2CESMIluH2xWoTdrJuUr9P8OOOne4RxyioFJ4YIhF1tJJRNY.','siti@example.com',NULL,'2026-05-26 13:34:37','2026-05-26 13:34:37',0,NULL),
(3,'Ahmad Hidayat','ahmad','$2y$12$4Hlpvfdry.lr9k8QeMVhA.VzGMX3olqJWwVKMHUIKpAHObcEc5aCS','ahmad@example.com',NULL,'2026-05-26 13:34:37','2026-05-26 13:34:37',0,NULL),
(4,'Dewi Lestari','dewi','$2y$12$vT5CXyKQrb0O3hW1sNdOBuxpNXrMmObVbzypDMkULfm8P848ei7.S','dewi@example.com',NULL,'2026-05-26 13:34:37','2026-05-26 13:34:37',0,NULL),
(5,'Rudi Hartono','rudi','$2y$12$yigt95K1Jt53vWsqUaH20eRt09/CcPSGKJR2DenaqtYzcuSY5fjw6','rudi@example.com',NULL,'2026-05-26 13:34:37','2026-05-26 13:34:37',0,NULL),
(6,'pratama wahyuadi saputra','petugas1','$2y$12$u4u6fA1aVfLjnc7gUZv/R.DzvyPgJCElBmy5k1imQ2JWX2XYNGFDq','pratama27649@gmail.com',NULL,'2026-05-26 13:36:42','2026-05-26 13:36:42',0,NULL);
/*!40000 ALTER TABLE `tb_masyarakat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_barang`
--

DROP TABLE IF EXISTS `tb_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_barang` (
  `id_barang` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(100) NOT NULL,
  `tgl` date NOT NULL,
  `harga_awal` bigint(20) NOT NULL,
  `deskripsi_barang` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_barang`
--

LOCK TABLES `tb_barang` WRITE;
/*!40000 ALTER TABLE `tb_barang` DISABLE KEYS */;
INSERT INTO `tb_barang` VALUES
(1,'Vintage Vespa Sprint 1968','2025-04-01',15000000,'Vespa Sprint tahun 1968, kondisi original, mesin masih sehat. Cocok untuk kolektor.',NULL,'2026-05-26 13:34:36','2026-05-26 13:34:36'),
(2,'Lukisan Affandi \"Matahari\"','2025-04-05',50000000,'Lukisan karya maestro Affandi, bertanda tangan asli, ukuran 100x120 cm.',NULL,'2026-05-26 13:34:36','2026-05-26 13:34:36'),
(3,'Sepeda Gunung Polygon Xtrada 6','2025-04-10',8500000,'Sepeda gunung Polygon Xtrada 6, tahun 2023, frame aluminium, kondisi 90%.',NULL,'2026-05-26 13:34:36','2026-05-26 13:34:36'),
(4,'lukisan pratama','2026-05-26',1000000,'barang hanya ada 1 dan kualitas terbaik','barang/VG9ocfRgujzp0lMtZ7PT9h7nquqoO2So5yAQrwqZ.png','2026-05-26 13:35:49','2026-05-26 13:35:49');
/*!40000 ALTER TABLE `tb_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_lelang`
--

DROP TABLE IF EXISTS `tb_lelang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_lelang` (
  `id_lelang` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_barang` bigint(20) unsigned NOT NULL,
  `tgl_lelang` date NOT NULL,
  `harga_akhir` bigint(20) NOT NULL,
  `id_user` bigint(20) unsigned DEFAULT NULL,
  `id_petugas` int(11) NOT NULL,
  `status` enum('dibuka','ditutup') NOT NULL DEFAULT 'dibuka',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_lelang`),
  KEY `tb_lelang_id_user_foreign` (`id_user`),
  KEY `tb_lelang_id_petugas_foreign` (`id_petugas`),
  KEY `tb_lelang_id_barang_status_index` (`id_barang`,`status`),
  CONSTRAINT `tb_lelang_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `tb_barang` (`id_barang`),
  CONSTRAINT `tb_lelang_id_petugas_foreign` FOREIGN KEY (`id_petugas`) REFERENCES `tb_petugas` (`id_petugas`),
  CONSTRAINT `tb_lelang_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_masyarakat` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_lelang`
--

LOCK TABLES `tb_lelang` WRITE;
/*!40000 ALTER TABLE `tb_lelang` DISABLE KEYS */;
INSERT INTO `tb_lelang` VALUES
(1,1,'2025-04-02',17500000,1,1,'ditutup','2025-04-02 09:00:00','2025-04-02 12:00:00'),
(2,2,'2025-04-28',55000000,4,2,'dibuka','2025-04-28 08:00:00','2025-04-28 10:30:00'),
(3,4,'2026-05-26',2000000,6,2,'ditutup','2026-05-26 13:36:23','2026-05-26 13:39:38');
/*!40000 ALTER TABLE `tb_lelang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `history_lelang`
--

DROP TABLE IF EXISTS `history_lelang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `history_lelang` (
  `id_history` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_lelang` bigint(20) unsigned NOT NULL,
  `id_barang` bigint(20) unsigned NOT NULL,
  `id_user` bigint(20) unsigned NOT NULL,
  `penawaran_harga` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_history`),
  KEY `history_lelang_id_barang_foreign` (`id_barang`),
  KEY `history_lelang_id_user_foreign` (`id_user`),
  KEY `history_lelang_id_lelang_created_at_index` (`id_lelang`,`created_at`),
  CONSTRAINT `history_lelang_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `tb_barang` (`id_barang`),
  CONSTRAINT `history_lelang_id_lelang_foreign` FOREIGN KEY (`id_lelang`) REFERENCES `tb_lelang` (`id_lelang`) ON DELETE CASCADE,
  CONSTRAINT `history_lelang_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_masyarakat` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `history_lelang`
--

LOCK TABLES `history_lelang` WRITE;
/*!40000 ALTER TABLE `history_lelang` DISABLE KEYS */;
INSERT INTO `history_lelang` VALUES
(1,1,1,2,15500000,'2025-04-02 09:15:00'),
(2,1,1,3,16000000,'2025-04-02 09:30:00'),
(3,1,1,1,16500000,'2025-04-02 10:00:00'),
(4,1,1,2,17000000,'2025-04-02 10:30:00'),
(5,1,1,1,17500000,'2025-04-02 11:00:00'),
(6,2,2,1,52000000,'2025-04-28 08:30:00'),
(7,2,2,5,53500000,'2025-04-28 09:00:00'),
(8,2,2,4,55000000,'2025-04-28 10:00:00'),
(9,3,4,6,2000000,'2026-05-26 13:36:55');
/*!40000 ALTER TABLE `history_lelang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_transaksi`
--

DROP TABLE IF EXISTS `tb_transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_transaksi` (
  `id_transaksi` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `id_lelang` bigint(20) unsigned NOT NULL,
  `id_user` bigint(20) unsigned NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `payment_link` varchar(500) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_deadline` timestamp NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`),
  UNIQUE KEY `tb_transaksi_order_id_unique` (`order_id`),
  KEY `tb_transaksi_id_lelang_foreign` (`id_lelang`),
  KEY `tb_transaksi_id_user_foreign` (`id_user`),
  KEY `tb_transaksi_verified_by_foreign` (`verified_by`),
  KEY `tb_transaksi_status_index` (`status`),
  KEY `tb_transaksi_payment_deadline_index` (`payment_deadline`),
  KEY `tb_transaksi_status_payment_deadline_index` (`status`,`payment_deadline`),
  CONSTRAINT `tb_transaksi_id_lelang_foreign` FOREIGN KEY (`id_lelang`) REFERENCES `tb_lelang` (`id_lelang`),
  CONSTRAINT `tb_transaksi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_masyarakat` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `tb_transaksi_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `tb_petugas` (`id_petugas`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_transaksi`
--

LOCK TABLES `tb_transaksi` WRITE;
/*!40000 ALTER TABLE `tb_transaksi` DISABLE KEYS */;
INSERT INTO `tb_transaksi` VALUES
(1,NULL,NULL,1,1,17500000.00,'pending',NULL,'manual','2026-05-27 13:34:37',NULL,NULL,NULL,NULL,'2026-05-26 13:34:37','2026-05-26 13:34:37'),
(2,'LELANG-3-1779802778','e0341561-9f38-4d1e-89c9-25d04678dbd8',3,6,2000000.00,'paid',NULL,'midtrans','2026-05-27 13:39:38','2026-05-26 13:41:09',NULL,NULL,NULL,'2026-05-26 13:39:38','2026-05-26 13:41:09');
/*!40000 ALTER TABLE `tb_transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_email_logs`
--

DROP TABLE IF EXISTS `tb_email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_email_logs` (
  `id_log` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint(20) unsigned DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `email_type` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `status` enum('sent','failed','queued') NOT NULL DEFAULT 'queued',
  `error_message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `tb_email_logs_id_transaksi_foreign` (`id_transaksi`),
  KEY `tb_email_logs_status_index` (`status`),
  KEY `tb_email_logs_email_type_index` (`email_type`),
  CONSTRAINT `tb_email_logs_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `tb_transaksi` (`id_transaksi`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_email_logs`
--

LOCK TABLES `tb_email_logs` WRITE;
/*!40000 ALTER TABLE `tb_email_logs` DISABLE KEYS */;
INSERT INTO `tb_email_logs` VALUES
(1,2,'pratama27649@gmail.com','pratama wahyuadi saputra','winner','Selamat! Anda Memenangkan Lelang lukisan pratama','sent',NULL,NULL,'2026-05-26 13:39:42','2026-05-26 13:39:42');
/*!40000 ALTER TABLE `tb_email_logs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-26 13:59:52
