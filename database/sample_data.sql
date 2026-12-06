-- SpotFinder — data contoh untuk demonstrasi lokal.
-- Berisi 12 tempat (1 nonaktif), 5 pengguna + 1 admin, 6 aspek rating, 9 fasilitas, dan 13 review.
-- Akun demo:
--   admin@spotfinder.test / admin12345 (role admin, dashboard web)
--   rani@example.test / password123 (pengguna Android)
-- JANGAN memakai kredensial ini di produksi.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES (1,'Cafe','cafe','Tempat ngopi dan berkumpul','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES (2,'Coffee Shop','coffee-shop','Kedai kopi dengan ruang duduk','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES (3,'Restoran','restoran','Tempat makan dengan menu utama','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES (4,'Warung','warung','Warung makan harga terjangkau','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES (5,'Ruang Belajar','ruang-belajar','Tempat yang mendukung belajar dan bekerja','2026-12-04 14:10:20','2026-12-04 14:10:20');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (1,'WiFi','wifi','wifi','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (2,'Stop Kontak','stop-kontak','power','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (3,'AC','ac','ac','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (4,'Toilet','toilet','toilet','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (5,'Parkir','parkir','parking','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (6,'Area Indoor','area-indoor','indoor','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (7,'Area Outdoor','area-outdoor','outdoor','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (8,'Meja Kerja','meja-kerja','desk','2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `facilities` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES (9,'Musholla','musholla','prayer','2026-12-04 14:10:20','2026-12-04 14:10:20');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2026_12_04_200409_create_personal_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2026_12_05_000001_create_categories_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2026_12_05_000002_create_facilities_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2026_12_05_000003_create_places_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2026_12_05_000004_create_place_facilities_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2026_12_05_000005_create_rating_aspects_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2026_12_05_000006_create_reviews_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2026_12_05_000007_create_review_ratings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2026_12_05_000008_create_review_points_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2026_12_05_000009_create_favorites_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2026_12_05_000010_create_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2026_12_05_000011_create_moderation_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2026_12_05_000012_add_rating_cache_to_places',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `moderation_logs` WRITE;
/*!40000 ALTER TABLE `moderation_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `moderation_logs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `place_facilities` WRITE;
/*!40000 ALTER TABLE `place_facilities` DISABLE KEYS */;
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (1,1,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (2,1,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (3,1,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (4,1,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (5,1,5,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (6,1,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (7,1,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (8,1,8,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (9,2,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (10,2,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (11,2,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (12,2,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (13,2,8,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (14,2,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (15,3,1,'unknown',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (16,3,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (17,3,5,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (18,3,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (19,3,9,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (20,4,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (21,4,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (22,4,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (23,4,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (24,4,8,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (25,4,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (26,5,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (27,5,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (28,5,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (29,5,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (30,5,5,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (31,6,4,'unavailable',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (32,6,5,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (33,6,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (34,7,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (35,7,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (36,7,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (37,7,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (38,7,8,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (39,7,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (40,8,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (41,8,2,'unknown',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (42,8,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (43,8,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (44,8,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (45,9,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (46,9,4,'unknown',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (47,9,5,'unavailable',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (48,10,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (49,10,2,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (50,10,3,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (51,10,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (52,10,8,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (53,10,6,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (54,11,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (55,12,1,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (56,12,4,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `place_facilities` (`id`, `place_id`, `facility_id`, `status`, `note`, `created_at`, `updated_at`) VALUES (57,12,7,'available',NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
/*!40000 ALTER TABLE `place_facilities` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `places` WRITE;
/*!40000 ALTER TABLE `places` DISABLE KEYS */;
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (1,1,'Kopi Senja','kopi-senja','Cafe kecil dengan area indoor dan outdoor, cocok untuk mengerjakan tugas sore hari.','Jl. Kampus Raya No. 12','Sekitar Kampus',15000,35000,'08.00 - 22.00','active',4.17,3,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (2,5,'Kedai Literasi','kedai-literasi','Ruang baca dan kedai kopi dengan meja panjang, colokan di setiap meja, dan suasana tenang.','Jl. Mahasiswa No. 5','Sekitar Kampus',10000,25000,'09.00 - 23.00','active',4.17,2,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (3,4,'Warung Nusantara','warung-nusantara','Warung makan dengan menu rumahan dan harga terjangkau untuk mahasiswa.','Jl. Kampus Raya No. 44','Sekitar Kampus',8000,20000,'10.00 - 21.00','active',NULL,0,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (4,5,'Ruang Kerja 24','ruang-kerja-24','Coworking space sederhana yang buka 24 jam dengan paket harian.','Jl. Diponegoro No. 8','Sekitar Kampus',20000,50000,'24 jam','active',4.25,2,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (5,2,'Teras Kopi','teras-kopi','Kedai kopi dengan teras luas dan wifi kencang, ramai saat malam.','Jl. Merdeka No. 21','Sekitar Kampus',12000,30000,'11.00 - 24.00','active',4.33,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (6,4,'Bakso Pak Slamet','bakso-pak-slamet','Bakso dan mie ayam dengan porsi besar, favorit mahasiswa setelah kelas.','Jl. Kampus Raya No. 30','Sekitar Kampus',10000,18000,'10.00 - 20.00','active',4.00,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (7,5,'Perpustakaan Kopi','perpustakaan-kopi','Konsep perpustakaan dengan kopi, banyak buku, dan aturan tenang.','Jl. Mahasiswa No. 17','Sekitar Kampus',15000,40000,'08.00 - 21.00','active',4.60,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (8,1,'Nako Cafe','nako-cafe','Cafe dengan area semi-outdoor dan menu dessert.','Jl. Melati No. 3','Sekitar Kampus',18000,45000,'10.00 - 23.00','active',3.67,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (9,4,'Angkringan Kampus','angkringan-kampus','Angkringan malam dengan harga sangat terjangkau, cocok untuk ngobrol santai.','Jl. Kampus Raya No. 60','Sekitar Kampus',5000,15000,'17.00 - 01.00','active',4.50,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (10,2,'Studio Brew','studio-brew','Specialty coffee dengan suasana studio, cocok untuk bekerja fokus.','Jl. Cendana No. 9','Sekitar Kampus',25000,60000,'09.00 - 22.00','active',4.40,1,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (11,4,'Mie Ayam Bu Tini','mie-ayam-bu-tini','Mie ayam gerobak dengan tempat duduk sederhana di pinggir jalan.','Jl. Kenanga No. 2','Sekitar Kampus',8000,16000,'10.00 - 19.00','active',NULL,0,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `places` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `area`, `price_min`, `price_max`, `opening_hours`, `status`, `rating_average`, `reviews_count`, `rating_updated_at`, `created_at`, `updated_at`) VALUES (12,1,'Halaman Belakang','halaman-belakang','Cafe dengan halaman belakang dan panggung kecil untuk musik akustik.','Jl. Diponegoro No. 27','Sekitar Kampus',20000,50000,'15.00 - 23.00','inactive',NULL,0,'2026-12-04 14:10:22','2026-12-04 14:10:22','2026-12-04 14:10:22');
/*!40000 ALTER TABLE `places` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `rating_aspects` WRITE;
/*!40000 ALTER TABLE `rating_aspects` DISABLE KEYS */;
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (1,'price','Harga','Value for money dibanding harga yang dibayar',1,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (2,'wifi','WiFi','Ketersediaan dan kestabilan koneksi',2,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (3,'facility','Fasilitas','Stop kontak, meja, AC, toilet, dan fasilitas lain',3,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (4,'comfort','Kenyamanan','Kenyamanan tempat untuk duduk dan bekerja',4,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (5,'cleanliness','Kebersihan','Kebersihan tempat dan area servis',5,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
INSERT INTO `rating_aspects` (`id`, `key`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (6,'atmosphere','Suasana','Suasana tempat: tenang, ramai, cocok untuk siapa',6,1,'2026-12-04 14:10:20','2026-12-04 14:10:20');
/*!40000 ALTER TABLE `rating_aspects` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `review_points` WRITE;
/*!40000 ALTER TABLE `review_points` DISABLE KEYS */;
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (1,1,'pro','WiFi stabil','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (2,1,'pro','Banyak stop kontak','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (3,1,'con','Cukup ramai saat sore','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (4,2,'pro','Tempat nyaman','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (5,2,'con','Harga agak mahal','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (6,3,'pro','Bersih','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (7,4,'pro','Tenang untuk belajar','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (8,4,'pro','Meja luas','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (9,4,'pro','Colokan di tiap meja','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (10,4,'con','Sering penuh saat ujian','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (11,5,'pro','Suasana tenang','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (12,5,'con','WiFi lambat saat ramai','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (13,6,'pro','Buka 24 jam','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (14,6,'pro','WiFi cepat','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (15,6,'con','Harga paket harian lumayan','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (16,7,'pro','Fasilitas lengkap','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (17,7,'con','Suasana kaku','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (18,8,'pro','Suasana malam enak','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (19,8,'con','Agak bising','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (20,9,'pro','Murah','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (21,9,'pro','Porsi besar','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (22,9,'con','Toilet kurang bersih','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (23,10,'pro','Tenang','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (24,11,'pro','WiFi cepat','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (25,11,'pro','Sangat nyaman','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (26,11,'con','Harga tinggi','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (27,12,'pro','Sangat murah','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (28,12,'con','Parkir sulit','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (29,13,'pro','Dessert enak','2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_points` (`id`, `review_id`, `type`, `content`, `created_at`, `updated_at`) VALUES (30,13,'con','Stop kontak terbatas','2026-12-04 14:10:22','2026-12-04 14:10:22');
/*!40000 ALTER TABLE `review_points` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `review_ratings` WRITE;
/*!40000 ALTER TABLE `review_ratings` DISABLE KEYS */;
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (1,1,1,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (2,1,2,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (3,1,3,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (4,1,4,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (5,1,5,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (6,1,6,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (7,2,1,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (8,2,2,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (9,2,4,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (10,3,6,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (11,3,5,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (12,3,2,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (13,4,1,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (14,4,2,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (15,4,3,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (16,4,4,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (17,4,5,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (18,4,6,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (19,5,2,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (20,5,4,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (21,5,6,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (22,6,1,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (23,6,2,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (24,6,3,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (25,6,4,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (26,7,2,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (27,7,4,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (28,7,5,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (29,7,6,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (30,8,1,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (31,8,2,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (32,8,6,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (33,9,1,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (34,9,5,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (35,10,1,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (36,10,2,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (37,10,3,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (38,10,4,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (39,10,6,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (40,11,1,2,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (41,11,2,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (42,11,3,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (43,11,4,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (44,11,5,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (45,12,1,5,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (46,12,6,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (47,13,1,3,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (48,13,4,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
INSERT INTO `review_ratings` (`id`, `review_id`, `rating_aspect_id`, `score`, `created_at`, `updated_at`) VALUES (49,13,6,4,'2026-12-04 14:10:22','2026-12-04 14:10:22');
/*!40000 ALTER TABLE `review_ratings` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,2,1,'WiFi stabil dan banyak colokan. Cocok untuk kerja sampai malam.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (2,3,1,'Harga sedikit di atas rata-rata tapi tempatnya nyaman.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (3,4,1,'Bersih dan wanginya enak, colokan cukup banyak.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (4,2,2,'Tempat terbaik untuk belajar. Tenang dan meja panjangnya lega.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (5,5,2,'Suasana enak, tapi WiFi agak lambat saat ramai.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (6,3,4,'Buka 24 jam, cocok untuk kejar deadline.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (7,6,4,'Fasilitas lengkap, suasananya agak kaku karena banyak yang kerja.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (8,4,5,'Enak buat ngobrol malam, wifinya lumayan.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (9,5,6,'Murah dan porsi besar. Toiletnya kurang terawat.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (10,6,7,'Tenang, banyak buku, dan kopinya enak.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (11,2,10,'Kualitas bagus tapi memang mahal.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (12,3,9,'Murah meriah, cocok buat nongkrong sampai malam.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
INSERT INTO `reviews` (`id`, `user_id`, `place_id`, `comment`, `status`, `moderated_by`, `moderation_reason`, `moderated_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (13,4,8,'Dessert enak, tapi colokan terbatas.','active',NULL,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22',NULL);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Admin SpotFinder','admin@spotfinder.test',NULL,'$2y$12$sjnjUV.u5NItq0ODqFJ0XepkOemYj/ElrduGo8rqVXgvwpbxCSe62','admin',0,NULL,NULL,'2026-12-04 14:10:21','2026-12-04 14:10:21');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (2,'Rani','rani@example.test',NULL,'$2y$12$Pqu3HZ891ZjM7PeTDyZKp.7aXG6wzRSWpVZfeGYOisam.lwk/Z9Ny','user',0,NULL,NULL,'2026-12-04 14:10:21','2026-12-04 14:10:21');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (3,'Budi','budi@example.test',NULL,'$2y$12$JfpGi4agp1uimaFJGptij.xmEyQpxiRLfVQ1YJ063zmNtQzG/X4GG','user',0,NULL,NULL,'2026-12-04 14:10:21','2026-12-04 14:10:21');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (4,'Sinta','sinta@example.test',NULL,'$2y$12$3L7MC05rsyiPWtj7jpWECuUUcHA0Sq7SAF0GgCzXdwz6xSZplTUyK','user',0,NULL,NULL,'2026-12-04 14:10:21','2026-12-04 14:10:21');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (5,'Dimas','dimas@example.test',NULL,'$2y$12$IP.lB/7bcV7sKXizprnLNeSIJJnJYswbQF9UYlje7VGxe6s0gySDK','user',0,NULL,NULL,'2026-12-04 14:10:21','2026-12-04 14:10:21');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_blocked`, `blocked_at`, `remember_token`, `created_at`, `updated_at`) VALUES (6,'Yuni','yuni@example.test',NULL,'$2y$12$bE9FdnbORJhrWTvmcc.FtOMnw3OfTwhOKgUqa3sltr.wLZfVF5Tda','user',0,NULL,NULL,'2026-12-04 14:10:22','2026-12-04 14:10:22');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


SET FOREIGN_KEY_CHECKS=1;
