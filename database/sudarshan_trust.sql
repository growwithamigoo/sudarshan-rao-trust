-- MySQL dump 10.13  Distrib 26.7.0, for macos26.6 (arm64)
--
-- Host: localhost    Database: sudarshan_trust
-- ------------------------------------------------------
-- Server version	26.7.0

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
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '852b5daa-b274-11f1-af9e-07c9dcf43015:1-107';

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'Annual Free Health Camp','annual-free-health-camp-2026','2026-03-15','9:00 AM - 4:00 PM','Secunderabad Community Grounds','Our largest healthcare initiative provided free medical check-ups, medicines, and specialist consultations to over 3,000 residents across 12 communities in Secunderabad and surrounding areas.','assets/gallery-healthcare.png',NULL,'completed',1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'Education & Scholarship Summit','education-scholarship-summit-2026','2026-01-20','10:00 AM - 2:00 PM','Trust Central Auditorium, Secunderabad','Over 500 students received scholarships and educational resources at our annual summit, with career guidance workshops and mentorship pairings for aspiring professionals.','assets/gallery-education.png',NULL,'completed',1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'Community Unity Festival','community-unity-festival-2025','2025-11-10','4:00 PM - 9:00 PM','Secunderabad Public Park','A vibrant celebration bringing together over 2,000 community members with cultural performances, food distribution, and awareness programs promoting social harmony.','assets/gallery-community.png',NULL,'completed',1,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `gallery_items`
--

DROP TABLE IF EXISTS `gallery_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci,
  `order` int NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_items`
--

LOCK TABLES `gallery_items` WRITE;
/*!40000 ALTER TABLE `gallery_items` DISABLE KEYS */;
INSERT INTO `gallery_items` VALUES (1,'Education Program','education','assets/gallery-education.png','Children learning with dedicated volunteer teachers in classroom',1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'Healthcare Initiative','healthcare','assets/gallery-healthcare.png','Free medical consultation and diagnostic check-up camp',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'Food Distribution','food','assets/gallery-food.png','Wholesome nutrition drive for underserved families and workers',3,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(4,'Community Celebration','community','assets/gallery-community.png','Gathering of trust members and local community volunteers',4,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(5,'Women Empowerment','empowerment','assets/gallery-empowerment.png','Skills workshop and entrepreneurship training session',5,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(6,'Youth Development','youth','assets/gallery-youth.png','Leadership, arts, and educational enrichment activities',6,1,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `gallery_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `initiatives`
--

DROP TABLE IF EXISTS `initiatives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `initiatives` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `full_description` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_beneficiaries` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `initiatives_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `initiatives`
--

LOCK TABLES `initiatives` WRITE;
/*!40000 ALTER TABLE `initiatives` DISABLE KEYS */;
INSERT INTO `initiatives` VALUES (1,'Education & Scholarships','education-scholarships','Education','Building foundations for brighter futures through quality education, mentorship programs, scholarship support, and learning resource centres in underserved areas.','Education is the cornerstone of societal progress. Our scholarship and academic support program has helped over 5,000 students complete schooling and higher education.','assets/gallery-education.png','5,000+ Students',1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'Healthcare Access','healthcare-access','Healthcare','Free medical camps, essential medicines, and preventive care for communities without reliable healthcare access.','Regular health camps, diagnostic screening, cataract operations, and essential prescription supplies provided free of cost.','assets/gallery-healthcare.png','10,000+ Patients',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'Food Distribution','food-distribution','Food Relief','Nourishing communities with dignity through organised food drives and nutrition programs.','Providing warm, nutritious meals and dry ration kits to elderly, migrant workers, and daily-wage families.','assets/gallery-food.png','50,000+ Meals Served',3,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(4,'Women Empowerment','women-empowerment','Empowerment','Enabling independence through vocational training, financial literacy, and entrepreneurship support.','Self-help group formation, tailoring classes, digital literacy, and micro-grant mentorship for women entrepreneurs.','assets/gallery-empowerment.png','1,200+ Women',4,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(5,'Youth Development','youth-development','Youth','Shaping tomorrow\'s leaders through sports, arts, leadership workshops, and career guidance programs.','Empowering youth through life skill workshops, career counselling, competitive exam coaching, and sports equipment.','assets/gallery-youth.png','3,000+ Youth',5,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(6,'Skill Development & Livelihoods','skill-development-livelihoods','Livelihoods','Building self-sustaining livelihoods through professional training in technology, crafts, tailoring, and industry-relevant skills that enable financial independence.','Certified vocational programs connecting trainees to direct employment and self-employment avenues.','assets/gallery-community.png','2,500+ Trainees',6,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(7,'Emergency Relief','emergency-relief','Disaster Relief','Swift humanitarian response during natural disasters and crises with essential supplies and shelter.','Immediate on-ground deployment providing shelter materials, clean drinking water, emergency medical supplies, and food.','assets/gallery-community.png','Crises Responses',7,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(8,'Community Welfare','community-welfare','Community','Strengthening the social fabric through cultural programs, community centres, and civic engagement.','Creating shared safe spaces for learning, dialogue, recreation, and collective community action.','assets/gallery-community.png','50+ Communities',8,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(9,'Child Support','child-support','Child Care','Protecting and nurturing young lives through nutrition, education sponsorship, and safe environments.','Supporting orphans and children from single-parent households with education, food, and emotional well-being.','assets/gallery-education.png','800+ Children',9,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(10,'Senior Citizen Care','senior-citizen-care','Elders','Honouring our elders with healthcare support, companionship programs, and dignified living assistance.','Geriatric health camps, regular checkups, walking aids distribution, and community companionship circles.','assets/gallery-healthcare.png','1,500+ Elders',10,1,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `initiatives` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_09_17_000001_create_cms_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_sections`
--

DROP TABLE IF EXISTS `page_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_sections_page_slug_section_key_unique` (`page_slug`,`section_key`),
  KEY `page_sections_page_slug_index` (`page_slug`),
  KEY `page_sections_section_key_index` (`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_sections`
--

LOCK TABLES `page_sections` WRITE;
/*!40000 ALTER TABLE `page_sections` DISABLE KEYS */;
INSERT INTO `page_sections` VALUES (1,'home','hero','Reg. No. 28/2026 Secunderabad','Transforming Lives, Building Communities','Empowering underprivileged communities across India through sustainable programs in education, healthcare, and holistic development — creating lasting change for generations.',NULL,'assets/gallery-community.png','Make a Difference','/donate','{\"stats\": [{\"label\": \"Lives Touched\", \"number\": \"25K+\"}, {\"label\": \"Projects\", \"number\": \"150+\"}, {\"label\": \"Years of Service\", \"number\": \"15+\"}], \"slides\": [\"assets/gallery-education.png\", \"assets/gallery-healthcare.png\", \"assets/gallery-food.png\"], \"card_title\": \"Compassion in Action\", \"card_subtitle\": \"Building bridges of hope across communities\", \"float_card_1_label\": \"Students Educated\", \"float_card_2_label\": \"Communities Served\", \"float_card_1_number\": \"5,000+\", \"float_card_2_number\": \"50+\"}',1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'home','impact','Our Impact','Numbers That Tell Our Story','Every number represents a life changed, a community strengthened, and a future brightened.',NULL,NULL,NULL,NULL,'{\"cards\": [{\"icon\": \"user-check\", \"label\": \"Lives Touched\", \"number\": \"25K+\"}, {\"icon\": \"shield\", \"label\": \"Projects Completed\", \"number\": \"150+\"}, {\"icon\": \"users\", \"label\": \"Communities Served\", \"number\": \"50+\"}]}',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'home','vision','Our Vision','Our Story','We envision a world where every individual has the opportunity to thrive.',NULL,NULL,NULL,NULL,'{\"pillars\": [{\"text\": \"Equipping individuals with skills, knowledge, and confidence to transform their own communities.\", \"title\": \"Empowerment\"}, {\"text\": \"Creating self-sustaining ecosystems of growth that continue to thrive independently.\", \"title\": \"Sustainability\"}, {\"text\": \"Ensuring no one is left behind — serving all sections of society with equal dedication.\", \"title\": \"Inclusivity\"}]}',3,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(4,'home','testimonials_header','Testimonials','Voices of Gratitude','Stories from the lives touched by the Sudarshan Rao Charitable Trust.',NULL,NULL,NULL,NULL,NULL,4,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(5,'home','volunteer','Join Our Mission','Be the Change You Wish to See','Whether you have an hour or a lifetime to give, your contribution makes a real difference. Join our growing family of volunteers and help us create lasting, meaningful change in communities that need it most.',NULL,NULL,'Submit Application','#volunteer-form','{\"benefits\": [\"Make a direct, visible impact on underserved communities\", \"Gain enriching experiences and build meaningful connections\", \"Flexible volunteer roles — in-person or remote\", \"Be part of an award-worthy legacy of compassion\"]}',5,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(6,'about','banner',NULL,'About Us','Discover our history, mission, and the principles that guide our work.',NULL,'assets/about-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(7,'about','story','About the Trust','A Legacy of Compassion & Service',NULL,'The Sudarshan Rao Charitable Trust was established with a profound commitment to uplifting the most vulnerable communities across Telangana and beyond. What began as a single act of kindness has grown into a comprehensive movement touching thousands of lives through education, healthcare, food security, and skills training.\n\nGuided by the vision of our Founder, Rev. Sudarshan Rao Bonala, the trust operates on the principle that sustainable change comes from empowering individuals with the tools, knowledge, and dignity they deserve.','assets/gallery-education.png',NULL,NULL,'{\"values\": [{\"desc\": \"Leading with empathy in every initiative\", \"title\": \"Compassion\"}, {\"desc\": \"Transparent and accountable stewardship\", \"title\": \"Integrity\"}, {\"desc\": \"Delivering meaningful, measurable impact\", \"title\": \"Excellence\"}, {\"desc\": \"Building programs that endure and grow\", \"title\": \"Sustainability\"}]}',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(8,'founder','banner',NULL,'Our Founder','The visionary and heartbeat behind the Sudarshan Rao Charitable Trust.',NULL,'assets/founder-banner.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(9,'founder','profile','The Visionary','Rev. Sudarshan Rao Bonala','Founder Chairman & Managing Trustee','Rev. Sudarshan Rao Bonala founded the Sudarshan Rao Charitable Trust with a singular vision — to create sustainable, meaningful change in the lives of India\'s most vulnerable communities. With decades of selfless service, he has transformed his deep compassion into a movement that spans education, healthcare, women\'s empowerment, and community development.\n\nHis philosophy is rooted in the belief that every individual, regardless of circumstance, deserves access to opportunity, dignity, and hope. Under his visionary leadership, the trust has grown from a local initiative into a recognised force for positive change.\n\nHe is supported in this mission by Trustee Sri. Manne Mahender Reddy, who works alongside the founder to guide the organisation\'s operations and implement strategic charitable initiatives across the state.','assets/founder.jpg',NULL,NULL,'{\"quote\": \"True service is not a transaction — it is a transformation. When we lift others, we rise together.\", \"achievements\": [{\"label\": \"Years of Service\", \"number\": \"15+\"}, {\"label\": \"Lives Impacted\", \"number\": \"25K+\"}, {\"label\": \"Communities\", \"number\": \"50+\"}]}',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(10,'initiatives','banner',NULL,'Our Initiatives','Holistic, sustainable programs touching every sphere of community development.',NULL,'assets/init-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(11,'initiatives','intro','What We Do','Initiatives That Create Lasting Change','Our programs address the most pressing needs of underserved communities through holistic, sustainable solutions.',NULL,NULL,NULL,NULL,NULL,2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(12,'events','banner',NULL,'Events','Join us in our upcoming community events and celebrate past achievements.',NULL,'assets/events-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(13,'events','intro','Events','Recent Activities','Highlights from our recent events and programs that continue to make a difference.',NULL,NULL,NULL,NULL,NULL,2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(14,'gallery','banner',NULL,'Gallery','Visual memories of our journey, programs, and the lives we touch.',NULL,'assets/gallery-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(15,'gallery','intro','Gallery','Moments of Impact','A glimpse into the lives we\'ve touched and the communities we\'ve strengthened.',NULL,NULL,NULL,NULL,NULL,2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(16,'donate','banner',NULL,'Make a Difference','Your contribution empowers lives and brings hope to those in need.',NULL,'assets/donation-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(17,'donate','intro','Support Our Cause','Your Generosity Creates Ripples of Change','Every contribution, no matter the size, directly impacts the lives of those who need it most.',NULL,NULL,NULL,NULL,'{\"trust_badges\": [\"100% Transparent\", \"Tax Deductible\", \"Secure & Verified\", \"Reg. No. 28/2026\"], \"donation_tiers\": [{\"label\": \"Education Supporter\", \"amount\": \"₹ 2,500\", \"impact\": \"Provides books and supplies for one child for an entire school year.\", \"featured\": false}, {\"label\": \"Community Champion\", \"amount\": \"₹ 5,000\", \"impact\": \"Funds a complete healthcare check-up for 10 families in underserved areas.\", \"featured\": true}, {\"label\": \"Impact Leader\", \"amount\": \"₹ 10,000\", \"impact\": \"Sponsors a full skill development programme for one aspiring entrepreneur.\", \"featured\": false}]}',2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(18,'contact','banner',NULL,'Contact Us','Have questions or want to partner with us? We are here to connect.',NULL,'assets/contact-ban.png',NULL,NULL,NULL,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(19,'contact','intro','Get in Touch','Let\'s Connect','We\'d love to hear from you. Whether it\'s a question, partnership, or a word of support — reach out.',NULL,NULL,'Send Message','#contact-form',NULL,2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `page_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'trust_name','Sudarshan Rao Charitable Trust','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'trust_tagline','Transforming lives, building communities','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'reg_no','28/2026','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(4,'csr_no','CSR00112699','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(5,'pan_no','ABOTS4126L','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(6,'it_exemption','u/s 332(8) & 354(4) of Income Tax Act (80G Tax Exemption Available)','general','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(7,'footer_about','Empowering communities, transforming lives, and building a future rooted in compassion, dignity, and equal opportunity for all.','general','textarea','2026-09-17 03:19:47','2026-09-17 03:19:47'),(8,'primary_phone','+91 9390945695','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(9,'secondary_phone','+91 7674827259','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(10,'primary_email','info@sudarshanraotrust.org','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(11,'volunteer_email','volunteer@sudarshanraotrust.org','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(12,'address_line1','G5 Eden Amsri Square (Adjacent to Apollo Hospital)','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(13,'address_line2','Sangeeth Circle, St. John\'s Road, Secunderabad - 500003, Telangana, India','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(14,'office_hours','Mon - Sat, 9:00 AM - 6:00 PM','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(15,'whatsapp_number','919390945695','contact','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(16,'google_map_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.0!2d78.5!3d17.44!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDI2JzI0LjAiTiA3OMKwMzAnMDAuMCJF!5e0!3m2!1sen!2sin!4v1','contact','textarea','2026-09-17 03:19:47','2026-09-17 03:19:47'),(17,'facebook_url','https://facebook.com','social','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(18,'instagram_url','https://instagram.com','social','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(19,'twitter_url','https://twitter.com','social','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(20,'linkedin_url','https://linkedin.com','social','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(21,'youtube_url','https://youtube.com','social','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(22,'bank_name','State Bank of India','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(23,'bank_account_name','Sudarshan Rao Charitable Trust','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(24,'bank_account_no','XXXXXXXXXXXX','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(25,'bank_ifsc','SBIN0000000','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(26,'bank_branch','Secunderabad Branch','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(27,'upi_id','sudarshanraotrust@sbi','donation','text','2026-09-17 03:19:47','2026-09-17 03:19:47'),(28,'upi_qr_path','','donation','image','2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quote` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Rajesh Kumar','Parent & Community Member','The trust\'s education program changed my daughter\'s life completely. She received a full scholarship and is now pursuing engineering — something we could never have afforded. We are forever grateful.',NULL,5,1,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(2,'Priya Sharma','Beneficiary Family Member','Thanks to the healthcare initiative, my mother received free treatment for her chronic condition. The doctors were compassionate and professional. This trust truly serves with heart.',NULL,5,2,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(3,'Lakshmi Bai','Skill Development Graduate','The skill development programme gave me hope when I had none. I learned tailoring and now run a small business from home, supporting my entire family independently. Thank you, Sudarshan Rao Trust.',NULL,5,3,1,'2026-09-17 03:19:47','2026-09-17 03:19:47'),(4,'Anand Reddy','Long-term Volunteer','Volunteering with this trust has been the most fulfilling experience of my life. The team\'s dedication and the impact they create is truly extraordinary. It has taught me the real meaning of service.',NULL,5,4,1,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@sudarshanraotrust.org','2026-09-17 03:19:47','$2y$12$LYjatXD/92CUDy63mZPIfuSsGe6hQtuSZfoJuEoXaUNGHxXF5i8Qe',NULL,'2026-09-17 03:19:47','2026-09-17 03:19:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteer_submissions`
--

DROP TABLE IF EXISTS `volunteer_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `volunteer_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interests` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `availability` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `volunteer_submissions`
--

LOCK TABLES `volunteer_submissions` WRITE;
/*!40000 ALTER TABLE `volunteer_submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `volunteer_submissions` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-09-17 14:20:02
