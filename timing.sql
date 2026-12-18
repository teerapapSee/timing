-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2022 at 06:13 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `timing`
--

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
-- Table structure for table `home_slide_img`
--

CREATE TABLE `home_slide_img` (
  `id` int(11) NOT NULL,
  `single_page_font_detail_id` int(11) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `status_image_in_local` bit(1) DEFAULT NULL,
  `image_url_in_local` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `home_slide_img`
--

INSERT INTO `home_slide_img` (`id`, `single_page_font_detail_id`, `detail`, `status_image_in_local`, `image_url_in_local`) VALUES
(42, 171, '', b'1', 'http://localhost/timing_profile/public/images/slide1.jpg'),
(43, 171, '', b'1', 'http://localhost/timing_profile/public/images/slide2.jpg');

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
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `single_page_font`
--

CREATE TABLE `single_page_font` (
  `id` int(11) NOT NULL,
  `pageKey` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `single_page_font`
--

INSERT INTO `single_page_font` (`id`, `pageKey`) VALUES
(14, 'home'),
(15, 'temple');

-- --------------------------------------------------------

--
-- Table structure for table `single_page_font_detail`
--

CREATE TABLE `single_page_font_detail` (
  `id` int(11) NOT NULL,
  `field` varchar(200) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `single_page_font_id` int(11) DEFAULT NULL,
  `display` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `single_page_font_detail`
--

INSERT INTO `single_page_font_detail` (`id`, `field`, `detail`, `single_page_font_id`, `display`) VALUES
(165, 'temple_paraghap1', NULL, 15, 1),
(166, 'temple_timeline', NULL, 15, 1),
(167, 'temple_timeline_topic', 'งานพิธีสำคัญของพุทธสถาน', 15, 1),
(168, 'temple_build_update', NULL, 15, 1),
(169, 'temple_build_update_topic', 'รูปภาพการก่อสร้างพุทธสถาน', 15, 1),
(171, 'home_slide_main_img_address', '', 14, 1),
(209, 'home_paraghap_2_topic', 'พุทธสถาน คืออะไร ?', 14, 1),
(210, 'home_paraghap_2_detail', 'พุทธสถานคือเรือธรรมที่ฉุดช่วยจิตใจผู้คนให้ดีงาม กล่อมเกลาจิตใจผู้คนให้คำนึงถึงบาปบุญคุณโทษ เน้นหนักด้าน คุณธรรม จริยธรรม ศีล วินัย ของความเป็นมนุษย์ เพื่อส่งเสริมความดีงามให้บังเกิดขึ้นในสังคม เมื่อมีพุทธสถานเกิดขึ้นที่ใด ผู้คนก็จะมีโอกาสได้มาฟังธรรมมะ เมื่อคนเข้าใจธรรมมะก็จะนำไปเปลี่ยนแปลงตนเองให้เป็นคนดี ตรงตามหลักธรรม ให้ลูกเป็นลูกที่กตัญญู ให้คนเป็นคนที่มีความจงรักภักดีต่อประเทศชาติ ให้คนทุกชนชั้น ทุกลำดับความสัมพันธ์ในครอบครัว เพื่อนพ้อง ต่างรู้หน้าที่ และสิ่งที่ตนพึงกระทำต่อกันให้ตรงตามหลักธรรม ดั่ง คุณธรรมสามัญ 5 ที่ท่านขงจื้อได้ตรัสไว้ ให้เป็นคนที่ไม่กล้าที่จะกระทำสิ่งชั่วร้าย ไม่ว่าจะต่อตนเองหรือต่อผู้อื่น เพื่อให้สังคมบังเกิดสันติภาพ และให้โลกบังเกิดเอกภาพในเร็ววัน', 14, 1),
(216, 'home_paraghap_3_topic', 'กิจกรรม ของพุทธสถาน', 14, 1),
(217, 'home_paraghap_3_card1_topic', 'ไหว้พระ สวดมนต์', 14, 1),
(218, 'home_paraghap_3_card2_topic', 'ศึกษาหลักธรรม', 14, 1),
(219, 'home_paraghap_3_card3_topic', 'ท่องพระสูตรอริยเจ้า', 14, 1),
(220, 'home_paraghap_3_card4_topic', 'ช่วยเหลือผู้ประสบภัยพิบัติ', 14, 1),
(221, 'home_Email', 'timingfotang@gmail.com', 14, NULL),
(222, 'home_Tel', '085-1181048', 14, NULL),
(223, 'home_Foot_col3_topic', 'พุทธสถานไท่หมิง', 14, NULL),
(224, 'home_Foot_col3_detail', 'ร่วมเป็นส่วนหนึ่งของการสร้างพุทธสถานเพื่อ เป็นสถานที่กล่อมเกลาจิตใจผู้คนให้ดีงาม เผยแพร่หลักธรรมพระธรรมคำสอนของพระศาสดาทั้งห้า ฟื้นฟูขนบธรรมเนียมและวัฒนธรรมที่ดีงาม', 14, NULL),
(225, 'home_Foot_col4_address', 'สถานธรรมไท่หมิง ซอยศรีด่าน 23 ถ.ศรีนครินทร์ ต.สำโรงเหนือ อ.เมือง จ.สมุทรปราการ 10270', 14, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `temple_build_update`
--

CREATE TABLE `temple_build_update` (
  `id` int(11) NOT NULL,
  `single_page_font_detail_id` int(11) DEFAULT NULL,
  `topic` varchar(300) DEFAULT NULL,
  `detail` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `temple_build_update`
--

INSERT INTO `temple_build_update` (`id`, `single_page_font_detail_id`, `topic`, `detail`) VALUES
(7, 168, 'เทพื้นชั้น 1', 'วันที่ เดือน ปี'),
(9, 168, 'เทพื้นชั้น 1', 'วัน เดือน ปี');

-- --------------------------------------------------------

--
-- Table structure for table `temple_build_update_img`
--

CREATE TABLE `temple_build_update_img` (
  `id` int(11) NOT NULL,
  `timing_build_update_id` int(11) DEFAULT NULL,
  `detail` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `temple_build_update_img`
--

INSERT INTO `temple_build_update_img` (`id`, `timing_build_update_id`, `detail`) VALUES
(15, 7, 'upload/c3MaNksEuFeY0PFaCZVikAhWyQmYXu3MAZA6Wo9T.jpg'),
(16, 7, 'upload/DzsVx8FcupxRsgUGkdlrjWoNAy5K3nL3bWy5BsXu.jpg'),
(17, 7, 'upload/7XZwhjNZEy3imnhdV0EzNlWTbF2rIZHcymi1RvoB.jpg'),
(21, 9, 'upload/p55d83kcr3ovJqKWi4j0645N7oTgm7iWU6bYJJUp.jpg'),
(22, 9, 'upload/gSX3IbDnV30GhBMzPzmWI0ya5HJJNs6iDu0G8mT5.jpg'),
(23, 9, 'upload/NEYfBnyGZfclccOVLvTToLiljk4tztmK91dQAzbT.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `temple_paraghap1`
--

CREATE TABLE `temple_paraghap1` (
  `id` int(11) NOT NULL,
  `single_page_font_detail_id` int(11) DEFAULT NULL,
  `text_detail` text DEFAULT NULL,
  `image_detail` text DEFAULT NULL,
  `status_image_in_local` tinyint(1) DEFAULT NULL,
  `image_url_in_local` text DEFAULT NULL,
  `topic` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `temple_paraghap1`
--

INSERT INTO `temple_paraghap1` (`id`, `single_page_font_detail_id`, `text_detail`, `image_detail`, `status_image_in_local`, `image_url_in_local`, `topic`) VALUES
(145, 165, 'พุทธสถานไท่หมิง เป็นพุทธสถานที่เป็นเรือธรรมให้ผู้คนมากมายได้มาศึกษาหลักธรรม อีกทั้งคนทั้งหลายที่เข้าใจธรรมมะแล้วก็นำไปแปรเปลี่ยนตนเองให้เป็นคนที่ดีงาม สามารถที่จะนำพาให้คนใกล้ชิดดีงามตามตนได้อีกด้วย จึงกล่าวได้ว่าเป็นสถานที่กล่อมเกลาจิตใจผู้คนให้บังเกิดซึ่งสัมมาธรรมโดยแท้จริง', NULL, 1, 'http://localhost/timing_profile/public/images/slide1.jpg', 'เรือธรรมลำใหญ่'),
(146, 165, '&lt;span style=&quot;font-size: 14.4px;&quot;&gt;ร่วมบริจาคสร้างพุทธสถานไท่หมิงได้ที่ เลขที่บัญชี 353-236647-5 ธนาคารไทยพาณิชย์ สาขา ถนนศรีนครินทร์ (ซอยลาซาล) ชื่อบัญชี นางนิรมล สุธรรมเลิศ และ/หรือ น.ส.วิไลวรรณ ยัพะราช หรือแสกนคิวอาร์โค๊ดจากรูปภาพ โดยคิวอาร์ที่แสดง จะเป็นเบอร์โทร 087-563-6817&lt;/span&gt;', 'upload/SKfhp1pvgV4GwT2eHtILDxs0WCZ6LxXOOhETqpkf.jpg', 0, NULL, 'ร่วมบริจาคสร้างพุทธสถานไท่หมิง');

-- --------------------------------------------------------

--
-- Table structure for table `temple_timeline`
--

CREATE TABLE `temple_timeline` (
  `id` int(11) NOT NULL,
  `single_page_font_detail_id` int(11) DEFAULT NULL,
  `topic` varchar(300) DEFAULT NULL,
  `dateText` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `temple_timeline`
--

INSERT INTO `temple_timeline` (`id`, `single_page_font_detail_id`, `topic`, `dateText`) VALUES
(82, 166, 'พิธีเบิกหน้าดิน', 'วัน เดือน ปี'),
(83, 166, 'ทอดผ้าป่า', 'วัน เดือน ปี');

-- --------------------------------------------------------

--
-- Table structure for table `temple_timeline_img`
--

CREATE TABLE `temple_timeline_img` (
  `id` int(11) NOT NULL,
  `temple_timeline_id` int(11) DEFAULT NULL,
  `detail` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `temple_timeline_img`
--

INSERT INTO `temple_timeline_img` (`id`, `temple_timeline_id`, `detail`) VALUES
(159, 82, 'upload/13x80LeE5nNJvxHkJsCNEmeqjatpBgVyA1ExclPN.jpg'),
(160, 82, 'upload/7FjiN7lXDCJECKRCnaT0gRvWWSrwgQ62XxCfADrg.jpg'),
(161, 83, 'upload/EMT9vLAInnnX1EfAi9LjD9M8yqMb34AjlO05EkT8.jpg'),
(162, 83, 'upload/oriY2YSNF0OPccsTyOAFVwNaB0nCKeuudaPsGJBm.jpg');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'timing', 'timingfotang@gmail.com', NULL, '$2y$10$XEFOxF0dS.CWjqlQyyo92uSyZYniZ4JrQs6kT6GQV9nnbg8tLW8nC', NULL, '2021-06-03 07:37:12', '2021-06-03 07:37:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `home_slide_img`
--
ALTER TABLE `home_slide_img`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `single_page_font`
--
ALTER TABLE `single_page_font`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `single_page_font_detail`
--
ALTER TABLE `single_page_font_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temple_build_update`
--
ALTER TABLE `temple_build_update`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temple_build_update_img`
--
ALTER TABLE `temple_build_update_img`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temple_paraghap1`
--
ALTER TABLE `temple_paraghap1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temple_timeline`
--
ALTER TABLE `temple_timeline`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temple_timeline_img`
--
ALTER TABLE `temple_timeline_img`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_slide_img`
--
ALTER TABLE `home_slide_img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `single_page_font`
--
ALTER TABLE `single_page_font`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `single_page_font_detail`
--
ALTER TABLE `single_page_font_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `temple_build_update`
--
ALTER TABLE `temple_build_update`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `temple_build_update_img`
--
ALTER TABLE `temple_build_update_img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `temple_paraghap1`
--
ALTER TABLE `temple_paraghap1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `temple_timeline`
--
ALTER TABLE `temple_timeline`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `temple_timeline_img`
--
ALTER TABLE `temple_timeline_img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
