-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: nwlaundry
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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'super_admin',
  `outlet_id` bigint(20) unsigned DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_username_unique` (`username`),
  KEY `admins_outlet_id_foreign` (`outlet_id`),
  CONSTRAINT `admins_outlet_id_foreign` FOREIGN KEY (`outlet_id`) REFERENCES `outlets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'Administrator NW Express','admin','$2y$12$tXKElZEIRHf5KcdPB7Y3P.DFHnU0MDloZSVI3qKvf1BwR4jD8Xbue','super_admin',NULL,NULL,'2026-11-26 07:18:57','2026-11-26 07:18:57'),(2,'Admin Cabang Srikandi','admin_srikandi','$2y$12$YIEas1q7d7jj/uqPPI48.Ov9yIlP9TGL3cp802brteeJ27IqHS53.','admin_outlet',1,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(3,'Admin Cabang Rambutan','admin_rambutan','$2y$12$tIcHdZBiRlY0D1EzUv2Od.ryTc/s0hBl/RCc6X0Va.9gQcTXQb0QW','admin_outlet',2,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(4,'Admin Cabang Kapau Sari','admin_kapau','$2y$12$rHtxelQL3EsvNQ0wEnEJ5.cE0BQKxFBq/.PuDu3BeofJQIQ.8Rz4y','admin_outlet',3,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(5,'Admin Cabang Tengku Bey','admin_tengkubey','$2y$12$F2BhPKFZUVny8gW1hA3amu4eL6xnHXXae4U.wKKkMo1Q4KtEtUXAm','admin_outlet',4,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(6,'Admin Cabang Melati Sukajadi','admin_sukajadi','$2y$12$KEOhdYpkH2YQkEesz.ml0eKxqk9HkuUvbpaBKpetX2f9LjLXKWtTi','admin_outlet',5,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(7,'Admin Cabang Melati Indah','admin_melatiindah','$2y$12$5Y00RKvkRWkaBg9L0RBabeA6JFFE3Y9PH.8S166eV0oxECAx2ebey','admin_outlet',6,NULL,'2026-11-26 07:18:59','2026-11-26 07:18:59');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_profiles`
--

DROP TABLE IF EXISTS `business_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `brand_name` varchar(255) NOT NULL DEFAULT 'NWlaundry',
  `logo` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text NOT NULL,
  `promotion_text` text DEFAULT NULL,
  `main_whatsapp` varchar(30) NOT NULL,
  `pickup_radius` varchar(50) NOT NULL DEFAULT '3 km',
  `business_address` text NOT NULL,
  `operating_hours` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_profiles`
--

LOCK TABLES `business_profiles` WRITE;
/*!40000 ALTER TABLE `business_profiles` DISABLE KEYS */;
INSERT INTO `business_profiles` VALUES (1,'NW Express Laundry',NULL,'BERSIH, RAPI, WANGI & CEPAT, KAMI SOLUSINYA!','NW Express Laundry merupakan usaha jasa laundry yang menyediakan layanan pencucian pakaian dan berbagai kebutuhan laundry dengan mengutamakan kebersihan, kerapian, keharuman, serta pelayanan yang praktis. Kami Jemput, Kami Antar.','Gratis Antar Jemput (Radius 4 km)','085274132311','4 km','Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','2026-11-26 07:18:59','2026-11-26 07:18:59');
/*!40000 ALTER TABLE `business_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_admins_table',1),(5,'2026_01_01_000002_create_outlets_table',1),(6,'2026_01_01_000003_create_service_categories_table',1),(7,'2026_01_01_000004_create_services_table',1),(8,'2026_01_01_000005_create_service_prices_table',1),(9,'2026_01_01_000006_create_orders_table',1),(10,'2026_01_01_000007_create_order_items_table',1),(11,'2026_01_01_000008_create_business_profiles_table',1),(12,'2026_01_01_000009_create_promos_table',1),(13,'2026_01_01_000010_add_role_and_outlet_id_to_admins_table',1),(14,'2026_11_28_115349_add_maps_url_to_outlets_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `service_id` bigint(20) unsigned DEFAULT NULL,
  `service_name_snapshot` varchar(255) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_service_id_foreign` (`service_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,NULL,'Cuci Kering Lipat · Reguler (3 Hari) · 1 kantong · Gabung',1.00,'kantong',0.00,0.00,'2026-11-29 02:20:42','2026-11-29 02:20:42'),(2,2,NULL,'Cuci Kering Lipat · Reguler (3 Hari) · 1 kantong · Gabung',1.00,'kantong',0.00,0.00,'2026-11-29 02:21:27','2026-11-29 02:21:27');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(255) NOT NULL,
  `outlet_id` bigint(20) unsigned DEFAULT NULL,
  `outlet_name_snapshot` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_whatsapp` varchar(30) NOT NULL,
  `pickup_address` text NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_time` varchar(30) NOT NULL,
  `completion_action` varchar(50) NOT NULL,
  `speed_type` varchar(30) NOT NULL,
  `notes` text DEFAULT NULL,
  `total_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` varchar(50) NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `ordered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_outlet_id_foreign` (`outlet_id`),
  CONSTRAINT `orders_outlet_id_foreign` FOREIGN KEY (`outlet_id`) REFERENCES `outlets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-001',1,'NW Express Laundry — Srikandi','sad','089514738142','qeq','2026-11-29','10.00','Langsung Kirim','reguler',NULL,0.00,'draft_wa','2026-11-29 02:20:42','2026-11-29 02:20:42','2026-11-29 02:20:42'),(2,'ORD-002',2,'NW Express Laundry — Rambutan','231','089514738142','1231','2026-11-29','12321','Langsung Kirim','reguler','13123',0.00,'draft_wa','2026-11-29 02:21:27','2026-11-29 02:21:27','2026-11-29 02:21:27');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `outlets`
--

DROP TABLE IF EXISTS `outlets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `outlets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `opening_hours` varchar(255) NOT NULL,
  `whatsapp` varchar(30) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `maps_url` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `outlets_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `outlets`
--

LOCK TABLES `outlets` WRITE;
/*!40000 ALTER TABLE `outlets` DISABLE KEYS */;
INSERT INTO `outlets` VALUES (1,'NW Express Laundry — Srikandi','nw-express-laundry-srikandi','Jl. Srikandi No. 85, Delima, Kec. Tampan, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0821-7489-4607',0.4785000,101.4012000,'https://maps.app.goo.gl/bvWwpUfXidXF4shR9',NULL,1,'2026-11-26 07:18:57','2026-11-28 05:24:17'),(2,'NW Express Laundry — Rambutan','nw-express-laundry-rambutan','Jl. Rambutan No. 111, Sidomulyo Timur, Kec. Marpoyan Damai, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0813-6459-3810',0.4792000,101.4285000,NULL,NULL,1,'2026-11-26 07:18:57','2026-11-26 07:18:57'),(3,'NW Express Laundry — Kapau Sari','nw-express-laundry-kapau-sari','Jl. Kapau Sari No. 24A, Pematang Kapau, Kec. Tenayan Raya, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0821-6990-9497',0.4905000,101.4721000,NULL,NULL,1,'2026-11-26 07:18:57','2026-11-26 07:18:57'),(4,'NW Express Laundry — Tengku Bey','nw-express-laundry-tengku-bey','Jl. Tengku Bey No. 3 (Jl. Utama), Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0813-7853-3077',0.4578000,101.4468000,NULL,NULL,1,'2026-11-26 07:18:57','2026-11-26 07:18:57'),(5,'NW Express Laundry — Melati Sukajadi','nw-express-laundry-melati-sukajadi','Jl. Melati No. 64A, Sukajadi, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0813-7247-7783',0.5218000,101.4395000,NULL,NULL,1,'2026-11-26 07:18:57','2026-11-26 07:18:57'),(6,'NW Express Laundry — Melati Indah','nw-express-laundry-melati-indah','Jl. Melati Indah No. 5B, Delima, Kec. Tampan, Kota Pekanbaru, Riau','Setiap hari: 08.00–21.00 WIB','0813-7494-3983',0.4862000,101.3968000,NULL,NULL,1,'2026-11-26 07:18:57','2026-11-26 07:18:57');
/*!40000 ALTER TABLE `outlets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promos`
--

DROP TABLE IF EXISTS `promos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `highlight_text` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order_num` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promos`
--

LOCK TABLES `promos` WRITE;
/*!40000 ALTER TABLE `promos` DISABLE KEYS */;
INSERT INTO `promos` VALUES (1,'Promo Bed Cover Hemat','Promo Bed Cover','Cuci 2 Bed Cover GRATIS 1 Bed Cover','Pencucian perlengkapan tidur higienis bebas tungau debu dengan mesin kapasitas industri dan deterjen ramah serat.','Berlaku di seluruh cabang outlet NW Express Laundry Pekanbaru. Syarat dan ketentuan berlaku.','https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',1,1,'2026-11-26 07:18:59','2026-11-26 07:18:59'),(2,'Promo Cuci Komplit Kiloan','Promo Cuci Komplit','Cuci Komplit 10 KG GRATIS 1 KG','Cuci, kering, dan setrika rapi wangi tahan lama untuk kebutuhan harian keluarga dengan sistem 1 customer 1 mesin.','Keterangan: Promo cuci komplit berlaku khusus untuk pelanggan non-member. Syarat dan ketentuan berlaku.','https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80',1,2,'2026-11-26 07:18:59','2026-11-26 07:18:59');
/*!40000 ALTER TABLE `promos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_categories`
--

DROP TABLE IF EXISTS `service_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_categories`
--

LOCK TABLES `service_categories` WRITE;
/*!40000 ALTER TABLE `service_categories` DISABLE KEYS */;
INSERT INTO `service_categories` VALUES (1,'Daily Kiloan','daily-kiloan','Layanan cuci lipat dan setrika pakaian harian dengan hitungan per kilogram, praktis, higienis, dan wangi.','2026-11-26 07:18:59','2026-11-26 07:18:59'),(2,'Premium Satuan','premium-satuan','Perawatan khusus per potong untuk pakaian kerja, kemeja, jas, gaun, dan bahan sensitif dengan standar wet clean premium.','2026-11-26 07:18:59','2026-11-26 07:18:59'),(3,'Home & Bedding','home-bedding','Pencucian perlengkapan rumah tangga seperti bed cover, sprei, selimut, gorden, dan karpet dengan mesin kapasitas besar.','2026-11-26 07:18:59','2026-11-26 07:18:59');
/*!40000 ALTER TABLE `service_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_prices`
--

DROP TABLE IF EXISTS `service_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_prices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint(20) unsigned NOT NULL,
  `speed_type` varchar(30) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `estimated_duration` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_prices_service_id_speed_type_unique` (`service_id`,`speed_type`),
  CONSTRAINT `service_prices_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_prices`
--

LOCK TABLES `service_prices` WRITE;
/*!40000 ALTER TABLE `service_prices` DISABLE KEYS */;
INSERT INTO `service_prices` VALUES (1,1,'reguler',5000.00,'3 Hari','2026-11-26 07:18:59','2026-11-26 07:18:59'),(2,1,'one_day',8000.00,'24 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(3,1,'express',12000.00,'6 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(4,1,'kilat',16000.00,'3 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(5,2,'reguler',15000.00,'3 Hari','2026-11-26 07:18:59','2026-11-26 07:18:59'),(6,2,'one_day',22000.00,'24 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(7,2,'express',30000.00,'6 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(8,2,'kilat',40000.00,'3 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(9,3,'reguler',25000.00,'3 Hari','2026-11-26 07:18:59','2026-11-26 07:18:59'),(10,3,'one_day',35000.00,'24 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(11,3,'express',45000.00,'6 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59'),(12,3,'kilat',60000.00,'3 Jam','2026-11-26 07:18:59','2026-11-26 07:18:59');
/*!40000 ALTER TABLE `service_prices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(20) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `services_service_category_id_foreign` (`service_category_id`),
  CONSTRAINT `services_service_category_id_foreign` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'Daily Kiloan','Cuci kering lipat dan cuci kering setrika untuk pakaian harian keluarga. Menggunakan mesin terpisah satu pelanggan satu mesin, deterjen higienis, dan pelembut wangi tahan lama.','kg',NULL,1,'2026-11-26 07:18:59','2026-11-28 03:38:47'),(2,2,'Premium Satuan','Perawatan wet clean individual per potong untuk kemeja, jas, blazer, gamis, gaun pesta, jaket, dan bahan khusus dengan teknologi steam uap presisi.','pcs',NULL,1,'2026-11-26 07:18:59','2026-11-26 08:38:26'),(3,3,'Home & Bedding','Pencucian perlengkapan rumah tangga seperti bed cover (semua ukuran), sprei set, selimut tebal, gorden, dan karpet dengan mesin kapasitas besar serta pengeringan higienis bebas tungau.','pcs',NULL,1,'2026-11-26 07:18:59','2026-11-26 08:38:26');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('aJnYVQ2fUFMHjmXjZ494RyvnFTjSk17OCLEksWmr',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJza2htY1RWNGFPblZmYWJqaUIwRE90RUl2UnRKSm92cGJObTN2Z3gyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcGVzYW5hbj90YWI9ZHJhZnRfd2EiLCJyb3V0ZSI6ImFkbWluLm9yZGVycy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfYWRtaW4iOiIyMzBjZTI1MDM4NDY2MmFlYmQ0NmNmMTc2NTQyNWVhYjQxNjdlODUyYzZjNzk4NDA4MGMwNmYyYzk3MmQ5Nzc3In0=',1795944095),('pFNGuoCrKuVE5Es4iMVlUDdzK3mNIUJdHM6SXfAR',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWSTM3UHdEbnVTS3EzOW9yTUR6UUlEZWZ0SHdLV2hVTWMyZkFsN1A2IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9vdXRsZXRzXC8xXC9lZGl0Iiwicm91dGUiOiJhZG1pbi5vdXRsZXRzLmVkaXQifSwibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF9hZG1pbiI6IjEzNDZlZTdhYzZjZWM1OWM3NjUxNGM5NGJmOWVjYTQxYjQyNjAyYmFjZTMwN2FlN2RiOTAyOWY4NTNlM2YzMDQifQ==',1795868732),('UvtakFwknG419c6K4BlQUAKRFPBowZfBvuwwOlNw',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1WklNSTBLRE45ZjBuRkVBVjVYZURqQmExRHlkaExHQ2JEcWVKcnR3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795868671);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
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

-- Dump completed on 2026-11-29 16:50:15
