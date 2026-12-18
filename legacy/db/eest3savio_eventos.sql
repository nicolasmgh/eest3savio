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
  `autor` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `eventos`
--

LOCK TABLES `eventos` WRITE;
/*!40000 ALTER TABLE `eventos` DISABLE KEYS */;
INSERT INTO `eventos` VALUES (10,'eeeee','2023-07-02','1685836782_flyer 2.jpg','<p>qwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqeqwewqewqeeqwewqewqewqeqe<br></p>',16),(11,'e','2222-02-22','1685847331_flyer 2.jpg','<p>wqqewqe</p>',16),(12,'222','2222-02-22','1685847343_flyer 2.jpg','<p>2222222222</p>',16),(13,'3333333333','275760-03-31','1685847352_4698e9b2a10e2bfcb1205c6f5665590037d492fdecf46f15471cb1d56047207d_1.jpg','<p>33333333333333333</p>',16);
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

-- Dump completed on 2023-06-05 10:43:33
