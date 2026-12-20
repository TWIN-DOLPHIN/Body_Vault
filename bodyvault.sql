-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 20, 2026 at 09:21 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bodyvault`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `classification` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `content` longtext COLLATE utf8mb4_general_ci,
  `status` enum('Published','Draft') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `product_id`, `title`, `author`, `image`, `classification`, `description`, `content`, `status`, `created_at`) VALUES
(1, NULL, 'The Observers Have Arrived', 'NAZER', 'images/skeletonss.gif', 'CLASSIFIED', 'An unexpected group has arrived at BodyVault, attracting the attention of our Research Division. Their arrival may be the beginning of something much bigger — and possibly much more uncomfortable.', 'Nobody knows who invited them, where they came from, or what exactly they want. Nevertheless, they have officially become part of our latest classified records. Meanwhile, the Research Division is preparing a new project involving this mysterious group of participants. Our long-term vision is to explore bone-related medical solutions for people who need them.\r\n\r\nEvery collected specimen has potential value, and every discovery brings us one step closer to our goals. At BodyVault, we believe every bone has a purpose. Whether it comes from an ordinary donor or an extraordinary visitor, our team is always looking for new possibilities. Our specialists are particularly interested in developing implantation research for customers who require specialized bone solutions. And remember, customer needs always come first. We promise to provide the best possible service, even if one day you unexpectedly become part of the research instead of receiving it.  \r\n\r\nJUST KIDDING. Our customers are our priority. We would never turn a customer into a research subject without at least discussing the paperwork first. Every discovery has a purpose. Every project begins with a question.\r\n\r\nResearch Division // BODYVAULT', 'Published', '2026-12-16 18:07:05'),
(2, NULL, 'The Spartan Project', 'NAZER', 'images/skeleton-mad-skeleton.gif', 'CLASSIFIED', 'Rare Spartan warrior bones recovered from approximately 300 AD through an experimental time-travel operation. A limited collection for customers seeking the strength, aggression, and legendary pride of an ancient warrior.', 'Where did we get these valuable specimens? Honestly, we used a time machine to retrieve them directly from 300 AD. Unfortunately, our time machine is currently under development after several unexpected technical incidents. Future collection missions have therefore been temporarily suspended. We believe some historical treasures are simply too valuable to leave in the past.\r\n\r\nThese high-quality specimens contain a remarkable combination of ancient Spartan bone material and genetic characteristics. According to our research, successors may experience increased aggression, unusually high hormone activity, and an overwhelming sense of Spartan pride. However, we cannot guarantee that you will become a legendary warrior. You might simply become very angry at people who disagree with you.\r\n\r\nMost original Spartan bones have mysteriously disappeared — reportedly collected by Doggy Dog before our team could reach them. We are currently negotiating with Doggy Co. Ltd. for another shipment. Unfortunately, fresh specimens are extremely difficult to obtain, so our next collection may be second-hand. Don\'t worry, our team still considers them valuable research material. Availability coming very soon. Very limited. Very rare.\r\n\r\nResearch Division // BODYVAULT', 'Published', '2026-12-16 18:07:05'),
(3, NULL, 'The Elven Skull', 'NAZER', 'images/wings_skull.gif', 'CLASSIFIED', 'An ultra-rare Elven skull with mysterious angel wings, carrying ancient nature magic beyond ordinary human understanding. Even the wings can be implanted — because apparently, evolution wasn\'t ambitious enough.', 'Where did we get it? From the Elves, obviously. Unfortunately, we cannot disclose the exact acquisition process. To be honest, we used the Isekai method. That\'s all we\'re authorized to reveal. Some secrets are simply beyond human understanding\r\n\r\nAncient Elven bones are considered even rarer than dinosaur bones. Their structure is believed to inherit powerful nature magic, allowing the successor to breathe oxygen through magical energy without using their nose. You can still use your mouth, of course. And if you prefer using neither your nose nor your mouth, congratulations! You may soon discover the secret of breathing and sleeping in heaven within just a few minutes.\r\nBut that\'s not all. These childish-looking angel wings are more than decorative accessories. With their power, you can travel across oceans, fly over volcanoes, cross entire continents, and perhaps even reach the sun. Our research team has not yet confirmed the return journey.\r\n\r\nYour new adventure awaits. May the wings carry you beyond every boundary, and may God bless your very first step. BodyVault wishes you a pleasant  journey!\r\n\r\nResearch Division // BODYVAULT', 'Published', '2026-12-16 18:07:05'),
(4, NULL, 'The Samurai Skeleton', 'NAZER', 'images/dwraf_bone.gif', 'CLASSIFIED', 'Ancient Samurai bones with a history of loyalty, fame, and extraordinary strength. Specially preserved for shorter-sized customers who deserve legendary bones too.', 'Are you shorter than the average person? Worried that your height might interfere with your bone implantation plans? Don\'t worry! BodyVault has something special for you. Our newly acquired Dwarf Skeleton bones are suitable for customers with smaller body structures. Your height will no longer be an obstacle to exploring new possibilities.\r\n\r\nThese bones have a remarkably clear history, dating back to the Samurai era. Their previous owner was once a famous Samurai, admired for his loyalty, strength, and power — everything a legendary warrior should possess. Unfortunately, his death was not particularly heroic. According to our records, a lack of oxygen may have contributed to his passing. Nevertheless, his bones remain exceptionally strong, and we consider his legacy worth preserving.\r\n\r\nPlanning to acquire these legendary bones? Good news! Every successful purchase will include one complimentary oxygen tank. We believe in customer satisfaction, even when breathing becomes part of the package. Availability coming very soon!\r\n\r\nResearch Division // BODYVAULT', 'Published', '2026-12-16 18:07:05'),
(5, NULL, 'The Hands of Love', 'NAZER', 'images/black-white.gif', 'CLASSIFIED', 'A rare pair of perfectly matched hands, originally belonging to a couple with a rather complicated love story. Now available for customers seeking replacement limbs — because love should never leave you empty-handed.', 'Have you ever seen two hands holding each other like this? Of course, you probably have — in your dreams, not in reality. These special specimens are now available for customers who need replacement arms or hands. At BodyVault, even love can become a valuable medical resource.\r\n\r\nWe originally acquired these specimens following a complicated relationship between a couple. Our team asked them to donate some body parts as proof of their love. Naturally, they refused. So we asked them to donate their blood to prove that their love was truly worthy. After a little assistance from our lovely team and some rather questionable medical procedures, we successfully collected their blood and arms. The paperwork, however, tells a much more romantic story.\r\n\r\nNow we have a valuable collection prepared for customers who need specialized limb replacements. These lovely hands will be available within one month. May they bring love, happiness, and a firm grip to their next owners. Just remember: at BodyVault, love is not only blind — sometimes it comes with missing paperwork.\r\n\r\nResearch Division // BODYVAULT', 'Published', '2026-12-16 18:07:05'),
(6, NULL, 'The Founder', 'NAZER', 'images/dutch_cat.gif', 'CLASSIFIED', 'Behind every mysterious organization is someone pulling the strings. Meet the founder of BodyVault — a generous individual with questionable priorities and an extraordinary collection.', 'Welcome to BodyVault, dear visitors. Whether you came here to explore, purchase, sell, or simply satisfy your curiosity, we\'re delighted to have you. Every great organization has a beginning, and every mysterious collection has someone responsible for bringing it together. Perhaps you\'ve already met that person without even realizing it.\r\n\r\nWell, surprise! It\'s me. I\'m the founder of BodyVault. I offer some of the most valuable collections in this universe, and you\'re welcome to visit, purchase, sell, or contact us whenever you wish. Of course, I may ignore most of your messages. Hope is wonderful, but reality isn\'t always that sweet. All the sweetest things in this universe are reserved for me. You may have whatever is left over. :3 Just kidding! Customer satisfaction is our priority. Probably.\r\n\r\nFinally, thank you for visiting BodyVault and taking an interest in our little organization. We hope to see you again soon. Who knows? Perhaps one day you\'ll become more than just a visitor. You might even become part of our future collection. Have a wonderful day, and please don\'t disappear before we get your contact information.\r\n\r\nFounder // BODYVAULT', 'Published', '2026-12-16 18:07:05');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_preorder` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cart` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 'gfds', 'gfdsfdsaf@gmail.com', 'gfds', NULL, 'gfsgfd', '2026-12-16 19:07:46'),
(2, 'gfds', 'gfdsfdsaf@gmail.com', 'gfds', '', 'gfsgfd', '2026-12-16 19:15:51'),
(10, 'fdsa', 'fdsafds@gmail.com', '1212121', 'General Inquiry', 'fdsafdsafdsa', '2026-12-17 14:14:00'),
(4, 'trtrtrt', 'trtrtr@gmail.com', 'trtrtr', '', 'trttttttttttttt', '2026-12-16 19:18:07'),
(6, 'trtrtrt', 'trtrtr@gmail.com', 'trtrtr', '', 'trttttttttttttt', '2026-12-16 19:22:53'),
(8, 'dddddddddd', 'dddddddddddd@gmail.com', '45', 'Product Availability', 'dddddddddddddddd', '2026-12-16 19:26:04'),
(9, 'gfdddddddd', 'gfdsfdsaf@gmail.com', '1234567', 'General Inquiry', 'gggggggggggggggggggggg', '2026-12-16 19:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favorite` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(2, 6, 11, '2026-12-17 15:59:45'),
(6, 6, 2, '2026-12-17 16:26:45'),
(53, 1, 7, '2026-12-19 17:37:01'),
(51, 1, 5, '2026-12-19 17:36:58'),
(52, 1, 6, '2026-12-19 17:36:59');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total_btc` decimal(20,8) NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `order_type` enum('regular','preorder','mixed') COLLATE utf8mb4_general_ci DEFAULT 'regular',
  `preorder_status` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_btc`, `status`, `created_at`, `order_type`, `preorder_status`) VALUES
(1, 6, 8.00000000, 'paid', '2026-12-17 19:06:15', 'regular', NULL),
(2, 6, 8.00000000, 'paid', '2026-12-17 19:13:57', 'regular', NULL),
(3, 6, 8.00000000, 'paid', '2026-12-17 19:56:23', 'regular', NULL),
(4, 6, 8.00000000, 'paid', '2026-12-17 19:57:21', 'regular', NULL),
(5, 6, 6.00000000, 'paid', '2026-12-18 18:59:58', 'regular', NULL),
(6, 6, 6.00000000, 'paid', '2026-12-18 19:00:39', 'regular', NULL),
(7, 6, 100.00000000, 'paid', '2026-12-18 19:59:11', 'regular', NULL),
(8, 6, 280.00000000, 'paid', '2026-12-18 20:07:57', 'preorder', 'awaiting_release'),
(9, 1, 0.00000000, 'pending', '2026-12-19 13:45:09', 'preorder', 'removed'),
(10, 1, 0.00000000, 'pending', '2026-12-19 13:45:55', 'preorder', 'awaiting_release'),
(11, 1, 0.00000000, 'pending', '2026-12-19 13:46:57', 'preorder', 'awaiting_release'),
(12, 1, 0.00000000, 'pending', '2026-12-19 13:49:01', 'preorder', 'removed'),
(13, 1, 0.00000000, 'pending', '2026-12-19 13:51:20', 'preorder', 'removed'),
(15, 1, 0.00000000, 'pending', '2026-12-19 13:59:06', 'preorder', 'cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price_btc` decimal(20,8) NOT NULL,
  `quantity` int NOT NULL,
  `subtotal_btc` decimal(20,8) NOT NULL,
  `is_preorder` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price_btc`, `quantity`, `subtotal_btc`, `is_preorder`) VALUES
(1, 1, 7, 'Liver', 8.00000000, 1, 8.00000000, 0),
(2, 2, 7, 'Liver', 8.00000000, 1, 8.00000000, 0),
(3, 3, 7, 'Liver', 8.00000000, 1, 8.00000000, 0),
(4, 4, 7, 'Liver', 8.00000000, 1, 8.00000000, 0),
(5, 5, 9, 'Pelvic Bone', 6.00000000, 1, 6.00000000, 0),
(6, 6, 9, 'Pelvic Bone', 6.00000000, 1, 6.00000000, 0),
(7, 7, 1, 'Premium Eyes', 20.00000000, 5, 100.00000000, 0),
(8, 8, 1, 'Premium Eyes', 20.00000000, 14, 280.00000000, 1),
(9, 9, 0, 'The Observers Have Arrived', 0.00000000, 1, 0.00000000, 1),
(10, 10, 0, 'The Elven Skull', 0.00000000, 1, 0.00000000, 1),
(11, 11, 0, 'The Samurai Skeleton', 0.00000000, 1, 0.00000000, 1),
(12, 12, 0, 'The Samurai Skeleton', 0.00000000, 1, 0.00000000, 1),
(13, 13, 0, 'The Spartan Project', 0.00000000, 1, 0.00000000, 1),
(15, 15, 0, 'The Observers Have Arrived', 0.00000000, 1, 0.00000000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `payment_method` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(20,8) NOT NULL,
  `exchange_rate` decimal(20,8) DEFAULT '1.00000000',
  `payment_status` varchar(30) COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_payment` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `amount`, `exchange_rate`, `payment_status`, `paid_at`, `created_at`) VALUES
(1, 1, 'BTC', 8.00000000, 1.00000000, 'paid', '2026-12-17 19:06:20', '2026-12-17 19:06:15'),
(2, 2, 'BTC', 8.00000000, 1.00000000, 'paid', '2026-12-17 19:14:00', '2026-12-17 19:13:57'),
(3, 3, 'BTC', 8.00000000, 1.00000000, 'paid', '2026-12-17 19:56:42', '2026-12-17 19:56:23'),
(4, 4, 'BNB', 160.00000000, 20.00000000, 'paid', '2026-12-17 19:57:26', '2026-12-17 19:57:21'),
(5, 5, 'BTC', 6.00000000, 1.00000000, 'paid', '2026-12-18 19:00:01', '2026-12-18 18:59:58'),
(6, 6, 'BNB', 120.00000000, 20.00000000, 'paid', '2026-12-18 19:00:44', '2026-12-18 19:00:39'),
(7, 7, 'BNB', 2000.00000000, 20.00000000, 'paid', '2026-12-18 19:59:13', '2026-12-18 19:59:11'),
(8, 8, 'BNB', 5600.00000000, 20.00000000, 'paid', '2026-12-18 20:08:01', '2026-12-18 20:07:57');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `category` enum('VIP','Regular') COLLATE utf8mb4_general_ci NOT NULL,
  `tag` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(20,8) NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `preorder_available` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `tag`, `price`, `stock`, `image`, `description`, `created_at`, `preorder_available`) VALUES
(1, 'Premium Eyes', 'VIP', 'Exclusive', 20.00000000, 20, 'images/bv_0f40237d40bb1a854e5d4324.gif', 'Itachi\'s parents generously donated these eyes to BodyVault. We sincerely appreciate their contribution, especially considering the unfortunate circumstances surrounding their passing.\r\n\r\nPreviously assigned to another successor, these eyes were involved in a rather unfortunate birthday party incident. A falling balloon triggered the automatic activation of Amaterasu, turning a cheerful birthday celebration into a complete disaster. The successor did not survive.\r\n\r\nNow, these extraordinary eyes are waiting for their next owner. Acquire the Itachi Sharingan today — because your remaining years deserve a little excitement.', '2026-12-16 18:05:31', 1),
(2, 'Premium Eyes', 'VIP', 'VIP', 18.00000000, 20, 'images/bv_1a892956f148e6e1347ae671.gif', 'The Rinnegan is currently classified as RESTRICTED due to an unexpected incident during its acquisition process. The details remain undisclosed.\r\n\r\nThese eyes previously had a successor who reportedly enjoyed a very happy life after implantation surgery. In fact, he survived an entire week after the procedure. Unfortunately, his death remains a mystery. Witnesses reported that he stabbed himself in the back while shouting, \"I don\'t want to stab someone else in the back. I\'ll do it myself!\"His final decision remains respected. The investigation, however, remains open.\r\n\r\nYour journey will be carefully documented. One day, your life story may become valuable information for our upcoming customers. Meow!', '2026-12-16 18:05:31', 0),
(3, 'Premium GhoulHeart', 'VIP', 'VIP', 15.00000000, 20, 'images/goth_heart.gif', 'Obtained directly from a Ghoul through our highly questionable acquisition methods. Robbery, scams, deception, grab-and-run operations — we\'ve tried almost everything. At BodyVault, we always find a way to get what we want.\r\n\r\nOur previous successor developed a strange habit of eating raw food like a zombie after implantation. We suspect this happened because we collected the heart directly from a Ghoul\'s chest rather than obtaining it separately. Surprisingly, he is still alive. His heart seems to be doing just fine, even if the rest of his system has some questions.\r\n\r\nNow, this heart is waiting for its next host. Perhaps it\'s you. Don\'t worry — our team is ready to collect every little detail of your journey for future customers. Meow!', '2026-12-16 18:05:31', 1),
(4, 'Premium CurseHeart', 'VIP', 'VIP', 12.00000000, 45, 'images/love-goth.gif', 'We cannot disclose how this heart was obtained. It arrived through a special donor request, and the details are strictly confidential. Some secrets are better left chained.\r\n\r\nThree previous successors have received this heart, and all three highly recommend it. After implantation surgery, they reported feeling extremely happy, with almost every bad memory erased. There was only one unusual side effect: an irresistible willingness to do whatever anyone asked.\r\n\r\nOur next successor is welcome! We\'re ready to collect your data — and perhaps ask you to handle a few dirty jobs. Just kidding! Our robbery and scam department is still hiring by forced. Meow!', '2026-12-16 18:05:31', 0),
(5, 'Kidney', 'Regular', 'Premium', 10.00000000, 50, 'images/kidney.gif', 'This kidney was recovered from an unknown source after a suspicious underwater transaction. Our acquisition team refuses to explain why the delivery package smelled like seawater.\r\n\r\nNo previous successor has been officially recorded. We are currently looking for our first volunteer. Previous applicants have mysteriously stopped answering our calls.\r\n\r\nA reliable kidney is hard to find. A reliable kidney with a questionable history? Even harder. Don\'t ask too many questions — just check the inventory. Meow!', '2026-12-16 18:05:31', 1),
(6, 'Head', 'Regular', 'Limited', 9.00000000, 50, 'images/eren-headspin-head.gif', 'This head was acquired following a rather complicated incident involving a certain freedom-loving individual. Our team prefers not to discuss the acquisition process. The paperwork alone was exhausting.\r\n\r\nNo previous successor has been recorded. However, our researchers believe this head may still contain some very strong opinions about freedom.\r\n\r\nA little advice for the next owner: keep your dreams big, your secrets hidden, and your head attached. BodyVault accepts no responsibility for unexpected freedom-related incidents. Meow!', '2026-12-16 18:05:31', 0),
(7, 'Liver', 'Regular', 'Classified', 8.00000000, 100, 'images/liver.gif', 'This liver was obtained through a private exchange with an unidentified donor. The transaction was completed successfully, although our acquisition team refuses to explain why the donor left without saying goodbye.\r\n\r\nNo previous successor has been recorded. It has remained in storage while waiting for someone brave enough to give it a new purpose.\r\n\r\nA little reminder: your liver has seen things you haven\'t. We recommend keeping its previous history confidential. Meow!', '2026-12-16 18:05:31', 0),
(8, 'Shiny Heart', 'Regular', 'Premium', 7.00000000, 50, 'images/shiny_heart.gif', 'This shiny heart was collected from an unknown location during a special nighttime operation. Our team was attracted by its unusual glow and decided it was too valuable to leave behind.\r\n\r\nNo previous successor has been recorded. However, the heart continues to shine even without a confirmed owner. Our researchers are still trying to understand why.\r\n\r\nLooking for someone who can keep your heart glowing? Congratulations! You\'ve found one. Just remember, the lights may stay on even when you\'re not home. Meow!', '2026-12-16 18:05:31', 0),
(9, 'Pelvic Bone', 'Regular', 'New', 6.00000000, 50, 'images/pelvic_bone.gif', 'This pelvic bone was recovered from an unidentified location during one of our routine collection missions. The previous owner has not been identified, and our team has decided not to investigate further.\r\n\r\nNo previous successor has been recorded. However, the bone appears to be in excellent condition, despite its mysterious past.\r\n\r\nLooking for a strong foundation? You\'ve come to the right place. Please treat it carefully — it\'s already been through a lot. Meow!', '2026-12-16 18:05:31', 0),
(10, 'Skull', 'Regular', 'Classified', 5.00000000, 50, 'images/skull_bone.gif', 'This unusual skull was collected during an unidentified research expedition. According to our records, it was originally human. However, it appears to transform into a monkey skull under unknown conditions. Our researchers are still arguing about the evolutionary explanation.\r\n\r\nNo previous successor has been recorded. We recommend monitoring any unusual changes after implantation.\r\n\r\nWant to experience evolution in reverse? This might be your chance. Please don\'t blame us if you start craving bananas. Meow!', '2026-12-16 18:05:31', 0),
(11, 'Back Bone', 'Regular', 'Limited', 3.00000000, 50, 'images/spine-shivers.gif', 'This backbone was acquired through a confidential collection operation. Our team found it in surprisingly good condition, although nobody seems to remember who brought it in.\r\n\r\nNo previous successor has been recorded. We are currently waiting for someone willing to take the first step.\r\n\r\nNeed someone to support you through difficult times? This backbone is ready for the job. Please note: it may support your body, but it won\'t support your bad decisions. Meow!', '2026-12-16 18:05:31', 0),
(12, 'Legs', 'Regular', 'Premium', 1.00000000, 50, 'images/dancing-dance.gif', 'These legs were collected from an unknown location during a rather unusual operation. Our team noticed they were still moving, even without the rest of their owner. We decided not to ask questions.\r\n\r\nNo previous successor has been recorded. However, they appear to have excellent dancing skills and absolutely no intention of stopping.\r\n\r\nReady to dance your way through life? These legs are waiting for their next owner. Warning: they may have their own playlist. Meow!', '2026-12-16 18:05:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `remember_tokens`
--

DROP TABLE IF EXISTS `remember_tokens`;
CREATE TABLE IF NOT EXISTS `remember_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `selector` char(32) COLLATE utf8mb4_general_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_general_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `selector` (`selector`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `remember_tokens`
--

INSERT INTO `remember_tokens` (`id`, `user_id`, `selector`, `token_hash`, `expires_at`, `created_at`) VALUES
(9, 6, 'a784a21c70cf7a8599ea3800c01ee441', '1f38756e2b865b46fb9e1bfacbdb11fa6a80e3b6deb746b0ce8e28dac635528f', '2027-01-19 09:02:32', '2026-12-20 09:02:32');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `created_at`) VALUES
(4, 'gfdsfdsaf@gmail.com', '2026-12-19 17:59:35'),
(3, 'dsaD@gmail.com', '2026-12-17 15:37:58');

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

DROP TABLE IF EXISTS `team`;
CREATE TABLE IF NOT EXISTS `team` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `position` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `category` enum('Chief','Staff') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `name`, `image`, `position`, `category`, `created_at`) VALUES
(1, 'Black Zetsu', 'images/zetsu-blackzetsu.gif', 'HEAD OF MEDICAL', 'Chief', '2026-12-16 18:06:11'),
(2, 'Eren Yeager', 'images/eren-yeager.gif', 'HR MANAGER', 'Chief', '2026-12-16 18:06:11'),
(3, 'Sosuke Aizen', 'images/aizen-sosuke.gif', 'HEAD OF RESEARCH', 'Chief', '2026-12-16 18:06:11'),
(4, 'Griffith', 'images/berserkkk.gif', 'CHIEF OF OPERATIONS', 'Chief', '2026-12-16 18:06:11'),
(5, 'Johan Liebert', 'images/johan.gif', 'CHIEF STRATEGIST', 'Chief', '2026-12-16 18:06:11'),
(6, 'Nami', 'images/nami-cat-burglar.gif', 'CASHIER', 'Staff', '2026-12-16 18:06:11'),
(7, 'Roronoa Zoro', 'images/roronoa-zoro-zoro.gif', 'GUEST GUIDE', 'Staff', '2026-12-16 18:06:11'),
(8, 'Kenpachi Zaraki', 'images/kenpachi-bleach.gif', 'BELLBOY', 'Staff', '2026-12-16 18:06:11'),
(9, 'Zagred', 'images/Zagred.gif', 'GENERAL STAFF', 'Staff', '2026-12-16 18:06:11'),
(10, 'Vanica', 'images/megicula.gif', 'GENERAL STAFF', 'Staff', '2026-12-16 18:06:11'),
(11, 'Yami', 'images/yami-sukehiro-laugh.gif', 'GENERAL STAFF', 'Staff', '2026-12-16 18:06:11'),
(12, 'fdsfds', 'images/bv_a158526c30766a0a02e4abc0.gif', ';lk;lk', 'Chief', '2026-12-19 20:00:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@bodyvault.com', '$2y$10$106cFvcxegFyejJGDSnDkO5xHIkDF3olX3w3FwaCUrsKltgrsG6ny', 'admin', '2026-12-16 18:10:49'),
(6, 'mgcow', 'mgcow@gmail.com', '$2y$10$HhAUMYaGp.axqc3VU9VsXODrH.mwHtHR26GYKLhMpBsptnWxcNHoO', 'customer', '2026-12-17 14:27:04'),
(7, 'cowcow', 'cowcow@gmail.com', '$2y$10$7wAK7nbV6d6fGm2oJvMZLONlMxBepwIo4q5iayFO1wzeKplkqsFs.', 'customer', '2026-12-18 22:21:57'),
(8, 'mgmg', 'mgmg@gmail.com', '$2y$10$aNqMZ78FVa2PLdOD99SNUeV/4yAMCT3zQu/inzdvjsZvMr8iZJI2O', 'customer', '2026-12-20 05:01:30');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(12, 6, 6, '2026-12-17 17:45:15'),
(2, 6, 9, '2026-12-17 15:59:40'),
(4, 6, 8, '2026-12-17 16:06:26'),
(5, 6, 10, '2026-12-17 16:09:10'),
(7, 6, 5, '2026-12-17 16:09:54'),
(10, 6, 7, '2026-12-17 16:18:46'),
(9, 6, 11, '2026-12-17 16:16:36'),
(11, 6, 4, '2026-12-17 16:23:16'),
(58, 1, 10, '2026-12-19 17:37:07'),
(54, 1, 6, '2026-12-19 17:37:00'),
(57, 1, 9, '2026-12-19 17:37:05');

-- --------------------------------------------------------
-- Referential integrity
-- order_items.product_id intentionally has no foreign key:
-- value 0 is used by project pre-orders that originate from blog records.

ALTER TABLE `blogs`
  ADD CONSTRAINT `fk_blogs_product`
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
  ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_user`
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_product`
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorites_user`
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favorites_product`
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user`
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order`
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order`
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `fk_remember_tokens_user`
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_user`
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wishlist_product`
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
  ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
