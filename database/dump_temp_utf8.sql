-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: poin_pelanggaran_siswa_xiirpl4
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `guru`
--

DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guru` (
  `kode_guru` char(8) NOT NULL,
  `nama_pengguna` varchar(100) DEFAULT NULL,
  `role` varchar(30) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(70) DEFAULT NULL,
  `aktif` enum('Y','N') DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `telp` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`kode_guru`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES ('0021.001','Drs. I Gusti Made Murjana, M.Pd.','Guru','made','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Kepala Sekolah','081805474228'),('0021.002','I Nyoman Sucana, M.Kom.','Wakasek','sucana','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Waka Kurikulum','08123650940'),('0021.003','Bagus Putu Eka Wijaya, S.Kom.','Guru','guseka','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Waka Kesiswaan','082146503026'),('0021.004','Dewa Made Indra Suarmika, S.Kom.','Guru','indra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Waka Sarana Prasarana','082237442222'),('0021.005','I Gede Pradipta Adi Nugraha, M.Kom.','Guru','dipta','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Waka Humas','087861863842'),('0021.006','I Gede Agung Abdi Prasetya, S.Ak.','Guru','abdi','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Komka AN','082247033088'),('0021.007','A.A Gede Putra Dwi Artajaya, S.Si., M.Kom.','Guru','artajaya','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Komka RPL','082247033044'),('0021.008','I Komang Arta Wijaya, M.Kom.','Guru','arta','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Komka DKV','082247033030'),('0021.009','I Made Sastrawan Adi Putra, S.Kom.','Guru','sastra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Komka TKJ','087837454455'),('0021.010','Ni Wayan Sri Arini, ST., M.Kom.','Guru','sriarini','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081338512340'),('0021.011','I Putu Urip Sutresna Mantra, S.Kom.','Guru','urip','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Ketua Lab','087862656412'),('0021.012','Ni Wayan Rumasni, S.Pd., M.Pd.','Guru','rum','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081338638999'),('0021.013','I Wayan Agus Wiranata, S.Pd.','Guru','wiranata','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082291355411'),('0021.014','Nyoman Hendra Adi Wijaya, S.Pd., M.Kom.','Guru','hendra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085738216181'),('0021.015','Dra. Ni Made Ayu Adnyani','Guru','ayuadnyani','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081238437877'),('0021.016','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','083114537674'),('0021.017','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','085738235218'),('0021.018','Putu Yenny Suryantari, S.Pd.','Guru','yenny','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081353285810'),('0021.019','I Gusti Ayu Sri Erna Dewi, SE.','Guru','erna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081220692219'),('0021.020','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081338401856'),('0021.021','Ida Ayu Indra Pratiwi, S.Sn.','Guru','dayuindra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081239588346'),('0021.022','I Wayan Sudarsa, S.Kom.','Guru','sudarsa','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081237896743'),('0021.023','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082247033088'),('0021.024','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082247033030'),('0021.025','I Putu Dedy Karsana, S.Pd.','Guru','dedy','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','08563769773'),('0021.026','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081238437877'),('0021.027','I Putu Agus Sujana Adi Putra, S.Pd.','Guru','gussujana','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081237896743'),('0021.028','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081933019479'),('0021.029','Drs. I Gusti Putu Tirta Yasa, M.Pd.','Guru','tirta','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081338401856'),('0021.030','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081220692219'),('0021.031','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081353285810'),('0021.032','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081338512340'),('0021.033','Ni Putu Anita Prahandari, S.Pd.','Guru','anita','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082146167817'),('0021.034','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081338638999'),('0021.035','I Kadek Yogi Mayudana, M.Pd.','Guru','yogi','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081933019479'),('0021.036','Luh Putu Ayu Desiani, S.Kom., MM.','Guru','desi','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081805474228'),('0021.037','I Kadek Puji Aksama, S.Pd.','Guru','aksama','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081933106676'),('0021.038','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082146503026'),('0021.039','Ida Gusti Ayu Rinjani, M.Pd.','Guru BK','anjani','$2y$10$L/11/fwOBwX3FJlyigeu.ehiLcZ1.cXX/ZugdZGP.fDSgHqWd25aK','Y','Guru BK XII','081999976038'),('0021.040','Ainul Mubsiroh, S.Pd.I, M.Pd.','Guru','ain','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082247033044'),('0021.041','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','087862656412'),('0021.042','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082237442222'),('0021.043','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','085953912558'),('0021.044','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','08563769773'),('0021.045','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','087863112233'),('0021.046','Masri Kagatanaribe, M.Pd.','Guru','masri','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085739990443'),('0021.047','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','087861863842'),('0021.048','Luh Putu Trisma Prabawati, S.Kom.','Guru','trisma','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083114537674'),('0021.049','Kadek Diah Kertiana, S.Kom.','Guru','diah','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082247033484'),('0021.050','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','08123650940'),('0021.051','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','083114537674'),('0021.052','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','085738235218'),('0021.053','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082146167817'),('0021.054','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081239588346'),('0021.055','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081338401856'),('0021.056','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','085738216181'),('0021.057','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','083834969500'),('0021.058','I Wayan Arik Sukariawan, S.Kom.','Guru','arik','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082247033088'),('0021.059','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082247033030'),('0021.060','I Putu Eka Mahendra, S.Kom.','Guru','eka','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085739990443'),('0021.061','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081238437877'),('0021.062','Bella Cintya Devi, S.Kom.','Guru','bella','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081999022333'),('0021.063','Darsusanto, S.Ag.','Guru','darsusanto','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081933019479'),('0021.064','I Gusti Made Gunawan, S.Pd.','Guru','gun','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','087837454455'),('0021.065','Ni Wayan Sriyaningsih, S.Sos.','Guru','anik','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081220692219'),('0021.066','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081353285810'),('0021.067','Nengah Dwi Rahayu, SE','Guru','dwirahayu','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081338512340'),('0021.068','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081933106676'),('0021.069','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081338638999'),('0021.070','Ni Putu Tirta Purnama Dewi, S.Pd','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081999022333'),('0021.071','Ni Nyoman Damayanti, S.Pd., M.Pd.','Guru','kotika','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081805474228'),('0021.072','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083117769593'),('0021.073','Ni Wayan Lina Valentine, S.Pd.','Guru','lina','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','08970147321'),('0021.074','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','081999976038'),('0021.075','Nama_Pengguna','Guru','pengguna','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','N','Guru Mapel','082247033044'),('0021.076','Triono Doni Wijaya, S.Kom.','Guru','doni','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','087863112233'),('0021.077','Nuri Sutiyaningsih, M.Kom.','Guru','nuri','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082291355411'),('0021.078','Kadek Arie Wira Kusuma, S.Kom.','Guru','ariewira','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082247033484'),('0021.079','Ni Putu Linda Agustini, S.Pd.','Guru','linda','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085738235218'),('0021.080','Ida Bagus Angga Baskara, S.Pd.','Guru','baskara','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','087863112233'),('0021.081','Tjok Istri Agung Rai Sintha Devi, S.Pd.','Guru','sintha','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','0895347674833'),('0021.082','Ida Bagus Maha Indra Prasada, S.Kom.','Guru','mahaindra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083117769593'),('0021.083','Ida Ayu Dewi Paramita, S.Pd.','Guru','dayumita','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','0895375837712'),('0021.084','Ni Luh Rosa Diarsanthi, S.Pd.','Guru','rosa','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083834969500'),('0021.085','Yustina Mariana Odang, S.Pd.','Guru','yustina','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','08123650940'),('0021.086','Ida Ayu Amrita Pancajania, SE.','Guru','amrita','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083114537674'),('0021.087','A.A Gde Radika Mahaprasta Putra','Guru','radika','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085738235218'),('0021.088','Ni Ketut Supartini, SS.','Guru','tini','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','082146167817'),('0021.089','M. Agus Wahyudi, S.Pd.','Guru','yudi','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081239588346'),('0021.090','I Made Pranayama, S.Pd.','Guru','pranayama','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081338401856'),('0021.091','Ni Kadek Chandra Putri Irani, S.Pd., M.Pd.','Guru','chandra','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','085953912558'),('0021.092','I Dewa Ayu Setiyawati, S.Pd.','Guru','dayu','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','083834969500'),('0021.093','Finsensius Ratuaki, M.Pd.','Guru','finsen','$2y$10$L/11/fwOBwX3FJlyigeu.ehiLcZ1.cXX/ZugdZGP.fDSgHqWd25aK','Y','Guru BK X','082247033088'),('0021.094','Ni Putu Chintya Pradnya Suari, S.Pd.','Guru','chintya','$2y$10$L/11/fwOBwX3FJlyigeu.ehiLcZ1.cXX/ZugdZGP.fDSgHqWd25aK','Y','Guru BK XI','082247033030'),('0021.095','Adventina Puspita','Guru','puspita','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','0895347674833'),('0021.096','Aprianus Anjelius Foutnine, S.Fil','Guru','anjel','$2y$10$qdT68nIqcmlV.AwvGFNX0eqMASuBMFMu7AJq0a.CAoNNQWT8qfxca','Y','Guru Mapel','081238437877');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_pelanggaran`
--

DROP TABLE IF EXISTS `jenis_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jenis_pelanggaran` (
  `id_jenis_pelanggaran` int(5) NOT NULL AUTO_INCREMENT,
  `jenis` varchar(50) DEFAULT NULL,
  `poin` int(2) DEFAULT NULL,
  PRIMARY KEY (`id_jenis_pelanggaran`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_pelanggaran`
--

LOCK TABLES `jenis_pelanggaran` WRITE;
/*!40000 ALTER TABLE `jenis_pelanggaran` DISABLE KEYS */;
INSERT INTO `jenis_pelanggaran` VALUES (1,'Seragam Sekolah',2),(2,'Kehadiran Di Sekolah',5),(3,'Proses Belajar Mengajar',6),(4,'Pelanggaran Norma Norma',9),(5,'Pelanggaran Berat',10),(6,'Kesopanan Berkendara',8),(7,'Upacara Bendera',4);
/*!40000 ALTER TABLE `jenis_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kelas` (
  `id_kelas` int(5) NOT NULL AUTO_INCREMENT,
  `id_tingkat` int(11) DEFAULT NULL,
  `id_program_keahlian` int(11) DEFAULT NULL,
  `rombel` int(11) DEFAULT NULL,
  `kode_guru` char(8) DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `id_tingkat` (`id_tingkat`),
  KEY `id_program_keahlian` (`id_program_keahlian`),
  KEY `kode_guru` (`kode_guru`),
  CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`id_tingkat`) REFERENCES `tingkat` (`id_tingkat`),
  CONSTRAINT `kelas_ibfk_2` FOREIGN KEY (`id_program_keahlian`) REFERENCES `program_keahlian` (`id_program_keahlian`),
  CONSTRAINT `kelas_ibfk_3` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,3,1,1,'0021.036'),(2,3,1,2,'0021.082'),(3,3,1,3,'0021.003'),(4,3,1,4,'0021.039'),(5,3,1,5,'0021.007'),(6,3,3,1,'0021.011'),(7,3,2,1,'0021.004'),(8,3,2,2,'0021.091'),(9,3,2,3,'0021.025'),(10,3,2,4,'0021.076'),(11,3,4,1,'0021.060'),(12,2,1,1,'0021.005'),(13,2,1,2,'0021.077'),(14,2,1,3,'0021.078'),(15,2,1,4,'0021.002'),(16,2,1,5,'0021.048'),(17,2,3,1,'0021.079'),(18,2,3,2,'0021.033'),(19,2,2,1,'0021.021'),(20,2,2,2,'0021.029'),(21,2,2,3,'0021.014'),(22,2,2,4,'0021.084'),(23,2,4,1,'0021.006'),(24,1,1,1,'0021.008'),(25,1,1,2,'0021.081'),(26,1,1,3,'0021.015'),(27,1,1,4,'0021.022'),(28,1,1,5,'0021.035'),(29,1,3,1,'0021.009'),(30,1,5,1,'0021.019'),(31,1,5,2,'0021.018'),(32,1,2,1,'0021.010'),(33,1,2,2,'0021.037'),(34,1,2,3,'0021.012'),(35,1,4,1,'0021.062');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ortu_wali`
--

DROP TABLE IF EXISTS `ortu_wali`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ortu_wali` (
  `id_ortu_wali` int(5) NOT NULL AUTO_INCREMENT,
  `ayah` varchar(50) DEFAULT NULL,
  `ibu` varchar(50) DEFAULT NULL,
  `wali` varchar(50) DEFAULT NULL,
  `tempat_lahir_ayah` varchar(20) DEFAULT NULL,
  `tempat_lahir_ibu` varchar(20) DEFAULT NULL,
  `tempat_lahir_wali` varchar(20) DEFAULT NULL,
  `tanggal_lahir_ayah` date DEFAULT NULL,
  `tanggal_lahir_ibu` date DEFAULT NULL,
  `tanggal_lahir_wali` date DEFAULT NULL,
  `pekerjaan_ayah` varchar(50) DEFAULT NULL,
  `pekerjaan_ibu` varchar(50) DEFAULT NULL,
  `pekerjaan_wali` varchar(50) DEFAULT NULL,
  `no_telp_ayah` varchar(16) DEFAULT NULL,
  `no_telp_ibu` varchar(16) DEFAULT NULL,
  `no_telp_wali` varchar(16) DEFAULT NULL,
  `alamat_ayah` varchar(100) DEFAULT NULL,
  `alamat_ibu` varchar(100) DEFAULT NULL,
  `alamat_wali` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ortu_wali`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ortu_wali`
--

LOCK TABLES `ortu_wali` WRITE;
/*!40000 ALTER TABLE `ortu_wali` DISABLE KEYS */;
INSERT INTO `ortu_wali` VALUES (1,'Bagus Ahmad','Wati Utari',NULL,'','','','0000-00-00','0000-00-00','0000-00-00','Dokter Spesialis','Dokter Spesialis',NULL,'6281679485408','6281679485408',NULL,'Jalan Nangka 2 A, Gang Rujak','Jalan Nangka 2 A, Gang Rujak',NULL),(2,'Lukman Halimah','Mega Rahma',NULL,'Denpasar','Panjer','','2026-03-02','2026-03-10','0000-00-00','Penjahit','Penjahit',NULL,'628621323300','628621323300',NULL,'Jalan Antasura, Perumahan Elit','Jalan Antasura, Perumahan Elit',NULL),(3,'Calvin Connor','Natalia Glover',NULL,'','','','0000-00-00','0000-00-00','0000-00-00','Pengelola Properti','Pengelola Properti',NULL,'6282540268936','628785988574',NULL,NULL,NULL,'Jalan Sesetan, Gang No 5'),(4,NULL,NULL,'Safiya Hartman','','','','0000-00-00','0000-00-00','0000-00-00',NULL,NULL,'Designer',NULL,NULL,'62860589252','Psr Jatinegara Bl BKS/30, Dki Jakarta','Psr Jatinegara Bl BKS/30, Dki Jakarta',NULL),(10,'ayah','ibu','','','','','0000-00-00','0000-00-00','0000-00-00','','','','','','','','',''),(13,'Susanto Cahaya Lesmono','Kasih Cinta Iskandar','','Banyuwangi','Malang','','2024-12-09','2023-08-11',NULL,'Pegawai Swasta','Ibu Rumah Tangg','','08178263871','08912876312','','Jl Purwakarta 58, Jawa Barat','Jl Purwakarta 58, Jawa Barat','');
/*!40000 ALTER TABLE `ortu_wali` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggaran_siswa`
--

DROP TABLE IF EXISTS `pelanggaran_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pelanggaran_siswa` (
  `id_pelanggaran_siswa` int(5) NOT NULL AUTO_INCREMENT,
  `tanggal` datetime DEFAULT NULL,
  `nis` int(5) DEFAULT NULL,
  `id_jenis_pelanggaran` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`id_pelanggaran_siswa`),
  KEY `nis` (`nis`),
  KEY `id_jenis_pelanggaran` (`id_jenis_pelanggaran`),
  CONSTRAINT `pelanggaran_siswa_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`),
  CONSTRAINT `pelanggaran_siswa_ibfk_2` FOREIGN KEY (`id_jenis_pelanggaran`) REFERENCES `jenis_pelanggaran` (`id_jenis_pelanggaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggaran_siswa`
--

LOCK TABLES `pelanggaran_siswa` WRITE;
/*!40000 ALTER TABLE `pelanggaran_siswa` DISABLE KEYS */;
/*!40000 ALTER TABLE `pelanggaran_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perjanjian_orang_tua`
--

DROP TABLE IF EXISTS `perjanjian_orang_tua`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `perjanjian_orang_tua` (
  `id_perjanjian_ortu` int(5) NOT NULL AUTO_INCREMENT,
  `tanggal` datetime DEFAULT NULL,
  `id_pelanggaran_siswa` int(5) DEFAULT NULL,
  `status` enum('Masih Proses','Selesai') DEFAULT NULL,
  `foto_dokumen` varchar(100) DEFAULT NULL,
  `tingkat` varchar(3) DEFAULT NULL,
  `nama_ortu` varchar(100) NOT NULL,
  `pekerjaan_ortu` varchar(50) NOT NULL,
  `alamat_ortu` varchar(100) NOT NULL,
  `no_telp_ortu` varchar(16) NOT NULL,
  PRIMARY KEY (`id_perjanjian_ortu`),
  KEY `id_pelanggaran_siswa` (`id_pelanggaran_siswa`),
  CONSTRAINT `perjanjian_orang_tua_ibfk_1` FOREIGN KEY (`id_pelanggaran_siswa`) REFERENCES `pelanggaran_siswa` (`id_pelanggaran_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perjanjian_orang_tua`
--

LOCK TABLES `perjanjian_orang_tua` WRITE;
/*!40000 ALTER TABLE `perjanjian_orang_tua` DISABLE KEYS */;
/*!40000 ALTER TABLE `perjanjian_orang_tua` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perjanjian_siswa`
--

DROP TABLE IF EXISTS `perjanjian_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `perjanjian_siswa` (
  `id_perjanjian_siswa` int(5) NOT NULL AUTO_INCREMENT,
  `tanggal` datetime DEFAULT NULL,
  `id_pelanggaran_siswa` int(11) DEFAULT NULL,
  `status` enum('Masih Proses','Selesai') DEFAULT NULL,
  `foto_dokumen` varchar(100) DEFAULT NULL,
  `tingkat` varchar(3) DEFAULT NULL,
  `nama_ortu` varchar(100) NOT NULL,
  `pekerjaan_ortu` varchar(50) NOT NULL,
  `alamat_ortu` varchar(100) NOT NULL,
  `no_telp_ortu` varchar(16) NOT NULL,
  `wali_kelas` varchar(100) NOT NULL,
  `guru_bk` varchar(100) NOT NULL,
  `wakasek_kesiswaan` varchar(100) NOT NULL,
  PRIMARY KEY (`id_perjanjian_siswa`),
  KEY `id_pelanggaran_siswa` (`id_pelanggaran_siswa`),
  CONSTRAINT `perjanjian_siswa_ibfk_1` FOREIGN KEY (`id_pelanggaran_siswa`) REFERENCES `pelanggaran_siswa` (`id_pelanggaran_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perjanjian_siswa`
--

LOCK TABLES `perjanjian_siswa` WRITE;
/*!40000 ALTER TABLE `perjanjian_siswa` DISABLE KEYS */;
/*!40000 ALTER TABLE `perjanjian_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_sekolah`
--

DROP TABLE IF EXISTS `profil_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil_sekolah` (
  `id_profil_sekolah` int(5) NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(50) DEFAULT NULL,
  `alamat_sekolah` varchar(100) DEFAULT NULL,
  `kota` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id_profil_sekolah`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_sekolah`
--

LOCK TABLES `profil_sekolah` WRITE;
/*!40000 ALTER TABLE `profil_sekolah` DISABLE KEYS */;
INSERT INTO `profil_sekolah` VALUES (1,'SMKS TI Bali Global Denpasar','Kecamatan Denpasar Selatan, Kota Denpasar, Provinsi Bali','Denpasar');
/*!40000 ALTER TABLE `profil_sekolah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_keahlian`
--

DROP TABLE IF EXISTS `program_keahlian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_keahlian` (
  `id_program_keahlian` int(5) NOT NULL AUTO_INCREMENT,
  `program_keahlian` varchar(6) DEFAULT NULL,
  `deskripsi` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_program_keahlian`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_keahlian`
--

LOCK TABLES `program_keahlian` WRITE;
/*!40000 ALTER TABLE `program_keahlian` DISABLE KEYS */;
INSERT INTO `program_keahlian` VALUES (1,'RPL','Rekayasa Perangkat Lunak'),(2,'DKV','Desain Komunikasi Visual'),(3,'TKJ','Teknik Komputer Jaringan'),(4,'AN','Animasi'),(5,'BD','Bisnis Digital');
/*!40000 ALTER TABLE `program_keahlian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `siswa` (
  `nis` int(5) NOT NULL,
  `nama_siswa` varchar(50) DEFAULT NULL,
  `jenis_kelamin` enum('Laki - Laki','Perempuan') DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL,
  `password` varchar(70) DEFAULT NULL,
  `status` enum('aktif','tidak_aktif','lulus','pindah') DEFAULT NULL,
  `id_ortu_wali` int(5) DEFAULT NULL,
  `id_kelas` int(3) DEFAULT NULL,
  PRIMARY KEY (`nis`),
  KEY `id_kelas` (`id_kelas`),
  KEY `siswa_ibfk_1` (`id_ortu_wali`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_ortu_wali`) REFERENCES `ortu_wali` (`id_ortu_wali`),
  CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (7012,'Abdullah Musa','Laki - Laki','Jl Psr Paseban Bl B Lt3, Dki Jakarta','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','aktif',1,1),(8312,'Juni Budi','Laki - Laki','Jl Gn Krakatau 387 A, Sumatera Utara','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','lulus',2,2),(9123,'Wahyuni Yuliana','Perempuan','Jl MH Thamrin Kav 28-30 Plaza, Jakarta','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','pindah',4,3),(9124,'Ryan','Laki - Laki','Psr Jatinegara Bl BKS/30, Dki Jakarta','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','aktif',3,4),(9125,'Narin','Perempuan','Jl Janur 11 43 RT 003/07 Pd Kelapa, Dki Jakarta','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','aktif',2,5),(9126,'Dayu','Perempuan','Jl Salemba Raya 2 Ged Kenari Baru Bl C/4, Dki Jakarta','$2y$10$.V6ZwUrLKYZ1hOOLJxylxOsblZuqOiPaHbZvi9aEWlVmRyl.aXgwG','aktif',1,6),(9128,'Dyra Involvo','Perempuan','Jl Purwakarta 58, Jawa Barat','$2y$10$cDQNbBwDcBv2trxEbv0oQuCdT9ab8DbMMuEgAJhklvQi1U2JH4HkW',NULL,13,31);
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_keluar`
--

DROP TABLE IF EXISTS `surat_keluar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_keluar` (
  `id_surat_keluar` int(5) NOT NULL AUTO_INCREMENT,
  `no_surat` varchar(30) DEFAULT NULL,
  `jenis_surat` varchar(30) DEFAULT NULL,
  `id_surat_pindah` int(5) DEFAULT NULL,
  `nis` int(5) DEFAULT NULL,
  `tanggal_pembuatan_surat` date DEFAULT NULL,
  `id_profil_sekolah` int(2) DEFAULT NULL,
  `id_tahun_ajaran` int(3) DEFAULT NULL,
  `tingkat` varchar(3) DEFAULT NULL,
  `tanggal_pemanggilan` datetime DEFAULT NULL,
  `keperluan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_surat_keluar`),
  KEY `id_pindah_sekolah` (`id_surat_pindah`),
  KEY `nis` (`nis`),
  KEY `id_profil_sekolah` (`id_profil_sekolah`),
  KEY `id_tahun_ajaran` (`id_tahun_ajaran`),
  CONSTRAINT `surat_keluar_ibfk_2` FOREIGN KEY (`id_surat_pindah`) REFERENCES `surat_pindah` (`id_surat_pindah`),
  CONSTRAINT `surat_keluar_ibfk_3` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`),
  CONSTRAINT `surat_keluar_ibfk_4` FOREIGN KEY (`id_profil_sekolah`) REFERENCES `profil_sekolah` (`id_profil_sekolah`),
  CONSTRAINT `surat_keluar_ibfk_5` FOREIGN KEY (`id_tahun_ajaran`) REFERENCES `tahun_ajaran` (`id_tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_keluar`
--

LOCK TABLES `surat_keluar` WRITE;
/*!40000 ALTER TABLE `surat_keluar` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_keluar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_pindah`
--

DROP TABLE IF EXISTS `surat_pindah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_pindah` (
  `id_surat_pindah` int(5) NOT NULL AUTO_INCREMENT,
  `sekolah_tujuan` varchar(100) NOT NULL,
  `alasan_pindah` text NOT NULL,
  `nama_ortu` varchar(50) NOT NULL,
  `alamat_ortu` varchar(100) NOT NULL,
  PRIMARY KEY (`id_surat_pindah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_pindah`
--

LOCK TABLES `surat_pindah` WRITE;
/*!40000 ALTER TABLE `surat_pindah` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_pindah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_ajaran`
--

DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tahun_ajaran` (
  `id_tahun_ajaran` int(3) NOT NULL AUTO_INCREMENT,
  `tahun` varchar(10) DEFAULT NULL,
  `aktif` enum('Y','N') DEFAULT NULL,
  PRIMARY KEY (`id_tahun_ajaran`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajaran`
--

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES (1,'2021/2022','N'),(2,'2022/2023','N'),(3,'2023/2024','N'),(4,'2024/2025','N'),(5,'2025/2026','Y');
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tingkat`
--

DROP TABLE IF EXISTS `tingkat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tingkat` (
  `id_tingkat` int(1) NOT NULL AUTO_INCREMENT,
  `tingkat` varchar(6) DEFAULT NULL,
  PRIMARY KEY (`id_tingkat`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tingkat`
--

LOCK TABLES `tingkat` WRITE;
/*!40000 ALTER TABLE `tingkat` DISABLE KEYS */;
INSERT INTO `tingkat` VALUES (1,'X'),(2,'XI'),(3,'XII');
/*!40000 ALTER TABLE `tingkat` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-04 16:16:34
