-- phpMyAdmin SQL Dump
-- version 3.5.FORPSI
-- http://www.phpmyadmin.net
--
-- Počítač: 185.129.138.58
-- Vygenerováno: Úte 11. lis 2025, 20:34
-- Verze MySQL: 8.0.37-29
-- Verze PHP: 5.2.17

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Databáze: `f185660`
--
CREATE DATABASE `f185660` DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci;
USE `f185660`;

-- --------------------------------------------------------

--
-- Struktura tabulky `events`
--

CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `game_id` bigint unsigned NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_code_unique` (`code`),
  KEY `events_game_id_foreign` (`game_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=5 ;

--
-- Vypisuji data pro tabulku `events`
--

INSERT INTO `events` (`id`, `game_id`, `code`, `is_active`) VALUES
(4, 3, '9640', 1);

-- --------------------------------------------------------

--
-- Struktura tabulky `games`
--

CREATE TABLE IF NOT EXISTS `games` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4 ;

--
-- Vypisuji data pro tabulku `games`
--

INSERT INTO `games` (`id`, `name`) VALUES
(3, 'Treasure Hunt ZS 25/26');

-- --------------------------------------------------------

--
-- Struktura tabulky `puzzles`
--

CREATE TABLE IF NOT EXISTS `puzzles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `game_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hint` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prerequisites` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  PRIMARY KEY (`id`),
  KEY `puzzles_game_id_foreign` (`game_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=7 ;

--
-- Vypisuji data pro tabulku `puzzles`
--

INSERT INTO `puzzles` (`id`, `game_id`, `name`, `question`, `answer`, `hint`, `prerequisites`) VALUES
(1, 3, 'Staroměstské náměstí', 'Zdravím, historici! Ještě že jste tu, už dlouho vás očekávám. Kdo jsem? To se možná dozvíte na konci dnešního večera, pokud se vám podaří uhodnout první písmeno mého jména. Teď už ale nesmíme ztrácet čas, čeká nás dnes spousta míst a hádanek. Už tady se nachází první.  Vzhlédněte vzhůru k orloji, ukrývá mnohá tajemství. Nejcennějším z nichž byla jeho samotná konstrukce, kvůli níž jeho stvořitel mistr Hanuš přišel o zrak. I dnes však skýtá záhady hodné zamyšlení. Je zde ukryto tajemné číslo, s jehož nalezením potřebuji vaši pomoc. Zajímají nás dvě ručičky na hodinách a pouze vnější kruh arabských číslic. Delší z ručiček ukazuje naše tajemné číslo. Obě ručičky svírají pravý úhel a součet čísel, na něž ukazují je 32. Kratší ručička ukazuje na menší z čísel. ', '19', 'Rozdíl dvou čísel, které svírají pravý úhel je vždy stejný. Když od 32 odečtete toto číslo, dostanete dvojnásobek menšího z čísel. Nás zajímá větší z čísel. ', '[]'),
(2, 3, 'Španělská synagoga ', 'Nacházíme se v židovské čtvrti. Bájný golem zde už sice nějakou dobu nebydlí, ale tajemství je tu pořád dostatek, dokážete v nákresu níže najít čtyřciferné číslo?', '8431', 'Najděte na zdech synagogy tvary, které se podobají těm z nákresu, pak už snadno dosadíte správná čísla.', '[1]'),
(3, 3, 'Karlův most', 'Na Karlově mostě od vás potřebuju pomoc s nalezením jedné sochy. Bohužel jsem zapomněl, jak se jmenuje i jak vypadá, ale vím, jak ji najít. Nejdřív musíte najít sochu, která vyobrazuje několik mužů, kteří na svých zádech nesou jiné muže. O tři sochy dále směrem k Malé straně je socha dámy. Dále nás zajímá sousoší po její levici nebo pravici, už ale nevím které, Zajímá nás to ze sousoší, na němž sedí okřídlená osoba. Poté se obraťte čelem k sousoší, které je naproti tomuto a vydejte se zpět ke starému městu. Mezi poslední nalezenou sochou a tou, kterou hledáme jsou dvě sochy. Kolik je na této soše vyobrazeno obličejů\n?', '4', 'Hledáme sochu ženy.', '[2]'),
(4, 3, 'Faustův dům', 'Faustův dům, děsivé místo spojené se samotným ďáblem! Mnozí, kteří bydleli v tomto domě mu zde padli do spárů. Ale je známo, že dřív než si ďábel své oběti stáhnul do pekel, rád si s nimi pohrál. Obzvlášť velkou zálibu měl v hádankách. Doslechl jsem se o této, kterou dosud nikdo nevyřešil. Zkusíte k ní najít odpověď?\nMáme čtyři rytíře, Arnošta, Bořivoje, Cyrila a Dalibora, kteří mají zbroje z různých kovů (platina, zlato, stříbro, bronz), různé zbraně (řemdih, meč, luk, kuše) a koně různých barev(bílý, šedý, černý, hnědý). Víme, že Arnošt jezdí na černém koni. Cyril má zbroj ze zlata. Rytíř s bronzovou zbrojí střílí z luku. Bořivoj a Dalibor nevlastní střelné zbraně.  Rytíř na hnědém koni bojuje s řemdihem. Co je Cyrilova zbraň? \n', 'kuše', 'Zkuste si to napsat, každý rytíř může mít pouze jedu zbroj, jednu zbraň a jednoho koně. ', '[3]'),
(5, 3, 'Bazilika sv. Petra a Pavla na Vyšehradě', 'Konečně Vyšehrad! Sídlo mnoha knížat, včetně vznešené kněžny Libuše, která odsud vyvěštila slávu Praze. Pojďme si prohlédnout baziliku, která zde stojí. Vypadá to, že jedna záhada, kterou potřebuji vyřešit, má co dočinění s jedním ze dvou nápisů, které se nachází po stranách vstupu. Potřebuju dvě slova, ale jsou zašifrovaná. Mám sice klíč, ale nevím, jak ho použít. Možná na to přijdete vy. Tady je: (6, 8, 0, 11, 3, 9, 6, 4)(3, 9, -13, -7, 7)', 'historie prahy', 'Čísla možná souvisí s pořadím písmen v abecedě. ', '[4]'),
(6, 3, 'Vyhlídka na Vyšehradě', 'Výborně přátelé, už jsme skoro u konce naší cesty. Naše poslední zastávka je na hradbách, kde učinil udatný Šemík svůj slavný skok. Následujte mé pokyny, abyste se dostali na správné místo. \nPostavte se čelem k bazilice a vydejte se podél jejího pravého boku. Zastavte se až u vitríny se sochou a vydejte se doleva cestou podél zdi. Až narazíte  na kříž, za nímž jsou schody, nescházejte dolů, vydejte se doleva. Pak na rozcestí sedmi cest , vzhůru do kopce tou nejstrmější! Na hradbách doprava a pokračujte dokud nenarazíte na schody. Vyjděte po nich a jděte kupředu tak dlouho, dokud nenarazíte na okraj. Gratuluji, jste na místě! \nTeď vám zas já popíšu svou cestu. Začal jsem na Pražském hradě a vydal se na Výtoň. Odtamtud jsem se přesunul na Emauzy a pak pokračoval ke kostelu sv. Apolináře. Vrátil jsem se na Emauzy a nakonec dorazil ke kostelu sv. Panny Marie na Trávníčku. \nTeď byste už mohli uhodnout první písmeno mého jména.\n', 'k', 'Pokud jste na správném místě, měla by před vámi být deska s místy. Zkuste mou cestu sledovat na ní. ', '[5]');

-- --------------------------------------------------------

--
-- Struktura tabulky `user_event_puzzles`
--

CREATE TABLE IF NOT EXISTS `user_event_puzzles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `puzzle_id` bigint unsigned NOT NULL,
  `solved` tinyint(1) NOT NULL DEFAULT '0',
  `hints` int NOT NULL DEFAULT '2',
  PRIMARY KEY (`id`),
  KEY `user_event_puzzles_user_id_foreign` (`user_id`),
  KEY `user_event_puzzles_event_id_foreign` (`event_id`),
  KEY `user_event_puzzles_puzzle_id_foreign` (`puzzle_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=100 ;

--
-- Vypisuji data pro tabulku `user_event_puzzles`
--

INSERT INTO `user_event_puzzles` (`id`, `user_id`, `event_id`, `puzzle_id`, `solved`, `hints`) VALUES
(64, 879, 4, 1, 1, 2),
(65, 879, 4, 2, 1, 2),
(66, 879, 4, 3, 1, 2),
(67, 879, 4, 4, 1, 2),
(68, 879, 4, 5, 1, 2),
(69, 879, 4, 6, 1, 2),
(70, 880, 4, 1, 1, 1),
(71, 880, 4, 2, 1, 2),
(72, 880, 4, 3, 1, 2),
(73, 880, 4, 4, 1, 2),
(74, 880, 4, 5, 1, 1),
(75, 880, 4, 6, 1, 2),
(76, 881, 4, 1, 1, 2),
(77, 881, 4, 2, 1, 2),
(78, 881, 4, 3, 1, 2),
(79, 881, 4, 4, 1, 2),
(80, 881, 4, 5, 1, 2),
(81, 881, 4, 6, 1, 2),
(82, 882, 4, 1, 1, 2),
(83, 882, 4, 2, 1, 2),
(84, 882, 4, 3, 1, 2),
(85, 882, 4, 4, 1, 2),
(86, 882, 4, 5, 1, 2),
(87, 882, 4, 6, 1, 2),
(88, 883, 4, 1, 1, 2),
(89, 883, 4, 2, 1, 2),
(90, 883, 4, 3, 1, 2),
(91, 883, 4, 4, 1, 2),
(92, 883, 4, 5, 1, 2),
(93, 883, 4, 6, 1, 2),
(94, 884, 4, 1, 1, 2),
(95, 884, 4, 2, 1, 2),
(96, 884, 4, 3, 1, 2),
(97, 884, 4, 4, 1, 2),
(98, 884, 4, 5, 1, 2),
(99, 884, 4, 6, 1, 2);

-- --------------------------------------------------------

--
-- Struktura tabulky `user_events`
--

CREATE TABLE IF NOT EXISTS `user_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_events_user_id_foreign` (`user_id`),
  KEY `user_events_event_id_foreign` (`event_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=28 ;

--
-- Vypisuji data pro tabulku `user_events`
--

INSERT INTO `user_events` (`id`, `user_id`, `event_id`) VALUES
(22, 879, 4),
(23, 880, 4),
(24, 881, 4),
(25, 882, 4),
(26, 883, 4),
(27, 884, 4);

-- --------------------------------------------------------

--
-- Struktura tabulky `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` int NOT NULL DEFAULT '0',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=901 ;

--
-- Vypisuji data pro tabulku `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `password`) VALUES
(877, 'Martin Mihalčin ', 'martin.mihalcin146@gmail.com', 0, 'praha146'),
(878, 'princessky', 'martin.mihalcin158@gmail.com', 0, 'Praha146'),
(879, 'Peruánske alpaky', 'tomas.michalcin@gmail.com', 0, 'perulamas'),
(880, 'Mickeyho klubík ', 'stanekpepa47@gmail.com', 0, 'Sparta15'),
(881, 'princessky', 'katarinakaraffova0@gmail.com', 0, 'praha146'),
(882, 'Bohuslav Svoboda', 'patrik.chmarsky@seznam.cz', 0, 'hovnokleslo'),
(883, 'Mirek Kuna', 'kunm09@vse.cz', 0, 'lmao2'),
(884, 'Šunčička', 'duchyt17@gmail.com', 0, 'abcabc123'),
(885, 'Peru Alpaky', 'erea.soto@hotmail.com', 0, 'perulamy25'),
(886, 'R2eMaTGcRE', 'B5RXSe3u@example.com', 0, 'hesloePJF4'),
(887, 'JQ6nmd53WR', 'bAO7YwQn@example.com', 0, 'hesloY8BpE'),
(888, '9uZ3tYExCs', '7BCkRuRZ@example.com', 0, 'hesloopJFw'),
(889, 'HY6ikD3BfT', 'imiQlT2g@example.com', 0, 'hesloYWbip'),
(890, '9S2Ne2b5zn', 'WQhKogqc@example.com', 0, 'heslovRouV'),
(891, 'BFusjuMo4N', 'lXMuYYRD@example.com', 0, 'heslo743xb'),
(892, 'znC3XAVebA', 'A16k2cNZ@example.com', 0, 'heslosVkEi'),
(893, '3ddDt2O6mx', 'XdgdzEQR@example.com', 0, 'hesloc46IS'),
(894, 'VYAIDW9JIT', 'VQERgaxW@example.com', 0, 'heslocYstG'),
(895, '6NshPBhR9B', 'NMnWaKHz@example.com', 0, 'hesloYKnQ9'),
(896, 'hL0a9Khkb4', 'KkPzbzXR@example.com', 0, 'hesloimNO4'),
(897, 'ptkyiBAnnH', 'jLpDFOUJ@example.com', 0, 'hesloRKjz5'),
(898, 'pSTfsl5zBJ', 'ba33ieaI@example.com', 0, 'heslogFPDG'),
(899, 'O7fXlzkwIP', 'PH8fagf1@example.com', 0, 'hesloD1IeS'),
(900, 'Jamesexpap', 'jenniferfishernunz8@gmail.com', 0, 'z59nee3dY%UH');

--
-- Omezení pro exportované tabulky
--

--
-- Omezení pro tabulku `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Omezení pro tabulku `puzzles`
--
ALTER TABLE `puzzles`
  ADD CONSTRAINT `puzzles_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Omezení pro tabulku `user_event_puzzles`
--
ALTER TABLE `user_event_puzzles`
  ADD CONSTRAINT `user_event_puzzles_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_event_puzzles_puzzle_id_foreign` FOREIGN KEY (`puzzle_id`) REFERENCES `puzzles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_event_puzzles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Omezení pro tabulku `user_events`
--
ALTER TABLE `user_events`
  ADD CONSTRAINT `user_events_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
