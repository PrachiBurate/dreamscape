-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 25, 2026 at 01:47 PM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u717409762_dreamscape2026`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`, `email`, `created_at`) VALUES
(3, 'admin', '$2y$10$LXm3rdaBl7Ggnjdx8vfJiucr3t4dUMCRD0n5cEHtNnCQmpqkpOYI.', 'Admin', 'newadmin@example.com', '2025-04-23 11:35:11');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` text NOT NULL,
  `author_name` varchar(100) NOT NULL,
  `author_avatar` varchar(255) DEFAULT 'assets/images/default-author.jpg',
  `author_role` varchar(100) DEFAULT 'Author',
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT 'assets/images/default-blog.jpg',
  `category` varchar(100) NOT NULL,
  `tags` varchar(255) DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `excerpt`, `content`, `author_name`, `author_avatar`, `author_role`, `date`, `image`, `category`, `tags`, `created_at`) VALUES
(26, 'Vatsal', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '\r\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&amp;amp;amp;amp;#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 'Vatsal Patel', 'admin/Uploads/683039a6edaed_WhatsApp Image 2025-04-26 at 19.52.47_147759a1.jpg', 'Designer', '2025-05-23', 'admin/Uploads/683039b62115d_riding.jpg', 'ab', 'as,fd,gj,sd,fd', '2025-05-23 08:58:59');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `phone`, `email`, `country`, `message`, `created_at`) VALUES
(4, 'Dharmaraj', '1023654789', 'dm@gmail.com', '5', 'Hello!!!1', '2025-05-23 09:11:56'),
(5, 'Vatsal', '7989654413', 'vatsal@gmail.com', '4', 'hello i am vatsal!!', '2025-05-23 09:12:30'),
(10, 'zxcv', '8635262354', 'sokom35858@dpcos.com', '2', 'asdac', '2025-05-28 05:17:52'),
(11, 'dharmaraj', '8652563652', 'abc@gmail.com', '4', 'adsadadadadadadada', '2025-05-28 05:48:39'),
(13, 'Vraj', '9712783659', 'visa@dreamscapeholidayss.com', '1', 'i', '2025-12-29 11:42:34'),
(14, 'dharmaraj', '8141693757', 'abc@gmail.com', '2', 'hello\r\n\r\ncheck', '2025-12-30 05:29:07'),
(15, 'BAPU', '1122363665', 'BAPU@GMAIL.COM', '1', 'SAFDSDGDFGH', '2026-01-01 09:06:18'),
(16, 'Prachi Burate', '7821947616', 'prachiburate13@gmail.com', '31', 'test', '2026-01-01 11:25:20'),
(17, 'Prachi Burate', '7821947616', 'prachiburate13@gmail.com', '31', 'test', '2026-01-01 11:30:25'),
(18, 'vraj', '9712783659', 'vrajbarfiwala@gmail.com', '1', 'Check', '2026-03-24 07:59:55');

-- --------------------------------------------------------

--
-- Table structure for table `hero_section`
--

CREATE TABLE `hero_section` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_section`
--

INSERT INTO `hero_section` (`id`, `image_url`, `title`, `description`, `button_link`, `button_text`, `created_at`, `updated_at`) VALUES
(1, 'assets/images/1745818204_a-breathtaking-panoramic-landscape-perfe_15AHxQEQTvqTF6sQLWaj5A_Ka5uV0rWRo-c-yUjI2RMOQ.jpeg', 'Travel the world in <span> style and comfort. </span?\\>', 'Experience handpicked destinations and personalized holidays made just for you.', '/contact.php', 'Show Trips', '2025-04-28 04:58:52', '2025-12-14 11:44:39'),
(2, 'assets/images/1764053224_testtrael.png', 'Explore the World with <span> Unforgettable </span ?>Journeys', 'Discover breathtaking destinations, curated travel experiences, and adventures that create stories for a lifetime. Let your next journey begin with us.', '/contact.php', 'Show Trips', '2025-11-25 06:41:52', '2026-01-01 09:09:25');

-- --------------------------------------------------------

--
-- Table structure for table `home_packages`
--

CREATE TABLE `home_packages` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `days` int(11) NOT NULL,
  `nights` int(11) NOT NULL,
  `reviews` int(11) DEFAULT 0,
  `price` decimal(10,2) NOT NULL,
  `price_text` varchar(50) NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_packages`
--

INSERT INTO `home_packages` (`id`, `title`, `description`, `image`, `days`, `nights`, `reviews`, `price`, `price_text`, `is_featured`, `created_at`, `updated_at`) VALUES
(5, 'No Man’s Land', 'Escape the noise. Embrace the poetry of the earth. Hidden deep within lush forests, these exotic retreats offer pure serenity, allowing you to slow down, rejuvenate, and reconnect with nature.', 'Uploads/68232b570ee92_noman.jpg', 6, 5, 1, 110.00, 'night', 1, '2025-04-28 05:46:34', '2025-05-13 11:21:59'),
(6, 'The Water Retreat', 'Float through heritage and tranquility on timeless houseboats, where calm backwaters meet rich culture. Discover the elegance of India’s waterways in a retreat that soothes and inspires.', 'Uploads/68232b22e9541_water.jpg', 5, 5, 8, 2000.00, 'trip', 1, '2025-04-28 06:33:35', '2025-05-13 11:21:06'),
(7, 'Holistic Wellness', 'Health nurtures the body, but wellness transforms the mind. Restore balance with immersive retreats that blend physical rejuvenation, mental peace, and soulful well-being in serene surroundings.', 'Uploads/68232b407116b_holi.jpg', 10, 10, 88, 44.00, 'trip', 1, '2025-04-28 06:48:24', '2025-05-13 11:21:36'),
(8, 'The Riding Lamas', 'Four wheels move the body, but two wheels free the soul. Discover your Zen as you ride through India’s sacred landscapes — introspect, connect, and unleash your spirit on the open road.', 'Uploads/68232ccfeff15_riding.jpg', 10, 9, 20, 10000.00, 'trip', 1, '2025-04-28 07:13:47', '2025-05-13 11:28:15'),
(9, 'Vertical Limit 4x4', '14,587 feet. Minus 14 degrees. A glacier deep in Spiti Valley. Frozen hands, crackling bonfires, and the thrill of conquering icy winds — all shared with your closest friends. An adventure at the edge of the world.', 'Uploads/68232cb203846_vertical.jpg', 3, 3, 12, 30000.00, 'night', 1, '2025-04-28 12:51:24', '2025-05-13 11:27:46'),
(10, 'The Treasure Land', 'From glittering private islands to secret tropical escapes, discover India’s most stunning island resorts. Whether you seek glamour or quiet seclusion, your dream island getaway awaits.', 'Uploads/68232bcbcb081_thetreasure.jpg', 10, 10, 0, 40000.00, '10', 1, '2025-05-09 10:20:35', '2025-05-13 11:23:55'),
(11, 'The Native India', 'India, where every journey is a tapestry of colors, cultures, and traditions. Experience the true soul of the country through its festivals, flavors, and timeless heritage.', 'Uploads/68232c34b7ca4_native.jpg', 10, 10, 40, 10000.00, 'trip', 1, '2025-05-09 10:21:10', '2025-05-13 11:25:40'),
(12, 'Cliff Hanger', '5-star hotel bed or a billion-star night sky? Trek to breathtaking heights, sleep under the stars, and explore places few have touched — where luxury meets raw adventure.', 'Uploads/68232c5a3b79a_cliff.jpg', 11, 10, 10, 50000.00, 'trip', 1, '2025-05-09 10:22:58', '2025-05-23 08:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `country` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `country_image` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `full_description` text DEFAULT NULL,
  `duration` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `included` text DEFAULT NULL,
  `excluded` text DEFAULT NULL,
  `itinerary` text DEFAULT NULL,
  `featured_image` varchar(255) NOT NULL,
  `highlights` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`highlights`)),
  `destinations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`destinations`)),
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `reviews` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`reviews`)),
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `slug`, `country`, `category`, `country_image`, `description`, `full_description`, `duration`, `price`, `discount_price`, `included`, `excluded`, `itinerary`, `featured_image`, `highlights`, `destinations`, `gallery`, `reviews`, `is_featured`, `created_at`, `updated_at`) VALUES
(24, 'Holistic Wellness', 'djkfbdskg', 'Holistic Wellness', NULL, 'Uploads/packages/djkfbdskg-country-1748345723.png', 'Health nurtures the body, but wellness transforms the mind.', 'Health nurtures the body, but wellness transforms the mind.', '5', 6100.00, 41635.00, 'aa\r\nbb\r\ncc\r\ndd\r\nee', 'zz\r\nyy\r\nxx\r\nww\r\nvv', '[{\"day\":\"1\",\"title\":\"Day 1\",\"desc\":\"sdkfbsdjhb\",\"activities\":[\"kvjj\"]},{\"day\":\"2\",\"title\":\"jhvjh\",\"desc\":\"jhvhjvhj\",\"activities\":[\"jhvhgjv hj\"]},{\"day\":\"3\",\"title\":\"gnb \",\"desc\":\"hbmbm\",\"activities\":[\"hjbm\"]}]', 'Uploads/packages/djkfbdskg-featured-1748345723.jpg', '[{\"title\":\"kdbg\",\"desc\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s\"},{\"title\":\"vj\",\"desc\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500sgvkjvjv\"},{\"title\":\"jhvjg\",\"desc\":\"vjj jm,\"}]', '[{\"name\":\"ladakh\",\"details\":\"hvj\",\"attractions\":[\"gvhvn\"]},{\"name\":\"gykg\",\"details\":\"hbjhbjy\",\"attractions\":[\"jhvbhjbhjb\"]},{\"name\":\"vjh\",\"details\":\"vjhbhj\",\"attractions\":[\"hjvjb\"]}]', '[{\"path\":\"Uploads\\/packages\\/djkfbdskg-gallery-0-1748346276.png\",\"alt\":\"download.png\"},{\"path\":\"Uploads\\/packages\\/djkfbdskg-gallery-2-1748346276.png\",\"alt\":\"image.png\"},{\"path\":\"Uploads\\/packages\\/djkfbdskg-gallery-4-1748346276.jpeg\",\"alt\":\"m4.jpeg\"},{\"path\":\"Uploads\\/packages\\/djkfbdskg-gallery-6-1748346276.jpeg\",\"alt\":\"m3.jpeg\"}]', '[{\"name\":\"dhruv\",\"date\":\"66\",\"rating\":3,\"text\":\"jgjyj\",\"image\":\"Uploads\\/packages\\/khdcbv-reviewer-0-1745579748.png\"},{\"name\":\"fsdhb\",\"date\":\"62\",\"rating\":2,\"text\":\"jjhbjhbj\",\"image\":\"Uploads\\/packages\\/khdcbv-reviewer-1-1745579867.jpeg\"},{\"name\":\"bd\",\"date\":\"4\",\"rating\":2,\"text\":\"jbhkjbhj\",\"image\":\"Uploads\\/packages\\/khdcbv-reviewer-2-1745579905.jpg\"},{\"name\":\"snf \",\"date\":\"5\",\"rating\":5,\"text\":\"h,vjh hjm\",\"image\":\"Uploads\\/packages\\/khdcbv-reviewer-3-1745579999.jpg\"}]', 1, '2025-04-24 11:25:27', '2025-05-27 11:44:36'),
(25, 'The Riding Lamas', 'manali', 'The Riding Lamas', NULL, 'Uploads/packages/manali-country-1748345653.png', 'Four wheels move the body, but two wheels free the soul.', 'Four wheels move the body, but two wheels free the soul.', '5 days', 20000.00, NULL, '', '', '[]', 'Uploads/packages/manali-featured-1748345653.jpg', '[]', '[]', '[]', '[]', 1, '2025-04-25 11:21:13', '2025-05-27 11:34:13'),
(26, 'Vertical Limit 4x4', 'aaa', 'Vertical Limit 4x4', NULL, 'Uploads/packages/aaa-country-1748346553.png', '14,587 feet. Minus 14 degrees. A glacier deep in Spiti Valley. Frozen hands, crackling bonfires.', '14,587 feet. Minus 14 degrees. A glacier deep in Spiti Valley. Frozen hands, crackling bonfires.', '6 days', 10000.00, NULL, 'jsdnaj\r\nsfdsdf\r\nsdfdsgd\r\ndsgfdgdf\r\ndfgdfgfdgb', 'sdfdsf\r\ndgffdg\r\ndfgdfg\r\nfgb\r\njsndfkjs', '[{\"day\":\"1\",\"title\":\"kjn\",\"desc\":\"vjgvhjv\",\"activities\":[\"vjvjbjbjbjk\",\"bkj\"]},{\"day\":\"2\",\"title\":\"huikhl\",\"desc\":\"yufujgu\",\"activities\":[\"uygykgbug\"]}]', 'Uploads/packages/aaa-featured-1748346553.jpg', '[{\"title\":\"sda\",\"desc\":\"sndfsk,j\"},{\"title\":\"sdb\",\"desc\":\"ubasd\"}]', '[{\"name\":\"jdhsb\",\"details\":\"hjbj\",\"attractions\":[\"hjbhj\"]},{\"name\":\"hjbhj\",\"details\":\"bjmb\",\"attractions\":[\"jhvh\"]}]', '[{\"path\":\"Uploads\\/packages\\/bali-gallery-0-1745901463.jpeg\",\"alt\":\"a-photo-of-a-brand-owner-sitting-on-a-pi_c0jW2ucpTN2pRiFCdSfEKg_fkyZC4uQQbOdReZokMRN0w.jpeg\"},{\"path\":\"Uploads\\/packages\\/bali-gallery-2-1745901463.jpeg\",\"alt\":\"c13.jpeg\"},{\"path\":\"Uploads\\/packages\\/bali-gallery-4-1745901463.jpeg\",\"alt\":\"c14.jpeg\"}]', '[{\"name\":\"skdb\",\"date\":\"jnk,jb\",\"rating\":4,\"text\":\"vsadvsajf\",\"image\":\"Uploads\\/packages\\/bali-review-0-1745901418.png\"},{\"name\":\"dhdfvfds\",\"date\":\"JSDVCJSD\",\"rating\":4,\"text\":\"IFHESUEUE\",\"image\":\"Uploads\\/packages\\/aaa-reviewer-1-1748251487.jpg\"}]', 1, '2025-04-29 04:36:58', '2025-05-27 11:49:13'),
(27, 'The Water Retreat', 'the-water-retreat', 'The Water Retreat', NULL, 'Uploads/packages/the-water-retreat-country-1748346518.png', 'Float through heritage and tranquility on timeless houseboats, where calm backwaters meet rich culture. Discover the elegance of India’s waterways in a retreat that soothes and inspires.', 'Float through heritage and tranquility on timeless houseboats, where calm backwaters meet rich culture. Discover the elegance of India’s waterways in a retreat that soothes and inspires.', '10', 100000.00, NULL, '', '', '[]', 'Uploads/packages/the-water-retreat-featured-1748346518.jpg', '[]', '[]', '[]', '[]', 1, '2025-05-09 11:29:28', '2025-05-27 11:48:38'),
(28, 'No Man’s Land', 'no-man-s-land', 'No Man’s Land', NULL, 'Uploads/packages/no-man-s-land-country-1748346427.png', 'Escape the noise. Embrace the poetry of the earth.', 'Escape the noise. Embrace the poetry of the earth.', '12', 15000.00, NULL, '', '', '[]', 'Uploads/packages/no-man-s-land-featured-1748346427.jpg', '[]', '[]', '[]', '[]', 1, '2025-05-09 11:31:04', '2025-05-28 05:39:52'),
(29, 'The Treasure Land', 'the-treasure-land', 'The Treasure Land', NULL, 'Uploads/packages/the-treasure-land-country-1748346405.png', 'From glittering private islands to secret tropical escapes, discover India’s most stunning island resorts.', 'From glittering private islands to secret tropical escapes, discover India’s most stunning island resorts.', '13', 15000.00, NULL, '', '', '[]', 'Uploads/packages/the-treasure-land-featured-1748346405.jpg', '[]', '[]', '[]', '[]', 1, '2025-05-09 11:32:04', '2025-05-27 11:46:45'),
(30, 'Indonesia Holidays Package', 'indonesia-holidays-package', 'Indonesia', 'International', 'Uploads/packages/indonesia-holidays-package-country-1765631424.png', 'Discover the beauty of Indonesia with scenic beaches, ancient temples, lush landscapes, and rich cultural experiences.', 'Experience the charm of Indonesia with this perfectly crafted holiday package, covering the breathtaking island of Bali. Enjoy pristine beaches, iconic temples, traditional culture, and stunning natural scenery. From peaceful rice terraces to vibrant beach towns, this Indonesia Holidays Package offers relaxation, adventure, and unforgettable memories—ideal for couples, honeymooners, families, and nature lovers.', '6 Days, 5 Nights', 49999.00, NULL, 'Accommodation in 3★ / 4★ hotels or private villas\r\nDaily breakfast\r\nAirport transfers\r\nFull-day Kintamani Volcano tour\r\nUbud sightseeing tour\r\nTanah Lot Temple visit\r\nBali Swing experience\r\nAll sightseeing on SIC basis\r\nAll applicable taxes', 'International airfare\r\nIndonesia visa charges\r\nTravel insurance\r\nPersonal expenses\r\nOptional activities not mentioned\r\nLunch & dinner unless specified', '[{\"day\":\"1\",\"title\":\"Arrival in Bali\",\"desc\":\"Arrive at Ngurah Rai International Airport, meet our representative, and transfer to your hotel. Check-in and relax.\\r\\n\",\"activities\":[\"Airport transfer\",\"Hotel check-in\"]},{\"day\":\"2\",\"title\":\"Kintamani Volcano & Ubud Tour\",\"desc\":\"Enjoy a full-day tour covering Kintamani Volcano, Ubud Palace, rice terraces, and local art villages.\\r\\n\",\"activities\":[\"Sightseeing\",\"Cultural exploration\"]},{\"day\":\"3\",\"title\":\"Bali Swing & Waterfall Visit\",\"desc\":\"Experience the famous Bali Swing and visit scenic waterfalls surrounded by nature.\\r\\n\",\"activities\":[\"Swing experience\",\"Photography\"]},{\"day\":\"4\",\"title\":\"Tanah Lot Temple Tour\",\"desc\":\"Visit the iconic Tanah Lot Temple, famous for its ocean sunset views.\\r\\n\",\"activities\":[\"Temple visit\",\"Sunset sightseeing\"]},{\"day\":\"5\",\"title\":\"Free Day \\/ Optional Tours\",\"desc\":\"Free day for leisure or optional tours like Nusa Penida Island, water sports, or spa experiences.\\r\\n\",\"activities\":[\"Leisure\",\"Optional sightseeing\"]},{\"day\":\"6\",\"title\":\"Departure\",\"desc\":\"After breakfast, check out and transfer to the airport for your onward journey.\\r\\n\",\"activities\":[\"Breakfast\",\"Airport transfer\"]}]', 'Uploads/packages/indonesia-holidays-package-featured-1765631424.png', '[{\"title\":\"Bali Temple Experience\",\"desc\":\"Visit iconic temples like Tanah Lot and Tirta Empul showcasing Bali\\u2019s spiritual heritage.\"},{\"title\":\"Kintamani Volcano Tour\",\"desc\":\"Enjoy breathtaking views of Mount Batur and Lake Batur amidst lush surroundings.\"},{\"title\":\"Bali Swing & Ubud\",\"desc\":\"Capture stunning photos at the famous Bali Swing and explore Ubud\\u2019s scenic beauty.\"}]', '[{\"name\":\"Bali\",\"details\":\"Island Paradise \\u2022 Full-day Visits\",\"attractions\":[\"Tanah Lot Temple\",\"Ubud\",\"Kintamani\",\"Rice Terraces\"]}]', '[{\"path\":\"Uploads\\/packages\\/the-native-india-gallery-0-1748245498.jpg\",\"alt\":\"default-blog.jpg\"},{\"path\":\"Uploads\\/packages\\/indonesia-holidays-package-gallery-1-1765631424.png\",\"alt\":\"image (7).png\"},{\"path\":\"Uploads\\/packages\\/indonesia-holidays-package-gallery-3-1765631424.png\",\"alt\":\"image (6).png\"},{\"path\":\"Uploads\\/packages\\/indonesia-holidays-package-gallery-5-1765631424.png\",\"alt\":\"image (5).png\"},{\"path\":\"Uploads\\/packages\\/indonesia-holidays-package-gallery-7-1765631424.png\",\"alt\":\"image (4).png\"},{\"path\":\"Uploads\\/packages\\/indonesia-holidays-package-gallery-9-1765631424.png\",\"alt\":\"image (3).png\"}]', '[]', 1, '2025-05-09 11:33:17', '2025-12-13 13:10:24'),
(31, 'Thailand Holidays Package', 'thailand-holidays-package', 'Thailand', 'International', 'Uploads/packages/thailand-holidays-package-country-1765630382.png', 'Explore the vibrant culture, stunning beaches, and exciting nightlife of Thailand with this perfectly planned holiday package.', 'Experience the best of Thailand with a perfect blend of city life, cultural attractions, and tropical beaches. This Thailand Holidays Package covers the lively streets of Bangkok and the beautiful coastal city of Pattaya. Enjoy breathtaking temples, exciting island tours, cultural shows, shopping, and delicious Thai cuisine. Ideal for families, couples, honeymooners, and first-time travelers.', '6 Days, 5 Nights', 49999.00, NULL, 'Accommodation in 3★ / 4★ hotels\r\nDaily breakfast\r\nAirport transfers\r\nBangkok city tour\r\nPattaya city tour\r\nCoral Island tour with speedboat\r\nAlcazar Show / Tiffany Show\r\nAll sightseeing on SIC basis\r\nAll applicable taxes', 'International airfare\r\nTravel insurance\r\nPersonal expenses\r\nOptional tours not mentioned\r\nLunch & dinner unless specified', '[{\"day\":\"1\",\"title\":\"Arrival in Bangkok & Transfer to Pattaya\",\"desc\":\"Arrive at Bangkok Airport and transfer to Pattaya. Check in to hotel and relax.\",\"activities\":[\"Airport transfer\",\"Hotel check-in\"]},{\"day\":\"2\",\"title\":\"Coral Island Tour\",\"desc\":\"Enjoy a speedboat ride to Coral Island. Relax on the beach or enjoy optional water sports.\\r\\n\",\"activities\":[\"Island tour\",\"Beach relaxation\"]},{\"day\":\"3\",\"title\":\"Pattaya City Tour & Cultural Show\",\"desc\":\"Explore Pattaya city attractions and enjoy Alcazar or Tiffany Show in the evening.\\r\\n\",\"activities\":[\"City tour\",\"Cultural show\"]},{\"day\":\"4\",\"title\":\"Transfer to Bangkok & City Tour\",\"desc\":\"Transfer to Bangkok and enjoy a guided city tour covering major temples and markets.\\r\\n\",\"activities\":[\"City sightseeing\",\"Temple visits\"]},{\"day\":\"5\",\"title\":\"Free Day \\/ Optional Tours\",\"desc\":\"Free day for shopping or optional tours like Safari World & Marine Park or Chao Phraya Dinner Cruise.\\r\\n\",\"activities\":[\"Leisure\",\"Optional sightseeing\"]},{\"day\":\"6\",\"title\":\"Departure\",\"desc\":\"After breakfast, transfer to the airport for your return journey.\\r\\n\",\"activities\":[\"Breakfast\",\"Airport transfer\"]}]', 'Uploads/packages/thailand-holidays-package-featured-1765630448.png', '[{\"title\":\"Coral Island Tour\",\"desc\":\"Enjoy crystal-clear waters, white sandy beaches, and thrilling water activities at Coral Island.\"},{\"title\":\"Bangkok City Tour\",\"desc\":\"Visit iconic temples and landmarks showcasing Thailand\\u2019s rich culture and heritage.\"},{\"title\":\"Cultural Show Experience\",\"desc\":\"Witness world-famous Alcazar or Tiffany Show with stunning performances.\"}]', '[{\"name\":\"Bangkok\",\"details\":\"Capital City \\u2022 Full-day Visit\",\"attractions\":[\"Wat Arun\",\"Wat Pho\",\"Wat Traimit\",\"Shopping Markets\"]},{\"name\":\"Pattaya\",\"details\":\"Beach City \\u2022 Full-day Visit\",\"attractions\":[\"Coral Island\",\"Pattaya Beach\",\"Walking Street\"]}]', '[{\"path\":\"Uploads\\/packages\\/thailand-holidays-package-gallery-0-1765630382.png\",\"alt\":\"image (5).png\"},{\"path\":\"Uploads\\/packages\\/thailand-holidays-package-gallery-2-1765630382.png\",\"alt\":\"image (4).png\"},{\"path\":\"Uploads\\/packages\\/thailand-holidays-package-gallery-4-1765630382.png\",\"alt\":\"image (3).png\"},{\"path\":\"Uploads\\/packages\\/thailand-holidays-package-gallery-6-1765630382.png\",\"alt\":\"image (2).png\"},{\"path\":\"Uploads\\/packages\\/thailand-holidays-package-gallery-8-1765630382.png\",\"alt\":\"image (1).png\"}]', '[]', 1, '2025-05-09 11:34:37', '2025-12-13 12:54:08'),
(32, 'Dubai Holidays Package', 'dubai-holidays-package', 'Dubai, UAE', 'International', 'Uploads/packages/dubai-holidays-package-country-1765627670.png', 'Experience the glamour of Dubai with iconic landmarks, luxury shopping, desert adventures, and unforgettable city experiences.', 'Discover the magic of Dubai, a city where modern luxury meets rich Arabian culture. This Dubai Holidays Package offers a perfect blend of sightseeing, adventure, and relaxation. Explore world-famous attractions like Burj Khalifa, Palm Jumeirah, and Dubai Mall; enjoy thrilling desert safaris; cruise along Dubai Marina; and immerse yourself in vibrant local markets. Ideal for families, couples, and first-time visitors.', '6 days, 5 nights', 49999.00, NULL, 'Accommodation\r\nDaily breakfast\r\nAirport transfers (Dubai Airport – Hotel – Airport)\r\nHalf-day Dubai city tour\r\nDesert Safari with BBQ dinner\r\nDhow Cruise Dinner (Marina or Creek)\r\nBurj Khalifa (124th Floor – Non-prime hours)\r\nAll sightseeing on SIC basis\r\nAll applicable taxes', 'International airfare\r\nUAE visa charges\r\nTravel insurance\r\nPersonal expenses (shopping, tips, etc.)\r\nOptional tours not mentioned', '[{\"day\":\"1\",\"title\":\"Arrival in Dubai\",\"desc\":\"Arrive at Dubai International Airport, meet our representative, and transfer to your hotel. Check-in and relax.\\r\\n\",\"activities\":[\"Airport transfer\",\"Hotel check-in\"]},{\"day\":\"2\",\"title\":\"Dubai City Tour & Burj Khalifa\",\"desc\":\"Explore Dubai\\u2019s famous landmarks including Jumeirah Mosque, Palm Jumeirah, and Dubai Mall. Visit Burj Khalifa (124th Floor).\\r\\n\",\"activities\":[\"City tour\",\"Burj Khalifa visit\",\"Shopping\"]},{\"day\":\"3\",\"title\":\"Desert Safari with BBQ Dinner\",\"desc\":\"Enjoy an exciting desert safari with dune bashing, camel riding, and live entertainment followed by BBQ dinner.\",\"activities\":[\"Desert safari\",\"BBQ dinner\",\"Cultural shows\"]},{\"day\":\"4\",\"title\":\"Dhow Cruise Dinner\",\"desc\":\"Relax in the day and enjoy a Dhow Cruise dinner in the evening with music and city views.\\r\\n\",\"activities\":[\"Marina cruise\",\"Dinner\",\"Sightseeing\"]},{\"day\":\"5\",\"title\":\"Free Day \\/ Optional Tours\",\"desc\":\"Free day for shopping or optional tours like Abu Dhabi City Tour, Miracle Garden, or Theme Parks.\\r\\n\",\"activities\":[\"Leisure\",\"Optional sightseeing\"]},{\"day\":\"6\",\"title\":\"Departure\",\"desc\":\"After breakfast, check out and transfer to the airport for your return journey.\",\"activities\":[\"Breakfast\",\"Airport transfer\"]}]', 'Uploads/packages/dubai-holidays-package-featured-1765627670.png', '[{\"title\":\"Burj Khalifa Experience\",\"desc\":\"Visit the world\\u2019s tallest building and enjoy breathtaking panoramic views of Dubai city.\"},{\"title\":\"Desert Safari Adventure\",\"desc\":\"Experience dune bashing, camel rides, live entertainment, and a delicious BBQ dinner under the stars.\"},{\"title\":\"Dhow Cruise Dinner\",\"desc\":\"Enjoy a relaxing cruise with dinner and entertainment along Dubai Marina or Creek.\"}]', '[{\"name\":\"Dubai City\",\"details\":\"Iconic City \\u2022 Full-day Visit\",\"attractions\":[\"Burj Khalifa\",\"Dubai Mall\",\"Jumeirah Mosque\",\"Palm Jumeirah\",\"Atlantis Photo Stop\"]},{\"name\":\"Dubai Desert\",\"details\":\"Adventure Zone \\u2022 Evening Visit\",\"attractions\":[\"Desert Safari\",\"Dune Bashing\",\"BBQ Dinner\",\"Live Shows\"]},{\"name\":\"Dubai Marina\",\"details\":\"Luxury Waterfront \\u2022 Evening Visit\",\"attractions\":[\"Dhow Cruise\",\"Marina Skyline\",\"Dinner & Entertainment\"]}]', '[{\"path\":\"Uploads\\/packages\\/demo-tropical-paradise-adventure-gallery-0-1748414434.jpeg\",\"alt\":\"md5.jpeg\"},{\"path\":\"Uploads\\/packages\\/demo-tropical-paradise-adventure-gallery-1-1748414434.jpeg\",\"alt\":\"md4.jpeg\"},{\"path\":\"Uploads\\/packages\\/demo-tropical-paradise-adventure-gallery-2-1748414434.jpeg\",\"alt\":\"md3.jpeg\"},{\"path\":\"Uploads\\/packages\\/demo-tropical-paradise-adventure-gallery-3-1748414434.jpeg\",\"alt\":\"md2.jpeg\"},{\"path\":\"Uploads\\/packages\\/demo-tropical-paradise-adventure-gallery-4-1748414434.jpeg\",\"alt\":\"md1.jpeg\"},{\"path\":\"Uploads\\/packages\\/dubai-holidays-package-gallery-5-1765627670.png\",\"alt\":\"image (10).png\"},{\"path\":\"Uploads\\/packages\\/dubai-holidays-package-gallery-7-1765627670.png\",\"alt\":\"image (9).png\"},{\"path\":\"Uploads\\/packages\\/dubai-holidays-package-gallery-9-1765627670.png\",\"alt\":\"image (8).png\"},{\"path\":\"Uploads\\/packages\\/dubai-holidays-package-gallery-11-1765627670.png\",\"alt\":\"image (7).png\"},{\"path\":\"Uploads\\/packages\\/dubai-holidays-package-gallery-13-1765627670.png\",\"alt\":\"image (6).png\"}]', '[{\"name\":\"aaa\",\"date\":\"241641\",\"rating\":3,\"text\":\"SHDCSAKDJKFCBSDJFBJK\",\"image\":\"\"}]', 1, '2025-05-28 06:40:34', '2026-01-01 09:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `package_images`
--

CREATE TABLE `package_images` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `page_sliders`
--

CREATE TABLE `page_sliders` (
  `id` int(11) NOT NULL,
  `page_name` varchar(50) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_sliders`
--

INSERT INTO `page_sliders` (`id`, `page_name`, `image_url`, `created_at`) VALUES
(30, 'about', 'assets/images/sliders/1770913604_about.jpg', '2026-02-12 16:26:44'),
(31, 'packages', 'assets/images/sliders/1770913665_p.jpg', '2026-02-12 16:27:45'),
(32, 'contact', 'assets/images/sliders/1770913716_contact.jpg', '2026-02-12 16:28:36'),
(33, 'reviews', 'assets/images/sliders/1770913958_review.jpg', '2026-02-12 16:32:38');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_number` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `status`, `created_at`, `order_number`) VALUES
(10, 'Cruise Trips', 'Sail in style across seas and rivers, indulging in luxury at every wave.', 'lni lni-ship', 1, '2025-04-25 07:34:33', 0),
(11, 'Bachelor Party Tours', 'Celebrate the last fling before the ring in the most exciting destinations.', 'lni lni-map', 1, '2025-04-25 07:35:23', 0),
(12, 'Customized Tours', 'Tailor your journey your way — personalized itineraries made just for you.', 'lni lni-car-alt', 1, '2025-04-25 11:23:01', 0),
(13, 'Destination Weddings', 'Say \"I Do\" in the world’s most breathtaking locations, with every detail handled to perfection.', 'lni lni-plane', 1, '2025-04-25 11:23:28', 0),
(14, 'Car & Bus Rentals', 'Travel comfortably with our premium fleet, available for every group size.', 'lni lni-bus', 1, '2025-04-25 11:23:58', 0),
(15, 'Corporate Tours', 'Effortless business travel with class — from conferences to corporate retreats.', 'lni lni-train', 1, '2025-04-25 11:25:02', 0),
(16, 'Air Ticketing', 'Seamless flight bookings with the best routes and exclusive deals.', 'lni lni-plane', 1, '2025-05-09 10:37:41', 0),
(17, 'International Packages', 'Discover the globe with curated international escapes tailored for you.', 'lni lni-world', 1, '2025-05-09 10:38:05', 0),
(18, 'Hotel Booking', 'From boutique stays to grand resorts — luxury accommodation made easy.', 'lni lni-restaurant', 1, '2025-05-09 10:38:22', 0),
(19, 'Honeymoon Trips', 'Romantic getaways designed for love, luxury, and lasting memories.', 'lni lni-compass', 1, '2025-05-09 10:38:42', 0),
(20, 'Group Tours', 'Travel together, laugh together — seamless group experiences, perfectly planned.', 'lni lni-map-marker', 1, '2025-05-09 10:39:50', 0),
(21, 'Forex Assistance', 'Best exchange rates and hassle-free currency solutions for your trip.', 'lni lni-map-marker', 1, '2025-05-09 10:40:19', 0),
(23, 'Passport Application', 'Your travel documents, sorted — fast, easy, and stress-free.', 'lni lni-camera', 1, '2025-05-09 10:42:07', 0),
(24, 'NRI Specials', 'Exclusive packages designed for Non-Resident Indians seeking to reconnect.', 'lni lni-rocket', 1, '2025-05-09 10:42:24', 0),
(25, 'Music Festival Tours', 'Groove around the world with VIP access to the hottest music festivals.', 'lni lni-ticket', 1, '2025-05-09 10:44:17', 0),
(26, 'MICE (Meetings, Incentives, Conferences, Exhibitions)', 'Elevate your events with our luxury corporate travel solutions.', 'lni lni-taxi', 1, '2025-05-09 10:46:12', 0),
(27, 'Luxury Train Journeys', 'Experience royalty on rails with India’s finest luxury train adventures.', 'lni lni-train', 1, '2025-05-09 10:46:59', 0),
(28, 'Visa Application', 'Smooth, expert-assisted visa processing for every country.', 'lni lni-ticket', 1, '2025-05-09 10:47:26', 0),
(29, 'Travel Insurance', 'Comprehensive protection for your journeys — travel with peace of mind.', 'lni lni-car-alt', 1, '2025-05-09 10:47:52', 0),
(30, 'Student Trips', 'Educational meets exciting with our well-curated student travel programs.', 'lni lni-train', 1, '2025-05-09 10:48:37', 0),
(31, 'Senior Citizen Specials', 'Comfortable, leisurely trips crafted specially for senior travellers.', 'lni lni-bus', 1, '2025-05-09 10:49:04', 0),
(32, 'School Tours', 'Fun and educational school trips designed with safety and care.', 'lni lni-travel', 1, '2025-05-09 10:49:56', 0),
(33, 'Adventure Trips', 'Thrilling escapes for adrenaline lovers — from treks to safaris.', 'lni lni-compass', 1, '2025-05-09 10:50:13', 0),
(34, 'Dramatic Packages', 'Unique, themed tours for those who seek something truly different.', 'lni lni-car-alt', 1, '2025-05-09 10:50:39', 0);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(150) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `image`, `message`, `created_at`, `email`, `contact`) VALUES
(8, 'Dharmaraj', '6836a28ca2b98.png', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking .', '2025-04-30 04:23:23', NULL, NULL),
(11, 'Prachi Burate', NULL, 'test', '2025-12-17 17:47:54', 'prachiburate13@gmail.com', '7821947616'),
(13, 'Prachi Burate', NULL, 'test', '2025-12-17 17:53:02', 'prachiburate13@gmail.com', '7821947616'),
(14, 'Prachi Burate', NULL, 'test', '2025-12-17 17:53:10', 'prachiburate13@gmail.com', '7821947616'),
(15, 'Prachi Burate', NULL, 'test', '2025-12-17 17:56:28', 'prachiburate13@gmail.com', '7821947616'),
(16, 'Prachi Burate', NULL, 'test', '2025-12-17 17:59:21', 'test@gmail.com', '7686576677');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_section`
--
ALTER TABLE `hero_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_packages`
--
ALTER TABLE `home_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `package_images`
--
ALTER TABLE `package_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `page_sliders`
--
ALTER TABLE `page_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hero_section`
--
ALTER TABLE `hero_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `home_packages`
--
ALTER TABLE `home_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `package_images`
--
ALTER TABLE `package_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `page_sliders`
--
ALTER TABLE `page_sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `package_images`
--
ALTER TABLE `package_images`
  ADD CONSTRAINT `package_images_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
