-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2025 at 03:10 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smartscheduler`
--

-- --------------------------------------------------------

--
-- Table structure for table `audience_engagements`
--

CREATE TABLE `audience_engagements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `platform_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `active_hours` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`active_hours`)),
  `interactions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`interactions`)),
  `trending_topics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`trending_topics`)),
  `total_reach` int(11) NOT NULL DEFAULT 0,
  `engagement_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `budget` decimal(15,2) NOT NULL,
  `performance_metrics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`performance_metrics`)),
  `status` enum('draft','active','completed','cancelled') NOT NULL DEFAULT 'draft',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `user_id`, `name`, `brand`, `start_date`, `end_date`, `budget`, `performance_metrics`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 2, 'Atrocitext', 'cola', '2025-11-25', '2025-11-30', 123456.00, NULL, 'draft', NULL, '2025-11-25 03:02:30', '2025-11-25 03:02:30');

-- --------------------------------------------------------

--
-- Table structure for table `content_types`
--

CREATE TABLE `content_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content_types`
--

INSERT INTO `content_types` (`id`, `type_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Video Pendek', 'Short video content', '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(2, 'Reels', 'Instagram/TikTok reels', '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(3, 'Foto', 'Photo posts', '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(4, 'Story', 'Stories (24h content)', '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(5, 'Live', 'Live streaming', '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(6, 'IGTV', 'Long-form video', '2025-11-22 07:33:24', '2025-11-22 07:33:24');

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
-- Table structure for table `financial_reports`
--

CREATE TABLE `financial_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `period` enum('weekly','monthly','yearly') NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `total_income` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_expenses` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_profit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `forecast` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`forecast`)),
  `breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`breakdown`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financial_transactions`
--

CREATE TABLE `financial_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('income','expense') NOT NULL,
  `source` enum('brand_deal','adsense','affiliate','sponsorship','other_income','equipment','software','marketing','other_expense') NOT NULL DEFAULT 'other_income',
  `amount` decimal(15,2) NOT NULL,
  `date` date NOT NULL,
  `description` text DEFAULT NULL,
  `invoice_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `financial_transactions`
--

INSERT INTO `financial_transactions` (`id`, `user_id`, `campaign_id`, `type`, `source`, `amount`, `date`, `description`, `invoice_number`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'income', 'brand_deal', 123456789.00, '2025-11-25', NULL, NULL, '2025-11-25 02:43:43', '2025-11-25 02:43:43'),
(2, 2, NULL, 'income', 'adsense', 87000.00, '2025-11-25', NULL, NULL, '2025-11-25 02:44:01', '2025-11-25 02:44:01'),
(3, 2, NULL, 'expense', 'brand_deal', 700000.00, '2025-11-25', 'baju', NULL, '2025-11-25 02:44:17', '2025-11-25 02:44:17');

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
(4, '2025_11_22_140727_create_platforms_table', 1),
(5, '2025_11_22_140728_create_content_types_table', 1),
(6, '2025_11_22_140729_create_campaigns_table', 1),
(7, '2025_11_22_140730_create_audience_engagements_table', 1),
(8, '2025_11_22_140731_create_posts_table', 1),
(9, '2025_11_22_140731_create_schedules_table', 1),
(10, '2025_11_22_140733_create_financial_transactions_table', 1),
(11, '2025_11_22_140734_create_financial_reports_table', 1),
(12, '2025_11_22_140735_create_teams_table', 1),
(13, '2025_11_22_140736_create_team_members_table', 1),
(14, '2025_11_22_140737_create_projects_table', 1),
(15, '2025_11_22_140738_create_tasks_table', 1),
(16, '2025_11_22_140739_create_notifications_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('reminder','deadline','post_scheduled','campaign_update','financial_alert','team_update','system') NOT NULL DEFAULT 'system',
  `due_date` datetime DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `related_type` varchar(255) DEFAULT NULL,
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `platforms`
--

CREATE TABLE `platforms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `base_url` varchar(255) DEFAULT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `platforms`
--

INSERT INTO `platforms` (`id`, `name`, `api_key`, `base_url`, `settings`, `created_at`, `updated_at`) VALUES
(1, 'Instagram', NULL, NULL, NULL, '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(2, 'TikTok', NULL, NULL, NULL, '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(3, 'YouTube', NULL, NULL, NULL, '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(4, 'Facebook', NULL, NULL, NULL, '2025-11-22 07:33:24', '2025-11-22 07:33:24'),
(5, 'Twitter', NULL, NULL, NULL, '2025-11-22 07:33:24', '2025-11-22 07:33:24');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `platform_id` bigint(20) UNSIGNED NOT NULL,
  `content_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `media_url` varchar(255) DEFAULT NULL,
  `scheduled_time` datetime NOT NULL,
  `actual_post_time` datetime DEFAULT NULL,
  `predicted_performance` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`predicted_performance`)),
  `actual_performance` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`actual_performance`)),
  `status` enum('draft','scheduled','posted','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `platform_id`, `content_type_id`, `campaign_id`, `title`, `description`, `media_url`, `scheduled_time`, `actual_post_time`, `predicted_performance`, `actual_performance`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, NULL, 'ssdfjkl', 'zdfghjkl;', NULL, '2025-11-24 11:20:00', NULL, '{\"likes\":1000,\"comments\":50,\"reach\":5000,\"engagement_rate\":2}', NULL, 'scheduled', '2025-11-23 21:20:14', '2025-11-23 21:20:14');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('planning','in_progress','review','completed','cancelled') NOT NULL DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `team_id`, `campaign_id`, `name`, `description`, `status`, `start_date`, `end_date`, `deadline`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'dfghjkl', 'wfghjk', 'planning', NULL, NULL, NULL, '2025-11-23 19:52:59', '2025-11-23 19:52:59'),
(2, 1, NULL, 'xdfcgv', 'gh', 'planning', NULL, NULL, '2025-11-26', '2025-11-25 02:30:06', '2025-11-25 02:30:06'),
(3, 2, NULL, 'test0', 'f', 'planning', NULL, NULL, '2025-11-26', '2025-11-25 02:42:20', '2025-11-25 02:42:20');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `period` enum('weekly','monthly') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `generated_schedule` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_schedule`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `user_id`, `period`, `start_date`, `end_date`, `generated_schedule`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 'weekly', '2025-11-24', '2025-12-01', '{\"2025-11-24\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-24 09:45:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-24 20:55:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-24 09:57:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-24 20:33:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-24 18:20:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-24 18:44:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-24 14:24:00\",\"type\":\"Video\",\"recommended\":true}],\"2025-11-25\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-25 20:40:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-25 09:20:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-25 20:50:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-25 18:18:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-25 20:42:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-25 18:37:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-25 20:32:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-25 14:31:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-11-26\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-26 09:12:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-26 20:13:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-26 20:27:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-26 09:43:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-26 14:56:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-26 18:56:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-26 09:09:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-11-27\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-27 18:39:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-27 09:12:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-27 09:57:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-27 20:19:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-27 14:05:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-27 09:14:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-27 18:34:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-27 18:40:00\",\"type\":\"Story\",\"recommended\":true}],\"2025-11-28\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-28 14:51:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-28 18:53:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-28 18:47:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-28 14:19:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-28 20:09:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-28 14:20:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-28 20:35:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-28 20:48:00\",\"type\":\"Story\",\"recommended\":true}],\"2025-11-29\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-29 09:58:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-29 18:36:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-29 18:48:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-29 20:16:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-29 14:06:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-29 18:57:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-29 09:22:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-29 09:08:00\",\"type\":\"Video\",\"recommended\":true}],\"2025-11-30\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-30 09:48:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-30 14:42:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-30 20:56:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-30 14:43:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-30 18:54:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-30 09:11:00\",\"type\":\"Story\",\"recommended\":true}]}', 1, '2025-11-23 21:38:12', '2025-11-23 21:38:12'),
(2, 2, 'weekly', '2025-11-25', '2025-12-02', '{\"2025-11-25\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-25 09:40:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-25 14:43:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-25 14:25:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-25 20:52:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-25 09:01:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-25 20:20:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-25 20:00:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-25 20:20:00\",\"type\":\"Video\",\"recommended\":true}],\"2025-11-26\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-26 18:57:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-26 18:45:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-26 20:14:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-26 18:11:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-26 18:01:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-26 09:07:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-11-27\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-27 20:45:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-27 18:59:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-27 14:03:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-27 18:12:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-27 09:02:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-27 20:02:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-27 09:38:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-27 14:49:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-11-28\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-28 18:59:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-28 14:53:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-28 14:08:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-28 14:20:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-28 14:00:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-28 18:03:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-28 20:50:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-28 09:35:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-11-29\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-29 20:47:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-29 18:48:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-29 09:02:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-29 20:04:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-29 14:19:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-29 14:37:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-29 09:08:00\",\"type\":\"Story\",\"recommended\":true}],\"2025-11-30\":[{\"platform\":\"Instagram\",\"time\":\"2025-11-30 09:18:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Instagram\",\"time\":\"2025-11-30 18:57:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-30 20:13:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-11-30 18:23:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-30 18:56:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-11-30 14:56:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-30 14:20:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-11-30 09:00:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-30 20:52:00\",\"type\":\"Photo\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-11-30 14:27:00\",\"type\":\"Photo\",\"recommended\":true}],\"2025-12-01\":[{\"platform\":\"Instagram\",\"time\":\"2025-12-01 20:38:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-12-01 14:25:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"TikTok\",\"time\":\"2025-12-01 09:23:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-12-01 09:58:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"YouTube\",\"time\":\"2025-12-01 20:30:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-12-01 14:39:00\",\"type\":\"Video\",\"recommended\":true},{\"platform\":\"Facebook\",\"time\":\"2025-12-01 18:12:00\",\"type\":\"Story\",\"recommended\":true},{\"platform\":\"Twitter\",\"time\":\"2025-12-01 09:18:00\",\"type\":\"Video\",\"recommended\":true}]}', 1, '2025-11-25 03:02:14', '2025-11-25 03:02:14');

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
('DDyvsLUT30UqrVHGEIDLOKsK0WxJTfEPtN9IdcwG', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNzdZMEd1d0hvZEdESUZ2TG10VUR4ZDhVRnpBNDdyMVVxUlI1S1RENyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hbmFseXRpY3MiO3M6NToicm91dGUiO3M6OToiYW5hbHl0aWNzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1764251696);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `priority` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `project_id`, `assigned_to`, `title`, `description`, `due_date`, `status`, `priority`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, '123', NULL, '2025-11-30 16:32:00', 'pending', 1, '2025-11-25 02:32:12', '2025-11-25 02:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `name`, `owner_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'ss', 2, 'hahaha', '2025-11-23 19:39:19', '2025-11-23 19:39:19'),
(2, 'Atrocitext', 2, '2wq3we4', '2025-11-25 02:42:06', '2025-11-25 02:42:06'),
(3, 'Atrocitext', 4, '12345', '2025-11-25 09:47:13', '2025-11-25 09:47:13');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('member','editor','manager') NOT NULL DEFAULT 'member',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `profile_info` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `profile_info`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-11-22 07:33:25', '$2y$12$AOsOgEK1zOgnL69aAkTfjOJY1X.q1QZpyxxEc9VN/8VL1c7NdnZ8.', 'user', NULL, 'QWfTTlMs4U', '2025-11-22 07:33:26', '2025-11-22 07:33:26'),
(2, 'ss', 'stevensusanto16@gmail.com', NULL, '$2y$12$rpjY2gaq8h9Sgf/MXdBQoerc0xIDPa2NR0wknSf/RdIgexpjxRLYy', 'admin', NULL, NULL, '2025-11-22 07:56:02', '2025-11-22 07:56:02'),
(3, 'test0', 'leo10@co.7', NULL, '$2y$12$PLJFjB6n9gso.pn3hk9BROTpib.7iBm1YTUjUlgVA1XdOK5hDEQcS', 'manager', NULL, NULL, '2025-11-25 02:33:19', '2025-11-25 02:33:19'),
(4, 'Atrocitext', 'atreum9@gmail.com', NULL, '$2y$12$JI.3cAxgzsaga7mIS/5TsOBZrl.W4cRhIo0o4m55kzXPLm8SNwW0a', 'admin', NULL, NULL, '2025-11-25 07:41:40', '2025-11-25 07:41:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audience_engagements`
--
ALTER TABLE `audience_engagements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audience_engagements_platform_id_foreign` (`platform_id`),
  ADD KEY `audience_engagements_user_id_platform_id_date_index` (`user_id`,`platform_id`,`date`);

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
  ADD KEY `campaigns_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `content_types`
--
ALTER TABLE `content_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `financial_reports`
--
ALTER TABLE `financial_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `financial_reports_user_id_period_period_start_index` (`user_id`,`period`,`period_start`);

--
-- Indexes for table `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `financial_transactions_campaign_id_foreign` (`campaign_id`),
  ADD KEY `financial_transactions_user_id_type_date_index` (`user_id`,`type`,`date`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  ADD KEY `notifications_type_due_date_index` (`type`,`due_date`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `platforms`
--
ALTER TABLE `platforms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_platform_id_foreign` (`platform_id`),
  ADD KEY `posts_content_type_id_foreign` (`content_type_id`),
  ADD KEY `posts_campaign_id_foreign` (`campaign_id`),
  ADD KEY `posts_user_id_scheduled_time_index` (`user_id`,`scheduled_time`),
  ADD KEY `posts_status_scheduled_time_index` (`status`,`scheduled_time`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_campaign_id_foreign` (`campaign_id`),
  ADD KEY `projects_team_id_status_index` (`team_id`,`status`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_user_id_is_active_index` (`user_id`,`is_active`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_project_id_status_index` (`project_id`,`status`),
  ADD KEY `tasks_assigned_to_due_date_index` (`assigned_to`,`due_date`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_owner_id_foreign` (`owner_id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_members_team_id_user_id_unique` (`team_id`,`user_id`),
  ADD KEY `team_members_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `audience_engagements`
--
ALTER TABLE `audience_engagements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `content_types`
--
ALTER TABLE `content_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `financial_reports`
--
ALTER TABLE `financial_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `financial_transactions`
--
ALTER TABLE `financial_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `platforms`
--
ALTER TABLE `platforms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audience_engagements`
--
ALTER TABLE `audience_engagements`
  ADD CONSTRAINT `audience_engagements_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `audience_engagements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financial_reports`
--
ALTER TABLE `financial_reports`
  ADD CONSTRAINT `financial_reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD CONSTRAINT `financial_transactions_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `financial_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `posts_content_type_id_foreign` FOREIGN KEY (`content_type_id`) REFERENCES `content_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `posts_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `team_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
