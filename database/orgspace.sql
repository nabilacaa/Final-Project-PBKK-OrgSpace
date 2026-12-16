-- OrgSpace - Student Organization Management
-- Import: buat database "orgspace" lalu import file ini (phpMyAdmin / mysql -u root orgspace < orgspace.sql)

/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `anggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `program_kerja_id` int(10) unsigned NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL DEFAULT 'pengeluaran',
  `kategori` varchar(50) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` decimal(14,2) NOT NULL,
  `tanggal` date NOT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `anggaran_program_kerja_id_foreign` (`program_kerja_id`),
  KEY `anggaran_created_by_foreign` (`created_by`),
  CONSTRAINT `anggaran_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `anggaran_program_kerja_id_foreign` FOREIGN KEY (`program_kerja_id`) REFERENCES `program_kerja` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `anggaran` WRITE;
/*!40000 ALTER TABLE `anggaran` DISABLE KEYS */;
INSERT INTO `anggaran` VALUES
(1,1,'pengeluaran','Konsumsi','Konsumsi peserta LKMM',1200000.00,'2026-02-10',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(2,1,'pengeluaran','Perlengkapan','Cetak modul dan ID card',650000.00,'2026-02-05',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(3,1,'pemasukan','Dana Himpunan','Pencairan dana kegiatan',3500000.00,'2026-01-20',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(4,2,'pengeluaran','Konsumsi','Snack sesi mentoring',300000.00,'2026-03-15',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(5,3,'pengeluaran','Transportasi','Sewa bus kunjungan',2500000.00,'2026-05-10',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(6,4,'pengeluaran','Narasumber','Honor pemateri workshop',750000.00,'2026-04-10',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(7,4,'pengeluaran','Konsumsi','Makan siang peserta',900000.00,'2026-04-10',1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(8,6,'pengeluaran','Sewa Tempat','Sewa ruang raker',800000.00,'2026-01-03',1,'2026-12-16 08:22:58','2026-12-16 08:22:58');
/*!40000 ALTER TABLE `anggaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `departemen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `departemen` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `singkatan` varchar(20) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `singkatan` (`singkatan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `departemen` WRITE;
/*!40000 ALTER TABLE `departemen` DISABLE KEYS */;
INSERT INTO `departemen` VALUES
(1,'Badan Pengurus Harian','BPH','Pengurus inti organisasi.','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(2,'Pengembangan Sumber Daya Mahasiswa','PSDM','Kaderisasi dan pengembangan anggota.','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(3,'Hubungan Luar','HUBLU','Relasi dengan pihak eksternal.','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(4,'Riset dan Teknologi','RISTEK','Pelatihan dan pengembangan teknologi.','2026-12-16 08:22:58','2026-12-16 08:22:58');
/*!40000 ALTER TABLE `departemen` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(2,'2026-12-16-000001','App\\Database\\Migrations\\CreateOrgspaceTables','default','App',1797384178,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `presensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rapat_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL DEFAULT 'hadir',
  `keterangan` varchar(255) DEFAULT NULL,
  `waktu_presensi` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rapat_id_user_id` (`rapat_id`,`user_id`),
  KEY `presensi_user_id_foreign` (`user_id`),
  CONSTRAINT `presensi_rapat_id_foreign` FOREIGN KEY (`rapat_id`) REFERENCES `rapat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `presensi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `presensi` WRITE;
/*!40000 ALTER TABLE `presensi` DISABLE KEYS */;
INSERT INTO `presensi` VALUES
(1,1,1,'hadir',NULL,'2026-12-16 08:22:58'),
(2,1,2,'hadir',NULL,'2026-12-16 08:22:58'),
(3,1,3,'hadir',NULL,'2026-12-16 08:22:58'),
(4,1,4,'izin',NULL,'2026-12-16 08:22:58'),
(5,1,5,'hadir',NULL,'2026-12-16 08:22:58'),
(6,1,6,'hadir',NULL,'2026-12-16 08:22:58'),
(7,1,7,'sakit',NULL,'2026-12-16 08:22:58'),
(8,1,8,'hadir',NULL,'2026-12-16 08:22:58'),
(9,2,2,'hadir',NULL,'2026-12-16 08:22:58'),
(10,2,4,'hadir',NULL,'2026-12-16 08:22:58'),
(11,2,5,'alpa',NULL,'2026-12-16 08:22:58'),
(12,3,3,'hadir',NULL,'2026-12-16 08:22:58'),
(13,3,7,'hadir',NULL,'2026-12-16 08:22:58'),
(14,3,8,'izin',NULL,'2026-12-16 08:22:58');
/*!40000 ALTER TABLE `presensi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `program_kerja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `program_kerja` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `departemen_id` int(10) unsigned NOT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `penanggung_jawab` int(10) unsigned DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `anggaran_rencana` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` enum('rencana','berjalan','selesai','batal') NOT NULL DEFAULT 'rencana',
  `progres` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_kerja_departemen_id_foreign` (`departemen_id`),
  KEY `program_kerja_penanggung_jawab_foreign` (`penanggung_jawab`),
  CONSTRAINT `program_kerja_departemen_id_foreign` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `program_kerja_penanggung_jawab_foreign` FOREIGN KEY (`penanggung_jawab`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `program_kerja` WRITE;
/*!40000 ALTER TABLE `program_kerja` DISABLE KEYS */;
INSERT INTO `program_kerja` VALUES
(1,2,'Latihan Kepemimpinan Dasar','Pelatihan kepemimpinan untuk anggota baru.',2,'2026-01-10','2026-02-15',3500000.00,'selesai',100,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(2,2,'Mentoring Akademik','Pendampingan belajar mata kuliah dasar.',2,'2026-03-01','2026-06-30',1500000.00,'berjalan',60,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(3,3,'Kunjungan Industri','Kunjungan ke perusahaan teknologi.',1,'2026-05-01','2026-05-20',5000000.00,'berjalan',40,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(4,4,'Workshop Web Development','Pelatihan CodeIgniter 4 untuk anggota.',3,'2026-04-05','2026-04-25',2000000.00,'selesai',100,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(5,4,'Hackathon Internal','Kompetisi pengembangan aplikasi 24 jam.',3,'2026-11-01','2026-12-20',4000000.00,'rencana',10,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(6,1,'Rapat Kerja Tahunan','Penyusunan program kerja satu periode.',1,'2026-01-02','2026-01-05',1000000.00,'selesai',100,'2026-12-16 08:22:58','2026-12-16 08:22:58');
/*!40000 ALTER TABLE `program_kerja` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rapat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rapat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `departemen_id` int(10) unsigned DEFAULT NULL,
  `program_kerja_id` int(10) unsigned DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `notulen` text DEFAULT NULL,
  `presensi_dibuka` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rapat_departemen_id_foreign` (`departemen_id`),
  KEY `rapat_program_kerja_id_foreign` (`program_kerja_id`),
  KEY `rapat_created_by_foreign` (`created_by`),
  CONSTRAINT `rapat_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `rapat_departemen_id_foreign` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `rapat_program_kerja_id_foreign` FOREIGN KEY (`program_kerja_id`) REFERENCES `program_kerja` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rapat` WRITE;
/*!40000 ALTER TABLE `rapat` DISABLE KEYS */;
INSERT INTO `rapat` VALUES
(1,1,6,'Rapat Kerja Pengurus','2026-01-03','09:00:00','Ruang Himpunan','Penetapan program kerja satu periode.',0,1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(2,2,1,'Persiapan LKMM Dasar','2026-01-08','19:00:00','Zoom','Pembagian panitia dan rundown.',0,1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(3,4,4,'Evaluasi Workshop Web','2026-04-27','16:00:00','Lab Pemrograman','Evaluasi materi dan peserta.',0,1,'2026-12-16 08:22:58','2026-12-16 08:22:58'),
(4,4,5,'Koordinasi Hackathon','2026-12-16','19:30:00','Ruang Himpunan',NULL,1,1,'2026-12-16 08:22:58','2026-12-16 08:22:58');
/*!40000 ALTER TABLE `rapat` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `nrp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pengurus','anggota') NOT NULL DEFAULT 'anggota',
  `departemen_id` int(10) unsigned DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nrp` (`nrp`),
  KEY `users_departemen_id_foreign` (`departemen_id`),
  CONSTRAINT `users_departemen_id_foreign` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin OrgSpace','5025240001','admin@orgspace.test','$2y$10$TzSt/tsthnSsxCrae5NhNuqSoojOC4qIcaO4KeMD7YGicvgrADtmO','admin',1,'Ketua Umum',2024,'0812240001','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(2,'Rina Pratiwi','5025240002','pengurus@orgspace.test','$2y$10$Mq5SKCY3v..I4OeTBnQMOO45oG.e4/eh38lQ9PmpwiRcxG40AeQ0i','pengurus',2,'Kepala Departemen',2024,'0812240002','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(3,'Bagas Saputra','5025240003','bagas@orgspace.test','$2y$10$XNetBB2MXJ6SNH0yD.pjAuJLRrcfJYu6T7xjSiTor79XKm66V1ebq','pengurus',4,'Kepala Departemen',2024,'0812240003','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(4,'Dimas Ardiansyah','5025240004','anggota@orgspace.test','$2y$10$dJkUpJfZ9L4cItMWH5dzN.SsnPd1UEp1SIzjYB1653e2UcNDtWGB2','anggota',2,'Staf',2025,'0812240004','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(5,'Salsa Maharani','5025240005','salsa@orgspace.test','$2y$10$r8PwSi2tXDPHCApSmzqzau.Wr8YeUl4rB/RxFEVGRaKN2vhaKDVr2','anggota',2,'Staf',2025,'0812240005','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(6,'Fajar Nugroho','5025240006','fajar@orgspace.test','$2y$10$CBBcSzdYAadT8ggfmaJlq.6glbkXEiSzG0nvH5qKkPThBkEWEohyu','anggota',3,'Staf',2025,'0812240006','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(7,'Putri Aulia','5025240007','putri@orgspace.test','$2y$10$nGVHMOWg13tJuaLePp5hOOJKnRfqdoJW8Co3ERIoJ/Beg6/egHvxS','anggota',4,'Staf',2025,'0812240007','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58'),
(8,'Yoga Pranata','5025240008','yoga@orgspace.test','$2y$10$wcV1ag7w9luCF02wmKR7weI9whvRcdpn515U1Gc11ZaiYYNDarTFC','anggota',4,'Staf',2025,'0812240008','aktif','2026-12-16 08:22:58','2026-12-16 08:22:58');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

