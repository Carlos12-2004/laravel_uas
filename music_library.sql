-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2025 at 01:48 AM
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
-- Database: `music_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`id`, `name`) VALUES
(39, 'AC/DC'),
(22, 'Adrian Adioetomo'),
(26, 'Amtenar'),
(32, 'Anjing Dub'),
(2, 'Bernadya'),
(34, 'Bravesboy'),
(36, 'Casey Edward'),
(11, 'Chrisye'),
(10, 'Cupido'),
(12, 'Dewa 19'),
(27, 'Dhyo Haw'),
(20, 'Ella Fitzgerald'),
(37, 'Fall Out Boy'),
(3, 'For Revenge'),
(16, 'Frank Sinatra'),
(21, 'Gugun Blues Shelter'),
(42, 'Guns n Roses'),
(23, 'Herry Firmansyah'),
(15, 'Isyana Sarasvati'),
(24, 'Jamphe Jonshon'),
(4, 'Jaz'),
(19, 'Jerome Kern & Oscar Hammerstein II'),
(5, 'Juicy Luicy'),
(30, 'King Masmus'),
(43, 'Linkin Park'),
(1, 'Mahalini'),
(41, 'Metallica'),
(31, 'Momonon'),
(25, 'Monkey Boots'),
(38, 'My Chemical Romance'),
(17, 'Nat King Cole'),
(18, 'Nina Simone'),
(7, 'One Direction'),
(29, 'Ousyah Band'),
(8, 'Pamungkas'),
(35, 'Rammstein'),
(33, 'Shaggy Dog'),
(13, 'Sheila On 7'),
(6, 'SZA'),
(9, 'Taylor Swift'),
(40, 'The Rolling Stones'),
(28, 'Tony Q Rastafara'),
(14, 'Vina Panduwinata');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(3, 'Blues'),
(2, 'Jazz'),
(1, 'Pop'),
(4, 'Reggae'),
(5, 'Rock');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`id`, `title`, `artist_id`, `genre_id`) VALUES
(1, 'Bawa Dia Kembali', 1, 1),
(2, 'Satu Bulan', 2, 1),
(3, 'Serana', 3, 1),
(4, 'Bersamamu', 4, 1),
(5, 'Lantas', 5, 1),
(6, 'Kill Bill', 6, 1),
(7, 'Night Changes', 7, 1),
(8, 'To The Bone', 8, 1),
(9, 'Style', 9, 1),
(10, 'I\'m Good', 10, 1),
(11, 'Kisah Kasih di Sekolah', 11, 2),
(12, 'Pupus', 12, 2),
(13, 'Sephia', 13, 2),
(14, 'Aku Cinta Padamu', 14, 2),
(15, 'Kau Adalah', 15, 2),
(16, 'Fly Me to the Moon', 16, 2),
(17, 'When I Fall in Love', 17, 2),
(18, 'I Wish I Knew How It Would Feel to Be Free', 18, 2),
(19, 'All the Things You Are', 19, 2),
(20, 'Black Coffee', 20, 2),
(21, 'Jangan Berkata dalam Hati', 21, 3),
(22, 'Hitam Membiru', 21, 3),
(23, 'Bermain Cinta', 21, 3),
(24, 'Tegangan Tinggi', 22, 3),
(25, 'Sekujur Tak Peduli', 22, 3),
(26, 'Gadis Gerilya', 22, 3),
(27, 'Glassesman Blues', 23, 3),
(28, 'Jobless Blues', 23, 3),
(29, 'Diam - Diam Saja', 24, 3),
(30, 'Coffee Blues Jogjaku', 24, 3),
(31, 'Indah pada Waktunya', 25, 4),
(32, 'Kau dan Warnamu', 26, 4),
(33, 'Ada Aku di Sini', 27, 4),
(34, 'Dont Worry', 28, 4),
(35, 'Rumpun di Sini', 29, 4),
(36, 'Vegan Vegetarian', 30, 4),
(37, 'Kopi Hitam Kupu-Kupu', 31, 4),
(38, 'Gembira', 32, 4),
(39, 'Kembali Berdansa', 33, 4),
(40, 'Putuskan Saja Pacarmu', 34, 4),
(41, 'Sonne', 35, 5),
(42, 'Bury The Light', 36, 5),
(43, 'Centuries', 37, 5),
(44, 'Teenagers', 38, 5),
(45, 'Welcome to Black Parade', 38, 5),
(47, 'Paint it Black', 40, 5),
(48, 'Enter Sandman', 41, 5),
(49, 'Sweet Child O\'Mine', 42, 5),
(50, 'Numb', 43, 5),
(59, 'Highway to Hell', 39, 5),
(71, 'Back In Black', 39, 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `level`, `updated_at`, `created_at`) VALUES
(2, 'admin', '$2y$10$dUtml7pDbvdVByQhII1X/evniFMK/gszeVO/EUCUhwW/AyxZfRpaC', 'Dustin', 'admin', '2024-12-27 05:52:52', '2024-12-27 05:52:52'),
(3, 'superadmin', '$2y$10$xIiqvYwu38pWBsTT8DPgreUJuheAKkLOhnOzfHWzM8b.Md8rtGcZG', 'Sate', 'superadmin', '2024-12-31 07:47:35', '2024-12-31 07:47:35'),
(4, 'rusdi', '$2y$10$07WnGsQxWStzhIDktCNGPOfgwhSRK5MkQoWLd6fClQR6O6oDfAmP.', 'fuad ngawi', 'user', '2025-01-01 06:36:45', '2025-01-01 06:36:45'),
(5, 'amba', '$2y$10$CpKkG45Yw2zYlXcLtfkTF.abGuxFxv2NeanEzK8NK6U2EgfkGK5cC', 'bejo', 'superadmin', '2025-01-02 21:59:10', '2025-01-02 21:58:10'),
(6, 'user', '$2y$10$q9cX0Dm2kCwl86zIgWMM9evk/VuV0DsGiVYGWDhKvDqWh3w7jnogC', 'lontong sate', 'user', '2025-01-06 17:46:58', '2025-01-06 17:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `youtube_links`
--

CREATE TABLE `youtube_links` (
  `id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `youtube_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `youtube_links`
--

INSERT INTO `youtube_links` (`id`, `song_id`, `youtube_url`) VALUES
(1, 1, 'https://youtu.be/dq2i49uwEJg?si=pUVopmjnuBBC5E_C'),
(2, 2, 'https://youtu.be/yjnSX_iUFVo?si=YbXE-MCIvz9ksSl5'),
(3, 3, 'https://youtu.be/bGsMkd8qHWI?si=SxCzWp7GwiQHuyfX'),
(4, 4, 'https://youtu.be/D-VytLhH-KE?si=0L-coq-AstoWXA7_'),
(5, 5, 'https://youtu.be/ba-XAIskH_g?si=fHGLRRXKvZA6LqWX'),
(6, 6, 'https://youtu.be/SQnc1QibapQ?si=-iQ0LlTUXnid9Ofk'),
(7, 7, 'https://youtu.be/syFZfO_wfMQ?si=Q7CokpH-KkHcGKue'),
(8, 8, 'https://youtu.be/oIYWenB637c?si=JfFNgpZw6WwjFKOt'),
(9, 9, 'https://youtu.be/-CmadmM5cOk?si=kawNJzJq1Y_F4d6h'),
(10, 10, 'https://youtu.be/GdL4atSOsAc?si=9mBiena6zQF-0H-J'),
(11, 11, 'https://youtu.be/uWbnSFWH3kA?si=BuiYeI4lG8IYOHcB'),
(12, 12, 'https://youtu.be/VQ-qjEV1m6M?si=AUCoreBfM6OdOAo6'),
(13, 13, 'https://youtu.be/4tAg2H7tqD0?si=DAjUd5WG3LkxYsxt'),
(14, 14, 'https://youtu.be/oKPuX6S1qCw?si=5KyrNkuwOdlQvfhr'),
(15, 15, 'https://youtu.be/-Cu0ihE490s?si=9vHkwUeVMTN_VnkL'),
(16, 16, 'https://youtu.be/Cd_THG241GA?si=-ICgY77_9ow4V3Ly'),
(17, 17, 'https://youtu.be/RL3Wg1aXa-0?si=dqZeBj5LZoBvPnkR'),
(18, 18, 'https://youtu.be/inNBpizpZkE?si=6LTdB-IKovJddTIu'),
(19, 19, 'https://youtu.be/UL8vvyw4YQY?si=W8mF4z-97Bs2OzOz'),
(20, 20, 'https://youtu.be/denimh54jk4?si=mJZp7_ezQ9o6f5bq'),
(21, 21, 'https://youtu.be/QismG0gzhoU?si=eJOutMgAdLhyFlZr'),
(22, 22, 'https://youtu.be/qdUsg1Y1BZg?si=u6Z1_gdhjpdz5_mj'),
(23, 23, 'https://youtu.be/8zRdbmuFJSA?si=IlEysliyL9mMJxrL'),
(24, 24, 'https://youtu.be/V-UtfDbJbic?si=_-Rouy_eRvb9KtMb'),
(25, 25, 'https://youtu.be/_-TISew1L5Q?si=HnywgmpqIx74yOLV'),
(26, 26, 'https://youtu.be/EJZy_Ii72Q0?si=27R8oI8aUoDJ5s0J'),
(27, 27, 'https://youtu.be/3xkk_VCyOhI?si=WUyesUOZgc2xumTs'),
(28, 28, 'https://youtu.be/9rDPb8Mekhk?si=hfJOO4rFeR46k4h7'),
(29, 29, 'https://youtu.be/O8KeiTh2MeQ?si=OVHXMFEYC4rpV2ET'),
(30, 30, 'https://youtu.be/tgyGiA1M73I?si=ko3ItJlXy_mU50ld'),
(31, 31, 'https://youtu.be/MA-FotBqpKo'),
(32, 32, 'https://youtu.be/oSetspxbi7I'),
(33, 33, 'https://youtu.be/Yikl044w8d0'),
(34, 34, 'https://youtu.be/Q9Mv0NVZR08'),
(35, 35, 'https://youtu.be/6tstWu6ciik'),
(36, 36, 'https://youtu.be/S2opSI9wMd8?si=gSANwuDJqNdvJesI'),
(37, 37, 'https://youtu.be/-TAaGB0oQ68?si=oZbzHqrD7T5TJ4Fh'),
(38, 38, 'https://youtu.be/vFpBg5xOxq0?si=Dn3j7F88DwgBfGCa'),
(39, 39, 'https://youtu.be/QJfzzFaPWoc?si=9kJUWtaFBYw24aTd'),
(40, 40, 'https://youtu.be/5cw1VBC7EQE?si=jXBNeuF9SzwQMeKN'),
(41, 41, 'https://youtu.be/v7GMG1aLyPw?feature=shared'),
(42, 42, 'https://youtu.be/pvy9km7g6fw?feature=shared'),
(43, 43, 'https://youtu.be/LBr7kECsjcQ?feature=shared'),
(44, 44, 'https://youtu.be/k6EQAOmJrbw?feature=shared'),
(45, 45, 'https://youtu.be/RRKJiM9Njr8?feature=shared'),
(47, 47, 'https://youtu.be/O4irXQhgMqg?feature=shared'),
(48, 48, 'https://youtu.be/CD-E-LDc384?feature=shared'),
(49, 49, 'https://youtu.be/1w7OgIMMRc4?feature=shared'),
(50, 50, 'https://youtu.be/kXYiU_JCYtU?feature=shared'),
(57, 59, 'https://youtu.be/l482T0yNkeo?si=OCkiIJI31kL5LwRA'),
(69, 71, 'https://youtu.be/pAgnJDJN4VA?si=RsaRWDCVPEXvzjOf');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `artist_id` (`artist_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `youtube_links`
--
ALTER TABLE `youtube_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `song_id` (`song_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `youtube_links`
--
ALTER TABLE `youtube_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_ibfk_1` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `songs_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `youtube_links`
--
ALTER TABLE `youtube_links`
  ADD CONSTRAINT `youtube_links_ibfk_1` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
