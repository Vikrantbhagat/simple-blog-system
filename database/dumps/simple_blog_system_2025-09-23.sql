-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3309
-- Generation Time: Sep 23, 2025 at 07:23 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simple_blog_system`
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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_comment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `reported` tinyint(1) NOT NULL DEFAULT 0,
  `body` text NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `parent_comment_id`, `status`, `reported`, `body`, `user_id`, `post_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 'pending', 0, 'i am get an leave today', 2, 2, '2025-09-08 22:51:46', '2025-09-08 22:51:46'),
(2, NULL, 'pending', 0, 'satara', 2, 3, '2025-09-09 02:48:38', '2025-09-09 02:48:38'),
(3, NULL, 'pending', 0, 'i am vikrant from satara maharastra', 2, 1, '2025-09-09 03:17:21', '2025-09-15 07:30:16'),
(4, NULL, 'pending', 0, 'aaaaa', 2, 4, '2025-09-09 03:23:47', '2025-09-09 03:23:47'),
(6, NULL, 'pending', 0, 'omkar mohite', 2, 5, '2025-09-09 07:24:46', '2025-09-09 07:24:46'),
(7, NULL, 'pending', 0, 'this is from mumbai cha raja form mumbai', 3, 6, '2025-09-09 07:44:54', '2025-09-10 07:11:54'),
(8, NULL, 'pending', 0, 'hitman', 3, 6, '2025-09-09 23:34:00', '2025-09-09 23:34:00'),
(9, NULL, 'pending', 0, 'india vs usa', 3, 9, '2025-09-10 06:42:52', '2025-09-10 06:42:52'),
(11, NULL, 'pending', 0, 'king kohli', 3, 19, '2025-09-11 07:58:08', '2025-09-11 07:58:08'),
(12, NULL, 'pending', 0, 'my first comment', 2, 20, '2025-09-11 23:14:36', '2025-09-11 23:14:36'),
(13, NULL, 'pending', 0, 'aaaa', 2, 19, '2025-09-12 02:09:42', '2025-09-12 02:09:42'),
(14, NULL, 'pending', 0, 'this is techdoodles', 2, 20, '2025-09-12 05:25:59', '2025-09-12 05:25:59'),
(15, NULL, 'pending', 0, 'aaa', 3, 20, '2025-09-14 22:38:00', '2025-09-14 22:38:00'),
(18, NULL, 'pending', 0, 'aaaa', 2, 22, '2025-09-14 23:54:43', '2025-09-14 23:54:43'),
(19, NULL, 'pending', 0, 'sasa', 2, 22, '2025-09-14 23:57:19', '2025-09-14 23:57:19'),
(20, NULL, 'pending', 0, 'this is commment', 3, 37, '2025-09-15 03:46:13', '2025-09-15 03:46:13'),
(21, 20, 'approved', 0, 'what', 3, 37, '2025-09-15 03:46:27', '2025-09-15 22:37:43'),
(22, NULL, 'pending', 1, 'what', 3, 24, '2025-09-15 03:48:28', '2025-09-15 08:07:06'),
(23, 22, 'approved', 0, 'what is this', 3, 24, '2025-09-15 03:49:07', '2025-09-15 07:39:07'),
(26, NULL, 'pending', 0, 'aaa', 3, 37, '2025-09-15 04:28:10', '2025-09-15 04:28:10'),
(27, 26, 'approved', 0, 'aaa', 3, 37, '2025-09-15 04:29:20', '2025-09-15 22:39:59'),
(28, NULL, 'pending', 0, 'this is first', 2, 37, '2025-09-15 06:46:16', '2025-09-15 06:46:16'),
(29, NULL, 'approved', 0, 'this is', 2, 37, '2025-09-15 06:49:06', '2025-09-15 07:45:54'),
(30, NULL, 'pending', 0, 'asaa', 2, 37, '2025-09-15 06:49:25', '2025-09-15 06:49:25'),
(36, NULL, 'pending', 0, 'this is my new comment', 3, 37, '2025-09-15 23:57:43', '2025-09-15 23:57:43'),
(37, 36, 'pending', 0, 'send notification on mail', 3, 37, '2025-09-15 23:58:05', '2025-09-15 23:58:05'),
(38, NULL, 'pending', 0, 'first comment', 3, 25, '2025-09-15 23:59:50', '2025-09-15 23:59:50'),
(39, NULL, 'pending', 0, 'first comment', 2, 25, '2025-09-16 00:00:33', '2025-09-16 00:00:33'),
(40, 39, 'pending', 0, 'keep gives an reply', 2, 25, '2025-09-16 00:08:00', '2025-09-16 00:08:00'),
(41, 39, 'pending', 0, 'asasa', 2, 25, '2025-09-16 00:11:56', '2025-09-16 00:11:56'),
(42, NULL, 'pending', 0, 'now email is send or not', 2, 25, '2025-09-16 00:18:16', '2025-09-16 00:18:16'),
(43, 30, 'pending', 0, 'aaa', 2, 37, '2025-09-16 00:20:50', '2025-09-16 00:20:50'),
(44, NULL, 'pending', 0, 'aaa', 2, 37, '2025-09-16 00:21:03', '2025-09-16 00:21:03'),
(45, NULL, 'pending', 0, 'aaa', 2, 37, '2025-09-16 00:27:11', '2025-09-16 00:27:11'),
(46, NULL, 'pending', 0, 'aaa', 2, 37, '2025-09-16 00:32:09', '2025-09-16 00:32:09'),
(47, NULL, 'pending', 0, 'this is my new comment', 2, 19, '2025-09-16 00:46:09', '2025-09-16 00:46:09'),
(48, NULL, 'pending', 0, 'om sai', 1, 40, '2025-09-16 03:58:59', '2025-09-16 03:58:59'),
(49, 48, 'pending', 0, 'jay om sai', 1, 40, '2025-09-16 03:59:11', '2025-09-16 03:59:11'),
(50, NULL, 'pending', 0, 'satara', 2, 1, '2025-09-16 06:44:27', '2025-09-16 06:44:27'),
(51, 50, 'pending', 0, 'what', 2, 1, '2025-09-16 06:50:20', '2025-09-16 06:50:20'),
(52, NULL, 'pending', 0, 'satara', 2, 22, '2025-09-18 04:38:12', '2025-09-18 04:38:12'),
(53, NULL, 'pending', 0, 'whats about you', 2, 42, '2025-09-18 04:39:14', '2025-09-18 04:39:14'),
(54, 53, 'pending', 0, 'what gievs an feedback for this comment', 2, 42, '2025-09-18 04:39:34', '2025-09-18 04:39:34'),
(55, NULL, 'pending', 0, 'this is my new comment', 2, 42, '2025-09-18 05:03:04', '2025-09-18 05:03:04'),
(56, 55, 'pending', 0, 'this is new onw', 2, 42, '2025-09-18 05:03:18', '2025-09-18 05:03:18'),
(57, NULL, 'pending', 0, 'this is admin', 1, 43, '2025-09-18 06:47:42', '2025-09-18 06:47:42'),
(58, 57, 'approved', 0, 'admin is admin', 1, 43, '2025-09-18 06:47:59', '2025-09-18 06:48:32'),
(59, 56, 'pending', 0, 'whats happens', 2, 42, '2025-09-18 07:06:51', '2025-09-18 07:06:51'),
(60, NULL, 'pending', 0, 'this is new comment', 2, 42, '2025-09-18 08:00:23', '2025-09-18 08:00:23'),
(61, 55, 'pending', 0, 'this is for my new comment', 2, 42, '2025-09-18 08:11:32', '2025-09-18 08:11:32'),
(62, NULL, 'pending', 0, 'today is friday', 2, 45, '2025-09-18 22:52:37', '2025-09-18 22:52:37'),
(63, 62, 'pending', 0, 'ok', 2, 45, '2025-09-18 22:53:49', '2025-09-18 22:53:49'),
(64, NULL, 'pending', 0, 'this is my first comment', 2, 46, '2025-09-18 23:30:34', '2025-09-18 23:30:34'),
(65, 64, 'pending', 0, 'email is send or not', 2, 46, '2025-09-18 23:38:14', '2025-09-18 23:38:14'),
(66, NULL, 'pending', 0, 'this is new comment whats up friday', 2, 45, '2025-09-18 23:39:56', '2025-09-18 23:39:56'),
(67, 62, 'pending', 0, 'what', 2, 45, '2025-09-18 23:52:05', '2025-09-18 23:52:05'),
(68, NULL, 'pending', 0, 'this is new comment', 2, 45, '2025-09-18 23:59:36', '2025-09-18 23:59:36'),
(69, NULL, 'pending', 0, 'this is new comment', 2, 46, '2025-09-19 00:01:54', '2025-09-19 00:01:54'),
(70, NULL, 'pending', 0, 'haaa', 2, 46, '2025-09-19 00:04:20', '2025-09-19 00:04:20'),
(71, NULL, 'pending', 0, 'what is this', 2, 47, '2025-09-19 00:07:59', '2025-09-19 00:07:59'),
(72, 71, 'pending', 0, 'what happens', 2, 47, '2025-09-19 00:13:00', '2025-09-19 00:13:00'),
(73, NULL, 'pending', 0, 'this is new comment', 2, 47, '2025-09-19 00:51:12', '2025-09-19 00:51:12'),
(74, NULL, 'pending', 0, 'this is new comment for testing side', 2, 48, '2025-09-19 00:59:58', '2025-09-19 00:59:58'),
(75, 74, 'pending', 0, 'this is correct or not', 2, 48, '2025-09-19 01:19:35', '2025-09-19 01:19:35'),
(76, 74, 'pending', 0, 'aaa', 2, 48, '2025-09-19 01:30:13', '2025-09-19 01:30:13'),
(77, 74, 'pending', 0, 'vikrant', 2, 48, '2025-09-19 01:36:10', '2025-09-19 01:36:10'),
(78, NULL, 'pending', 0, 'this is new comment for testing', 2, 48, '2025-09-19 01:39:57', '2025-09-19 01:39:57'),
(79, NULL, 'pending', 0, 'yes this is working successfully', 2, 48, '2025-09-19 01:40:47', '2025-09-19 01:40:47'),
(80, NULL, 'pending', 0, 'this is new', 2, 48, '2025-09-19 02:01:30', '2025-09-19 02:01:30'),
(81, NULL, 'pending', 0, 'this is new', 2, 54, '2025-09-19 02:04:25', '2025-09-19 02:04:25'),
(82, NULL, 'pending', 0, 'comment', 2, 49, '2025-09-19 02:16:35', '2025-09-19 02:16:35'),
(83, NULL, 'pending', 0, 'this is new comment', 2, 49, '2025-09-19 04:26:00', '2025-09-19 04:26:00'),
(84, NULL, 'pending', 0, 'this is for only testing', 2, 49, '2025-09-19 05:22:40', '2025-09-19 05:22:40'),
(85, NULL, 'pending', 0, 'this is new comment', 2, 54, '2025-09-19 05:48:30', '2025-09-19 05:48:30'),
(86, NULL, 'pending', 0, 'what happens', 2, 54, '2025-09-19 05:48:50', '2025-09-19 05:48:50'),
(87, NULL, 'pending', 0, 'what happen', 2, 54, '2025-09-19 05:49:20', '2025-09-19 05:49:20'),
(88, NULL, 'pending', 0, 'this is new comment', 2, 55, '2025-09-19 06:50:44', '2025-09-19 06:50:44'),
(89, NULL, 'pending', 0, 'hello', 2, 55, '2025-09-21 23:00:58', '2025-09-21 23:00:58'),
(90, NULL, 'pending', 0, 'hello', 2, 55, '2025-09-21 23:01:24', '2025-09-21 23:01:24'),
(91, NULL, 'pending', 0, 'this is new comment', 2, 55, '2025-09-22 02:15:57', '2025-09-22 02:15:57'),
(92, NULL, 'pending', 0, 'this is for hello side', 2, 55, '2025-09-22 02:22:19', '2025-09-22 02:22:19'),
(93, NULL, 'pending', 0, 'aaa', 2, 55, '2025-09-22 02:22:53', '2025-09-22 02:22:53'),
(94, NULL, 'pending', 0, 'aaa', 2, 55, '2025-09-22 02:24:22', '2025-09-22 02:24:22'),
(95, 93, 'pending', 0, 'aaa', 2, 55, '2025-09-22 02:26:26', '2025-09-22 02:26:26'),
(96, 44, 'pending', 0, 'this is final reply', 3, 37, '2025-09-22 23:21:36', '2025-09-22 23:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `comment_likes`
--

CREATE TABLE `comment_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `is_like` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comment_likes`
--

INSERT INTO `comment_likes` (`id`, `comment_id`, `user_id`, `is_like`, `created_at`, `updated_at`) VALUES
(1, 28, 2, 0, '2025-09-15 22:54:05', '2025-09-15 22:54:05'),
(2, 13, 2, 1, '2025-09-16 00:46:55', '2025-09-16 00:46:55'),
(3, 47, 2, 0, '2025-09-16 00:46:59', '2025-09-16 00:47:02'),
(4, 56, 2, 0, '2025-09-18 05:03:24', '2025-09-18 05:03:27'),
(9, 83, 2, 1, '2025-09-19 05:26:49', '2025-09-19 05:26:49'),
(14, 82, 2, 1, '2025-09-19 05:35:37', '2025-09-19 05:35:37'),
(15, 84, 2, 1, '2025-09-19 05:36:20', '2025-09-19 05:36:20'),
(18, 88, 2, 1, '2025-09-19 06:54:06', '2025-09-19 06:54:06'),
(19, 89, 2, 1, '2025-09-22 02:22:04', '2025-09-22 02:22:04'),
(20, 96, 3, 1, '2025-09-22 23:21:51', '2025-09-22 23:21:51');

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
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `is_like` tinyint(1) NOT NULL DEFAULT 1,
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
(4, '2025_09_08_092409_add_is_admin_to_users_table', 1),
(5, '2025_09_08_092539_create_posts_table', 1),
(6, '2025_09_08_092645_create_comments_table', 1),
(7, '2025_09_08_100722_create_personal_access_tokens_table', 2),
(8, '2025_09_15_071706_add_category_to_posts_table', 3),
(9, '2025_09_15_072652_add_tags_to_posts_table', 4),
(10, '2025_09_15_091033_add_parent_comment_id_to_comments_table', 5),
(11, '2025_09_15_093112_add_status_and_reported_to_comments_table', 6),
(12, '2025_09_16_041457_create_post_likes_table', 7),
(13, '2025_09_16_041532_create_comment_likes_table', 7),
(14, '2025_09_16_043934_add_views_to_posts_table', 8),
(15, '2025_09_16_052252_add_is_subscribed_to_users_table', 9),
(16, '2025_09_16_083638_add_bio_and_avatar_to_users_table', 10),
(17, '2025_09_16_111113_create_likes_table', 11),
(18, '2025_09_19_132944_create_categories_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('bhagatvikrant56@gmail.com', '$2y$12$HgQGU0.VTMct4ZGfYgX5p.BWVpSpXmnc1lYzaBEns.z3BhkkFnmL6', '2025-09-08 07:44:04');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 4, 'api_token', 'e5e06cd340189f8ff793c699d80d187dd61e254b0bc2c6dca522286dcf229f3e', '[\"*\"]', '2025-09-11 07:11:30', NULL, '2025-09-11 04:48:55', '2025-09-11 07:11:30'),
(2, 'App\\Models\\User', 4, 'api_token', '28103f25fcd0eac52aeb955fc3273eee792bb9452ca52f8b219874dfea713203', '[\"*\"]', NULL, NULL, '2025-09-11 05:30:53', '2025-09-11 05:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `tags` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `slug`, `body`, `category`, `status`, `tags`, `user_id`, `deleted_at`, `created_at`, `updated_at`, `views`, `category_id`) VALUES
(1, 'aass', 'aass', '<p>dsedsfs</p>', 'Education', 'draft', NULL, 2, NULL, '2025-09-08 08:09:42', '2025-09-18 04:35:46', 2, NULL),
(2, 'BHAGAT', 'bhagat', 'aaaaa aaa', NULL, 'draft', NULL, 2, NULL, '2025-09-08 08:28:30', '2025-09-09 07:39:28', 0, NULL),
(3, 'wwwwww', 'wwwwww', 'aaaaa', NULL, 'draft', NULL, 2, '2025-09-09 07:39:36', '2025-09-08 23:32:00', '2025-09-09 07:39:36', 0, NULL),
(4, 'this is vikrant', 'this-is-vikrant', 'from satara maharsatra', NULL, 'draft', NULL, 2, '2025-09-09 03:42:00', '2025-09-09 03:06:47', '2025-09-09 03:42:00', 0, NULL),
(5, 'this is my new post', 'this-is-my-new-post', 'In it I am write anything this is omkar mohite from mumbai', NULL, 'draft', NULL, 2, '2025-09-09 07:29:09', '2025-09-09 07:24:13', '2025-09-09 07:29:09', 0, NULL),
(6, 'rohit sharma', 'aasa', 'mumbai cha raja rohit sharma', NULL, 'draft', NULL, 3, NULL, '2025-09-09 07:40:57', '2025-09-09 07:45:18', 0, NULL),
(7, 'vikrant here', 'vikrant-here', 'I am from satara maharastra', NULL, 'draft', NULL, 2, '2025-09-11 03:24:46', '2025-09-09 07:46:04', '2025-09-11 03:24:46', 0, NULL),
(8, 'marri', 'marri', '<p>this is from dhanush</p>', 'Technology', 'draft', NULL, 2, '2025-09-15 02:51:24', '2025-09-09 22:30:06', '2025-09-15 02:51:24', 0, NULL),
(9, 'Asia cup', 'asia-cup', 'india pakistan bangladesh shrilanka afganistan', NULL, 'draft', NULL, 3, NULL, '2025-09-09 22:49:42', '2025-09-22 23:14:23', 1, NULL),
(10, 'abc', 'abc', 'aaa aaa', NULL, 'draft', NULL, 2, '2025-09-10 01:28:44', '2025-09-10 01:28:29', '2025-09-10 01:28:44', 0, NULL),
(11, 'aaa', 'aaa', 'aaaa aaa', NULL, 'draft', NULL, 1, '2025-09-10 01:29:27', '2025-09-10 01:29:11', '2025-09-10 01:29:27', 0, NULL),
(12, 'virat kohli', 'virat-kohli', '<p><strong>king kohli</strong></p>', NULL, 'draft', NULL, 3, NULL, '2025-09-10 03:48:12', '2025-09-14 22:38:49', 0, NULL),
(13, 'this is new', 'this-is-new', '<h2>this is my post</h2>', NULL, 'draft', NULL, 2, NULL, '2025-09-11 00:25:55', '2025-09-17 07:28:02', 1, NULL),
(14, 'vikrant sandip bhagat', 'vikrant-sandip-bhagat', '<ul><li><h2><i><strong>I am fullstack developer from tachdoodles gujarat</strong></i></h2></li>', NULL, 'draft', NULL, 2, '2025-09-11 00:58:34', '2025-09-11 00:37:43', '2025-09-11 00:58:34', 0, NULL),
(15, 'aaaa', 'aaaa', '<h4><i><strong>aaaa</strong></i></h4>', NULL, 'draft', NULL, 2, '2025-09-11 00:57:57', '2025-09-11 00:52:47', '2025-09-11 00:57:57', 0, NULL),
(16, 'satara', 'satara', '<p><i><strong>satarkar</strong></i></p>', NULL, 'draft', NULL, 2, '2025-09-11 01:06:49', '2025-09-11 00:57:48', '2025-09-11 01:06:49', 0, NULL),
(18, 'rohan', 'rohan', '<h2><a href=\"https://chatgpt.com/c/68c28d31-2aa8-8333-9351-d7cf2de2c6c8\"><strong>phadatare</strong></a></h2><figure class=\"table\"><table><tbody><tr><td>aaaaaa</td></tr></tbody></table></figure>', 'Lifestyle', 'draft', NULL, 2, NULL, '2025-09-11 03:40:37', '2025-09-18 04:04:42', 1, NULL),
(19, 'this is king kohli', 'this-is-king-kohli', '<h4><i>king kohli</i></h4><figure class=\"image\"><img style=\"aspect-ratio:144/94;\" src=\"/storage/posts/LQFUoHqTxkywuB4pkOTFIxRnjnyKBJWkKrkCTDrR.png\" width=\"144\" height=\"94\"></figure>', NULL, 'draft', NULL, 3, NULL, '2025-09-11 07:41:35', '2025-09-16 05:46:52', 2, NULL),
(20, 'techdoodles Ahmadabad', 'techdoodles', '<p><i><strong>this is techdoodles from gujarat</strong></i></p><figure class=\"image\"><img style=\"aspect-ratio:432/318;\" src=\"/storage/posts/QcR96Epv7BWw4JyfWDOWiDvuiEU9X53aw3HS9Bul.png\" width=\"432\" height=\"318\"></figure>', NULL, 'draft', NULL, 2, '2025-09-14 23:58:01', '2025-09-11 23:01:50', '2025-09-14 23:58:01', 0, NULL),
(21, 'world cup', 'world-cup', '<p><strong>this is from whole world</strong></p>', NULL, 'draft', NULL, 2, '2025-09-15 00:07:25', '2025-09-12 03:41:45', '2025-09-15 00:07:25', 0, NULL),
(22, 'this is now new post', 'this-is-now-new-post', '<p><strong>todays new post</strong></p>', NULL, 'draft', NULL, 3, NULL, '2025-09-14 22:44:26', '2025-09-18 04:38:04', 2, NULL),
(23, 'Mohit Patel', 'mohit-patel', '<p><i><strong>from techdoodles</strong></i></p>', 'Technology', 'draft', NULL, 2, '2025-09-18 04:31:32', '2025-09-14 23:59:36', '2025-09-18 04:31:32', 5, NULL),
(24, 'this is my  admin post', 'this-is-my-admin-post', '<p>for testing</p><figure class=\"image\"><img style=\"aspect-ratio:144/94;\" src=\"/storage/posts/7c5fUiqDf2osFa5Ik9Bf6UhXzITyuNmfLddfI1ay.png\" width=\"144\" height=\"94\"><figcaption>this is house 1</figcaption></figure>', NULL, 'draft', NULL, 1, NULL, '2025-09-15 01:34:52', '2025-09-18 06:46:18', 2, NULL),
(25, 'new post', 'new-post', '<p>aaaathis is new one</p><p>&nbsp;</p>', 'Lifestyle', 'draft', 'vikrant', 2, '2025-09-16 03:44:33', '2025-09-15 01:57:30', '2025-09-16 03:44:33', 4, NULL),
(26, 'status', 'status', '<p>status</p>', 'Technology', 'published', NULL, 2, '2025-09-15 02:19:52', '2025-09-15 02:17:45', '2025-09-15 02:19:52', 0, NULL),
(36, 'aa', 'aa', '<p>aaa aaa</p>', 'Technology', 'published', NULL, 3, '2025-09-15 02:47:29', '2025-09-15 02:47:06', '2025-09-15 02:47:29', 0, NULL),
(37, 'asasa', 'asasa', '<p>aaa</p>', 'Technology', 'draft', NULL, 3, NULL, '2025-09-15 02:49:42', '2025-09-22 23:21:22', 4, NULL),
(39, 'vikrant', 'vikrant', '<p>vikrant sandip bhagat from satara</p>', 'Business', 'draft', NULL, 2, NULL, '2025-09-16 03:56:30', '2025-09-21 23:49:11', 6, NULL),
(40, 'this is admin', 'this-is-admin', '<p>admin</p><figure class=\"image\"><img style=\"aspect-ratio:707/718;\" src=\"/storage/posts/NEwPPkVhpopuh1BynXJSvXmOxGaze3bwi2aYMqhz.png\" width=\"707\" height=\"718\"></figure>', 'Business', 'draft', NULL, 1, NULL, '2025-09-16 03:58:49', '2025-09-18 04:25:58', 6, NULL),
(41, 'wenesday', 'wenesday', '<p>this is thursday now</p><figure class=\"image\"><img style=\"aspect-ratio:641/360;\" src=\"/storage/posts/Ce3fFZqYsH2eERyp6fiS8Y2D4b9ikmLrdI71xUWH.jpg\" width=\"641\" height=\"360\"></figure>', 'Technology', 'draft', NULL, 2, '2025-09-18 04:15:55', '2025-09-16 23:31:11', '2025-09-18 04:15:55', 4, NULL),
(42, 'this is my new side', 'this-is-my-new-side', '<p>nothing anyelse</p>', 'Business', 'draft', NULL, 2, NULL, '2025-09-18 04:36:56', '2025-09-22 10:47:18', 5, NULL),
(43, 'this is from admin side', 'this-is-from-admin-side', '<p>from admin side</p>', 'Technology', 'draft', NULL, 1, NULL, '2025-09-18 06:47:30', '2025-09-18 06:47:31', 1, NULL),
(44, 'this is public post', 'this-is-public-post', '<p>this post is show to everyone&nbsp;</p>', 'Technology', 'published', NULL, 3, NULL, '2025-09-18 07:00:40', '2025-09-22 06:15:41', 3, NULL),
(45, 'friday', 'friday', '<figure class=\"image\"><img style=\"aspect-ratio:144/94;\" src=\"/storage/posts/1in2ymlHxIwvNXf9RNu3huQjtYPBCcf4BS8nlHCs.png\" width=\"144\" height=\"94\"></figure><p>this is friday now</p>', 'Lifestyle', 'draft', NULL, 2, '2025-09-19 00:05:51', '2025-09-18 22:44:19', '2025-09-19 00:05:51', 2, NULL),
(46, 'email', 'email', '<p>testing of email</p>', 'Lifestyle', 'draft', NULL, 2, '2025-09-19 00:05:35', '2025-09-18 23:19:09', '2025-09-19 00:05:35', 2, NULL),
(47, 'omkar mohite', 'omkar-mohite', '<p>omkar mohite</p>', 'Technology', 'draft', NULL, 2, '2025-09-19 00:58:23', '2025-09-19 00:06:23', '2025-09-19 00:58:23', 1, NULL),
(48, 'this is todays new post', 'this-is-todays-new-post', '<p>new post is created for testing</p>', 'Business', 'draft', NULL, 2, NULL, '2025-09-19 00:59:10', '2025-09-22 06:16:14', 4, NULL),
(49, 'testing', 'testing', '<p>this is only for testing</p>', 'Technology', 'draft', NULL, 2, NULL, '2025-09-19 01:41:42', '2025-09-22 23:08:34', 4, NULL),
(50, 'this is for testing', 'this-is-for-testing', '<p>testing</p>', 'Technology', 'draft', NULL, 2, NULL, '2025-09-19 01:54:37', '2025-09-22 23:08:11', 7, NULL),
(54, 'testing a', 'testing-a', '<p>aaaa</p>', 'Lifestyle', 'draft', NULL, 2, '2025-09-19 06:05:31', '2025-09-19 02:02:18', '2025-09-19 06:05:31', 2, NULL),
(55, 'email testing', 'email-testing', '<p>testing this is for only testing purpose</p>', 'Business', 'draft', NULL, 2, '2025-09-22 23:09:49', '2025-09-19 06:06:03', '2025-09-22 23:09:49', 6, NULL),
(56, 'this is my final post', 'this-is-my-final-post', '<p>this is final</p><figure class=\"image\"><img style=\"aspect-ratio:318/253;\" src=\"/storage/posts/uUqwnfziwnWFed9JB2hU0wqEDpACagFb8gLEIFdA.png\" width=\"318\" height=\"253\"></figure>', 'Technology', 'draft', NULL, 2, NULL, '2025-09-22 23:10:32', '2025-09-22 23:30:46', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `post_likes`
--

CREATE TABLE `post_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `is_like` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_likes`
--

INSERT INTO `post_likes` (`id`, `post_id`, `user_id`, `is_like`, `created_at`, `updated_at`) VALUES
(2, 37, 2, 0, '2025-09-15 22:53:59', '2025-09-16 00:20:57'),
(3, 37, 3, 1, '2025-09-15 23:59:27', '2025-09-15 23:59:27'),
(4, 39, 2, 1, '2025-09-16 05:57:57', '2025-09-16 05:57:57'),
(5, 40, 2, 1, '2025-09-16 22:49:05', '2025-09-16 22:49:05'),
(6, 42, 2, 1, '2025-09-18 05:03:41', '2025-09-18 05:03:41'),
(7, 47, 2, 1, '2025-09-19 00:28:44', '2025-09-19 00:28:44'),
(10, 48, 2, 1, '2025-09-19 02:01:22', '2025-09-19 02:01:22'),
(21, 49, 2, 0, '2025-09-19 05:35:25', '2025-09-19 05:35:25'),
(22, 50, 2, 1, '2025-09-19 06:53:47', '2025-09-22 06:16:27');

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
('UhMyK2beGkQQdOndPDiNGEc2YzFos6NphY5BflKl', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 Edg/137.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOEt2RUtzcDc5eHlvYXM3b0hvZjh5clF2dkdwb0twTGY2dm5TZmk3OSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTQ6InBvc3RfNTZfdmlld2VkIjtiOjE7fQ==', 1758603653);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_subscribed` tinyint(1) NOT NULL DEFAULT 0,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`, `is_subscribed`, `avatar`, `bio`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$4isjNtMq.J705wmYPQyo4e5cLJgBrwjOYsnDJano.lpDzd8iunfwy', NULL, '2025-09-08 03:58:18', '2025-09-18 22:49:10', 1, 0, '/storage/avatars/Um6W0oRGqUzas96drEWWo3J6sxmyZKiu8tdNa9KU.jpg', 'Shiva is everywhere....'),
(2, 'BHAGAT VIKRANT SANDIP', 'bhagatvikrant56@gmail.com', NULL, '$2y$12$m6F12yormGGHkQbJv60q2.YFgQJoOUi4xVvBZK9dyq9z.wvq91Fi6', '757OgjGNRfTWrii1dp8vbEB2I7EAKaCGK8iPt2GuFqAkGAnOSHI0F3K5Tuz6', '2025-09-08 04:39:47', '2025-09-18 04:35:40', 0, 0, '/storage/avatars/3o7IlQmNy2BODNhhepVw77q4QkohNkH7aOWcQGF6.jpg', 'Vikrant Bhagat Here...'),
(3, 'rohit sharma', 'rohit@gmail.com', NULL, '$2y$12$YJquoMVQRPHApHqnJ8IHjumDed1nsmxfhNQQTn0BQ.HuzuGAYvNqS', NULL, '2025-09-09 07:30:14', '2025-09-19 08:20:09', 0, 0, '/storage/avatars/Pa2T9n72lTa0LG0Up0QPDnokGZ6PxfPWD0u1nNGO.jpg', 'This is rohit sharma here...'),
(4, 'Test User', 'test@example.com', NULL, '$2y$12$5VXb9QTFgdFNIc0ykaelIu3ViULMoL5k/a5MOJ6LdyfYRYHouCIVO', NULL, '2025-09-11 04:48:55', '2025-09-11 04:48:55', 0, 0, NULL, NULL);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_post_id_foreign` (`post_id`),
  ADD KEY `comments_parent_comment_id_foreign` (`parent_comment_id`);

--
-- Indexes for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `comment_likes_comment_id_user_id_unique` (`comment_id`,`user_id`),
  ADD KEY `comment_likes_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `likes_user_id_foreign` (`user_id`),
  ADD KEY `likes_post_id_foreign` (`post_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_title_unique` (`title`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_user_id_foreign` (`user_id`),
  ADD KEY `posts_category_id_foreign` (`category_id`);

--
-- Indexes for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_likes_post_id_user_id_unique` (`post_id`,`user_id`),
  ADD KEY `post_likes_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `comment_likes`
--
ALTER TABLE `comment_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `post_likes`
--
ALTER TABLE `post_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_parent_comment_id_foreign` FOREIGN KEY (`parent_comment_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD CONSTRAINT `comment_likes_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comment_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD CONSTRAINT `post_likes_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
