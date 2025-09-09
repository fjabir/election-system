-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 02:45 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `election_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nomination_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_nominated` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_10_082354_create_candidates_table', 1),
(6, '2025_08_10_084020_create_votes_table', 1),
(7, '2025_08_10_090033_create_nominations_table', 1),
(8, '2025_08_10_090144_create_settings_table', 1),
(9, '2025_08_10_102507_add_has_nominated_to_users_table', 2),
(10, '2025_08_10_110900_add_has_voted_to_users_table', 3),
(11, '2025_08_10_134846_add_role_to_users_table', 4),
(12, '2025_08_19_134847_add_cv_path_to_nominations_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `nominations`
--

CREATE TABLE `nominations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pdf_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cv_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phase` enum('nomination','voting','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nomination',
  `nomination_deadline` datetime DEFAULT NULL,
  `voting_deadline` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `phase`, `nomination_deadline`, `voting_deadline`, `created_at`, `updated_at`) VALUES
(1, 'nomination', '2025-09-23 09:27:52', '2025-09-24 09:27:52', '2025-08-10 06:27:52', '2025-08-10 06:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `has_nominated` tinyint(1) NOT NULL DEFAULT 0,
  `has_voted` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `has_nominated`, `has_voted`, `role`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, '$2y$12$pF1be4badm1FdNdP7A3Q0ORcAygPwy9kp7lKPNCgCCeRhI5zk9GrO', NULL, '2025-08-10 06:27:50', '2025-08-10 06:27:50', 1, 0, 'admin'),
(2, 'م. عبدالعزيز بن عبدالله حنفي', 'chairman@qj.org.sa', NULL, '$2y$12$CPbIBeuizt3uA05W9pLaNep.8.nuZ1r08NGND49KQPE1jdJDqWUJm', NULL, '2025-08-21 13:51:09', '2025-08-21 13:51:09', 0, 0, 'candidate'),
(3, 'عبدالله بن دخيل الله المحمدي', 'admhmd@hotmail.com', NULL, '$2y$12$TdxGNhD8n9zj.a1l9wPGpO8ne4idE00nbnUKm6WB6AGHXs2aU6SPC', NULL, '2025-08-21 13:51:09', '2025-08-21 13:51:09', 0, 0, 'candidate'),
(4, 'د. يزيد بن سعيد أبو ملحة', 'yabomilha@yahoo.com', NULL, '$2y$12$N5EbsjCbpHmReMw9FgFDo.KQDs7U3naWfQYbZN460HZfphtrxBUuq', NULL, '2025-08-21 13:51:09', '2025-08-21 13:51:09', 0, 0, 'candidate'),
(5, 'د. نوح يحي صالح الشهري', 'noh9393@gmail.com', NULL, '$2y$12$3txlLRzKILeKawaoRotT7.0CkHyGE/qTfiezyroCcZ/4/DuRD3Dn6', NULL, '2025-08-21 13:51:10', '2025-08-21 13:51:10', 0, 0, 'candidate'),
(6, 'ياسر محمد عبده يماني', 'yasseryamani@hotmail.com', NULL, '$2y$12$FQcdUK/bC2FDA0bD430Uz.3rjWLGxtNEAZEPJUHzeElGbM2AfQhWu', NULL, '2025-08-21 13:51:10', '2025-08-21 13:51:10', 0, 0, 'candidate'),
(7, 'إبراهيم بن سليمان حمد الخميس', 'ish1399@gmail.com', NULL, '$2y$12$FZir44uitefbdc.N/a2mdeXDFcm3PbpiGR9zkLKM6vPyr2Kq2L90K', NULL, '2025-08-21 13:51:10', '2025-08-21 13:51:10', 0, 0, 'candidate'),
(8, 'م. إحسان عبدالشكور أبو غزالة', 'ihsan@elbaik.com', NULL, '$2y$12$r7MAqatAtTevLauVCHaf5.LHwpbhAhYNtzWAGPYED4sSRfnTC.ylS', NULL, '2025-08-21 13:51:10', '2025-08-21 13:51:10', 0, 0, 'candidate'),
(9, 'د. عبدالإله بن يحي محمد الحيفي', 'alhaifi@hotmail.com', NULL, '$2y$12$QF4QgOCmTj7jCAyBIvYo9OFpTW1WKDATRdKjjyt1/XGLL1v927mt6', NULL, '2025-08-21 13:51:11', '2025-08-21 13:51:11', 0, 0, 'candidate'),
(10, 'عبدالرحمن بن أحمد محمد بغلف', 'abdulrhman@baghlaf.com', NULL, '$2y$12$NpoRx0r7HtktKjxPwaY2NuZLmZoATqIh.pQXhTTwovbhLxQpaqtLS', NULL, '2025-08-21 13:51:11', '2025-08-21 13:51:11', 0, 0, 'candidate'),
(11, 'د. عبدالحكيم بن راشد الشبرمي', 'hkeem90@hotmail.com', NULL, '$2y$12$7x5y3ONq7H46SZoNsIM2c.IXPs.o/PpjjxXWezeb6AEaNZfBWn6S.', NULL, '2025-08-21 13:51:11', '2025-08-21 13:51:11', 0, 0, 'candidate'),
(12, 'م. محمود محمد رحيم التركستاني', 'mahmoudx@gmail.com', NULL, '$2y$12$hbqUinQ19Y.hIh5p4Llg2.zdoIDZnInEubNXbEEHgSpIU6AARS8ju', NULL, '2025-08-21 13:51:11', '2025-08-21 13:51:11', 0, 0, 'candidate'),
(13, 'د. خالد عبد الله رجاء السريحي ', 'kas600@hotmail.com', NULL, '$2y$12$fDyvDcz1bp0fwSmn0p8fHul4B04RQ9Pc4aIfJQlX7nVl8wqI4f61y', NULL, '2025-08-21 13:51:12', '2025-08-21 13:51:12', 0, 0, 'candidate'),
(14, 'د. عبدالله بن صالح حجر الغامدي', 'aalghamdi@qj.org.sa', NULL, '$2y$12$8rnd7aUYS2bO0Lgf9bPLr.nEJ16eBMpysCLicfQ0q5bdodlx4GGYu', NULL, '2025-08-21 13:51:12', '2025-08-21 13:51:12', 0, 0, 'candidate'),
(15, 'راشد بن محمد راشد الهزاع', 'alhzaa.lawfirm@gmail.com', NULL, '$2y$12$KUyTG1nQWnuuZFZMvK5R6u6jdqNnhZrAqN1aEibH0Mt3pAh5FutB6', NULL, '2025-08-21 13:51:12', '2025-08-21 13:51:12', 0, 0, 'candidate'),
(16, 'د. محمد عبدالعزيز محمد الصعب', 'alsaabm@gmail.com', NULL, '$2y$12$LpuZF3cUOsa5ALZk5PIUFuRSFAt.GyYhpAspdKnrSaZ7p9Hfy9.Eq', NULL, '2025-08-21 13:51:12', '2025-08-21 13:51:12', 0, 0, 'candidate'),
(17, 'م. سعد بن عبدالله راجح القرشي', 'saddalqurashi@yahoo.com', NULL, '$2y$12$IX3WKODdwS7EgNGRFTHlP.4PGwC8jBNxnR9ShvhUxM36RdIwG2r7i', NULL, '2025-08-21 13:51:13', '2025-08-21 13:51:13', 0, 0, 'candidate'),
(18, 'طلال محمد يحي الاحمدي ', 'talal11430@hotmail.com', NULL, '$2y$12$1KC/ORU9S/gm5wcp03hESewlTRonTm140jk8HjIZ5WNbxgLdZ560G', NULL, '2025-08-21 13:51:13', '2025-08-21 13:51:13', 0, 0, 'candidate'),
(19, 'خالد حمزة عثمان سنبل', 'khaledsonbul@hotmail.com', NULL, '$2y$12$YvzYk.AL0lentqsBygfAsOJ5G3gAmp/eBYRHbTPJPkCHrc3RxUY1.', NULL, '2025-08-21 13:51:13', '2025-08-21 13:51:13', 0, 0, 'candidate'),
(20, 'بندر محمد سعود آل مساعد', 'bwwwb@hotmail.com', NULL, '$2y$12$.aaX4cbR6BwkpYb0es2bWutBlWLHIY.3/i67RAD0c8/.konScRGV.', NULL, '2025-08-21 13:51:13', '2025-08-21 13:51:13', 0, 0, 'candidate'),
(21, 'معالي الدكتور أحمد محمد علي', 'aal-hutami@isdb.org', NULL, '$2y$12$iq4lEzXfjE.nkMWkH7UqFOHzEpbSVbsy8/Y0O6CdA.d7myfD0v2NC', NULL, '2025-08-21 13:51:13', '2025-08-21 13:51:13', 0, 0, 'candidate'),
(22, 'د. محمد عبدالله عمر نصيف', 'nasseefmail@gmail.com', NULL, '$2y$12$DUoWuZeW5xJ8Vxcm5sp/qeDbA8AwKzRLlvjAu3EwGJ27fY.rInt5K', NULL, '2025-08-21 13:51:14', '2025-08-21 13:51:14', 0, 0, 'candidate'),
(23, 'مروان أحمد محمد صلاح جمجوم', 'marwan1961@gmail.com', NULL, '$2y$12$KKWOLbedKCV.TK.s0CzizuStYoUj6poW9FwXLwNXGkAXmV6SIbxCi', NULL, '2025-08-21 13:51:14', '2025-08-21 13:51:14', 0, 0, 'candidate'),
(24, 'أميمة محمد عمر جمجوم', 'Omaymajamjoom@gmail.com', NULL, '$2y$12$/fmgQcz1VHWmeWQAm9FEAew/KBWedSlXz04h0PHvitgLYdgMn4xPi', NULL, '2025-08-21 13:51:14', '2025-08-21 13:51:14', 0, 0, 'candidate'),
(25, 'د. رفاء محمد عوض بن لادن', 'raffa_binl_en@yahoo.com', NULL, '$2y$12$MPGaVTfO/aFs1uqQ5hS3ye4oIQqevxiebg/Lhb4OG4PsXmG6tPEM.', NULL, '2025-08-21 13:51:14', '2025-08-21 13:51:14', 0, 0, 'candidate'),
(26, 'عفاف محمد صالح باحارث', 'duplicate@yahoo.com', NULL, '$2y$12$aIwKAvGAIPa18QgSSRQxi.b3L1/59Sb5tWEdCN02DtNtAFY9UyfOu', NULL, '2025-08-21 13:51:15', '2025-08-21 13:51:15', 0, 0, 'candidate'),
(27, 'د. عبدالله عبدالعزيز مصلح ال شاكر', 'dr.almusleh@gmail.com', NULL, '$2y$12$hrCaDllVV98iD4jIyZAzROKOmgSIyXIQFVn967sqzkYRBmKohLK0q', NULL, '2025-08-21 13:51:15', '2025-08-21 13:51:15', 0, 0, 'candidate'),
(28, 'إحسان بن صالح طيب', 'E - taieb@hotmaill.com', NULL, '$2y$12$2g3ZhHYXbgtK6nksjOGmkuSWYq6TcxUqU1TODzUJuJ9nY.ay5og9q', NULL, '2025-08-21 13:51:15', '2025-08-21 13:51:15', 0, 0, 'candidate'),
(29, 'إبراهيم عبدالله السبيعي', 'Ibr7499@gmail.com', NULL, '$2y$12$e1XPlYmonC6OGZuYI6YcyednpXNLTUD./UNckwRXvR5KA0MmIqw7C', NULL, '2025-08-21 13:51:15', '2025-08-21 13:51:15', 0, 0, 'candidate'),
(30, 'محمد بن أحمد طيب', 'mohmad1265@gmail.com', NULL, '$2y$12$7E4jGgjM3meHBYFNGT8Zo.QwOgbsY2repiR16.7zycY4F9zT64Mti', NULL, '2025-08-21 13:51:16', '2025-08-21 13:51:16', 0, 0, 'candidate'),
(31, 'محمد بن علي حجر', 'mohammed.hajar.1@gmail.com', NULL, '$2y$12$L5dCYcH.8rM353OwjW8.1OR6e9.5j6mULdriPL0HdbHqqo5R.BWlm', NULL, '2025-08-21 13:51:16', '2025-08-21 13:51:16', 0, 0, 'candidate'),
(32, 'د.فؤاد صدقة محمد مرداد', 'fm1391h@yahoo.com', NULL, '$2y$12$S3vIGmMvyKOObe4RqLMBHepG.2wExijb9kM6w.KJoHIAwX6HNCLnu', NULL, '2025-08-21 13:51:16', '2025-08-21 13:51:16', 0, 0, 'candidate'),
(33, 'د. ضيف الله أحمد محمد النعمي', 'daifalnami@gmail.com ', NULL, '$2y$12$fkS1SPAZ6NpyvuAxfEWCKeKp.WnLcIAFcgXofwSuy/7qIBi6vomLe', NULL, '2025-08-21 13:51:16', '2025-08-21 13:51:16', 0, 0, 'candidate'),
(34, 'ابوبكر بن عبود بن ابوبكر باعشن', 'Abobbaker1414@hotmail.com', NULL, '$2y$12$D0eM6UAqvVKJSTOKs3jvu.CIBqxEDhY4hBQ9rBPGlNq4TXLiUM9RK', NULL, '2025-08-21 13:51:17', '2025-08-21 13:51:17', 0, 0, 'candidate'),
(35, 'حسن إبراهيم الزهراني', 'test@temp.com', NULL, '$2y$12$Nb06qwFO/Ek02c2hcBH8jOzN8m6CtydtcAaygMf9pU5NMcXXU6rhG', NULL, '2025-08-21 13:51:17', '2025-08-21 13:51:17', 0, 0, 'candidate');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `voter_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `candidates_user_id_unique` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nominations`
--
ALTER TABLE `nominations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nominations_user_id_foreign` (`user_id`);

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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `votes_voter_id_candidate_id_unique` (`voter_id`,`candidate_id`),
  ADD KEY `votes_candidate_id_foreign` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `nominations`
--
ALTER TABLE `nominations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nominations`
--
ALTER TABLE `nominations`
  ADD CONSTRAINT `nominations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
