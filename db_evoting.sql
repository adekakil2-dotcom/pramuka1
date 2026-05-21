/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.2.2-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: db_evoting
-- ------------------------------------------------------
-- Server version	12.2.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `angkatan`
--

DROP TABLE IF EXISTS `angkatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `angkatan` (
  `id_angkatan` int(11) NOT NULL AUTO_INCREMENT,
  `angkatan_ke` varchar(50) NOT NULL,
  PRIMARY KEY (`id_angkatan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `angkatan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `angkatan` WRITE;
/*!40000 ALTER TABLE `angkatan` DISABLE KEYS */;
INSERT INTO `angkatan` VALUES
(1,'Angkatan 11'),
(2,'Angkatan 12'),
(3,'Angkatan 13');
/*!40000 ALTER TABLE `angkatan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `calon`
--

DROP TABLE IF EXISTS `calon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `calon` (
  `id_calon` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(128) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `video` varchar(128) NOT NULL,
  `foto` varchar(128) NOT NULL,
  `motto` text NOT NULL,
  PRIMARY KEY (`id_calon`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calon`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `calon` WRITE;
/*!40000 ALTER TABLE `calon` DISABLE KEYS */;
INSERT INTO `calon` VALUES
(1,'Muhammad Gibran Al-Albar','XI SMK','Menjadikan pramuka ambalan panji satria wibawa sebagai ekstrakurikuler yang diminati serta memberikan dampak positif bagi seluruh anggota.','1. Menjadikan suasana latihan lebih menarik\n2. Menginovasi seluruh anggota dengan kemampuan dan pengetahuan yang saya miliki\n3. Menumbuhkan rasa kekeluargaan dan etika antar anggota\n4. Meningkatkan partisipasi jikala ada event atau kegiatan kegiatan lainnya','gibran.mp4','gibran.jpg','Tangguh dalam Aksi, Santun dalam Etika.'),
(2,'Deby Eka Putri Winata','XI SMK','Mewujudkan pramuka amabalan panji satria wibawa yang berkedisiplinan tinggi,Solid, kreatif, berkarakter dan berjiwa kepemimpinan serta mampu berpegang teguh terhadap tri satya dan dasa darma dengan berlandaskan nilai luhur pancasila.','1.Menjalin kekompakan dan mempererat tali persaudaraan antar anggota\n2.Meningkatkan kualitas kegiatan ambalan melalui program yang terarah dan bermanfaat.\n3.Menanamkan kedisiplinan dalam latihan, kegiatan dan kehidupan sehari-hari.\n4.memberikan wadah untuk menampung aspirasi Anggota seluruh pramuka.','deby.mp4','Deby.jpg','Tangguh dalam Aksi, Santun dalam Etika.'),
(3,'Abin Ilham Ramadani','X DKV','visi saya yaitu menjadikan pramuka panji satria wibawa sebagai organisasi pembentukan disiplin, kreatif, tanggung jawab serta berakhlak islami dengan berlandaskan nilai-nilai kepramukaan.','1.Menumbuhkan semangat kedisiplinan dan tanggung jawab dalam setiap kegiatan ambalan\n2.mengasah kreatifitas anggota melalui kegiatan yang inovatif.\n3.menanamkan nilai keagamaan dan akhlak islami di setiap kegiatan Pramuka.\n4.mengoptimalkan peran pramuka sebagai wadah pengabdian diri di masyarakat.','Abin.mp4','Abin.jpg','Tangguh dalam Aksi, Santun dalam Etika.');
/*!40000 ALTER TABLE `calon` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `hasil_vote`
--

DROP TABLE IF EXISTS `hasil_vote`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hasil_vote` (
  `id_vote` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_calon` int(11) NOT NULL,
  `ip_address` varchar(50) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_vote`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hasil_vote`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `hasil_vote` WRITE;
/*!40000 ALTER TABLE `hasil_vote` DISABLE KEYS */;
INSERT INTO `hasil_vote` VALUES
(3,16,1,'127.0.0.1','2026-05-20 09:04:51'),
(4,57,2,'127.0.0.1','2026-05-21 01:00:18'),
(5,56,3,'127.0.0.1','2026-05-21 01:02:10');
/*!40000 ALTER TABLE `hasil_vote` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_angkatan` int(11) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'OFF',
  `keterangan` varchar(20) NOT NULL DEFAULT 'BELUM',
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES
(1,'ilham','6210',13,'ON','BELUM'),
(2,'cleo_putri_amanda','0710',13,'ON','BELUM'),
(3,'nasirotul_maisyaroh','1110',13,'ON','BELUM'),
(4,'ezza_athiyah','6410',13,'ON','BELUM'),
(5,'alexandri_novan','5109',13,'ON','BELUM'),
(6,'rohma_marsel_oktavia','2009',13,'ON','BELUM'),
(7,'hazhinatul_azmaniyyeh','5909',13,'ON','BELUM'),
(8,'febri','1310',13,'ON','BELUM'),
(9,'safa_nurul_hanifa','8610',13,'ON','BELUM'),
(10,'fanisa_shiva_unay_zahroya','8310',13,'ON','BELUM'),
(11,'nabila_trisia_putri','3210',13,'ON','BELUM'),
(12,'sasikirana_sakya_widyadhana','4009',13,'ON','BELUM'),
(13,'destya_regina_putri','9209',13,'ON','BELUM'),
(14,'nadia_nuri_agustin','7109',13,'ON','BELUM'),
(15,'ahmad_riyan_ardiansyah','1310',13,'ON','BELUM'),
(16,'anggun_putri_cahyani','2410',13,'ON','BELUM'),
(17,'tasya_nor_ahnaini','4310',13,'ON','BELUM'),
(18,'mahlida_tiana_putri','7509',13,'ON','BELUM'),
(19,'siti_maryam','7709',13,'ON','BELUM'),
(20,'moh_miftahul_arifin','8310',13,'ON','BELUM'),
(21,'maulidina_kristin_ayu_febrianti','3210',13,'ON','BELUM'),
(22,'indri_dwi_azahro','3009',13,'ON','BELUM'),
(23,'febiola_vensa_pramitha_putri','6209',13,'ON','BELUM'),
(24,'prisma_suryaning_hati','0510',13,'ON','BELUM'),
(25,'muh_gibran_al_albar','1609',13,'ON','BELUM'),
(26,'deby_eka_putri_winata','4110',13,'ON','BELUM'),
(27,'abin_ilham_ramadani','9909',13,'ON','BELUM'),
(28,'maulidatus_safira','6310',13,'ON','BELUM'),
(29,'aisyah_putri','0410',13,'ON','BELUM'),
(30,'novi_tri_wulandari','1909',13,'ON','BELUM'),
(31,'putri_ayu_nur_ainy','3011',13,'ON','BELUM'),
(32,'nurur_rohmah','0711',13,'ON','BELUM'),
(33,'oktavia_lailatul_janah','8310',13,'ON','BELUM'),
(34,'ahmad_muzakki_a','9110',13,'ON','BELUM'),
(35,'risky_febrian','9209',13,'ON','BELUM'),
(36,'davina_rahel_n_p','3110',13,'ON','BELUM'),
(37,'nur_syfa_a','1110',13,'ON','BELUM'),
(38,'Bunda_farin','bunda_101014',NULL,'ON','BELUM'),
(39,'meyyisenaa','024822117',NULL,'ON','BELUM'),
(40,'arinkara','29122025',NULL,'ON','BELUM'),
(41,'fafar','27092017',NULL,'ON','BELUM'),
(42,'Tasya_Alya_Irnanda','120808',1,'ON','BELUM'),
(43,'Rifa_Permata_Sari','011110',1,'ON','BELUM'),
(44,'M_Faakhri_Nadif_Akhmariansyah','030609',1,'ON','BELUM'),
(45,'Jilhan_Farera_Negara_NR','060708',1,'ON','BELUM'),
(46,'Aura_Nanda_Ratu_Safira','041108',1,'ON','BELUM'),
(47,'Dwi_Andika_Pratama','041208',1,'ON','BELUM'),
(48,'Rindiayu_Arif_Rahman','210709',1,'ON','BELUM'),
(49,'Moch_Gofayatul_Mifta','140609',1,'ON','BELUM'),
(50,'Afira_Nazwa_Rahmatillah','250309',1,'ON','BELUM'),
(51,'Heni_Taqqiyah','251208',1,'ON','BELUM'),
(52,'Nur_Izzah_Amalia','020408',1,'ON','BELUM'),
(53,'Sabela_Putri','111108',1,'ON','BELUM'),
(54,'Faizal_Hairil_Rahman','240507',1,'ON','BELUM'),
(55,'Kefin_Febrian','190209',1,'ON','BELUM'),
(56,'Bayu_Maulidasuki','030309',1,'ON','BELUM'),
(57,'M_Syauqi_Ismail','000000',1,'ON','BELUMs');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-05-21  8:13:24
