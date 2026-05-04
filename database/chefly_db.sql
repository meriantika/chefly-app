-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 04, 2026 at 02:34 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chefly_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Chinese'),
(2, 'Indonesian'),
(3, 'Japanese'),
(4, 'Italian'),
(5, 'American'),
(6, 'Mexican'),
(7, 'Thai'),
(8, 'Indian');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `recipe_id`, `user_name`, `created_at`) VALUES
(1, 0, 'Meri Antika', '2026-05-02 15:31:00'),
(2, 0, 'Guest', '2026-05-03 07:27:25'),
(3, 1, 'Fattah Syach', '2026-05-03 16:41:31'),
(5, 2, 'Rico Austin', '2026-05-03 23:40:30'),
(6, 5, 'Rico Austin', '2026-05-04 00:12:54'),
(7, 1, 'Rico Austin', '2026-05-04 00:32:02'),
(8, 2, 'Fattah Syach', '2026-05-04 01:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `level` varchar(50) DEFAULT NULL,
  `cooked` varchar(20) DEFAULT NULL,
  `ingredients` text,
  `directions` text,
  `prep_time` varchar(20) DEFAULT NULL,
  `cook_time` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `name`, `image`, `level`, `cooked`, `ingredients`, `directions`, `prep_time`, `cook_time`) VALUES
(1, 'Java corn with peanut sauce', '../assets/img/corn.jpg', 'Easy Cooking', '9.5 K', '2 ears of sweet corn, boiled and kernels removed\r\n2 tablespoons cooking oil\r\n3 cloves garlic, minced\r\n2 shallots, finely chopped\r\n3 tablespoons peanut butter (or ground roasted peanuts)\r\n1 tablespoon sweet soy sauce (kecap manis)\r\n1 teaspoon chili sauce (optional, for a spicy taste)\r\n1 teaspoon tamarind paste (optional, for a tangy flavor)\r\n100 ml water\r\nSalt to taste\r\nSugar to taste', 'First, prepare the corn by boiling it until tender, then carefully remove the kernels using a knife. Heat the cooking oil in a pan over medium heat, then sauté the minced garlic and finely chopped shallots until fragrant and slightly golden. Add the peanut butter (or ground roasted peanuts) into the pan, followed by water, and stir well until the sauce becomes smooth and slightly thick.\r\nNext, season the sauce by adding sweet soy sauce, chili sauce (if desired), tamarind paste, salt, and sugar. Stir continuously until all ingredients are well combined and the flavor is balanced. Finally, add the corn kernels into the peanut sauce, mix thoroughly, and cook for a few minutes until the corn is well coated and heated through. Serve warm for the best taste', '10 min ', '60 min'),
(2, 'Spaghetti Italian', '../assets/img/pasta.jpg', 'Easy Cooking', '7.5 K', '200 grams spaghetti\r\n2 tablespoons olive oil\r\n3 cloves garlic, minced\r\n1 small onion, finely chopped\r\n200 grams ground beef (optional)\r\n2 cups tomato sauce\r\n1 tablespoon tomato paste\r\n1 teaspoon dried oregano\r\n1 teaspoon dried basil\r\nSalt and black pepper to taste\r\n50 grams grated Parmesan cheese\r\nFresh basil leaves (optional, for garnish)', 'Boil the spaghetti in salted water according to package instructions until al dente, then drain and set aside. In a pan, heat olive oil over medium heat and sauté garlic and onion until fragrant. Add the ground beef (if using) and cook until browned, then stir in tomato sauce and tomato paste. Season with oregano, basil, salt, and black pepper, and let the sauce simmer for about 10–15 minutes until it thickens and develops flavor. Add the cooked spaghetti into the sauce, toss well until evenly coated, and cook for another 1–2 minutes. Serve hot, topped with grated Parmesan cheese and fresh basil leaves if desired.', '15 min', '20 min'),
(3, 'Sushi Japanese', '../assets/img/sushi.jpg', 'Expert Cooking', '6.9 K', '2 cups sushi rice\r\n2 ½ cups water\r\n3 tablespoons rice vinegar\r\n1 tablespoon sugar\r\n1 teaspoon salt\r\n4 sheets nori (seaweed)\r\n100 grams fresh salmon or tuna (sushi-grade)\r\n1 cucumber, cut into thin strips\r\n1 avocado, sliced\r\nSoy sauce, for serving\r\nPickled ginger (optional)\r\nWasabi (optional)', 'Rinse the sushi rice thoroughly until the water runs clear, then cook it with water using a rice cooker or pot. Once cooked, transfer the rice to a bowl and gently mix in rice vinegar, sugar, and salt while it is still warm, then let it cool to room temperature. Place a sheet of nori on a bamboo mat, spread an even layer of rice over it, and add your desired fillings such as fresh fish, cucumber, and avocado. Carefully roll the sushi using the mat, pressing gently to shape it into a firm roll, then slice into bite-sized pieces. Serve with soy sauce, pickled ginger, and wasabi as desired.', '10 min', '12 min'),
(4, 'Nasi Goreng', '../assets/img/nasigoreng.jpg', 'Easy Cooking', '9000', '2 cups cooked rice (preferably cold rice)\r\n2 tablespoons cooking oil\r\n2 cloves garlic, minced\r\n2 shallots, finely chopped\r\n1 egg\r\n100 grams chicken or shrimp (optional)\r\n2 tablespoons sweet soy sauce (kecap manis)\r\n1 teaspoon chili sauce (optional)\r\nSalt and pepper to taste\r\n1 green onion, sliced\r\nFried shallots (optional, for garnish)\r\nCucumber and tomato slices (optional, for serving)', 'Heat the oil in a pan over medium heat, then sauté garlic and shallots until fragrant. Add the chicken or shrimp (if using) and cook until done, then push everything to one side of the pan and scramble the egg on the other side. Add the cooked rice into the pan, mix well with the other ingredients, and season with sweet soy sauce, chili sauce, salt, and pepper. Stir-fry everything until evenly combined and heated through. Finally, add sliced green onions, mix briefly, and serve hot with fried shallots, cucumber, and tomato on the side.', '15 min', '20 min'),
(5, 'Wagyu Steak', '../assets/img/wagyu.jpg', 'Happy Cooking', '7000', '250–300 grams Wagyu beef steak\r\nSalt to taste\r\nBlack pepper to taste\r\n1 tablespoon olive oil\r\n2 tablespoons unsalted butter\r\n2 cloves garlic, crushed\r\n1 sprig fresh rosemary (optional)\r\n1 sprig fresh thyme (optional)', 'Bring the Wagyu steak to room temperature before cooking, then season both sides generously with salt and black pepper. Heat a pan over medium-high heat and add olive oil. Once hot, sear the steak for about 2–3 minutes on each side (depending on thickness and desired doneness) until a rich, golden crust forms. Reduce the heat, add butter, garlic, and herbs, then baste the steak by spooning the melted butter over it for extra flavor. Remove the steak from the pan and let it rest for 5 minutes before slicing to retain its juices. Serve warm for the best taste and texture.', '10 min', '16 min'),
(6, 'Sukiyaki Shabu Deluxe', '../assets/img/shabu.jpg', 'Expert Cooking', '5000', '200–300 grams thinly sliced beef (Wagyu or regular beef)\r\n4 cups dashi broth\r\n2 tablespoons soy sauce\r\n1 tablespoon sugar\r\n1 tablespoon mirin\r\n1 tablespoon cooking oil or butter\r\n1 pack tofu, cut into cubes\r\n1 cup napa cabbage, chopped\r\n1 cup enoki mushrooms\r\n1 cup shiitake mushrooms\r\n1 green onion, cut into pieces\r\n1 pack shirataki noodles (optional)\r\n1 egg (optional, for dipping – sukiyaki style)', 'Prepare the broth by heating dashi in a pot, then add soy sauce, sugar, and mirin, stirring until well combined. Arrange the beef slices, tofu, vegetables, and noodles on a serving plate. Heat a shallow pan or hot pot over medium heat, add a little oil or butter, and lightly sear the beef slices for a few seconds to enhance flavor. Pour in the prepared broth, then gradually add tofu, vegetables, mushrooms, and noodles, allowing them to cook gently in the simmering broth.\r\nOnce everything is cooked, dip the beef and other ingredients into the broth before eating. For a more authentic sukiyaki experience, you can dip the cooked beef into a beaten raw egg before consuming. Serve hot and enjoy communally for a rich and comforting dining experience.', '5 min', '10 min');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `rating` tinyint NOT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `recipe_id`, `user_id`, `user_name`, `rating`, `comment`, `created_at`) VALUES
(1, 1, NULL, 'Anastasia Elena', 5, 'Thanks for this amazing stuff! My family really like it!', '2026-05-02 09:54:33'),
(2, 1, NULL, 'Angelin Safa', 4, 'After watching this tutorial I can serve better food now', '2026-05-02 09:54:33'),
(3, 1, NULL, 'Defry', 5, 'Mantap banget, gampang diikuti dan enak!', '2026-05-02 09:54:33'),
(4, 1, NULL, 'Chef Boy', 3, 'Lumayan sih, tapi bisa lebih baik lagi', '2026-05-02 09:54:33'),
(5, 1, NULL, 'Food Lover', 5, 'Perfect recipe! Recommended!', '2026-05-02 09:54:33'),
(6, 1, NULL, 'Meri Antika', 5, 'Java Corn with Peanut Sauce adalah hidangan sederhana namun kaya rasa yang memadukan manisnya jagung dengan gurih dan legitnya saus kacang khas Indonesia. Tekstur jagung yang lembut berpadu sempurna dengan saus kacang yang kental, menciptakan sensasi rasa yang seimbang antara manis, asin, dan sedikit pedas. Aroma kacang yang khas juga menambah daya tarik tersendiri, membuat hidangan ini cocok dinikmati sebagai camilan maupun makanan pendamping. Selain lezat, menu ini juga cukup mengenyangkan dan memberikan nuansa tradisional yang hangat di setiap suapan.', '2026-05-02 10:08:54'),
(7, 1, NULL, 'Meri Antika', 4, 'Resep Spaghetti ini menawarkan perpaduan rasa yang lezat dan mudah diikuti, cocok untuk pemula maupun yang sudah terbiasa memasak. Tekstur pasta yang kenyal berpadu dengan saus yang kaya, baik itu berbasis tomat, krim, atau bumbu sederhana, menciptakan hidangan yang menggugah selera. Proses pembuatannya juga cukup praktis dengan bahan yang mudah ditemukan, sehingga ideal untuk menu sehari-hari maupun sajian spesial. Dengan penyesuaian bumbu sesuai selera, resep ini bisa menjadi favorit keluarga karena menghadirkan cita rasa khas Italia yang tetap fleksibel dan memuaskan.', '2026-05-02 12:06:38'),
(8, 1, NULL, 'Fattah Syach', 4, 'i like this video verry detail', '2026-05-03 15:49:04'),
(9, 4, NULL, 'Rico Austin', 5, 'A recipe for Nasi Goreng is simple, practical, and perfect for everyday cooking, as it uses easy-to-find ingredients and a quick cooking process.', '2026-05-04 00:38:27'),
(10, 5, NULL, 'Rico Austin', 4, 'A recipe for Steak is a great example of how simple techniques can produce rich and satisfying results. With just a few key ingredients like quality beef, salt, pepper, and butter, the recipe focuses on enhancing the natural flavor of the meat rather than overpowering it.', '2026-05-04 00:44:32'),
(11, 6, NULL, 'Rico Austin', 5, 'A recipe for Sukiyaki Shabu Deluxe offers a rich and interactive dining experience that goes beyond typical cooking', '2026-05-04 00:46:26'),
(12, 6, NULL, 'Rico Austin', 5, 'A recipe for Sukiyaki Shabu Deluxe offers a rich and interactive dining experience that goes beyond typical cooking', '2026-05-04 00:46:42'),
(13, 5, NULL, 'Fattah Syach', 5, 'What makes a steak recipe truly appealing is its elegance and versatility. It can be prepared quickly yet still feel like a premium dish, suitable for both casual meals and special occasions.', '2026-05-04 00:59:07'),
(14, 2, NULL, 'Fattah Syach', 5, 'A recipe for Spaghetti is a perfect balance of simplicity and rich flavor, making it a favorite in many kitchens. The ingredients are easy to find, and the cooking process is straightforward, allowing even beginners to achieve a delicious result.', '2026-05-04 01:08:07'),
(15, 1, NULL, 'Rico Austin', 4, 'A recipe for Java Corn with Peanut Sauce is a simple yet flavorful dish that highlights the natural sweetness of corn combined with the rich, savory taste of peanut sauces', '2026-05-04 01:46:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) DEFAULT '0',
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expired` datetime DEFAULT NULL,
  `favorite_cuisine` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `is_verified`, `otp_code`, `otp_expired`, `favorite_cuisine`) VALUES
(1, 'Meri Antika', 'meriantika003@gmail.com', '$2y$10$Syi7Chaof7j/NI9dnzdm/e8Gj3iuMG3db4UlHj2IHLjBVJ/SVQ9nm', '2026-05-02 06:34:15', 0, NULL, NULL, 'Chinese,Italian'),
(2, 'Lilis  Suryani', 'lilissuryani@gmail.com', '$2y$10$q.SraKYHf92tNo1KtvalqONu0bWtMp/4Fz2/qF4hoAwhmuK4Uw2He', '2026-05-02 07:50:59', 0, '645103', '2026-05-02 08:33:06', NULL),
(7, 'Defry', 'defry@gmail.com', '$2y$10$examplehash', '2026-05-02 09:54:03', 1, NULL, NULL, NULL),
(8, 'Anastasia Elena', 'ana@gmail.com', '$2y$10$examplehash', '2026-05-02 09:54:03', 1, NULL, NULL, NULL),
(9, 'Angelin Safa', 'safa@gmail.com', '$2y$10$examplehash', '2026-05-02 09:54:03', 1, NULL, NULL, NULL),
(10, 'Antika Meri', 'antikameri293@gmail.com', '$2y$10$AVAWyaOCDOYENabFBzi7KevFkDS/fnGc4nxR8xSZbOEx3IpmHR99i', '2026-05-03 10:01:45', 0, '822899', '2026-05-03 10:06:45', NULL),
(17, 'Ramadhan  Ridho', 'ramadanrido@gmail.com', '$2y$10$JDjygQd6RliFOQk4ea18Oesauqkrqfn0tC4gPxmmXqBvZg2ri4c1G', '2026-05-03 10:20:41', 0, '657565', '2026-05-03 10:25:41', NULL),
(21, 'Sabella Aurellia', 'bellasabel@gmail.com', '$2y$10$Al5Omb1WgU7lvOXGNOvv2OOmNBqgCiCn3XwV.7rf/mpJQmmw6neb6', '2026-05-03 12:08:39', 1, NULL, NULL, NULL),
(22, 'Anabel Anisa', 'anabelanisa@gmail.com', '$2y$10$8/GAunGg4a2R7QmHpCWhf.RKih6u.9.hGuGvInhei.IUQO78RTbaa', '2026-05-03 12:14:18', 1, NULL, NULL, ''),
(23, 'Fattah Syach', 'fattahsyach@gmail.com', '$2y$10$FOOKecI/GgFGVLKjiM/4tuvAzfc4q1I8hBBu79CMNNeZng2J.9qN6', '2026-05-03 12:42:28', 1, NULL, NULL, ''),
(24, 'Rico Austin', 'ricoaustin@gmail.com', '$2y$10$x8yv2bQn2.UvHlvOJz7hGOCz/ZvmtrxehFVT79cLz3MJ3oIZdb09e', '2026-05-03 22:21:42', 1, NULL, NULL, ''),
(25, 'Aisha Hafizah', 'aishahafiza@gmail.com', '$2y$10$mO9f3oFniRp8ZFTO6By9QeurZvYO7ZuC1UqnV6dRsd9OYI94ExeKu', '2026-05-03 22:37:28', 0, '333674', '2026-05-03 22:42:28', NULL),
(28, 'Lela Azizah', 'lelaazizah@gmail.com', '$2y$10$e/G.T/STl9fNlG9j/wiYq.Lz3K/4xSPNJha0rgFN0OYXIm7BUCbsK', '2026-05-04 01:15:50', 0, '291116', '2026-05-04 01:20:50', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
