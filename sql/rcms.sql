-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: rcms
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cars`
--

DROP TABLE IF EXISTS `cars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cars` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `registration_no` varchar(50) NOT NULL,
  `chassis_no` varchar(100) DEFAULT NULL,
  `model_year` varchar(10) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `daily_rate` decimal(10,2) DEFAULT '0.00',
  `status` enum('available','rented','inactive') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cars`
--

LOCK TABLES `cars` WRITE;
/*!40000 ALTER TABLE `cars` DISABLE KEYS */;
INSERT INTO `cars` VALUES (1,'Suzuki Wagon R','BX5-119','MGL42101-5785748-7','2021','White',4500.00,'available','2026-06-14 07:02:54'),(2,'Toyota Yaris','CY3-442','NCP91-2098732-2','2022','Silver',6500.00,'rented','2026-06-14 07:02:54'),(3,'Honda Civic','BKS-992','FC1-1002341-9','2023','Black',9500.00,'rented','2026-06-14 07:02:54'),(4,'Suzuki Alto','AWK-872','AL3-8827361-0','2020','Grey',3500.00,'rented','2026-06-14 07:02:54'),(5,'Kia Sportage','DGE-102','QL4-7382615-5','2022','Red',12000.00,'available','2026-06-14 07:02:54'),(6,'Suki Bishop','352','478','1974','Cupidatat sequi corr',37.00,'available','2026-06-14 07:23:51'),(7,'Suki Bishop','352','478','1974','Cupidatat sequi corr',37.00,'available','2026-06-14 07:23:51');
/*!40000 ALTER TABLE `cars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `cnic` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `area` varchar(100) DEFAULT NULL,
  `status` enum('active','blocked') DEFAULT 'active',
  `block_reason` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Zain Uddin','Faryab Apendi','42101-1234567-9','0300-1234567','Central North Karachi, Sector 11-A','North Karachi','active',NULL,'2026-06-14 07:02:54'),(2,'Asad Khan','Tariq Khan','42101-7654321-3','0333-9876543','Flat 402, Al-Rehman Heights, Gulshan-e-Iqbal','Gulshan-e-Iqbal','active',NULL,'2026-06-14 07:02:54'),(3,'Muzammil Ali','Muhammad Ali','42101-1112223-5','0321-4455667','House 22B, Street 5, DHA Phase 6','DHA','active',NULL,'2026-06-14 07:02:54'),(4,'Kashif Sheikh','Ibrahim Sheikh','42101-9998887-1','0345-2233445','R-125, Sector 15A/2, Buffer Zone','Buffer Zone','active',NULL,'2026-06-14 07:02:54'),(5,'Plato Zamora','Barbara Simon','2772222222222222','+1 (349) 783-5939','Mollit aut excepturi','Enim magna ex rerum','active',NULL,'2026-06-14 07:16:19'),(6,'Oren Bowers','Cullen Brady','952','+1 (474) 387-8053','Quaerat velit id di','Doloremque enim labo','active',NULL,'2026-06-14 07:23:14'),(7,'Cullen Baker','Nora Hyde','482','+1 (301) 338-5279','Voluptate ipsum quam','Debitis ullamco reru','active',NULL,'2026-06-14 07:23:29'),(8,'Kyla Riddle','Slade Owen','937','+1 (782) 914-1585','Aliqua Vel sequi ip','Obcaecati vel volupt','active',NULL,'2026-06-14 07:23:38'),(9,'Martina Hopkins','Lenore Fernandez','450','+1 (789) 646-5277','Reprehenderit amet','In reiciendis eaque','active',NULL,'2026-06-14 08:17:09');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qr_uploads`
--

DROP TABLE IF EXISTS `qr_uploads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `qr_uploads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `token` varchar(100) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','uploaded') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qr_uploads`
--

LOCK TABLES `qr_uploads` WRITE;
/*!40000 ALTER TABLE `qr_uploads` DISABLE KEYS */;
INSERT INTO `qr_uploads` VALUES (1,'0b7e8ef94da3f078c4ac74ebd921abd4',NULL,'pending','2026-06-14 07:05:29'),(2,'10e8afb6d961f045018fc6f904e7419a',NULL,'pending','2026-06-14 07:05:31'),(3,'775d83a917d7b5587826b660e702161c',NULL,'pending','2026-06-14 07:21:46');
/*!40000 ALTER TABLE `qr_uploads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rentals`
--

DROP TABLE IF EXISTS `rentals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rentals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `serial_no` varchar(50) DEFAULT NULL,
  `customer_id` int NOT NULL,
  `car_id` int NOT NULL,
  `car_registration_no` varchar(50) DEFAULT NULL,
  `departure_datetime` datetime NOT NULL,
  `expected_return_datetime` datetime DEFAULT NULL,
  `actual_return_datetime` datetime DEFAULT NULL,
  `days` int DEFAULT '1',
  `daily_rate` decimal(10,2) DEFAULT NULL,
  `total_rent` decimal(10,2) DEFAULT NULL,
  `advance_paid` decimal(10,2) DEFAULT '0.00',
  `remaining_amount` decimal(10,2) DEFAULT NULL,
  `late_hours` decimal(10,2) DEFAULT '0.00',
  `late_fee` decimal(10,2) DEFAULT '0.00',
  `final_amount` decimal(10,2) DEFAULT NULL,
  `with_driver` tinyint(1) DEFAULT '0',
  `driver_name` varchar(100) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `notes` text,
  `status` enum('active','returned','overdue') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_no` (`serial_no`),
  KEY `customer_id` (`customer_id`),
  KEY `car_id` (`car_id`),
  CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rentals`
--

LOCK TABLES `rentals` WRITE;
/*!40000 ALTER TABLE `rentals` DISABLE KEYS */;
INSERT INTO `rentals` VALUES (1,'RC-2026-0001',1,1,'BX5-119','2026-06-10 10:00:00','2026-06-11 10:00:00','2026-06-11 09:30:00',1,4500.00,4500.00,2000.00,2500.00,0.00,0.00,4500.00,0,NULL,NULL,NULL,'returned','2026-06-10 05:00:00'),(2,'RC-2026-0002',2,3,'BKS-992','2026-06-13 12:00:00','2026-06-15 12:00:00',NULL,2,9500.00,19000.00,10000.00,9000.00,0.00,0.00,19000.00,1,'Muhammad Shahbaz',NULL,NULL,'active','2026-06-13 07:00:00'),(3,'RC-2026-0003',3,2,'CY3-442','2026-06-11 09:00:00','2026-06-12 09:00:00',NULL,1,6500.00,6500.00,3000.00,3500.00,0.00,0.00,6500.00,0,NULL,NULL,NULL,'active','2026-06-11 04:00:00'),(4,'RC-2018-0001',5,4,'AWK-872','2018-06-09 03:09:00','2018-06-15 03:09:00',NULL,6,3500.00,21000.00,11.00,20989.00,0.00,0.00,21000.00,0,NULL,'','Et mollit sit est','active','2026-06-14 07:16:19'),(5,'RC-2019-0001',9,6,'352','2019-10-25 12:32:00','2019-10-31 12:32:00','2026-06-14 13:20:00',6,37.00,222.00,72.00,3051.00,58033.00,2901.00,3123.00,1,'Carly Dillard','','Error culpa corporis','returned','2026-06-14 08:17:09');
/*!40000 ALTER TABLE `rentals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'late_fee_type','per_hour','2026-06-14 07:02:54'),(2,'late_fee_amount','500','2026-06-14 07:02:54'),(3,'late_grace_minutes','30','2026-06-14 07:02:54'),(4,'advance_required','yes','2026-06-14 07:02:54'),(5,'currency','PKR','2026-06-14 07:02:54');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'rcms'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-14 13:38:49
