CREATE DATABASE  IF NOT EXISTS `encuestas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `encuestas`;
-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: encuestas
-- ------------------------------------------------------
-- Server version	8.0.41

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
-- Table structure for table `quests`
--

DROP TABLE IF EXISTS `quests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `preg` varchar(56) NOT NULL,
  `res` text NOT NULL,
  `cate` enum('Productiva','No Productiva','No Categorizada') NOT NULL,
  `activa` tinyint DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quests`
--

LOCK TABLES `quests` WRITE;
/*!40000 ALTER TABLE `quests` DISABLE KEYS */;
INSERT INTO `quests` VALUES (1,'¿Cual es tu nombre?','','No Categorizada',1),(2,'¿Qué edad tienes?','[\"10 - 15 años\",\"16- 24 años\",\"25-40 años\"]','No Categorizada',1),(3,'¿Eres hombre o mujer','[\"Hombre\",\"Mujer\"]','No Categorizada',1),(4,'¿Qué nivel de estudios tienes?','[\"Nula,\"Primaria\",\"Secundaria\",\"Preparatoria\",\"Universidad\",\"Licenciatura\",\"Posgrado\"]','No Categorizada',1),(5,'¿Cuantas horas usas el celular al dia?','[\"2\",\"4\",\"6\",\"8]','No Productiva',1),(6,'¿Cuantas horas haces en Instagram al dia?','[\"1\",\"3\",\"5\",\"8]','No Productiva',1),(7,'¿Cuantas horas haces en Duolingo al dia?','[\"1\",\"3\",\"5\",\"8\"]','Productiva',1),(8,'¿Cuantas horas haces en Facebook al dia?','[\"1\",\"3\",\"5\",\"8\"]','No Productiva',1),(9,'¿Cuantas horas haces en GitHub al dia?','[\"1\",\"3\",\"5\",\"8\"]','Productiva',1),(10,'¿Cuantas horas haces en Tiktok al dia?','[\"1\",\"3\",\"5\",\"8\"]','No Productiva',1),(11,'¿Cuantas horas haces en Google al dia?','[\"1\",\"3\",\"5\",\"8\"]','Productiva',1),(12,'HOLA PE?','[\"Hi\",\"Hello\",\"Ciao\",\"Hola\"]','No Categorizada',0);
/*!40000 ALTER TABLE `quests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resp`
--

DROP TABLE IF EXISTS `resp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resp` (
  `idR` int NOT NULL AUTO_INCREMENT,
  `idQ` int NOT NULL,
  `idU` int NOT NULL,
  `res` text NOT NULL,
  PRIMARY KEY (`idR`),
  KEY `idQ` (`idQ`),
  KEY `idU` (`idU`),
  CONSTRAINT `resp_ibfk_1` FOREIGN KEY (`idQ`) REFERENCES `quests` (`id`),
  CONSTRAINT `resp_ibfk_2` FOREIGN KEY (`idU`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resp`
--

LOCK TABLES `resp` WRITE;
/*!40000 ALTER TABLE `resp` DISABLE KEYS */;
/*!40000 ALTER TABLE `resp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(25) NOT NULL,
  `pass` varchar(65) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Cintha','2265282c94db740d10a8a8ace08cade194789562'),(2,'Faril','125e8869b38863f679bf34a315a012bf29ac3e0b');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 18:32:11
