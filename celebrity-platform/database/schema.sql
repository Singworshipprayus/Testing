-- phpMyAdmin SQL Dump
-- version 5.2.2deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 25, 2026 at 12:04 AM
-- Server version: 11.8.3-MariaDB-1+b1 from Debian
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `celebrity_platform`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `goal_amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by_admin_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hero_media_type` varchar(255) DEFAULT NULL,
  `hero_image_path` varchar(255) DEFAULT NULL,
  `hero_video_url` varchar(2048) DEFAULT NULL,
  `hero_tagline` varchar(255) DEFAULT NULL,
  `problem_body` longtext DEFAULT NULL,
  `celebrity_message` longtext DEFAULT NULL,
  `celebrity_video_url` varchar(2048) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `title`, `slug`, `summary`, `description`, `goal_amount`, `currency`, `is_active`, `created_by_admin_id`, `created_at`, `updated_at`, `hero_media_type`, `hero_image_path`, `hero_video_url`, `hero_tagline`, `problem_body`, `celebrity_message`, `celebrity_video_url`) VALUES
(1, 'Makoko Floating School Crisis', 'makoko-floating-school-crisis', 'One collapsed classroom can erase months of learning.', '📍 Makoko, Lagos State, Nigeria\r\n. \r\nReinforce floating classroom structures\r\nInstall weather-resistant roofing\r\nProvide learning materials safe from water damage', 30000.00, 'USD', 1, 1, '2026-01-24 12:52:04', '2026-01-25 15:07:01', 'video', 'campaigns/WpaNWFwdDo8yQTVnXbFBPTqb186Txnc8jeB2DInm.jpg', 'https://magenta-rat-435478.hostingersite.com/uploads/1.mp4', 'A foating community built on water', 'Makoko is a floating community built on water. Many children attend informal schools made of wood planks, often without proper roofs, walls, or safety structures. When it rains heavily, schools shut down — sometimes for weeks.', '“When the water rises, class ends.”\r\nChildren paddle canoes to school. Teachers hold lessons standing on unstable platforms.', 'https://magenta-rat-435478.hostingersite.com/uploads/1.mp4'),
(2, 'Post-Earthquake Families Without Shelter', 'post-earthquake-families-without-shelter', 'Families cook outside, sleep in tents, and fear the next aftershock.\r\n\r\nFOCUS: 100 Families', '📍 Antakya, Hatay Province, Turkey\r\n. \r\nInsulated temporary housing units\r\nHeating & basic household kits\r\nChild-safe living spaces', 50000.00, 'USD', 1, 1, '2026-01-24 12:58:31', '2026-01-25 15:05:29', 'video', 'campaigns/EGYolhEC7HjZnlJ4OKbsMndLnDfTnp7vCHevE0hz.jpg', 'https://magenta-rat-435478.hostingersite.com/uploads/2.mp4', 'From Tents to Homes', 'After the devastating earthquakes, thousands of families in Antakya still live in temporary shelters. Winter cold and summer heat make daily life dangerous — especially for children and the elderly.', 'The earthquake ended in seconds.\r\nThe consequences didn’t.', 'https://magenta-rat-435478.hostingersite.com/uploads/2.mp4'),
(3, 'Girls Walking Miles for Water', 'girls-walking-miles-for-water', 'Education is sacrificed for survival.\r\nWater Should Not Cost a Girl Her Education', '📍 Turkana County, Northern Kenya\r\n.\r\nBorehole repair or drilling\r\nSchool-based water tanks\r\nHygiene kits for girls\r\nClean water access + school retention', 40000.00, 'USD', 1, 1, '2026-01-24 13:03:49', '2026-01-25 15:04:30', 'video', 'campaigns/s7uLeu2GBSJHv3eoWLQ0zNl8Q0qSXxQEXI6EFDiu.jpg', 'https://magenta-rat-435478.hostingersite.com/uploads/3.mp4', NULL, 'In Turkana, prolonged drought forces young girls to walk 5–10 km daily to fetch water. Many miss school entirely. Some never return.', '\"By the time she reaches the water point, the day is already gone.\"', 'https://magenta-rat-435478.hostingersite.com/uploads/3.mp4'),
(4, 'Children Needing Corrective Surgery', 'children-needing-corrective-surgery', 'Conditions worsen over time, turning treatable cases into lifelong disabilities.', '📍 Kano State, Northern Nigeria\r\n.\r\nDiagnostics & tests\r\nSurgical procedures\r\nPost-op care', 25000.00, 'USD', 1, 1, '2026-01-24 13:08:43', '2026-01-25 14:58:36', 'video', 'campaigns/LlFkH604XHAdfokcqJNBT9oa3Xk2gEe03DZAOE4r.jpg', 'https://magenta-rat-435478.hostingersite.com/uploads/4.mp4', 'One Surgery. One Normal Life.', 'Children with correctable conditions (hernia, cleft lip, fractures) are left untreated because families cannot afford surgery.', '“The doctor said it’s simple.\r\nThe family just doesn’t have ₦300,000.”', 'https://magenta-rat-435478.hostingersite.com/uploads/4.mp4'),
(5, 'Displaced Families After Flooding', 'displaced-families-after-flooding', 'Children sleep in overcrowded shelters. Diseases spread easily.', '📍 Sindh Province, Pakistan\r\n.\r\nShelter kits. \r\nClean water & sanitation. \r\nTemporary learning spaces.\r\nEmergency relief + recovery.', 45000.00, 'USD', 1, 1, '2026-01-24 13:12:11', '2026-01-25 14:56:27', 'video', 'campaigns/yxkIds8WbgoDpNbqT00ex7fEXK6PnOzWjpQ4ccdt.jpg', 'https://magenta-rat-435478.hostingersite.com/uploads/5.mp4', 'Restore Dignity After the Floods', 'Seasonal flooding in Sindh has displaced thousands of families. Many live in makeshift camps with no sanitation, schooling, or healthcare.', '“The water destroyed everything — homes, crops, memories.”', 'https://magenta-rat-435478.hostingersite.com/uploads/5.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_impacts`
--

CREATE TABLE `campaign_impacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `label` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaign_media`
--

CREATE TABLE `campaign_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('image','video') NOT NULL,
  `path_or_url` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaign_media`
--

INSERT INTO `campaign_media` (`id`, `campaign_id`, `type`, `path_or_url`, `caption`, `is_featured`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'video', 'https://magenta-rat-435478.hostingersite.com/uploads/1.mp4', 'Keep Learning Afloat', 1, 1, '2026-01-24 12:54:41', '2026-01-25 15:07:13'),
(2, 2, 'image', 'campaign-media/FNJrqxQNgOT8x121G1aS5ln7HIKXOfijby25lDqn.jpg', 'Families need you!', 0, 1, '2026-01-24 12:59:09', '2026-01-25 15:06:15'),
(7, 3, 'video', 'https://magenta-rat-435478.hostingersite.com/uploads/3.mp4', 'They need your help', 0, 1, '2026-01-25 01:11:55', '2026-01-25 15:04:41'),
(8, 2, 'video', 'https://magenta-rat-435478.hostingersite.com/uploads/2.mp4', NULL, 1, 2, '2026-01-25 01:15:12', '2026-01-25 15:06:15'),
(9, 4, 'video', 'https://magenta-rat-435478.hostingersite.com/uploads/4.mp4', NULL, 0, 1, '2026-01-25 01:22:41', '2026-01-25 15:03:46'),
(10, 5, 'video', 'https://magenta-rat-435478.hostingersite.com/uploads/5.mp4', 'We change the world', 1, 1, '2026-01-25 01:35:42', '2026-01-25 15:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_updates`
--

CREATE TABLE `campaign_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `media_type` enum('image','video','none') NOT NULL DEFAULT 'none',
  `image_path` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_transaction_id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `payment_detail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `donor_name` varchar(255) NOT NULL,
  `donor_email` varchar(255) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `show_on_feed` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Controls public visibility on support feed',
  `verified_by_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `support_transaction_id`, `campaign_id`, `user_id`, `payment_method_id`, `payment_detail_id`, `donor_name`, `donor_email`, `amount`, `currency`, `reference`, `status`, `show_on_feed`, `verified_by_admin_id`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 1, 1, 'Jennifer Austin', NULL, 50.00, 'USD', 'TTdyQgHZETb8hxXeRRkdSzEGcjiXywY96D', 'verified', 1, 1, '2026-01-24 16:25:14', '2026-01-24 14:03:04', '2026-01-24 16:30:01'),
(2, 5, 3, NULL, 1, 1, 'Sam Stephens', NULL, 30.00, 'USD', 'Jw75dlabc9eq0vd7483dkaqpiwrb 5', 'verified', 1, 1, '2026-01-24 18:37:06', '2026-01-24 18:36:17', '2026-01-24 18:37:10'),
(3, 6, 1, NULL, 1, 1, 'Rebecca Kyle', NULL, 500.00, 'USD', 'Sg26kap28hrbebjsb720qls064gcsl', 'verified', 1, 1, '2026-01-25 00:59:02', '2026-01-25 00:58:45', '2026-01-25 00:59:07'),
(4, 7, 3, NULL, 1, 1, 'Anonymous', NULL, 700.00, 'USD', 'Ha81ieh53gskappw72gwkqhwywhwvw', 'verified', 1, 1, '2026-01-25 01:05:15', '2026-01-25 01:04:57', '2026-01-25 01:05:17'),
(5, 8, 5, 2, 1, 1, 'Oliver James', NULL, 1500.00, 'USD', 'sjwi9228hehdke72tsgslwpwuhr38sh36rb39wodh3', 'verified', 1, 1, '2026-01-25 04:07:51', '2026-01-25 04:06:53', '2026-01-25 04:07:54'),
(6, 9, 5, NULL, 1, 1, 'John Foe', NULL, 500.00, 'USD', 'Testing', 'pending', 0, NULL, NULL, '2026-01-25 15:08:44', '2026-01-25 15:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `email_outbox`
--

CREATE TABLE `email_outbox` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `to_email` varchar(255) NOT NULL,
  `to_name` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body_html` longtext DEFAULT NULL,
  `body_text` longtext DEFAULT NULL,
  `category` enum('critical','system','admin') NOT NULL DEFAULT 'system',
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `failure_reason` text DEFAULT NULL,
  `created_by_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gifts`
--

CREATE TABLE `gifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_transaction_id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `donor_name` varchar(255) NOT NULL,
  `emoji` varchar(10) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `visibility` enum('public','private') NOT NULL DEFAULT 'public',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gifts`
--

INSERT INTO `gifts` (`id`, `support_transaction_id`, `campaign_id`, `donor_name`, `emoji`, `title`, `message`, `visibility`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'Sighur Jugrada', '🎁', NULL, 'Thanks for the good works. I\'ve been a fan since 2007', 'public', '2026-01-24 14:32:06', '2026-01-24 16:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `merch_items`
--

CREATE TABLE `merch_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `type` enum('physical','digital') NOT NULL DEFAULT 'physical',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merch_items`
--

INSERT INTO `merch_items` (`id`, `name`, `slug`, `description`, `image_path`, `price`, `currency`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'Keanu Reeves ICONIC 90s Teen Mag Zipped Hoodie', 'keanu-reeves-iconic-90s-teen-mag-zipped-hoodie', 'Keanu Reeves ICONIC 90s Teen Mag Zipped Hoodie\r\ncupidchu\r\n$54.38\r\n$72.50 (25% off)', 'merch/nIT05YLHCmNzwyf5xpD4FH2oDaLrPVzPvdnLQrVo.jpg', 54.38, 'USD', 'physical', 1, '2026-01-25 01:55:54', '2026-01-25 01:55:54'),
(5, 'I hope Keanu Reeves is having a good day Framed Art Print', 'i-hope-keanu-reeves-is-having-a-good-day-framed-art-print', 'I hope Keanu Reeves is having a good day Framed Art Print\r\nBonnieDriver\r\n$110.22\r\n$146.96 (25% off)', 'merch/JdgOfsPY462og4C0A8w17nf3xOA6YxAXLdlz9IpG.jpg', 110.22, 'USD', 'physical', 1, '2026-01-25 01:57:06', '2026-01-25 01:57:06'),
(6, 'Keanu Reeves Hearts Duvet Cover', 'keanu-reeves-hearts-duvet-cover', 'Keanu Reeves Hearts Duvet Cover\r\ncupidchu\r\n$136.13\r\n$170.17 (20% off)', 'merch/FKtIN5ivSQ2CIReqC3tIarrJJJ5h53tbNgF0ydub.jpg', 136.13, 'USD', 'physical', 1, '2026-01-25 02:00:38', '2026-01-25 02:00:38'),
(7, 'keanu reeves photo collage Backpack', 'keanu-reeves-photo-collage-backpack', 'keanu reeves photo collage Backpack\r\nT-shirtakStore\r\n$51.66\r\n$60.78 (15% off)', 'merch/oYeynhVuc1kQQLHtdDCfgcqdstDXZe2WoXxHpOg2.jpg', 51.66, 'USD', 'physical', 1, '2026-01-25 02:02:56', '2026-01-25 02:02:56'),
(8, 'Keanu Reeves Collage Duvet Cover', 'keanu-reeves-collage-duvet-cover', 'Keanu Reeves Collage Duvet Cover\r\nbisexualtrash2\r\n$121.01\r\n$151.26 (20% off)', 'merch/TODaap7xudbPeioYvOn8qTQkavpJaEMSlUbMNv4c.jpg', 121.01, 'USD', 'physical', 1, '2026-01-25 02:04:27', '2026-01-25 02:05:45');

-- --------------------------------------------------------

--
-- Table structure for table `merch_orders`
--

CREATE TABLE `merch_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_transaction_id` bigint(20) UNSIGNED NOT NULL,
  `merch_item_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `buyer_name` varchar(255) DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `delivery_meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`delivery_meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_13_024938_create_permission_tables', 1),
(5, '2026_01_13_033823_create_campaigns_table', 1),
(6, '2026_01_13_034036_create_payment_methods_table', 1),
(7, '2026_01_13_034153_create_payment_details_table', 1),
(8, '2026_01_13_034200_create_support_transactions_table', 1),
(9, '2026_01_13_034255_create_donations_table', 1),
(10, '2026_01_13_070752_create_gifts_table', 1),
(11, '2026_01_13_083647_create_merch_items_table', 1),
(12, '2026_01_13_083751_create_merch_orders_table', 1),
(13, '2026_01_13_091303_create_subscriptions_table', 1),
(14, '2026_01_14_133606_create_email_outbox_table', 1),
(15, '2026_01_15_105314_add_show_on_feed_to_donations_table', 1),
(16, '2026_01_15_123159_add_donor_name_to_gifts_table', 1),
(17, '2026_01_15_153306_add_buyer_name_to_merch_orders_table', 1),
(18, '2026_01_15_163433_fix_subscription_status_enum', 1),
(19, '2026_01_15_232356_add_subscriber_name_to_subscriptions_table', 1),
(20, '2026_01_16_000001_add_story_fields_to_campaigns_table', 1),
(21, '2026_01_16_000002_create_campaign_impacts_table', 1),
(22, '2026_01_16_000003_create_campaign_updates_table', 1),
(23, '2026_01_16_000004_create_campaign_media_table', 1),
(24, '2026_01_23_000001_fix_campaign_story_media_defaults', 1),
(25, '2026_01_23_224854_add_image_path_to_merch_items_table', 1),
(26, '2026_01_25_025750_add_is_active_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `extra` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_details`
--

INSERT INTO `payment_details` (`id`, `payment_method_id`, `label`, `value`, `extra`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'TTdyQgHZETb8hxXeRRkdSzEGcjiXywY96D', 'USDT', NULL, 1, '2026-01-24 14:01:03', '2026-01-24 14:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `slug`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'USDT (TRC20)', 'usdt-trc20', 1, '2026-01-24 14:00:32', '2026-01-24 14:00:32');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-01-24 12:42:12', '2026-01-24 12:42:12'),
(2, 'supporter', 'web', '2026-01-24 12:42:12', '2026-01-24 12:42:12');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1EZP5k8DHRQQO9DlCamonJ7LDwiNwKVpBfJhSRp4', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.164 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQlRlVmRrc2xBVFNtZERueXB5bWZQVDZHcEttb1hQbk1aV213R3lkWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775588540),
('AHoonTj7oUDd9I2dyXEKH7vPJ7awUNMXVPYf0Es1', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/147.0.7727.55 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU0dDSGg4blBkNXNWQlJ4N09qYVNQWUp1Nzk4WW9pRHRnSXkwaXBDWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1777057348),
('BL03OFOv6s0r2yvlJDUR0WcrV30ncl0HAMUA6QjL', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.164 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnpFend0OFBpVXpEOVN1R0FwSHBXMk1rZHc1MlNnUE1LT0Fmc3Y3dyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775753146),
('BVd9j6JEV3gI5LCOpRGWPwmdiQjBVT7BAzSsQd53', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTGU0aFh4cjQyY3RQaGV0aU5YWE9Ec3NWRFRMM3ROQVJOYlUzdGRTVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776884714),
('DELfnpzOX9RJeHurfRFOC3dUnycqVySEy7OzOxW7', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzk3MUc0Nm52cXdtblpIdjNGWmV0YjFlZ2ZYT2Y3ZnJKMFltakpVayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776221978),
('EnYavDOC1uZROM4vryT4Jaw7eoFZhzXMF0rw8kKY', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQTVDS01EcFR3a25vUFNPemFWSWoxNmZWTWhncndzVW4xOGhWYkFxUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776005256),
('HJymvE9nkaNxjCvaml8TaKI9mOGc2OLWKxsS4cQl', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3BlcUMzaHZHU0NiWk5EMUVhV0hmYTM3SnVxRnNnSnZibzV2SHdybyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776643301),
('ihhBdoToJCe1fL6xUE3Yj9vZUMICD7QazhosbG3s', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicnBnNDBKNVBrNXhYSWFtakdCbWpOZzBkRndMMmYxMVQ2RnZUcWl6RSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776366294),
('iyf6JVGMNR6XRhQ5tqFbuS4GPobUU5DgD73Xncx5', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicjE1Yk5JV0Z6VUpHRkRVNm1qNFBPQ25PSzFBbVE2M2xYNFN1SUxVeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776798221),
('l7A3lHIKB4nt90X9o5T0K5zyov20G2fJcQg8iwOd', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.164 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicFZBNzVua1R0eDd1Vkhac1hRN3k2WGh5MUJ5aTFjUVFnWWNJc2h5VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775580532),
('mWH9KyoXH0YnvC8w1yJSLWIQc4y2upIFitZXEoQv', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEhjRkRMcnllalQ4REFiejRKMXV4UGFreGhZeE5kb3hLOTUwRlFKNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776547714),
('nKuihT0f5SCVOtuoXZjZqF02oOuMnAGRWJsbOFl0', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.164 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFh3QjZ5QkhTYlJSajZHRmRValFhbk5ZcERGUmxYVlhhZ3VZTFNFZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775674887),
('o7l3mOEd60qXDPR6jpw98vftWKf7h3gBgcRoNzAm', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamhSYkkxbEl1THpEcHl2ajJtZG9DdEJzTlJoOVAyQXBRbTZROTJucCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776711556),
('qclwIZUZPFRqzMnlgyg3eGINAzWQu7PCy3AXZ6Er', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHltNGVjMVplSlZDSUxpd1dET24zZ0tPMklWOFhHbXVSUXN0d2NWNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776693493),
('rKJweXJbsagVNhPBQWmEVepppehNKgQhv7vsYhjm', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib2dpYkFDb0tnMFNrRWpobnh5TWx4OWZOMmd6TWgzZHZhWEtPNmc3WSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776279774),
('rRpRoTx40BGPvWzl6fiPW4dzWdkN2uYHCOnkW7wm', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.164 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3BOTVFZV2hCb2prcTFlb2F5VG1zSkxPcVU0Tm53am00NVFBS2dPRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775012317),
('Ssx4phd1sXP89ukhlCk1xE7eNFOkhlVxMu1ts5FS', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSnBETXA3bjBlWDMyNmN1OEhrOXF2cmdITlozOTM4UmViTUlBY0hLeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776008095),
('ypn1vubdJ66zx5xAywKjW68qUtwyVEZgapqtyVLm', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTklZZkZwemRuSk1wOTlDdTd1VVlva0dscTV3dFNHRGlXcVJaaGRiOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1775950534),
('ZHB4Fk1vqrgxW5Loeqff5LKcA6rZuSfq7CcBlvoV', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 11; Infinix X695 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/146.0.7680.177 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielRCaENmbVEwS3hBbDByQ2JsdHhwME5sdFJBUHBKVG92N2tobEJrMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTQ6Imh0dHA6Ly8wLjAuMC4wIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776106830),
('zwdlmsziVw8qE9XTiDgQQBJs9inIT996maBTmj7i', NULL, '::1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHRQUG1BNXZtM3lIelhGT3hCRmlkejh3dDJya0NGYkhGT1VMQkJRUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1777074970);

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_transaction_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subscriber_name` varchar(255) NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `interval` enum('monthly','yearly') NOT NULL,
  `status` enum('pending','active','paused','cancelled') NOT NULL DEFAULT 'pending',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `last_charged_at` timestamp NULL DEFAULT NULL,
  `next_charge_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `support_transaction_id`, `user_id`, `subscriber_name`, `campaign_id`, `amount`, `currency`, `interval`, `status`, `starts_at`, `ends_at`, `last_charged_at`, `next_charge_at`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'Anna Beckham', NULL, 200.00, 'USD', 'monthly', 'active', '2026-01-24 16:28:28', NULL, NULL, '2026-02-24 16:28:28', '2026-01-24 16:28:05', '2026-01-24 16:28:28');

-- --------------------------------------------------------

--
-- Table structure for table `support_transactions`
--

CREATE TABLE `support_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `support_type` enum('donation','gift','merch','subscription') NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) DEFAULT NULL,
  `payment_method_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_detail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','rejected','refunded') NOT NULL DEFAULT 'pending',
  `verified_by_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_transactions`
--

INSERT INTO `support_transactions` (`id`, `user_id`, `support_type`, `amount`, `currency`, `payment_method_id`, `payment_detail_id`, `reference`, `status`, `verified_by_admin_id`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'donation', 50.00, 'USD', 1, 1, 'TTdyQgHZETb8hxXeRRkdSzEGcjiXywY96D', 'verified', 1, '2026-01-24 16:25:14', '2026-01-24 14:03:04', '2026-01-24 16:25:14'),
(2, NULL, 'gift', 20.00, 'USD', 1, 1, 'Jwi287fhslcb0w2uhr73gwpx9vnr872', 'verified', 1, '2026-01-24 16:25:56', '2026-01-24 14:32:06', '2026-01-24 16:25:56'),
(3, NULL, 'merch', 75.92, 'USD', 1, 1, '91hs73gq03wahf04bq5t0w9vb3twpdb', 'verified', 1, '2026-01-24 16:25:01', '2026-01-24 15:51:47', '2026-01-24 16:25:01'),
(4, NULL, 'subscription', 200.00, 'USD', 1, 1, 'I\'m glad to be part of the journey', 'verified', 1, '2026-01-24 16:28:28', '2026-01-24 16:28:05', '2026-01-24 16:28:28'),
(5, NULL, 'donation', 30.00, 'USD', 1, 1, 'Jw75dlabc9eq0vd7483dkaqpiwrb 5', 'verified', 1, '2026-01-24 18:37:06', '2026-01-24 18:36:17', '2026-01-24 18:37:06'),
(6, NULL, 'donation', 500.00, 'USD', 1, 1, 'Sg26kap28hrbebjsb720qls064gcsl', 'verified', 1, '2026-01-25 00:59:02', '2026-01-25 00:58:45', '2026-01-25 00:59:02'),
(7, NULL, 'donation', 700.00, 'USD', 1, 1, 'Ha81ieh53gskappw72gwkqhwywhwvw', 'verified', 1, '2026-01-25 01:05:15', '2026-01-25 01:04:57', '2026-01-25 01:05:15'),
(8, 2, 'donation', 1500.00, 'USD', 1, 1, 'sjwi9228hehdke72tsgslwpwuhr38sh36rb39wodh3', 'verified', 1, '2026-01-25 04:07:51', '2026-01-25 04:06:52', '2026-01-25 04:07:51'),
(9, NULL, 'donation', 500.00, 'USD', 1, 1, 'Testing', 'pending', NULL, NULL, '2026-01-25 15:08:44', '2026-01-25 15:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `is_active`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@samchis.com', '2026-01-25 06:49:52', 1, '$2y$12$NRYLn0uuWy4ENgtHMF0MPeby5nfkCCcLLifFE0HKHKp1hkw87Ay3q', NULL, '2026-01-24 12:42:13', '2026-01-24 12:42:13'),
(2, 'Oliver James', 'test@samchis.com', '2026-01-25 06:50:17', 1, '$2y$12$9DE2b/GRejgi0W4GdkQRO.8oSY/n0DY2apEZCZ9eoTFbwtCeEwF/a', NULL, '2026-01-24 12:42:13', '2026-01-25 03:54:02'),
(4, 'Test', 'samchisenterprises@gmail.com', NULL, 1, '$2y$12$QhqjLhNv3AJSNo8YKYmrDO9O2Vrinwb/XHUqRRNGXn/rg4eEblmRa', NULL, '2026-01-25 07:29:18', '2026-01-25 07:30:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaigns_slug_unique` (`slug`),
  ADD KEY `campaigns_created_by_admin_id_foreign` (`created_by_admin_id`);

--
-- Indexes for table `campaign_impacts`
--
ALTER TABLE `campaign_impacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `campaign_impacts_campaign_id_foreign` (`campaign_id`);

--
-- Indexes for table `campaign_media`
--
ALTER TABLE `campaign_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `campaign_media_campaign_id_foreign` (`campaign_id`);

--
-- Indexes for table `campaign_updates`
--
ALTER TABLE `campaign_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `campaign_updates_campaign_id_foreign` (`campaign_id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donations_support_transaction_id_foreign` (`support_transaction_id`),
  ADD KEY `donations_campaign_id_foreign` (`campaign_id`),
  ADD KEY `donations_user_id_foreign` (`user_id`),
  ADD KEY `donations_payment_method_id_foreign` (`payment_method_id`),
  ADD KEY `donations_payment_detail_id_foreign` (`payment_detail_id`),
  ADD KEY `donations_verified_by_admin_id_foreign` (`verified_by_admin_id`);

--
-- Indexes for table `email_outbox`
--
ALTER TABLE `email_outbox`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_outbox_created_by_admin_id_foreign` (`created_by_admin_id`),
  ADD KEY `email_outbox_status_category_index` (`status`,`category`),
  ADD KEY `email_outbox_created_at_index` (`created_at`),
  ADD KEY `email_outbox_to_email_index` (`to_email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gifts`
--
ALTER TABLE `gifts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gifts_support_transaction_id_unique` (`support_transaction_id`),
  ADD KEY `gifts_campaign_id_foreign` (`campaign_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `merch_items`
--
ALTER TABLE `merch_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `merch_items_slug_unique` (`slug`);

--
-- Indexes for table `merch_orders`
--
ALTER TABLE `merch_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `merch_orders_support_transaction_id_unique` (`support_transaction_id`),
  ADD KEY `merch_orders_merch_item_id_foreign` (`merch_item_id`),
  ADD KEY `merch_orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_details_payment_method_id_foreign` (`payment_method_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_slug_unique` (`slug`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscriptions_support_transaction_id_unique` (`support_transaction_id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `subscriptions_campaign_id_foreign` (`campaign_id`),
  ADD KEY `subscriptions_status_interval_index` (`status`,`interval`);

--
-- Indexes for table `support_transactions`
--
ALTER TABLE `support_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_transactions_payment_detail_id_foreign` (`payment_detail_id`),
  ADD KEY `support_transactions_verified_by_admin_id_foreign` (`verified_by_admin_id`),
  ADD KEY `support_transactions_status_support_type_created_at_index` (`status`,`support_type`,`created_at`),
  ADD KEY `support_transactions_user_id_index` (`user_id`),
  ADD KEY `support_transactions_payment_method_id_index` (`payment_method_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `campaign_impacts`
--
ALTER TABLE `campaign_impacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campaign_media`
--
ALTER TABLE `campaign_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `campaign_updates`
--
ALTER TABLE `campaign_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `email_outbox`
--
ALTER TABLE `email_outbox`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gifts`
--
ALTER TABLE `gifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merch_items`
--
ALTER TABLE `merch_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `merch_orders`
--
ALTER TABLE `merch_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payment_details`
--
ALTER TABLE `payment_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support_transactions`
--
ALTER TABLE `support_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_created_by_admin_id_foreign` FOREIGN KEY (`created_by_admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campaign_impacts`
--
ALTER TABLE `campaign_impacts`
  ADD CONSTRAINT `campaign_impacts_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campaign_media`
--
ALTER TABLE `campaign_media`
  ADD CONSTRAINT `campaign_media_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campaign_updates`
--
ALTER TABLE `campaign_updates`
  ADD CONSTRAINT `campaign_updates_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donations_payment_detail_id_foreign` FOREIGN KEY (`payment_detail_id`) REFERENCES `payment_details` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `donations_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`),
  ADD CONSTRAINT `donations_support_transaction_id_foreign` FOREIGN KEY (`support_transaction_id`) REFERENCES `support_transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `donations_verified_by_admin_id_foreign` FOREIGN KEY (`verified_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_outbox`
--
ALTER TABLE `email_outbox`
  ADD CONSTRAINT `email_outbox_created_by_admin_id_foreign` FOREIGN KEY (`created_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gifts`
--
ALTER TABLE `gifts`
  ADD CONSTRAINT `gifts_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gifts_support_transaction_id_foreign` FOREIGN KEY (`support_transaction_id`) REFERENCES `support_transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `merch_orders`
--
ALTER TABLE `merch_orders`
  ADD CONSTRAINT `merch_orders_merch_item_id_foreign` FOREIGN KEY (`merch_item_id`) REFERENCES `merch_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `merch_orders_support_transaction_id_foreign` FOREIGN KEY (`support_transaction_id`) REFERENCES `support_transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `merch_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD CONSTRAINT `payment_details_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscriptions_support_transaction_id_foreign` FOREIGN KEY (`support_transaction_id`) REFERENCES `support_transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_transactions`
--
ALTER TABLE `support_transactions`
  ADD CONSTRAINT `support_transactions_payment_detail_id_foreign` FOREIGN KEY (`payment_detail_id`) REFERENCES `payment_details` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_transactions_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_transactions_verified_by_admin_id_foreign` FOREIGN KEY (`verified_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
