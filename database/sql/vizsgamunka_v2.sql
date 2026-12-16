-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 25, 2026 at 12:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vizsgamunka`
--

-- --------------------------------------------------------

--
-- Table structure for table `dishes`
--

CREATE TABLE `dishes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `price` int(11) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  `dishTypeId` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dishes`
--

INSERT INTO `dishes` (`id`, `name`, `description`, `price`, `isActive`, `dishTypeId`, `created`, `modified`) VALUES
(1, 'Hideg erdei gyümölcsleves', 'Erdei gyümölcsökből készült hideg leves kevés nádcukorral és friss citromlével', 1500, 1, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(2, 'Nyári zöldséggazpacho', 'Paradicsomból kápia paprikából és uborkából készült frissítő hideg leves', 1700, 1, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(3, 'Babgulyás csésze', 'Fűszeres paradicsomos bablevesünk kisebb adagban', 1600, 1, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(4, 'Currys falafelgolyók', 'Csicseriborsóból készült falafelgolyók enyhén csípős currymártással', 2200, 1, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(5, 'Mezze tál teljes kiőrlésű pitával', 'Fermentált kesúsajtkrém hummusz és teljes kiőrlésű pita mediterrán stílusban', 2800, 1, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(6, 'Grillezett padlizsánkrém pirítóssal', 'Füstölt ízű grillezett padlizsánkrém frissen sült pirítóssal', 1900, 0, 1, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(7, 'Ázsiai gyömbéres tofuragu', 'Tofu gyömbérrel és zöldségekkel párolva jázminrizzsel tálalva', 4500, 1, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(8, 'Pad Thai', 'Rizstészta sült tofuval sárgarépával és lila hagymával ázsiai stílusban', 4500, 1, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(9, 'Rántott növényi sajt rizibizivel', 'Panírozott növényi sajt ropogósra sütve rizibizivel tálalva', 4950, 1, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(10, 'Serpenyős zöldséges bulgursaláta', 'Sült padlizsánnal és bulgurral készült meleg saláta', 4900, 1, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(11, 'Vegán brassói', 'Paradicsomos szójapörkölt sült burgonyával', 4950, 1, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(12, 'Nyári bowl tál', 'Sült tofu hüvelyesek és friss zöldségek egy tálban', 4950, 0, 2, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(13, 'Epres vegán tiramisu', 'Növényi mascarponéból készült tiramisu friss eperrel', 2700, 1, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(14, 'Somlói galuska (vegán)', 'Kakaós-diós piskóta réteges vaníliakrémmel vegán változatban', 2400, 1, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(15, 'Köles-túró gombóc málnával', 'Kölesből készült gombóc friss málnával és öntettel', 2400, 1, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(16, 'Vegán csokoládétorta szelet', 'Sűrű intenzív csokoládétorta növényi alapanyagokból', 2200, 1, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(17, 'Kókuszos-mangós puding', 'Chia magos kókusztejes puding friss mangóval', 1900, 1, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(18, 'Almás-fahéjas rétes', 'Vékony tésztában sült almás-fahéjas rétes vegán változatban', 2100, 0, 3, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(19, 'Házi citromos limonádé (5dl)', 'Frissen készített citromos limonádé', 1400, 1, 4, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(20, 'Gyömbéres limonádé (5dl)', 'Csípős gyömbérrel ízesített házi limonádé', 1600, 1, 4, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(22, 'Mangó smoothie', 'Mangó és kókusztej krémes turmixban', 1700, 1, 4, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(23, 'Jegestea erdei gyümölccsel', 'Erdei gyümölcsös jegestea jégkockával tálalva', 1500, 1, 4, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(24, 'Frissen facsart narancslé', '100%-ban frissen facsart narancslé', 1200, 0, 4, '2026-09-21 08:15:32', '2026-09-21 08:15:32'),
(26, 'Vöröslencse-kenyér padlizsánkrémmel', 'Házi fűszeres vöröslencse-kenyér füstölt padlizsánkrémmel', 1900, 0, 1, '2026-09-23 12:07:54', '2026-09-23 12:07:54'),
(28, 'Kerti zöldségleves', 'Kerti zöldségekből készült könnyű leves', 1400, 1, 1, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(29, 'Vöröslencse-kenyér padlizsánkrémmel', 'Házi fűszeres vöröslencse-kenyér füstölt padlizsánkrémmel', 1900, 1, 1, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(30, 'Vegán Spaghetti Carbonara', 'Durumtészta növényi tejszínes-csicserilisztes carbonara szósszal', 4400, 1, 2, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(31, 'Falafeltál pitával', 'Házi csicseriborsó-fasírtok zöldborsós hummusszal és pitával', 4400, 1, 2, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(32, 'Vegán sajttorta erdei gyümölccsel', 'Kesualapú sajttorta friss erdei gyümölcsökkel', 2500, 1, 3, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(33, 'Fahéjas almás pite', 'Ropogós tésztában sült fahéjas almatöltelék', 2000, 1, 3, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(34, 'Immunerősítő gyógytea', 'Kasvirággyökér hársvirág és lándzsás útifű keveréke', 900, 1, 4, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(35, 'Erdei gyümölcs tea', 'Hibiszkusz alma csipkebogyó és narancshéj', 900, 1, 4, '2026-09-25 09:56:46', '2026-09-25 09:56:46'),
(36, 'Cézársaláta (vegán)', 'Jégsaláta és római saláta fokhagymás krutonnal és sült tofuval', 3200, 1, 6, '2026-09-25 10:04:58', '2026-09-25 10:04:58');

-- --------------------------------------------------------

--
-- Table structure for table `dishtypes`
--

CREATE TABLE `dishtypes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dishtypes`
--

INSERT INTO `dishtypes` (`id`, `name`, `description`, `created`, `modified`) VALUES
(1, 'Előétel', 'Könnyű fogások az étkezés bevezetéseként', '2026-09-21 08:14:25', '2026-09-21 08:14:25'),
(2, 'Főétel', 'Bőséges laktató ételek a menü központi fogásaként', '2026-09-21 08:14:25', '2026-09-21 08:14:25'),
(3, 'Desszert', 'Édes lezárás az étkezés végére', '2026-09-21 08:14:25', '2026-09-21 08:14:25'),
(4, 'Ital', 'Alkoholmentes frissítők és forró italok', '2026-09-21 08:14:25', '2026-09-21 08:14:25'),
(6, 'Saláta', 'Friss saláták önálló fogásként vagy köretként', '2026-09-25 10:04:35', '2026-09-25 10:04:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dishtypes`
--
ALTER TABLE `dishtypes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dishes`
--
ALTER TABLE `dishes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `dishtypes`
--
ALTER TABLE `dishtypes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
