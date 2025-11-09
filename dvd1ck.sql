-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Lis 10, 2025 at 12:11 AM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dvd1ck`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `aktorzy`
--

CREATE TABLE `aktorzy` (
  `id` int(11) NOT NULL,
  `imie_i_nazwisko` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `aktorzy`
--

INSERT INTO `aktorzy` (`id`, `imie_i_nazwisko`) VALUES
(1, 'Tom Hanks'),
(2, 'Robin Wright'),
(3, 'Tim Robbins'),
(4, 'Morgan Freeman'),
(5, 'John Travolta'),
(6, 'Samuel L. Jackson'),
(7, 'Marlon Brando'),
(8, 'Al Pacino'),
(9, 'Christian Bale'),
(10, 'Heath Ledger'),
(11, 'Liam Neeson'),
(12, 'Ralph Fiennes'),
(13, 'Leonardo DiCaprio'),
(14, 'Joseph Gordon-Levitt'),
(15, 'Brad Pitt'),
(16, 'Edward Norton'),
(17, 'Keanu Reeves'),
(18, 'Laurence Fishburne'),
(19, 'Robert De Niro'),
(20, 'Ray Liotta'),
(21, 'Jodie Foster'),
(22, 'Anthony Hopkins'),
(23, 'Matt Damon'),
(24, 'Russell Crowe'),
(25, 'Joaquin Phoenix'),
(26, 'Elijah Wood'),
(27, 'Ian McKellen'),
(28, 'Matthew McConaughey'),
(29, 'Anne Hathaway'),
(30, 'Song Kang-ho'),
(31, 'Lee Sun-kyun'),
(32, 'Robert Downey Jr.'),
(33, 'Chris Evans'),
(35, 'Frank Boggie Bomb'),
(36, 'Skipper Nyga'),
(37, 'Kebun Actimel'),
(38, 'Sebubian Fagot'),
(39, 'Lukas Storm'),
(40, 'Tobias Bamber'),
(41, 'Margot Robbie'),
(42, 'Jonah Hill'),
(44, 'Barkhad Abdi'),
(45, 'Maciej Dupsko'),
(46, 'Christoph Waltz');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `aktorzy_filmy`
--

CREATE TABLE `aktorzy_filmy` (
  `id_aktor` int(11) NOT NULL,
  `id_film` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `aktorzy_filmy`
--

INSERT INTO `aktorzy_filmy` (`id_aktor`, `id_film`) VALUES
(1, 1),
(1, 12),
(1, 13),
(1, 28),
(1, 53),
(1, 66),
(2, 1),
(3, 2),
(4, 2),
(4, 13),
(5, 3),
(6, 3),
(7, 4),
(8, 4),
(9, 5),
(10, 5),
(11, 6),
(12, 6),
(13, 7),
(13, 16),
(13, 28),
(13, 52),
(14, 7),
(15, 8),
(15, 68),
(16, 8),
(17, 9),
(18, 9),
(19, 10),
(19, 19),
(20, 10),
(21, 11),
(22, 11),
(23, 12),
(23, 16),
(24, 14),
(25, 14),
(25, 19),
(26, 15),
(27, 15),
(28, 17),
(28, 52),
(29, 17),
(30, 18),
(31, 18),
(35, 30),
(35, 32),
(35, 33),
(35, 51),
(36, 30),
(36, 32),
(36, 33),
(36, 51),
(37, 30),
(37, 32),
(37, 33),
(37, 51),
(38, 30),
(38, 32),
(38, 33),
(38, 51),
(39, 30),
(39, 32),
(39, 33),
(39, 51),
(40, 30),
(40, 32),
(40, 33),
(40, 51),
(41, 52),
(42, 52),
(44, 53),
(44, 66),
(45, 51),
(46, 68);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `filmy`
--

CREATE TABLE `filmy` (
  `id` int(11) NOT NULL,
  `tytul` varchar(100) DEFAULT NULL,
  `id_gatunek` int(11) DEFAULT NULL,
  `rok_produkcji` int(11) DEFAULT NULL,
  `rezyser` varchar(100) DEFAULT NULL,
  `czas_trwania` int(11) DEFAULT NULL,
  `opis` text DEFAULT NULL,
  `jezyk` varchar(50) DEFAULT NULL,
  `dostepnosc` int(11) DEFAULT 10,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `filmy`
--

INSERT INTO `filmy` (`id`, `tytul`, `id_gatunek`, `rok_produkcji`, `rezyser`, `czas_trwania`, `opis`, `jezyk`, `dostepnosc`, `data_dodania`) VALUES
(1, 'Forrest Gump', 1, 1994, 'Robert Zemeckis', 143, 'Historia życia mężczyzny, który przez przypadek staje się bezpośrednim świadkiem najważniejszych wydarzeń w USA.', 'Angielski', 0, '2025-03-14 11:10:57'),
(2, 'The Shawshank Redemption', 1, 1994, 'Frank Darabont', 142, 'Dwóch więźniów nawiązuje przyjaźń w trakcie odsiadywania wyroku w więzieniu Shawshank.', 'Angielski', 1, '2025-03-14 11:10:57'),
(3, 'Pulp Fiction', 2, 1994, 'Quentin Tarantino', 154, 'Pełna napięcia i czarnego humoru opowieść o przestępczym półświatku Los Angeles', 'Angielski', 2, '2025-03-14 11:10:57'),
(4, 'The Godfather', 2, 1972, 'Francis Ford Coppola', 175, 'Saga o mafijnej rodzinie Corleone, której patriarcha przekazuje władzę swojemu synowi.', 'Angielski', 0, '2025-03-14 11:10:57'),
(5, 'The Dark Knight', 3, 2008, 'Christopher Nolan', 152, 'Batman walczy z Jokerem, który sieje chaos w Gotham City.', 'Angielski', 1, '2025-03-14 11:10:57'),
(6, 'Schindler\'s List', 1, 1993, 'Steven Spielberg', 195, 'Historia Oskara Schindlera, który uratował życie ponad tysiąca Żydów podczas Holocaustu.', 'Angielski', 1, '2025-03-14 11:10:57'),
(7, 'Inception', 4, 2010, 'Christopher Nolan', 148, 'Złodziej, który kradnie tajemnice korporacyjne za pomocą technologii snów, otrzymuje zadanie zasiania pomysłu w umyśle.', 'Angielski', 1, '2025-03-14 11:10:57'),
(8, 'Fight Club', 1, 1999, 'David Fincher', 139, 'Mężczyzna cierpiący na bezsenność zakłada undergroundowy klub walki z charyzmatycznym Tylerem Durdenem.', 'Angielski', 1, '2025-03-14 11:10:57'),
(9, 'The Matrix', 4, 1999, 'The Wachowskis', 136, 'Haker komputerowy Neo odkrywa, że rzeczywistość, w której żyje, jest symulacją.', 'Angielski', 1, '2025-03-14 11:10:57'),
(10, 'Goodfellas', 2, 1990, 'Martin Scorsese', 146, 'Historia Henry’ego Hilla i jego życia w mafii, od młodości po upadek.', 'Angielski', 1, '2025-03-14 11:10:57'),
(11, 'The Silence of the Lambs', 5, 1991, 'Jonathan Demme', 118, 'Młoda agentka FBI współpracuje z uwięzionym kanibalem, aby złapać seryjnego mordercę.', 'Angielski', 1, '2025-03-14 11:10:57'),
(12, 'Saving Private Ryan', 6, 1998, 'Steven Spielberg', 169, 'Grupa żołnierzy wyrusza na misję odnalezienia ostatniego żyjącego brata z rodziny Ryanów podczas II wojny światowej.', 'Angielski', 1, '2025-03-14 11:10:57'),
(13, 'The Green Mile', 1, 1999, 'Frank Darabont', 189, 'Strażnik więzienny odkrywa, że skazany na śmierć więzień ma nadprzyrodzone zdolności.', 'Angielski', 1, '2025-03-14 11:10:57'),
(14, 'Gladiator', 3, 2000, 'Ridley Scott', 155, 'Rzymski generał Maximus zostaje gladiatorem, aby pomścić śmierć swojej rodziny.', 'Angielski', 1, '2025-03-14 11:10:57'),
(15, 'The Lord of the Rings: The Fellowship of the Ring', 7, 2001, 'Peter Jackson', 178, 'Hobbit Frodo wyrusza w podróż, aby zniszczyć potężny pierścień.', 'Angielski', 1, '2025-03-14 11:10:57'),
(16, 'The Departed', 2, 2006, 'Martin Scorsese', 151, 'Policjant pod przykrywką infiltruje irlandzką mafię, podczas gdy mafijny informator działa w policji.', 'Angielski', 1, '2025-03-14 11:10:57'),
(17, 'Interstellar', 4, 2014, 'Christopher Nolan', 169, 'Grupa naukowców wyrusza w podróż przez tunel czasoprzestrzenny w poszukiwaniu nowego domu dla ludzkości.', 'Angielski', 1, '2025-03-14 11:10:57'),
(18, 'Parasite', 8, 2019, 'Bong Joon-ho', 132, 'Uboga rodzina infiltruje bogate gospodarstwo domowe, co prowadzi do nieoczekiwanych konsekwencji.', 'Koreański', 1, '2025-03-14 11:10:57'),
(19, 'Joker', 1, 2019, 'Todd Phillips', 122, 'Historia Arthura Flecka, komika, który popada w szaleństwo i staje się Jokerem.', 'Angielski', 1, '2025-03-14 11:10:57'),
(28, 'Catch me if you can', 2, 2003, 'Stevan Spielberg', 141, 'Wciągająca historia Franka Abagnale’a Jr., genialnego oszusta, który w latach 60. podrabia czeki i wciela się w role pilota, lekarza oraz prawnika, by uniknąć schwytania. Agent FBI Carl Hanratty, zdeterminowany, by go złapać, prowadzi nieustępliwą pogoń, odkrywając kolejne warstwy sprytu młodego przestępcy.', 'angielski', 1, '2025-04-20 20:44:12'),
(52, 'The Wolf of Wall Street', 8, 2013, 'Martin Scorsese', 179, 'Zrealizowana z rozmachem i poczuciem humoru, urzekająca blichtrem, a jednak gorzka opowieść o człowieku, który zawsze chciał więcej, a dostał to na co zasłużył.', 'Angielski', 1, '2025-04-26 21:59:49'),
(66, 'Kapitan Philips', 3, 2013, 'Paul Greengrass', 134, 'Rok 2009. Dowodzony przez Richarda Phillipsa kontenerowiec MV Maersk Alabama zostaje porwany przez somalijskich piratów. Kapitan podejmuje walkę o ocalenie swojej załogi.', 'Angielski', 10, '2025-11-09 16:32:27'),
(68, 'Inglorious Basterds', 1, 2009, 'Quentin Tarantino', 153, 'W okupowanej przez nazistów Francji oddział złożony z Amerykanów żydowskiego pochodzenia planuje zamach na Hitlera.', 'angielski', 10, '2025-11-09 22:43:51');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `gatunek`
--

CREATE TABLE `gatunek` (
  `id` int(11) NOT NULL,
  `gatunek` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `gatunek`
--

INSERT INTO `gatunek` (`id`, `gatunek`) VALUES
(1, 'Dramat'),
(2, 'Kryminał'),
(3, 'Akcja'),
(4, 'Sci-Fi'),
(5, 'Thriller'),
(6, 'Wojenny'),
(7, 'Fantasy'),
(8, 'Komedia');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `koszyk`
--

CREATE TABLE `koszyk` (
  `id_user` int(11) DEFAULT NULL,
  `id_film` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `koszyk`
--

INSERT INTO `koszyk` (`id_user`, `id_film`) VALUES
(55, 11),
(37, 33);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `rezyserowie`
--

CREATE TABLE `rezyserowie` (
  `id` int(11) NOT NULL,
  `imie` varchar(100) NOT NULL,
  `nazwisko` varchar(100) NOT NULL,
  `sciezka_rezyserowie` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `rezyserowie`
--

INSERT INTO `rezyserowie` (`id`, `imie`, `nazwisko`, `sciezka_rezyserowie`) VALUES
(1, 'Steven', 'Spielberg', 'rezyserowie/Steven_Spielberg.jpeg'),
(2, 'Christopher', 'Nolan', 'rezyserowie/Christopher_Nolan.jpeg'),
(3, 'Quentin', 'Tarantino', 'rezyserowie/Quentin_Tarantino.jpeg'),
(4, 'Martin', 'Scorsese', 'rezyserowie/Martin_Scorsese.jpeg'),
(5, 'Ridley', 'Scott', 'rezyserowie/Ridley_Scott.jpeg');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `wypozyczenia`
--

CREATE TABLE `wypozyczenia` (
  `id` int(11) NOT NULL,
  `id_uzytkownik` int(11) NOT NULL,
  `id_film` int(11) NOT NULL,
  `data_wypozyczenia` datetime NOT NULL DEFAULT current_timestamp(),
  `planowana_data_zwrotu` datetime NOT NULL,
  `faktyczna_data_zwrotu` datetime DEFAULT NULL,
  `zwrocono` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `wypozyczenia`
--

INSERT INTO `wypozyczenia` (`id`, `id_uzytkownik`, `id_film`, `data_wypozyczenia`, `planowana_data_zwrotu`, `faktyczna_data_zwrotu`, `zwrocono`) VALUES
(1, 38, 1, '2025-03-17 12:32:26', '2025-05-24 11:50:02', NULL, 0),
(41, 52, 4, '2025-05-09 11:38:07', '2025-05-23 11:38:07', NULL, 0),
(40, 37, 30, '2025-05-01 23:24:32', '2025-05-15 23:24:32', NULL, 0),
(5, 52, 2, '2025-03-17 12:32:26', '2025-04-24 11:50:02', NULL, 0),
(6, 52, 5, '2025-04-20 13:41:59', '2025-05-24 11:50:02', NULL, 1),
(7, 52, 51, '2025-04-20 13:41:59', '2025-05-24 11:50:02', NULL, 0),
(9, 5, 10, '2025-04-29 09:00:40', '2025-05-13 09:00:40', NULL, 0),
(39, 37, 51, '2025-04-30 00:05:32', '2025-05-14 00:05:32', NULL, 0),
(11, 5, 3, '2025-04-29 09:00:50', '2025-05-13 09:00:50', NULL, 0),
(12, 5, 10, '2025-04-29 09:00:50', '2025-05-13 09:00:50', NULL, 0),
(13, 5, 5, '2025-04-29 09:00:50', '2025-05-13 09:00:50', NULL, 0),
(14, 37, 3, '2025-04-29 09:04:32', '2025-05-13 09:04:32', NULL, 0),
(15, 37, 10, '2025-04-29 09:04:32', '2025-05-13 09:04:32', NULL, 0),
(16, 37, 5, '2025-04-29 09:04:32', '2025-05-13 09:04:32', NULL, 0),
(17, 37, 3, '2025-04-29 09:04:59', '2025-05-13 09:04:59', NULL, 0),
(18, 37, 10, '2025-04-29 09:04:59', '2025-05-13 09:04:59', NULL, 0),
(19, 37, 5, '2025-04-29 09:04:59', '2025-05-13 09:04:59', NULL, 0),
(20, 37, 3, '2025-04-29 09:05:41', '2025-05-13 09:05:41', NULL, 0),
(21, 37, 10, '2025-04-29 09:05:41', '2025-05-13 09:05:41', NULL, 0),
(22, 37, 5, '2025-04-29 09:05:41', '2025-05-13 09:05:41', NULL, 0),
(23, 37, 3, '2025-04-29 09:06:11', '2025-05-13 09:06:11', NULL, 0),
(24, 37, 10, '2025-04-29 09:06:11', '2025-05-13 09:06:11', NULL, 0),
(25, 37, 5, '2025-04-29 09:06:11', '2025-05-13 09:06:11', NULL, 0),
(26, 37, 51, '2025-04-29 16:26:56', '2025-05-13 16:26:56', NULL, 0),
(27, 37, 3, '2025-04-29 16:26:56', '2025-05-13 16:26:56', NULL, 0),
(28, 37, 51, '2025-04-29 16:45:38', '2025-05-13 16:45:38', NULL, 0),
(29, 37, 32, '2025-04-29 16:45:38', '2025-05-13 16:45:38', NULL, 0),
(30, 37, 4, '2025-04-29 23:01:45', '2025-05-13 23:01:45', NULL, 0),
(31, 37, 4, '2025-04-29 23:22:48', '2025-05-13 23:22:48', NULL, 0),
(32, 37, 1, '2025-04-29 23:23:22', '2025-05-13 23:23:22', NULL, 0),
(33, 37, 8, '2025-04-29 23:34:39', '2025-05-13 23:34:39', NULL, 0),
(34, 37, 1, '2025-04-29 23:34:39', '2025-05-13 23:34:39', NULL, 0),
(35, 37, 1, '2025-04-29 23:54:53', '2025-05-13 23:54:53', NULL, 0),
(36, 37, 1, '2025-04-29 23:57:12', '2025-05-13 23:57:12', NULL, 0),
(37, 37, 1, '2025-04-30 00:00:17', '2025-05-14 00:00:17', NULL, 0),
(38, 37, 1, '2025-04-30 00:00:32', '2025-05-14 00:00:32', NULL, 0);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `aktorzy`
--
ALTER TABLE `aktorzy`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `aktorzy_filmy`
--
ALTER TABLE `aktorzy_filmy`
  ADD PRIMARY KEY (`id_aktor`,`id_film`),
  ADD KEY `fk_aktorzy_filmy_film` (`id_film`);

--
-- Indeksy dla tabeli `filmy`
--
ALTER TABLE `filmy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_gatunek` (`id_gatunek`);

--
-- Indeksy dla tabeli `gatunek`
--
ALTER TABLE `gatunek`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `koszyk`
--
ALTER TABLE `koszyk`
  ADD KEY `fk_id_user` (`id_user`),
  ADD KEY `fk_id_film` (`id_film`);

--
-- Indeksy dla tabeli `rezyserowie`
--
ALTER TABLE `rezyserowie`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `wypozyczenia`
--
ALTER TABLE `wypozyczenia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_uzytkownik` (`id_uzytkownik`),
  ADD KEY `id_film` (`id_film`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aktorzy`
--
ALTER TABLE `aktorzy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `filmy`
--
ALTER TABLE `filmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `rezyserowie`
--
ALTER TABLE `rezyserowie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wypozyczenia`
--
ALTER TABLE `wypozyczenia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
