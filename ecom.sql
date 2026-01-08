-- MySQL dump 10.19  Distrib 10.3.34-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: ecom
-- ------------------------------------------------------
-- Server version	10.3.34-MariaDB-0ubuntu0.20.04.1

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
-- Table structure for table `attachments`
--

DROP TABLE IF EXISTS `attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attachments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachmentable_id` int(10) unsigned NOT NULL,
  `attachmentable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attachments`
--

LOCK TABLES `attachments` WRITE;
/*!40000 ALTER TABLE `attachments` DISABLE KEYS */;
/*!40000 ALTER TABLE `attachments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `districts` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bn_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
INSERT INTO `districts` VALUES (1,'Comilla','কুমিল্লা',NULL,NULL),(2,'Feni','ফেনী',NULL,NULL),(3,'Brahmanbaria','ব্রাহ্মণবাড়িয়া',NULL,NULL),(4,'Rangamati','রাঙ্গামাটি',NULL,NULL),(5,'Noakhali','নোয়াখালী',NULL,NULL),(6,'Chandpur','চাঁদপুর',NULL,NULL),(7,'Lakshmipur','লক্ষ্মীপুর',NULL,NULL),(8,'Chittagong','চট্টগ্রাম',NULL,NULL),(9,'Coxsbazar','কক্সবাজার',NULL,NULL),(10,'Khagrachhari','খাগড়াছড়ি',NULL,NULL),(11,'Bandarban','বান্দরবান',NULL,NULL),(12,'Sirajganj','সিরাজগঞ্জ',NULL,NULL),(13,'Pabna','পাবনা',NULL,NULL),(14,'Bogra','বগুড়া',NULL,NULL),(15,'Rajshahi','রাজশাহী',NULL,NULL),(16,'Natore','নাটোর',NULL,NULL),(17,'Joypurhat','জয়পুরহাট',NULL,NULL),(18,'Chapainawabganj','চাঁপাইনবাবগঞ্জ',NULL,NULL),(19,'Naogaon','নওগাঁ',NULL,NULL),(20,'Jessore','যশোর',NULL,NULL),(21,'Satkhira','সাতক্ষীরা',NULL,NULL),(22,'Meherpur','মেহেরপুর',NULL,NULL),(23,'Narail','নড়াইল',NULL,NULL),(24,'Chuadanga','চুয়াডাঙ্গা',NULL,NULL),(25,'Kushtia','কুষ্টিয়া',NULL,NULL),(26,'Magura','মাগুরা',NULL,NULL),(27,'Khulna','খুলনা',NULL,NULL),(28,'Bagerhat','বাগেরহাট',NULL,NULL),(29,'Jhenaidah','ঝিনাইদহ',NULL,NULL),(30,'Jhalakathi','ঝালকাঠি',NULL,NULL),(31,'Patuakhali','পটুয়াখালী',NULL,NULL),(32,'Pirojpur','পিরোজপুর',NULL,NULL),(33,'Barisal','বরিশাল',NULL,NULL),(34,'Bhola','ভোলা',NULL,NULL),(35,'Barguna','বরগুনা',NULL,NULL),(36,'Sylhet','সিলেট',NULL,NULL),(37,'Moulvibazar','মৌলভীবাজার',NULL,NULL),(38,'Habiganj','হবিগঞ্জ',NULL,NULL),(39,'Sunamganj','সুনামগঞ্জ',NULL,NULL),(40,'Narsingdi','নরসিংদী',NULL,NULL),(41,'Gazipur','গাজীপুর',NULL,NULL),(42,'Shariatpur','শরীয়তপুর',NULL,NULL),(43,'Narayanganj','নারায়ণগঞ্জ',NULL,NULL),(44,'Tangail','টাঙ্গাইল',NULL,NULL),(45,'Kishoreganj','কিশোরগঞ্জ',NULL,NULL),(46,'Manikganj','মানিকগঞ্জ',NULL,NULL),(47,'Dhaka','ঢাকা',NULL,NULL),(48,'Munshiganj','মুন্সিগঞ্জ',NULL,NULL),(49,'Rajbari','রাজবাড়ী',NULL,NULL),(50,'Madaripur','মাদারীপুর',NULL,NULL),(51,'Gopalganj','গোপালগঞ্জ',NULL,NULL),(52,'Faridpur','ফরিদপুর',NULL,NULL),(53,'Panchagarh','পঞ্চগড়',NULL,NULL),(54,'Dinajpur','দিনাজপুর',NULL,NULL),(55,'Lalmonirhat','লালমনিরহাট',NULL,NULL),(56,'Nilphamari','নীলফামারী',NULL,NULL),(57,'Gaibandha','গাইবান্ধা',NULL,NULL),(58,'Thakurgaon','ঠাকুরগাঁও',NULL,NULL),(59,'Rangpur','রংপুর',NULL,NULL),(60,'Kurigram','কুড়িগ্রাম',NULL,NULL),(61,'Sherpur','শেরপুর',NULL,NULL),(62,'Mymensingh','ময়মনসিংহ',NULL,NULL),(63,'Jamalpur','জামালপুর',NULL,NULL),(64,'Netrokona','নেত্রকোণা',NULL,NULL);
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_role`
--

DROP TABLE IF EXISTS `menu_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu_role` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` smallint(5) unsigned NOT NULL,
  `menu_id` smallint(5) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1536 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_role`
--

LOCK TABLES `menu_role` WRITE;
/*!40000 ALTER TABLE `menu_role` DISABLE KEYS */;
INSERT INTO `menu_role` VALUES (1530,1,1,NULL,NULL),(1531,1,2,NULL,NULL),(1532,1,3,NULL,NULL),(1533,1,4,NULL,NULL),(1534,1,17,NULL,NULL),(1535,1,18,NULL,NULL);
/*!40000 ALTER TABLE `menu_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_order` smallint(5) unsigned NOT NULL DEFAULT 1,
  `parent_menu_id` smallint(5) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'Dashboard','dashboard.index',NULL,'speedometer',1,NULL,1,'2021-03-08 13:02:21','2021-03-08 13:02:21'),(2,'Users','users.index',NULL,'users',10,NULL,1,NULL,NULL),(3,'Add New User','users.create',NULL,NULL,1,2,1,NULL,NULL),(4,'Manage Users','users.index',NULL,NULL,2,2,1,'2021-03-08 13:30:56','2021-03-08 13:30:56'),(5,'Admin Console',NULL,NULL,'lock',100,NULL,1,'2021-03-09 11:16:49','2021-04-20 13:01:22'),(6,'Menu','menus.index',NULL,NULL,2,5,1,NULL,'2021-03-16 10:51:43'),(7,'User Types','user-types.index',NULL,NULL,1,5,1,NULL,'2021-03-09 08:48:59'),(8,'Permissions','permissions.index',NULL,NULL,3,5,1,NULL,NULL),(17,'Settings',NULL,NULL,'wrench',50,NULL,1,'2021-03-16 11:25:28','2021-03-16 11:25:28'),(18,'Time slots','timeslots.index',NULL,NULL,2,17,1,'2021-03-18 11:30:40','2021-04-20 11:33:30');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=120 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2021_03_08_054341_create_roles_table',2),(6,'2021_03_08_060516_create_role_user_table',3),(8,'2021_03_08_060744_create_permissions_table',4),(9,'2021_03_08_061229_create_permission_role_table',5),(10,'2021_03_08_061449_create_menus_table',6),(11,'2021_03_08_061623_create_menu_role_table',7),(13,'2021_03_08_061752_create_districts_table',8),(14,'2021_03_08_094359_add_district_id_to_users_table',9),(15,'2021_03_10_043926_add_last_login_to_users',10),(16,'2021_03_10_141051_create_timeslots_table',11),(26,'2021_03_14_130314_create_attachments_table',15),(31,'2021_03_18_114906_add_is_active_to_timeslots',19),(44,'2018_08_08_100000_create_telescope_entries_table',22),(46,'2021_03_25_161525_add_signature_seal_to_users',24),(74,'2021_05_02_114458_create_notifications_table',33);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permission_role` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `permission_id` int(10) unsigned NOT NULL,
  `role_id` smallint(5) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_role_permission_id_foreign` (`permission_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=722 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES (716,26,1),(717,25,1),(718,24,1),(719,4,1),(720,3,1),(721,1,1);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'user-create','create-user','2021-03-09 07:17:05','2021-03-28 17:24:40'),(3,'user-update','update-user','2021-03-09 07:21:42','2021-03-28 17:24:48'),(4,'user-delete','delete-user','2021-03-09 07:21:48','2021-03-28 17:25:05'),(24,'user-activation','user-actiavtion','2021-03-28 17:24:31','2021-04-18 15:23:00'),(25,'user-password-reset','user-password-reset','2021-03-28 17:25:17','2021-03-28 17:25:17'),(26,'user-view','user-view','2021-03-28 17:25:33','2021-03-28 17:25:33');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `role_id` smallint(5) unsigned NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (121,113,1,1,'2022-11-02 04:25:55','2022-11-02 04:25:55');
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin','admin',1,'2021-03-08 14:57:18','2021-03-08 14:57:18');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telescope_entries`
--

DROP TABLE IF EXISTS `telescope_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `telescope_entries` (
  `sequence` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `family_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `should_display_on_index` tinyint(1) NOT NULL DEFAULT 1,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`sequence`),
  UNIQUE KEY `telescope_entries_uuid_unique` (`uuid`),
  KEY `telescope_entries_batch_id_index` (`batch_id`),
  KEY `telescope_entries_family_hash_index` (`family_hash`),
  KEY `telescope_entries_created_at_index` (`created_at`),
  KEY `telescope_entries_type_should_display_on_index_index` (`type`,`should_display_on_index`)
) ENGINE=InnoDB AUTO_INCREMENT=336 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telescope_entries`
--

LOCK TABLES `telescope_entries` WRITE;
/*!40000 ALTER TABLE `telescope_entries` DISABLE KEYS */;
INSERT INTO `telescope_entries` VALUES (298,'97a554d2-245c-4d5e-9238-8a25e958e15c','97a554d2-2757-4cca-9e20-f6b4568ac12b',NULL,1,'debugbar','{\"requestId\":\"Xe537ccbf788b865a7ce16652c89446cb\",\"hostname\":\"mahade\"}','2022-11-02 10:31:24'),(299,'97a554d2-26dd-4519-9285-946c677611fb','97a554d2-2757-4cca-9e20-f6b4568ac12b',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6ImNYN2RiZFd2a2xRdENFQzgxVXlJT2c9PSIsInZhbHVlIjoiSDNobzZFRGU3czczMDhzTUtZTFgybGpTMEsxcUlqdGF0Z1pHMk5DT2V3TmJET3g1N1JJOE1CSGFhckZaYjQzUHk3MDNGNFRVb3dOMXFRM1Y4ejVkdXlCa0lGMWZSSG5tdEVVdThrZEp5Sm9XMjFyaTZqemhoRmVDSmJmSFBpNVkiLCJtYWMiOiJkZTcxZWNlM2U5MDVhNDZhZDc4OTY5ZGE1M2Y3ZjZjMTM0YjcwY2VjMjU4YTUyMjgzYjU5M2YzMTVkZmU1MWY2IiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6InlFUDliZXE5Z2dud1BjNUZjZmpaN0E9PSIsInZhbHVlIjoiR1N0bjVuSHR0RUlwVDJFTUJqYVVqdnJqbHEwOENpbG1iclFkNkpIVHNmYVZ4TlYwTzRyTEhDOXM3VWRqQmNDb2VWeHpmSFZtQUo4WTJ6MzB2cVd0ZGJoakNsT1dvU08rTGlKdmZXZ2krbEhpR1FuZURQNXV6RVB0OFNPOUJ0ZGYiLCJtYWMiOiIxZjA2ODQ5ODdlYjQyYmViNmJiNWM3MTJmNjVkM2VkODY2MDEyNThmOTI0YjFiMWEyZjk3MzgwYjZjMWRlZDVhIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":123,\"memory\":8,\"hostname\":\"mahade\"}','2022-11-02 10:31:24'),(300,'97a554e9-8778-4320-ab54-c78f80d54612','97a554e9-87dc-403b-887a-d4132da41677',NULL,1,'debugbar','{\"requestId\":\"X31dc44df53f3b0f9168890d77bf7b8dc\",\"hostname\":\"mahade\"}','2022-11-02 10:31:39'),(301,'97a554e9-87b4-43a9-92dc-447462f79fe3','97a554e9-87dc-403b-887a-d4132da41677',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/\",\"method\":\"GET\",\"controller_action\":\"\\\\Illuminate\\\\Routing\\\\RedirectController\",\"middleware\":[\"web\"],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"sec-ch-ua\":\"\\\"Google Chrome\\\";v=\\\"107\\\", \\\"Chromium\\\";v=\\\"107\\\", \\\"Not=A?Brand\\\";v=\\\"24\\\"\",\"accept\":\"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,image\\/avif,image\\/webp,image\\/apng,*\\/*;q=0.8,application\\/signed-exchange;v=b3;q=0.9\",\"sec-ch-ua-mobile\":\"?0\",\"upgrade-insecure-requests\":\"1\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"sec-ch-ua-platform\":\"\\\"Linux\\\"\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"navigate\",\"sec-fetch-dest\":\"empty\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IklPOU02dTd2TGdhUTRjVzAyQ2VzYXc9PSIsInZhbHVlIjoiZS8vWCtzb3pTdWptdzRIYi9aTzhSZFk1Mk5jL2x3T1BwTzdwZzNZOGtzV29Uak1EZ1JndnRKamJ4U1NPcWZSVGxmMUxER3dMd3o3ZGp0cjY1Vkl4cUowMmRNek1IVXE2cytDM3RKSWtMQUFLd0FyREdhSDlxTzN4c0tRdnZNd3AiLCJtYWMiOiJjMDNiMzNlNDIxMjRhNmIwOWFhNzlmNjZkMDE3ZjM4ZTBhZmIyOGFkMDM5MDJiMjBkMjUyMWMyYzcxNTk5MDI1IiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6InpxR2djL0lrMzJjSUJYTWFDYmpURHc9PSIsInZhbHVlIjoiY3Y2bEl3ZDdZSDZUamNvY1BSemxIK0RWOFFvRmlhbUlnTVJCaml3Z3hQUGlpbTA0VVBUTEY1LzVoeXBQcVlaYUxzOHFTUWtSWU4yTUpBajB2MjBSUWZXd3FGSlBrd1hvOWJUbWFIcncwWWkybGNPeExGWStjSzlwR0FkNG1NZVgiLCJtYWMiOiIzYTQ5MmM1NmQ2NDExN2E5N2FlMTAxYTVmYmY1NTAwOTI5YjNjY2M0ZjVmNzRmYjQyMDk5ODllYmUzYTkxYjQxIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":{\"_token\":\"vLMipIVGcKQLcENP89sA3AvUggizJPQ8HLFW7LM6\",\"_previous\":{\"url\":\"http:\\/\\/127.0.0.1:8000\"},\"_flash\":{\"old\":[],\"new\":[]},\"url\":[],\"login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d\":1,\"PHPDEBUGBAR_STACK_DATA\":{\"X31dc44df53f3b0f9168890d77bf7b8dc\":null}},\"response_status\":302,\"response\":\"Redirected to dashboard\",\"duration\":19,\"memory\":2,\"hostname\":\"mahade\"}','2022-11-02 10:31:39'),(302,'97a554e9-9191-47c1-bdc3-8b72fdcaaf0c','97a554e9-97c7-47b8-a976-bdb0b2a6fc7c',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `users` where `id` = 1 limit 1\",\"time\":\"0.36\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/public\\/index.php\",\"line\":52,\"hash\":\"082e27d9c4fc4a40315cae2c646c0509\",\"hostname\":\"mahade\"}','2022-11-02 10:31:39'),(303,'97a554e9-9334-46ac-a333-2a418dd49372','97a554e9-97c7-47b8-a976-bdb0b2a6fc7c',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `menus` where `is_active` = 1 order by `menu_order` asc\",\"time\":\"0.31\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/Services\\/MenuService.php\",\"line\":15,\"hash\":\"9d9e33c81d6e19966cd366a9f5fd091d\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:39'),(304,'97a554e9-94e8-4ed0-9f61-7232ea111441','97a554e9-97c7-47b8-a976-bdb0b2a6fc7c',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `notifications` where `notifications`.`notifiable_id` = 1 and `notifications`.`notifiable_id` is not null and `notifications`.`notifiable_type` = \'App\\\\Models\\\\User\' order by `created_at` desc limit 6\",\"time\":\"0.26\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/View\\/Components\\/Header.php\",\"line\":20,\"hash\":\"5ab372a85df414ff5f619d5d31675a14\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:39'),(305,'97a554e9-9735-4120-99df-7836f9c52904','97a554e9-97c7-47b8-a976-bdb0b2a6fc7c',NULL,1,'debugbar','{\"requestId\":\"X4acc3c9ed853273576f3c214a79812be\",\"hostname\":\"mahade\"}','2022-11-02 10:31:39'),(306,'97a554e9-978f-4476-9e36-7e4df30a8c65','97a554e9-97c7-47b8-a976-bdb0b2a6fc7c',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/dashboard\",\"method\":\"GET\",\"controller_action\":\"App\\\\Http\\\\Controllers\\\\DashboardController@index\",\"middleware\":[\"web\",\"auth\"],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"sec-ch-ua\":\"\\\"Google Chrome\\\";v=\\\"107\\\", \\\"Chromium\\\";v=\\\"107\\\", \\\"Not=A?Brand\\\";v=\\\"24\\\"\",\"accept\":\"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,image\\/avif,image\\/webp,image\\/apng,*\\/*;q=0.8,application\\/signed-exchange;v=b3;q=0.9\",\"sec-ch-ua-mobile\":\"?0\",\"upgrade-insecure-requests\":\"1\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"sec-ch-ua-platform\":\"\\\"Linux\\\"\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"navigate\",\"sec-fetch-dest\":\"empty\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IkViZlRKSFpmOWMrVmo0ZjlZMVlTeGc9PSIsInZhbHVlIjoiWXJweW5XNDdxYklZcFFqakIzN2hKNklON0hvTUR6NkJpM280NytpczdYdE80eENmeGNGZDd6WkpTaVVIRGhkT3h4VUJFR2RWMG9OQmJMdmNGVnJ6VFl1cFJDd0M5YlRXbWIvNEIyWFp3WGxzVUFlM3UwdHJLeDgybW94NXMraDkiLCJtYWMiOiI1OGZkYTY3ZjhkMDFkNzI5NzA1ZTExZjc2MDQxYWM3Mzc1YzZjODhhODBhZmRhODQwNmE1ZTMzZTE5Yzk2NWRmIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IkR4MGZjVlF0OEVDZ1F2TGRRcHJOWnc9PSIsInZhbHVlIjoiSEcxRUxJNHBNR0hJTXF4VjJJV3A2SzFiSEsxS1JOYjFiVUxVQ242UjhUblhZTXR2U3RZOW5lUEhCVWhoU01qMkJlK25GbTh5NnZ5dDZYdTIyYXYxOHJVNW1ZL2NsWHFZVmx4OEM5bGIvZm9zQ3VVcVJ5dVVraFh1em1NRWJPVnQiLCJtYWMiOiI0NGEzZjU1YTdjYTlhOWZkN2E0M2YwOWNkNWViYzJhMjdkNzQzZGVlNjMwM2Y0OWJmM2E3YzJhZmNkYzYwMGI5IiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":{\"_token\":\"vLMipIVGcKQLcENP89sA3AvUggizJPQ8HLFW7LM6\",\"_previous\":{\"url\":\"http:\\/\\/127.0.0.1:8000\\/dashboard\"},\"_flash\":{\"old\":[],\"new\":[]},\"url\":[],\"login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d\":1,\"PHPDEBUGBAR_STACK_DATA\":[]},\"response_status\":200,\"response\":{\"view\":\"\\/var\\/www\\/html\\/ecom_admin\\/resources\\/views\\/dashboard\\/index.blade.php\",\"data\":[]},\"duration\":32,\"memory\":4,\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:39'),(307,'97a554ed-31cd-455d-8fd0-71d7d42db292','97a554ed-32af-41bc-a88f-b39bd515bc22',NULL,1,'debugbar','{\"requestId\":\"X17fff43f975b790f149b1101d62e687b\",\"hostname\":\"mahade\"}','2022-11-02 10:31:42'),(308,'97a554ed-3277-4dd3-ba9f-b96446e8940d','97a554ed-32af-41bc-a88f-b39bd515bc22',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IjJjMi9wb0xZcHlhbE9yK0pIdHNJc2c9PSIsInZhbHVlIjoieTZiS3QwL3QxalhRMkZEM2haeWZXWUJ1aE5LY2dJMnRaaFczZGt6cFVBWWQrWkpVaTNTc3BXTndDVnk1aU4vemRNUitwYWxqT3lTR2dKKzJnOHZxS1NFN241bisvMDhTRlVOTEoyb1NKSjJPS1RTelIxaC9TQVBYMTVDNEM2Z0IiLCJtYWMiOiI5ODBhNDUzZGI5NDkwNTQwZTliZDY4MjE4OTUyZDk4MGZjYjMzOGZlODJhYTlkMzk0MWUwMWE4NWMwYTQwYTc2IiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IkJ3TmU3OFI0ejQ5dDFTZ1Z6SlowMWc9PSIsInZhbHVlIjoicGpwTXA5bzhhWTNQUkF3WXk5WVNITk52VTdib2FIbWR3MXI1ZHJsK2hhSkVqczZNM1MwVmVGV2ZiakxUaWk0bkV1di9sVzNVcFdWSzgvNW5EOTZFcmRkc2xjSmVIaGtuZ0RHLzBLc1RkS1BpemoyU2doUGNxb1JyTm1peU9laTYiLCJtYWMiOiIwNTI5ZDJlNjU2NzhlYzI2MzRhMDJlN2IzOTE0YzdlZjY1NzU3YmJiNjg3Njk5NTU1MWY0MzUxYWM2YzBkZjFjIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":70,\"memory\":6,\"hostname\":\"mahade\"}','2022-11-02 10:31:42'),(309,'97a554f5-c379-40e7-a7c6-19abf3191173','97a554f5-c7f8-46e7-bef7-7b66b2257dd6',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `users` where `id` = 1 limit 1\",\"time\":\"0.29\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/public\\/index.php\",\"line\":52,\"hash\":\"082e27d9c4fc4a40315cae2c646c0509\",\"hostname\":\"mahade\"}','2022-11-02 10:31:47'),(310,'97a554f5-c58e-4b58-965d-bca881f2da1a','97a554f5-c7f8-46e7-bef7-7b66b2257dd6',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `notifications` where `notifications`.`notifiable_id` = 1 and `notifications`.`notifiable_id` is not null and `notifications`.`notifiable_type` = \'App\\\\Models\\\\User\' order by `created_at` desc limit 6\",\"time\":\"0.31\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/View\\/Components\\/Header.php\",\"line\":20,\"hash\":\"5ab372a85df414ff5f619d5d31675a14\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:47'),(311,'97a554f5-c779-47e9-bae7-988ec610cdd3','97a554f5-c7f8-46e7-bef7-7b66b2257dd6',NULL,1,'debugbar','{\"requestId\":\"X35a8f97620410d9a34c6e447446a3fee\",\"hostname\":\"mahade\"}','2022-11-02 10:31:47'),(312,'97a554f5-c7c9-481c-bb18-ed9d06fb5e03','97a554f5-c7f8-46e7-bef7-7b66b2257dd6',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/users\",\"method\":\"GET\",\"controller_action\":\"App\\\\Http\\\\Controllers\\\\UserController@index\",\"middleware\":[\"web\",\"auth\"],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"sec-ch-ua\":\"\\\"Google Chrome\\\";v=\\\"107\\\", \\\"Chromium\\\";v=\\\"107\\\", \\\"Not=A?Brand\\\";v=\\\"24\\\"\",\"accept\":\"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,image\\/avif,image\\/webp,image\\/apng,*\\/*;q=0.8,application\\/signed-exchange;v=b3;q=0.9\",\"sec-ch-ua-mobile\":\"?0\",\"upgrade-insecure-requests\":\"1\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"sec-ch-ua-platform\":\"\\\"Linux\\\"\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"navigate\",\"sec-fetch-dest\":\"empty\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/dashboard\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IktRTjFVTFkxa3Q0ZVAxWkQvQnBGT2c9PSIsInZhbHVlIjoiQkJlcWo4RDEwQ3p3ZVpuMFllb3FSZlV0blR5d3ljblZ0YnV4TEJ6cEhBRnBubXdpRnhnUGlxQzRBN0EyQjJQaEtWMy9GS1RTU0NYT3lLVlRmNGNId2R4R2NzT3FySkFadUdGMDZpWGl5Rlg1NGx1Wk85NTg2cTVzQ244TWpqYmMiLCJtYWMiOiI2NjhlODUwN2ZiMDU3ZmRiZDUxNzE3ZjgzYmY4OGMwNTdlNjY2NWEzZjRmZWE3ZmFmNTVmNDZlNzJhZGI1ZDZjIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IjhKaDFZb0krRkdUa1cyQUo0UWtsVUE9PSIsInZhbHVlIjoiK2MrNzJhdHpZTmRENTVWLzcrVEIvT0xpS0g3OGc4NS9rRklOam5SOW5rNlVvSHd3UzNtY2Z5T2hzRkFaL3FYY0dUbk1yWjRGVGsyNHRBanZnQWdCMnlhYzFTUmdEWUpteHM3dGdYKzV1U0gvQmRKd1pFYmYrSUZHbWYvckxhcTMiLCJtYWMiOiJiYjA5NGZlMzc4MDFmZDZmMWM1OWIxODkzYmFkYzZjZDNkYWMzYjA1ZjkzNGZlZjlmMDY3ZDg0ZGNiMzJkM2U2IiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":{\"_token\":\"vLMipIVGcKQLcENP89sA3AvUggizJPQ8HLFW7LM6\",\"_previous\":{\"url\":\"http:\\/\\/127.0.0.1:8000\\/users\"},\"_flash\":{\"old\":[],\"new\":[]},\"url\":[],\"login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d\":1,\"PHPDEBUGBAR_STACK_DATA\":[]},\"response_status\":200,\"response\":{\"view\":\"\\/var\\/www\\/html\\/ecom_admin\\/resources\\/views\\/users\\/index.blade.php\",\"data\":[]},\"duration\":25,\"memory\":4,\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:47'),(313,'97a554f6-275e-4a40-85f8-89a3b3ab0645','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select * from `users` where `id` = 1 limit 1\",\"time\":\"0.39\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/public\\/index.php\",\"line\":52,\"hash\":\"082e27d9c4fc4a40315cae2c646c0509\",\"hostname\":\"mahade\"}','2022-11-02 10:31:48'),(314,'97a554f6-2acf-493b-898c-faa82b3386be','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select count(*) as aggregate from `users` where `is_active` = 1 and `is_clinician` = 0 and `is_superuser` = 0\",\"time\":\"0.32\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/Http\\/Controllers\\/UserController.php\",\"line\":230,\"hash\":\"48b10895517e94668f612f7ec946e71e\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:48'),(315,'97a554f6-2b45-44c3-81b4-c7cfac362578','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select `id`, `name`, `userid`, `photo`, `last_login`, `joining_date`, `is_active` from `users` where `is_active` = 1 and `is_clinician` = 0 and `is_superuser` = 0 order by `id` desc limit 10 offset 0\",\"time\":\"0.30\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/Http\\/Controllers\\/UserController.php\",\"line\":230,\"hash\":\"4b281f6498a04dd2012f363d32e2bcc9\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:48'),(316,'97a554f6-2d85-42ba-9c3f-01f55351de94','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"select `roles`.`id`, `roles`.`title`, `role_user`.`user_id` as `pivot_user_id`, `role_user`.`role_id` as `pivot_role_id`, `role_user`.`is_primary` as `pivot_is_primary` from `roles` inner join `role_user` on `roles`.`id` = `role_user`.`role_id` where `role_user`.`user_id` in (10, 113) and `is_primary` = 1\",\"time\":\"0.40\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/app\\/Http\\/Controllers\\/UserController.php\",\"line\":230,\"hash\":\"b5fcb1f312e7f9ac83d96f32ac6780fc\",\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:48'),(317,'97a554f6-30e5-4c4d-96f5-6d951cf39af9','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'debugbar','{\"requestId\":\"X60b52da43da283b75ada262ecbbb46e0\",\"hostname\":\"mahade\"}','2022-11-02 10:31:48'),(318,'97a554f6-3171-4504-96b7-4e1a82e3e538','97a554f6-3199-4143-8ced-dc1b630cc02f',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/ajax\\/users\\/get-users?_=1667363508032&columns%5B0%5D%5Bdata%5D=id&columns%5B0%5D%5Bname%5D=id&columns%5B0%5D%5Bsearchable%5D=false&columns%5B0%5D%5Borderable%5D=true&columns%5B0%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B0%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B1%5D%5Bdata%5D=userid&columns%5B1%5D%5Bname%5D=users.userid&columns%5B1%5D%5Bsearchable%5D=true&columns%5B1%5D%5Borderable%5D=false&columns%5B1%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B1%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B2%5D%5Bdata%5D=photo&columns%5B2%5D%5Bname%5D=photo&columns%5B2%5D%5Bsearchable%5D=false&columns%5B2%5D%5Borderable%5D=false&columns%5B2%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B2%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B3%5D%5Bdata%5D=name&columns%5B3%5D%5Bname%5D=users.name&columns%5B3%5D%5Bsearchable%5D=true&columns%5B3%5D%5Borderable%5D=true&columns%5B3%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B3%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B4%5D%5Bdata%5D=user_type&columns%5B4%5D%5Bname%5D=user_type&columns%5B4%5D%5Bsearchable%5D=true&columns%5B4%5D%5Borderable%5D=false&columns%5B4%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B4%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B5%5D%5Bdata%5D=status&columns%5B5%5D%5Bname%5D=users.is_active&columns%5B5%5D%5Bsearchable%5D=true&columns%5B5%5D%5Borderable%5D=true&columns%5B5%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B5%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B6%5D%5Bdata%5D=joining_date&columns%5B6%5D%5Bname%5D=users.joining_date&columns%5B6%5D%5Bsearchable%5D=false&columns%5B6%5D%5Borderable%5D=true&columns%5B6%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B6%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B7%5D%5Bdata%5D=last_login&columns%5B7%5D%5Bname%5D=users.last_login&columns%5B7%5D%5Bsearchable%5D=false&columns%5B7%5D%5Borderable%5D=true&columns%5B7%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B7%5D%5Bsearch%5D%5Bregex%5D=false&columns%5B8%5D%5Bdata%5D=action&columns%5B8%5D%5Bname%5D=action&columns%5B8%5D%5Bsearchable%5D=false&columns%5B8%5D%5Borderable%5D=false&columns%5B8%5D%5Bsearch%5D%5Bvalue%5D=&columns%5B8%5D%5Bsearch%5D%5Bregex%5D=false&draw=1&length=10&order%5B0%5D%5Bcolumn%5D=0&order%5B0%5D%5Bdir%5D=desc&search%5Bvalue%5D=&search%5Bregex%5D=false&start=0\",\"method\":\"GET\",\"controller_action\":\"App\\\\Http\\\\Controllers\\\\UserController@getUsers\",\"middleware\":[\"web\",\"auth\"],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"sec-ch-ua\":\"\\\"Google Chrome\\\";v=\\\"107\\\", \\\"Chromium\\\";v=\\\"107\\\", \\\"Not=A?Brand\\\";v=\\\"24\\\"\",\"accept\":\"application\\/json, text\\/javascript, *\\/*; q=0.01\",\"x-requested-with\":\"XMLHttpRequest\",\"sec-ch-ua-mobile\":\"?0\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"sec-ch-ua-platform\":\"\\\"Linux\\\"\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"cors\",\"sec-fetch-dest\":\"empty\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/users\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IjI2cm54aXpsUzBnbVJqczZEN3ZCeWc9PSIsInZhbHVlIjoieTdxcmxDeE5xNlFpVXkxNkhVQk5iQkY1ZHdPcFVvYjZZc3RqcGw0VytZeTZ5VFJNTUdia0FQSWtVd0NhRnljMDZ2RlF6QjlSMTJ2VTZQNURXSjJxSFlGOFpFWHVTWVY3VnpaN20vbjRYK3JtNnhacE15MEVUbjVINUIyUk84bjAiLCJtYWMiOiI1MTNjNjhiZTU4ZTAxYTRiMmZhNDYzNzMxOGYxY2NmN2NlMzI3Zjc4OWUwODIzOTYwMjg0MGNjM2YxYThjMWVlIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IlJPdDkycXhGb2dCdnRKUzlLbWxqZVE9PSIsInZhbHVlIjoiT0NGZWl6K2FoaU10cU93QzNlM3UvMFplSURPeEsxUnNLdnVRV3V4NlUwZnJHdDdjR011QTdNMkJaSTZybVB2L0JlU2lHM0Q0L1RHYzJoWTZuVEpRV2dCMUZsMEpqbTkzbWszbHRUeEFrWEI2QStIenRLOU9zTFdYYjIwTHFjaVciLCJtYWMiOiJjYTk3MTljOTc4MjJhNjUxNGFlZmZhM2U5YWJjNmRjMmVhZDYyNGI2NjNiMmI5NzNjYzdhNDg0ZmJiOThjMWJlIiwidGFnIjoiIn0%3D\"},\"payload\":{\"draw\":\"1\",\"columns\":[{\"data\":\"id\",\"name\":\"id\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"userid\",\"name\":\"users.userid\",\"searchable\":\"true\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"photo\",\"name\":\"photo\",\"searchable\":\"false\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"name\",\"name\":\"users.name\",\"searchable\":\"true\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"user_type\",\"name\":\"user_type\",\"searchable\":\"true\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"status\",\"name\":\"users.is_active\",\"searchable\":\"true\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"joining_date\",\"name\":\"users.joining_date\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"last_login\",\"name\":\"users.last_login\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"action\",\"name\":\"action\",\"searchable\":\"false\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}}],\"order\":[{\"column\":\"0\",\"dir\":\"desc\"}],\"start\":\"0\",\"length\":\"10\",\"search\":{\"value\":null,\"regex\":\"false\"},\"_\":\"1667363508032\"},\"session\":{\"_token\":\"vLMipIVGcKQLcENP89sA3AvUggizJPQ8HLFW7LM6\",\"_previous\":{\"url\":\"http:\\/\\/127.0.0.1:8000\\/users\"},\"_flash\":{\"old\":[],\"new\":[]},\"url\":[],\"login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d\":1},\"response_status\":200,\"response\":{\"draw\":1,\"recordsTotal\":2,\"recordsFiltered\":2,\"data\":[{\"id\":113,\"name\":\"<p class=\\\"font-w600 mb-0\\\">\\n                            <a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/113\\\">Mahade<\\/a>\\n                        <\\/p>\\n                        <small class=\\\"text-muted mb-0\\\">#123<\\/small>\",\"userid\":\"123\",\"photo\":\"<p class=\'profile-icon bg-info\'>M<\\/p>\",\"last_login\":\"-\",\"joining_date\":\"02 Nov 2022\",\"is_active\":1,\"roles\":[{\"id\":1,\"title\":\"Admin\",\"pivot\":{\"user_id\":113,\"role_id\":1,\"is_primary\":1}}],\"user_type\":\"Admin\",\"status\":\"<span class=\'badge badge-success\'>Active<\\/span><\\/span>\",\"action\":\"<a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/113\\\"\\n                        class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                        title=\\\"View\\\"><i class=\\\"fa fa-fw fa-eye\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/113\\/edit\\\"\\n                        class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                        title=\\\"Edit\\\"><i class=\\\"fa fa-fw fa-pen\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/113\\/deactivate\\\"\\n                            onClick=\\\"return confirmDeactivate()\\\"\\n                            class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                            title=\\\"Deactivate\\\"><i class=\\\"fa fa-fw fa-user-lock\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/113\\/password-reset\\\"\\n                        onClick=\\\"return confirmPasswordReset()\\\"\\n                        class=\\\"btn btn-sm btn-alt-info\\\"\\n                        title=\\\"Password Reset\\\"><i class=\\\"fa fa-fw fa-fingerprint\\\"><\\/i><\\/a>\",\"DT_RowIndex\":1},{\"id\":10,\"name\":\"<p class=\\\"font-w600 mb-0\\\">\\n                            <a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/10\\\">Admin<\\/a>\\n                        <\\/p>\\n                        <small class=\\\"text-muted mb-0\\\">#admin<\\/small>\",\"userid\":\"admin\",\"photo\":\"<img src=\'http:\\/\\/127.0.0.1:8000\\/storage\\/images\\/users\\/tCaHA31kbMLh54cr15aH08JV5QuSh6J6ofuZC3Jo.jpg\' class=\'img-avatar img-avatar48\' alt=\'Client Photo\' \\/>\",\"last_login\":\"01 Nov 2022 12:21 pm\",\"joining_date\":\"-\",\"is_active\":1,\"roles\":[],\"user_type\":\"-\",\"status\":\"<span class=\'badge badge-success\'>Active<\\/span><\\/span>\",\"action\":\"<a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/10\\\"\\n                        class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                        title=\\\"View\\\"><i class=\\\"fa fa-fw fa-eye\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/10\\/edit\\\"\\n                        class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                        title=\\\"Edit\\\"><i class=\\\"fa fa-fw fa-pen\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/10\\/deactivate\\\"\\n                            onClick=\\\"return confirmDeactivate()\\\"\\n                            class=\\\"btn btn-sm btn-alt-info mr-1\\\"\\n                            title=\\\"Deactivate\\\"><i class=\\\"fa fa-fw fa-user-lock\\\"><\\/i><\\/a><a href=\\\"http:\\/\\/127.0.0.1:8000\\/users\\/10\\/password-reset\\\"\\n                        onClick=\\\"return confirmPasswordReset()\\\"\\n                        class=\\\"btn btn-sm btn-alt-info\\\"\\n                        title=\\\"Password Reset\\\"><i class=\\\"fa fa-fw fa-fingerprint\\\"><\\/i><\\/a>\",\"DT_RowIndex\":2}],\"queries\":[{\"query\":\"select count(*) as aggregate from `users` where `is_active` = ? and `is_clinician` = ? and `is_superuser` = ?\",\"bindings\":[1,0,0],\"time\":0.32},{\"query\":\"select `id`, `name`, `userid`, `photo`, `last_login`, `joining_date`, `is_active` from `users` where `is_active` = ? and `is_clinician` = ? and `is_superuser` = ? order by `id` desc limit 10 offset 0\",\"bindings\":[1,0,0],\"time\":0.3},{\"query\":\"select `roles`.`id`, `roles`.`title`, `role_user`.`user_id` as `pivot_user_id`, `role_user`.`role_id` as `pivot_role_id`, `role_user`.`is_primary` as `pivot_is_primary` from `roles` inner join `role_user` on `roles`.`id` = `role_user`.`role_id` where `role_user`.`user_id` in (10, 113) and `is_primary` = ?\",\"bindings\":[1],\"time\":0.4}],\"input\":{\"draw\":\"1\",\"columns\":[{\"data\":\"id\",\"name\":\"id\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"userid\",\"name\":\"users.userid\",\"searchable\":\"true\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"photo\",\"name\":\"photo\",\"searchable\":\"false\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"name\",\"name\":\"users.name\",\"searchable\":\"true\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"user_type\",\"name\":\"user_type\",\"searchable\":\"true\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"status\",\"name\":\"users.is_active\",\"searchable\":\"true\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"joining_date\",\"name\":\"users.joining_date\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"last_login\",\"name\":\"users.last_login\",\"searchable\":\"false\",\"orderable\":\"true\",\"search\":{\"value\":null,\"regex\":\"false\"}},{\"data\":\"action\",\"name\":\"action\",\"searchable\":\"false\",\"orderable\":\"false\",\"search\":{\"value\":null,\"regex\":\"false\"}}],\"order\":[{\"column\":\"0\",\"dir\":\"desc\"}],\"start\":\"0\",\"length\":\"10\",\"search\":{\"value\":null,\"regex\":\"false\"},\"_\":\"1667363508032\"}},\"duration\":43,\"memory\":8,\"hostname\":\"mahade\",\"user\":{\"id\":1,\"name\":\"Super Admin\",\"email\":\"superadmin@example.com\"}}','2022-11-02 10:31:48'),(319,'97a554f8-e354-438a-88df-4d9547222c8a','97a554f8-e40b-449d-a4e9-b2e9ec7b5551',NULL,1,'debugbar','{\"requestId\":\"X22c3f2d3cf8b26c7799a6ecb3673cf4d\",\"hostname\":\"mahade\"}','2022-11-02 10:31:49'),(320,'97a554f8-e3e2-4f25-ba4c-96e8534bb23c','97a554f8-e40b-449d-a4e9-b2e9ec7b5551',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IjB5d1N0THRZWVZxa2RlTy9pQjZsWFE9PSIsInZhbHVlIjoiWlRwQjRZc2Y1VUR1ZDRNbmRkeHdDV2hkTExTb0hEWjcveTBkbWQya216U3E3d3NEWmlvdjFYNW41aXl1RkNXUUYrMmVWdDNDUGZTK3loS0RuTFBibkRZcnBVTkhlckNnRTI2MTVtSU14a2dHcWJCVThMU2pXUTVrMmJob3VNcnQiLCJtYWMiOiI5MDljOWQ4N2UwYzEyMTY2NTY1N2M0N2MyZTVjYjMyYjNlZjQ3MmIyMTVlYTFiN2EwYzkyODVjZDIzYTYwNDIyIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IkhVem9sdkVCaDE1Tm5sbkFpK3E2QVE9PSIsInZhbHVlIjoiZW4wNVFGRTBKZWpmWXB0Rk03QjZUVUFlbnhadkJRVmo0VmtSVXI4U2d2M3NMUnZrWXdMZHdJa09hTEs4Y1B1c1BuN2lXeTJHSU9xS2tDbVJTVHR4bm9EWndxMEx4UkpsajF5bTBxYXBoWFl5OTFKbWlDVFlFQVNjekhjWVZ2c3oiLCJtYWMiOiJmM2ZlMDU0N2EzYjU1MzFkZGY2NzMxMWIyZGNmYjMyMjYwY2E5YzVkZWQ5YWM3NDc5Njc4MTEwZTdlN2RkNzQ0IiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":48,\"memory\":4,\"hostname\":\"mahade\"}','2022-11-02 10:31:49'),(321,'97a5554f-76ac-4bb4-a19b-5d227b31e692','97a5554f-7750-443e-8991-41eaa1ef48ea',NULL,1,'debugbar','{\"requestId\":\"X60d5f79f72beb406d22890d24eb9ed0a\",\"hostname\":\"mahade\"}','2022-11-02 10:32:46'),(322,'97a555aa-5114-4e86-9fec-3b86b510f0dd','97a555aa-51a5-430c-bde1-84abf7895d2d',NULL,1,'debugbar','{\"requestId\":\"X30f3f867a6db7108ccc81ea92103c484\",\"hostname\":\"mahade\"}','2022-11-02 10:33:46'),(323,'97a555bc-9ff7-4ac8-acd9-4b1efa072596','97a555bc-a070-4f37-8dab-7cdd123e4971',NULL,1,'debugbar','{\"requestId\":\"X8a9e2745a1142c511d1b51ced5b3fd4d\",\"hostname\":\"mahade\"}','2022-11-02 10:33:58'),(324,'97a555c4-1629-4714-9f4d-e56626316c73','97a555c4-16fd-4fd4-99bb-6046288dfeef',NULL,1,'debugbar','{\"requestId\":\"X80c82bfaa203fff9798adf3cc7f310cb\",\"hostname\":\"mahade\"}','2022-11-02 10:34:03'),(325,'97a555c4-16cc-48da-a054-2718eddbac40','97a555c4-16fd-4fd4-99bb-6046288dfeef',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IlhKbklEeTFpN0tyemF1QXlpK2Z5bmc9PSIsInZhbHVlIjoiUXNuMlF1NENXVUFGenVXRE5xbDc4R3pOYTBhSmtZcGhHWGFmSkdtRUtqQ3ZGNE1oQk0wWms4c0hGYUR0dnlLVm1WTUdvVFErOUJFMXdaN2JNWW5nSTljblNnYXFBTXdWZVVZd3JvM044U0VzWjlDRFdJakRKMkZQTTlwTmZXYVUiLCJtYWMiOiJiNDg0YzliZDk0YWIxYmJlZTU0ZTU5MTU2ZTUyZTIwNGY5ZWNlMGE2ZjA1ZTdlMmJhNjFiM2UyNjMyMmM3NWEwIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6ImVNUnZ4dmM1MzNMMWtmcFZxWVoyQ2c9PSIsInZhbHVlIjoiNGRpUDVmTS96bU05VExIVVYvRG80WWFIZ2dKTmY2ZWJ4WWthWk12WHUxSzcrU3pnZWJFcldLS1BQL1U1bmtSdnNsaDM3aTUybms0Qm9WbmQzOTBwbWFpQmlXN2FOMDEwa3lRMkYzVkhOWnBROWZ2czdNelVza2pSV01oK1ZQNk0iLCJtYWMiOiJhODAyN2Q3MWQ1ODA3NmQ0ZjljYTM0OTFhNDRmOGM1MWYzOGY3Y2VlNjFkZmQxMDFmMmVmNzk1MDk2ZjVmZDBmIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":56,\"memory\":6,\"hostname\":\"mahade\"}','2022-11-02 10:34:03'),(326,'97a555cb-f254-4b73-a2af-a25fd758a052','97a555cb-f389-461a-8596-e4bfe8a6956e',NULL,1,'query','{\"connection\":\"mysql\",\"bindings\":[],\"sql\":\"delete from `telescope_entries` where `created_at` < \'2022-11-01 10:34:08\' limit 1000\",\"time\":\"0.47\",\"slow\":false,\"file\":\"\\/var\\/www\\/html\\/ecom_admin\\/artisan\",\"line\":37,\"hash\":\"7a2bb27e7eee509dd05eaaccb1b357d7\",\"hostname\":\"mahade\"}','2022-11-02 10:34:08'),(327,'97a555cb-f378-4ba6-8490-2b801342662c','97a555cb-f389-461a-8596-e4bfe8a6956e',NULL,1,'command','{\"command\":\"telescope:prune\",\"exit_code\":0,\"arguments\":{\"command\":\"telescope:prune\"},\"options\":{\"hours\":\"24\",\"help\":false,\"quiet\":false,\"verbose\":false,\"version\":false,\"ansi\":null,\"no-interaction\":false,\"env\":null},\"hostname\":\"mahade\"}','2022-11-02 10:34:08'),(328,'97a555d3-792c-4bda-b42f-7c5acacbf73e','97a555d3-79d8-4eb6-aa5c-bddc13acb1f6',NULL,1,'debugbar','{\"requestId\":\"X3ff7c8853a24d76158ed9b2fa9cee7ce\",\"hostname\":\"mahade\"}','2022-11-02 10:34:13'),(329,'97a555d3-79b0-4d4b-be05-b228e9dea103','97a555d3-79d8-4eb6-aa5c-bddc13acb1f6',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IitxMmR1MHpTdElrNlNmczIzeTVsN3c9PSIsInZhbHVlIjoieGtDenJ4blhtY1oxeS90TUlibFVpY0d2RXZGckJ1NUtKdm5QeUZpbWZkQjcwUUE2RW1KUEhLZ29OTzBYdGJHRmpqNXREVUlJakNkRzZLTUgxd21FR3ZwWHZpTXJLV0Myak5nQVN1RjRjNWpISlFha01yLzNPYnpyK09VMXdqQloiLCJtYWMiOiI0OTUwNzZiMjQ0MDNhMjE2YWZiZTNiMWJlZjcyMTY4ZDdlYWYxNGE0YTZmMDYxYTExMTQ4NGMxYjcyOTZhNmIzIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6ImE0b2lpTWFZZzdsankvVk1KTVNUWGc9PSIsInZhbHVlIjoic2YvRVc0SGJDY2UvMzJrQ2ZjT1AxTlBpUzhwOVBTSUpjT3NCQUlFSkpVb2lZWU5hQVEwTUtVNklaRERqUFpMTzJCajg5djhOU05lN3RCcFpWTnAzdDkrMy8rbStPYWYvMHovV0Z6a21GMno4QWpsYVo1czJISVRzcFh6UDFrcXAiLCJtYWMiOiI5NTY2YTM0YmRmM2Y1ZjQ4NmE4NDAxNDA3YzM0YmQ5NjBmZWJlMzAxM2MxMmNkODZlYjQzMTA2ODE0MmQ4MDM4IiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":51,\"memory\":6,\"hostname\":\"mahade\"}','2022-11-02 10:34:13'),(330,'97a55679-78d3-4e8b-b795-017ef3bb0478','97a55679-7962-47c9-b1ad-b1e4cb6b949a',NULL,1,'debugbar','{\"requestId\":\"Xf0600c4240594c3a030a24a9126df520\",\"hostname\":\"mahade\"}','2022-11-02 10:36:01'),(331,'97a55679-793c-4c70-af01-4bfa2fc8a1c3','97a55679-7962-47c9-b1ad-b1e4cb6b949a',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6IlZMYVQ4Zkc3OUhXZ2NpZ203bDRNd0E9PSIsInZhbHVlIjoieElBbmV2dUU1VThjTUJFclA2aHU2YVJhamVZUm1VZHJ1YW4zT0FKZGt3TlVkZGZsMDRUMUpEcDM3K0FCTjVzUVMzYjhUdzlhQlpxNStyWitZSXc0VlAyQVIrbDFSdTA0dE9yaUVRWGUxY1ViRGQ4UTlleDlYSndjUzZYTUVwSXEiLCJtYWMiOiJkOTBiYzlkYmU4MWVkMmYzYzI0ZGZiZGMxMTRmZDNkMThiYzE3NGRhYWE5NWVlNjkxMWUzN2JhZWEzMTQ1Y2Y1IiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6Im1QeFErbGRDY3dIZXB6TzY5RWhURnc9PSIsInZhbHVlIjoiSjUxdTV4MHVhSXFod2U5c1kzejdoNE1ZN2ZYUXA0eDlxZmVZQWgvWVArMEFZU1llNEdkSnRUVkgrNkRBakRpVXpHbUlnZ2ZmTFM1b0dKWFRBUzdJWUpWWElZUUZ5VUQrczNONVV0MlZyMGxSSVhxTVNuZ1NIZXp2ZlV0d09JL1AiLCJtYWMiOiJmMGZlMWRjZDlkZGIyZTdlMjFlYTdlYTIzNzUxNjJkYjA4MGE2YWJhYmY4NDMwNWI1MzEwOWIwZWM1YTQ5NTc5IiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":48,\"memory\":2,\"hostname\":\"mahade\"}','2022-11-02 10:36:01'),(332,'97a55871-253c-4c36-b76d-9af732aab768','97a55871-25fa-4b00-bc39-63f69903c469',NULL,1,'debugbar','{\"requestId\":\"X2cac17c3afb4dc32aa8dbb4ac4cfb427\",\"hostname\":\"mahade\"}','2022-11-02 10:41:32'),(333,'97a55871-25cd-4afa-8ac8-794a5b5d8fec','97a55871-25fa-4b00-bc39-63f69903c469',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6Ikhjc0M4Rk1iSjcwVHZXOEM4V2ZXSFE9PSIsInZhbHVlIjoiYTdxU01SU3lsRDZrVTBVZ1YzL1BOZUkrR2ZFR0pGRGUwUXhEaWFuLzc1cVVsMVRqelJyYi9OVGtuYUhNL3I2dENUM0MwOFh3bWl0TUxLV3hYd2REcHhNLzhPZUdWcGNNZGpLUTVVM04ybXFOSUtKNS9LNDZRbldUM1NFNE5QR2kiLCJtYWMiOiJlYTlhNmE2Mzc3NGNlZWRmNjA5YjI5ZjkyODg5MDc1OGEzNDIwY2U0MTZmZjFhMjM2ZWIyYWYzNWI5Y2NkNzhjIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6IlZzMzN5Zk5OLzBhaWVTZ09EM1dEUHc9PSIsInZhbHVlIjoiSlZyMFhUdVFNMVlzM1o0UVp3N3JmUTU2eEdsOVFFbzlzeVZxdUM0dGNhQlVMYlA4UGd2cHBLTzROV1lIeHVLOXdRWUFLblVLVnM0aUwwOHV0bmlHK3YrWlBsSmwvQmZCWmYyenRIa3hRVGdwM011V2tsU05qRUlIcTlISVZocnAiLCJtYWMiOiJmMmEzMGEyNmUwNzNlNzU2NTA4NWM0OWFhOTAzZTMyYzQyMzA0NTI3OTgwNTI0OGNjOWZlMDk5MWE0ZTk4MTVlIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":48,\"memory\":2,\"hostname\":\"mahade\"}','2022-11-02 10:41:32'),(334,'97a55a68-d304-43fc-8ea6-c547afedd79d','97a55a68-d3e9-48c5-993e-a155aac834db',NULL,1,'debugbar','{\"requestId\":\"X28c0e1a4a017ef07c3ad85f25d663278\",\"hostname\":\"mahade\"}','2022-11-02 10:47:02'),(335,'97a55a68-d3b2-41a5-8f9b-3df44bffc6ac','97a55a68-d3e9-48c5-993e-a155aac834db',NULL,1,'request','{\"ip_address\":\"127.0.0.1\",\"uri\":\"\\/service-worker.js\",\"method\":\"GET\",\"controller_action\":null,\"middleware\":[],\"headers\":{\"host\":\"127.0.0.1:8000\",\"connection\":\"keep-alive\",\"cache-control\":\"max-age=0\",\"accept\":\"*\\/*\",\"service-worker\":\"script\",\"sec-fetch-site\":\"same-origin\",\"sec-fetch-mode\":\"same-origin\",\"sec-fetch-dest\":\"serviceworker\",\"referer\":\"http:\\/\\/127.0.0.1:8000\\/service-worker.js\",\"user-agent\":\"Mozilla\\/5.0 (X11; Linux x86_64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/107.0.0.0 Safari\\/537.36\",\"accept-encoding\":\"gzip, deflate, br\",\"accept-language\":\"en-US,en;q=0.9\",\"cookie\":\"XSRF-TOKEN=eyJpdiI6InlkVGpzZWx4OTdVYUQ1cWtwQVpTQUE9PSIsInZhbHVlIjoiR2t4UU03Y1VzQzc5Y3JVSVAvY1k0aUNYVUdlbHdFS2RYVExuQldCMytLMy93YWRVQjR0MGN0UWt0Zmx1RVplUUx3RVlzVWJTbkhIYkt2aGZ4V1FJQnFaWjBVdzlqSzEyekpVczJDN1orb0toallGcGtBL2xXUnF1WFEvSFFtdzIiLCJtYWMiOiI0OTc4YWQxMjU5YjE3MTA1OTZkMjYyOGQwYWQ1YTRjYWUzOGJlYjI0OGY1ZDc4M2I4MjM4MDAxZTg5NzM5YTgzIiwidGFnIjoiIn0%3D; ecom_session=eyJpdiI6ImxlUDdaWkdOeWZuZUh5WFh0a29uY0E9PSIsInZhbHVlIjoiRkRKVlZaZkh4SUZBRWgwZEd5RkhpZndRK0hQUTRlWkI4Qlc1bDlFZHVlMW9RUlhUdm1CclF0bDlieDg1ZzFWREVudTBiV2pwYlJ2V1FBbTJlNVdFZ1l5YVlMZlRRRURFS1BlRGUweXB3dHh2U1NlTlJKdEVOaUE1aVdzK1BTdFkiLCJtYWMiOiI0NDlkOGFhN2JiMTVhYmEyNDc5Zjg1MzNkZmJmZDA5Zjg0NDUzOGRkNTZiZWYxYTAyZjY1Y2QwZDY0Y2FiMmJlIiwidGFnIjoiIn0%3D\"},\"payload\":[],\"session\":[],\"response_status\":404,\"response\":\"HTML Response\",\"duration\":59,\"memory\":2,\"hostname\":\"mahade\"}','2022-11-02 10:47:02');
/*!40000 ALTER TABLE `telescope_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telescope_entries_tags`
--

DROP TABLE IF EXISTS `telescope_entries_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `telescope_entries_tags` (
  `entry_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  KEY `telescope_entries_tags_entry_uuid_tag_index` (`entry_uuid`,`tag`),
  KEY `telescope_entries_tags_tag_index` (`tag`),
  CONSTRAINT `telescope_entries_tags_entry_uuid_foreign` FOREIGN KEY (`entry_uuid`) REFERENCES `telescope_entries` (`uuid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telescope_entries_tags`
--

LOCK TABLES `telescope_entries_tags` WRITE;
/*!40000 ALTER TABLE `telescope_entries_tags` DISABLE KEYS */;
INSERT INTO `telescope_entries_tags` VALUES ('97a554e9-9334-46ac-a333-2a418dd49372','Auth:1'),('97a554e9-94e8-4ed0-9f61-7232ea111441','Auth:1'),('97a554e9-978f-4476-9e36-7e4df30a8c65','Auth:1'),('97a554f5-c58e-4b58-965d-bca881f2da1a','Auth:1'),('97a554f5-c7c9-481c-bb18-ed9d06fb5e03','Auth:1'),('97a554f6-2acf-493b-898c-faa82b3386be','Auth:1'),('97a554f6-2b45-44c3-81b4-c7cfac362578','Auth:1'),('97a554f6-2d85-42ba-9c3f-01f55351de94','Auth:1'),('97a554f6-3171-4504-96b7-4e1a82e3e538','Auth:1');
/*!40000 ALTER TABLE `telescope_entries_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telescope_monitoring`
--

DROP TABLE IF EXISTS `telescope_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `telescope_monitoring` (
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telescope_monitoring`
--

LOCK TABLES `telescope_monitoring` WRITE;
/*!40000 ALTER TABLE `telescope_monitoring` DISABLE KEYS */;
/*!40000 ALTER TABLE `telescope_monitoring` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `timeslots`
--

DROP TABLE IF EXISTS `timeslots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `timeslots` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `timeslots`
--

LOCK TABLES `timeslots` WRITE;
/*!40000 ALTER TABLE `timeslots` DISABLE KEYS */;
INSERT INTO `timeslots` VALUES (1,'00:00:00','02:00:00',0,'2021-03-10 14:15:04','2022-11-01 09:29:24'),(2,'02:00:00','04:00:00',0,'2021-03-10 14:15:04','2022-11-01 09:29:25'),(3,'04:00:00','06:00:00',0,'2021-03-10 14:15:04','2022-11-01 09:29:26'),(4,'06:00:00','08:00:00',0,'2021-03-10 14:15:04','2022-11-01 09:29:31'),(6,'10:00:00','12:00:00',0,'2021-03-10 14:15:04','2022-11-01 09:29:29'),(7,'12:00:00','14:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(8,'14:00:00','16:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(9,'16:00:00','18:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(10,'18:00:00','20:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(11,'20:00:00','22:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(12,'22:00:00','00:00:00',1,'2021-03-10 14:15:04','2021-03-10 14:15:04'),(14,'08:05:00','09:55:00',1,'2021-03-18 15:58:12','2021-03-18 15:58:12');
/*!40000 ALTER TABLE `timeslots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `userid` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` tinyint(4) DEFAULT NULL COMMENT '1 - Male, 2 - Female, 3 - Other',
  `dob` date DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `post_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district_id` smallint(5) unsigned DEFAULT NULL,
  `em_contact_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Emergency contact details',
  `em_contact_relation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `em_contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `em_contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `last_educational_qual` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_clinician` tinyint(1) NOT NULL DEFAULT 0,
  `clinician_type` smallint(5) unsigned DEFAULT NULL COMMENT '1 - Counselor, 2 - Phyciatrist',
  `clinician_service_tier_id` int(10) unsigned DEFAULT NULL COMMENT 'Foreign key: `service_tiers - id`',
  `supervisor_id` int(10) unsigned DEFAULT NULL COMMENT 'Foreign Key: `users - id`',
  `employment_type` smallint(5) unsigned NOT NULL DEFAULT 1 COMMENT '1 - Permanent, 2 - Part time, 3 - Contractual',
  `signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_superuser` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_userid_unique` (`userid`),
  KEY `users_district_id_foreign` (`district_id`),
  CONSTRAINT `users_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','superadmin','superadmin@example.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2021-03-08',NULL,0,NULL,NULL,NULL,1,NULL,NULL,1,1,NULL,'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'2022-11-02 04:19:07','2021-03-08 11:25:51','2022-11-02 04:19:07'),(10,'Admin','admin','admin@example.com',1,'2021-02-22','1','-','1226','01555555555','images/users/tCaHA31kbMLh54cr15aH08JV5QuSh6J6ofuZC3Jo.jpg',1,'-','-','01111111111','a@a.c',NULL,NULL,0,NULL,NULL,NULL,1,NULL,NULL,1,0,NULL,'$2y$10$lnHvBx.NHPjjTPz/GOOBjeWAkLTLp7NX2un7mPOpwLLqC8/XdE4Tu',NULL,'2022-11-01 06:21:22','2021-03-09 10:18:18','2022-11-02 04:24:49'),(113,'Mahade','123','abc@gmail.com',1,'2022-11-02','1','Test','1455','01695955995',NULL,2,'zfvdasfv','dgsf','56596598595','abc@gmail.com','2022-11-02',NULL,0,NULL,NULL,NULL,1,NULL,NULL,1,0,NULL,'$2y$10$vIEOP6DnUNYXS92q8RBneO763tS/3k4wKzN2fMVwBlMcPHrnvNgRu',NULL,NULL,'2022-11-02 04:25:55','2022-11-02 04:29:12');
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

-- Dump completed on 2022-11-02 10:47:12
