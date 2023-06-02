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
-- Table structure for table `noticias`
--

DROP TABLE IF EXISTS `noticias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(100) DEFAULT NULL,
  `categoria` varchar(20) NOT NULL,
  `portada` varchar(100) NOT NULL,
  `contenido` varchar(15000) DEFAULT NULL,
  `fecha` varchar(30) NOT NULL,
  `hora` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `noticias`
--

LOCK TABLES `noticias` WRITE;
/*!40000 ALTER TABLE `noticias` DISABLE KEYS */;
INSERT INTO `noticias` VALUES (1,'AySA construirá en Escobar una planta de tratamiento de líquidos cloacales','Gestión Pública','1685634189_aysa4.jpg','Cuando inauguró el período de sesiones ordinarias del Concejo Deliberante, en lo que fue su regreso formal a la Intendencia, Ariel Sujarchuk hizo más de treinta anuncios para 2023. Uno de los más importantes, la construcción de una planta de tratamiento de líquidos cloacales con capacidad para 500.000 usuarios, el doble de la población actual del partido de Escobar.  Un mes después, ese anuncio se formalizó este martes con la firma de un convenio entre el Municipio y la empresa estatal Aguas y Saneamientos Argentinos (AySA), que asigna el terreno donde se concretará esta estratégica y trascendental obra.  El proyecto se llevará a cabo en una superficie de diez hectáreas fiscales. Son tierras que están al fondo del barrio parque El Cazador, en Belén de Escobar, y que forman parte de un total de setenta hectáreas recuperadas recientemente por el Municipio, cercanas al Aero Club, según se informó.','2023-06-01','12:43:09'),(2,'Epidemia de bronquiolitis: Alertan fuerte aumento de casos en Escobar','Interés general','1685634227_bronquilitis2.jpg','La delicada situación epidemiológica que está atravesando el país respecto a la epidemia de bronquiolitis y otras infecciones respiratorias agudas bajas no es ajena al partido de Escobar, donde el aumento de casos encendió las alarmas del sistema sanitario.  “Nos encontramos con la peor epidemia de la cual tengamos registro, con un 30% más de casos si comparamos con datos prepandémicos”, expresó el director del hospital provincial Enrique Erill, Gaspar Costa.  Sin dar cifras, el funcionario remarcó que el pico de casos que se está dando “se presentó de manera prematura” y advirtió que “se calcula que tendrá su punto máximo en junio”. Recién en julio la curva comenzaría a descender.  Ante este cuadro inédito de brote, la Secretaría de Salud y el hospital Erill conformaron un Comité de Crisis “para poder adoptar medidas sanitarias que permitan brindar una atención de calidad, a pesar de la tensión que genera este aumento de casos”, explicó Costa.  Como parte de estas acciones, dijo que se reforzaron los servicios de pediatría, enfermería, kinesiología, laboratorio, diagnóstico por imágenes y esterilización. También se incorporaron promotores de salud para facilitar la organización en la guardia.  El hospital escobarense aumentó de 20 a 40 las camas pediátricas mediana complejidad; doce cuentan con sistema de gases centrales, una obra que fue realizada para afrontar la pandemia, con fondos municipales.','2023-06-01','12:43:47'),(3,'Miles de vecinos disfrutaron la celebración del 25 de Mayo en Escobar','Festividades','1685634482_desfile3.jpg','ya no me acuerdo','2023-06-01','12:48:02'),(4,'¿Puede la movilidad interna impulsar a las grandes empresas y maximizar sus recursos?','Upskiling','1685634709_movilidad-interna-p.avif','La movilidad interna es una excelente herramienta para demostrar a los colaboradores de una organización que la empresa se interesa por ellos y que les ofrece posibilidades de crecimiento y experiencia.  De esta manera, los talentos que aprovechen este recurso tendrán más experiencia, estarán más agradecidos y comprometidos con la  compañía y mejorarán notoriamente su rendimiento.  La movilidad interna de personal es un factor importante que los individuos tienen en cuenta a la hora de elegir un puesto de trabajo. Usualmente, los candidatos buscan oportunidades de crecimiento en una organización, por lo que si cuentas con una compañía grande, con más de 1000 personas, es una excelente forma de garantizar su compromiso y dedicación.  En este blog post, te explicaremos qué es la movilidad interna y cómo se la puede impulsar dentro de una organización. A cambio de una inversión modesta, la empresa y sus colaboradores se colmarán de beneficios, por lo que es una excelente oportunidad para reforzar el vínculo entre los talentos y la compañía.','2023-06-01','12:51:49');
/*!40000 ALTER TABLE `noticias` ENABLE KEYS */;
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
