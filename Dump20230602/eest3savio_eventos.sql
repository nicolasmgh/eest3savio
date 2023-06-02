-- MySQL dump 10.13  Distrib 8.0.33, for Win64 (x86_64)
--
-- Host: localhost    Database: eest3savio
-- ------------------------------------------------------
-- Server version	8.0.33

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `eventos`
--

DROP TABLE IF EXISTS `eventos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `eventos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(60) NOT NULL,
  `fecha` varchar(30) NOT NULL,
  `portada` varchar(1000) NOT NULL,
  `contenido` varchar(15000) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `eventos`
--

LOCK TABLES `eventos` WRITE;
/*!40000 ALTER TABLE `eventos` DISABLE KEYS */;
INSERT INTO `eventos` VALUES (1,'Kayak Escobar','2023-06-15','1685635192_kayak.jpg','date_default_timezone_set(\'America/Argentina/Buenos_Aires\'); $fecha = new DateTime(); $nuevaFecha = $fecha->format(\'Y-m-d\');'),(2,'Expo Técnica: día 1','2023-11-15','1685719147_kayak.jpg','asdfasdadffdafadfda'),(3,'Expo Técnica: día 2','2023-11-16','1685719175_milanesa_de_carne_11894_orig.jpg','7777777777777777777777777777777777777777777'),(6,'ddddddddd','2023-06-08','1685725242_flyer 2.jpg','<p>ddddddddddddd</p>'),(7,'wewewewe','2023-06-15','1685725264_flyer.jpg','<p>asdsadassdagaggfafg</p><p>adfadfdafdaadf<b>dafafdfadafadfda<u>afdfdadffadfdaf<span style=\"background-color: rgb(255, 255, 0);\">fdafafdafadfadafd</span></u></b><img src=\"https://cloudfront-us-east-1.images.arcpublishing.com/artear/EDBZWSVI4JALHMFL7NLPOLIZDI.jpg\" style=\"width: 1355px;\"></p>'),(8,'noticia','2922-02-18','1685725755_c722cb29e60cc897833a8099f6a3675b.jpg','<p><b>fffffffffffffffffffffff<u>ffffffffffffffffffffffffffffffffffffffffffffffff<span style=\"background-color: rgb(255, 255, 0);\">ffffffffffffffffffffffffff</span></u></b>ffffffffffffffffffffffffffffffffffffffffffff<font color=\"#ffffff\"><span style=\"background-color: rgb(0, 0, 0);\">fffffffffffffffffffffffffffffffffffffffff</span></font></p><p><font color=\"#ffffff\"><span style=\"background-color: rgb(0, 0, 0);\">ddddddddddd</span></font>ddddddd</p><p><br></p><h1>texto tipo titulo bue</h1><h2>subtitulo</h2><blockquote><p>una cita</p></blockquote><pre>este es para codigo tipo &lt;a href=\"noticias.php?id=&lt;?php echo $noticia[\'id\'] ?&gt;\"&gt;&lt;/a&gt;</pre><p><br></p><p><img src=\"https://www.baenegocios.com/__export/1664197832793/sites/cronica/img/2022/09/26/argentina_programa_4_0.jpg_1402874324.jpg\" style=\"width: 50%;\"></p><p><br></p><p><br></p><p><img src=\"https://1000marcas.net/wp-content/uploads/2020/02/logo-Google.png\" style=\"width: 1848px;\"><br></p><p><br></p>');
/*!40000 ALTER TABLE `eventos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-06-02 16:42:57
