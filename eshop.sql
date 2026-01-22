-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Počítač: 127.0.0.1
-- Vytvořeno: Ned 18. led 2026, 00:01
-- Verze serveru: 10.4.32-MariaDB
-- Verze PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databáze: `eshop`
--

-- --------------------------------------------------------

--
-- Struktura tabulky `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `last_modified` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `last_modified`) VALUES
(1104, NULL, '2026-01-16 18:16:08'),
(1105, NULL, '2026-01-16 18:16:09'),
(1106, NULL, '2026-01-16 18:16:14'),
(1107, NULL, '2026-01-16 18:16:20'),
(1109, NULL, '2026-01-16 18:17:08'),
(1111, NULL, '2026-01-16 18:52:03'),
(1112, NULL, '2026-01-16 18:52:06'),
(1113, NULL, '2026-01-16 18:57:34'),
(1114, NULL, '2026-01-16 18:57:42'),
(1115, NULL, '2026-01-16 18:57:45'),
(1116, NULL, '2026-01-16 18:57:47'),
(1117, NULL, '2026-01-16 18:57:50'),
(1118, NULL, '2026-01-16 18:57:58'),
(1119, NULL, '2026-01-16 18:58:05'),
(1120, NULL, '2026-01-16 19:02:44'),
(1121, NULL, '2026-01-16 19:02:50'),
(1122, NULL, '2026-01-16 19:04:35'),
(1123, NULL, '2026-01-16 19:04:41'),
(1124, NULL, '2026-01-16 19:05:19'),
(1125, NULL, '2026-01-16 19:05:22'),
(1126, NULL, '2026-01-16 19:05:28'),
(1127, NULL, '2026-01-16 19:07:12'),
(1128, NULL, '2026-01-16 20:26:55'),
(1129, NULL, '2026-01-16 20:42:22'),
(1130, NULL, '2026-01-16 20:42:27'),
(1131, NULL, '2026-01-16 20:44:36'),
(1132, NULL, '2026-01-16 20:44:38'),
(1133, NULL, '2026-01-16 20:44:42'),
(1135, NULL, '2026-01-16 20:45:03'),
(1136, NULL, '2026-01-16 20:46:59'),
(1137, NULL, '2026-01-16 20:47:08'),
(1138, NULL, '2026-01-16 20:47:14'),
(1139, NULL, '2026-01-16 20:47:18'),
(1140, NULL, '2026-01-16 20:48:15'),
(1141, NULL, '2026-01-16 20:48:19'),
(1142, NULL, '2026-01-16 20:53:26'),
(1143, NULL, '2026-01-16 20:55:49'),
(1144, NULL, '2026-01-17 19:48:19'),
(1145, NULL, '2026-01-17 20:48:39'),
(1146, NULL, '2026-01-17 20:48:41'),
(1147, NULL, '2026-01-17 20:48:43'),
(1148, NULL, '2026-01-17 20:49:31'),
(1149, NULL, '2026-01-17 20:49:33'),
(1150, NULL, '2026-01-17 20:49:33'),
(1151, NULL, '2026-01-17 20:50:36'),
(1152, NULL, '2026-01-17 20:50:38'),
(1154, NULL, '2026-01-17 21:15:25'),
(1155, NULL, '2026-01-17 21:15:26'),
(1156, NULL, '2026-01-17 21:15:27'),
(1157, NULL, '2026-01-17 21:15:28'),
(1158, NULL, '2026-01-17 21:15:35'),
(1159, NULL, '2026-01-17 21:15:45'),
(1160, NULL, '2026-01-17 21:28:22'),
(1161, 1, '2026-01-17 22:57:03'),
(1162, NULL, '2026-01-17 21:39:15'),
(1163, NULL, '2026-01-17 21:39:17'),
(1164, NULL, '2026-01-17 21:39:19'),
(1165, NULL, '2026-01-17 21:39:28'),
(1166, NULL, '2026-01-17 21:39:41'),
(1167, NULL, '2026-01-17 21:39:44'),
(1168, NULL, '2026-01-17 21:39:51'),
(1169, NULL, '2026-01-17 21:40:04'),
(1170, NULL, '2026-01-17 21:40:32'),
(1171, NULL, '2026-01-17 21:40:55'),
(1172, NULL, '2026-01-17 21:42:08'),
(1173, NULL, '2026-01-17 21:43:50'),
(1174, NULL, '2026-01-17 21:43:54'),
(1175, NULL, '2026-01-17 21:48:52'),
(1176, NULL, '2026-01-17 21:48:56'),
(1177, NULL, '2026-01-17 21:50:20'),
(1178, NULL, '2026-01-17 21:50:25'),
(1179, NULL, '2026-01-17 22:00:34'),
(1180, NULL, '2026-01-17 22:00:44'),
(1181, NULL, '2026-01-17 22:02:48'),
(1182, NULL, '2026-01-17 22:02:56'),
(1183, NULL, '2026-01-17 22:02:58'),
(1184, NULL, '2026-01-17 22:03:02');

-- --------------------------------------------------------

--
-- Struktura tabulky `cart_item`
--

CREATE TABLE `cart_item` (
  `cart_item_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `count` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `cart_item`
--

INSERT INTO `cart_item` (`cart_item_id`, `product_id`, `cart_id`, `count`) VALUES
(86, 20, 1161, 1);

-- --------------------------------------------------------

--
-- Struktura tabulky `category`
--

CREATE TABLE `category` (
  `category_id` smallint(5) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(300) NOT NULL,
  `show_carousel` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci COMMENT='Kategorie poznámek';

--
-- Vypisuji data pro tabulku `category`
--

INSERT INTO `category` (`category_id`, `title`, `description`, `show_carousel`) VALUES
(3, 'monitory', 'monitory', 0),
(4, 'telefony', 'telefony', 1),
(5, 'sluchátka', 'skvělý zvuk ', 0),
(6, 'myši', 'pro hraní ', 0),
(7, 'laptopy', 'laptopy', 0);

-- --------------------------------------------------------

--
-- Struktura tabulky `forgotten_password`
--

CREATE TABLE `forgotten_password` (
  `forgotten_password_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

-- --------------------------------------------------------

--
-- Struktura tabulky `order`
--

CREATE TABLE `order` (
  `order_id` int(11) NOT NULL,
  `number` varchar(32) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `payment` varchar(50) NOT NULL,
  `delivery` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'new',
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `email` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `order`
--

INSERT INTO `order` (`order_id`, `number`, `user_id`, `name`, `payment`, `delivery`, `status`, `total_price`, `created_at`, `modified_at`, `email`, `street`, `city`, `zip`) VALUES
(40, '202601067936', 1, NULL, 'karta', 'osobni', 'new', 45666.00, '2026-01-06 14:07:46', NULL, 'admin@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(41, '202601064822', 1, NULL, 'karta', 'osobni', 'paid', 28500.00, '2026-01-06 15:05:46', '2026-01-13 14:29:17', 'admin@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřanyyy', '14300'),
(42, '202601091737', 1, NULL, 'karta', 'osobni', 'paid', 45666.00, '2026-01-09 14:00:09', '2026-01-13 12:27:45', 'admin@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(43, '202601137049', 1, NULL, 'karta', 'osobni', 'new', 1497.00, '2026-01-13 14:32:29', NULL, 'admin@example.com', 'ulice a cislo popisne', 'Praha 4', '14300'),
(44, '202601135120', NULL, NULL, 'karta', 'osobni', 'paid', 135439.00, '2026-01-13 17:09:32', '2026-01-13 17:14:15', '123@vse.cz', '123', 'brno', '62560'),
(45, '202601135999', NULL, NULL, 'karta', 'osobni', 'cancelled', 131596.00, '2026-01-13 17:10:43', '2026-01-13 17:14:27', '123@vse.cz', '256', 'brno', '21365'),
(46, '202601135122', 1, NULL, 'karta', 'osobni', 'new', 2990.00, '2026-01-13 18:43:50', NULL, 'admin@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(47, '202601137162', 1, NULL, 'karta', 'osobni', 'new', 2990.00, '2026-01-13 20:08:07', NULL, 'admin@example.com', 'testovicova 1244/3', 'Praha 4 Modřany', '14300'),
(48, '202601138213', 1, NULL, 'karta', 'osobni', 'new', 890.00, '2026-01-13 20:08:36', NULL, 'admin@example.com', 'testovicova 1244/3', 'Praha 4 Modřany', '14300'),
(49, '202601137819', 1, NULL, 'karta', 'osobni', 'new', 890.00, '2026-01-13 20:16:24', NULL, 'admin@example.com', 'testovicova 1244/3', 'prague', '50200'),
(50, '202601135474', 1, NULL, 'karta', 'osobni', 'new', 890.00, '2026-01-13 20:17:50', NULL, 'admin@example.com', 'testovicova 1244/3', 'prague', '14000'),
(51, '202601146972', NULL, NULL, 'karta', 'osobni', 'new', 13990.00, '2026-01-14 19:48:37', NULL, 'daniel@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(52, '202601146048', NULL, NULL, 'karta', 'osobni', 'new', 890.00, '2026-01-14 19:53:17', NULL, 'testuju@example.org', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(53, '202601147331', NULL, NULL, 'karta', 'osobni', 'new', 890.00, '2026-01-14 20:00:35', NULL, 'test@example.org', 'testuju', 'brno', '14300'),
(54, '202601144482', NULL, NULL, 'platba kartou', 'osobni odber', 'new', 890.00, '2026-01-14 20:06:00', NULL, 'tesuju@example.com', 'random ulice 2368', 'Brno', '14300'),
(55, '202601148139', NULL, NULL, 'platba kartou', 'osobni odber', 'paid', 32899.00, '2026-01-14 20:19:14', '2026-01-14 22:14:39', 'tesuju@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(56, '202601169058', 1, NULL, 'platba kartou', 'osobni odber', 'new', 59998.00, '2026-01-16 19:14:38', NULL, 'admin@example.com', 'test', 'msmfd', '14300'),
(57, '202601161087', NULL, NULL, 'platba kartou', 'osobni odber', 'new', 890.00, '2026-01-16 19:17:08', NULL, 'name@example.com', 'sdfsddfs', 'dssfddf', '40500'),
(58, '202601161688', 1, NULL, 'platba kartou', 'osobni odber', 'paid', 890.00, '2026-01-16 19:20:42', '2026-01-16 21:42:27', 'admin@example.com', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(59, '202601162383', NULL, NULL, 'platba kartou', 'osobni odber', 'new', 2990.00, '2026-01-16 21:45:03', NULL, 'testovic@example.org', 'Nikoly Vapcarova 3268/3', 'Praha 4 Modřany', '14300'),
(60, '202601177940', 1, NULL, 'platba kartou', 'osobni odber', 'new', 890.00, '2026-01-17 22:12:33', '2026-01-17 22:15:35', 'admin@example.com', 'helloworld', 'prague 4', '12344'),
(61, '202601177664', 1, 'admin prejmenovan', 'platba kartou', 'osobni odber', 'completed', 13990.00, '2026-01-17 22:29:23', '2026-01-17 23:03:02', 'admin@example.com', 'helloworld', 'prague 4', '333 33');

-- --------------------------------------------------------

--
-- Struktura tabulky `order_item`
--

CREATE TABLE `order_item` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `count` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vypisuji data pro tabulku `order_item`
--

INSERT INTO `order_item` (`id`, `order_id`, `product_id`, `count`, `price`) VALUES
(41, 40, 14, 1, 45666.00),
(42, 41, 12, 1, 28500.00),
(43, 42, 14, 1, 45666.00),
(44, 43, 18, 3, 499.00),
(45, 44, 13, 1, 32899.00),
(46, 44, 15, 4, 25635.00),
(47, 45, 13, 4, 32899.00),
(48, 46, 21, 1, 2990.00),
(49, 47, 21, 1, 2990.00),
(50, 48, 20, 1, 890.00),
(51, 49, 20, 1, 890.00),
(52, 50, 20, 1, 890.00),
(53, 51, 4, 1, 13990.00),
(54, 52, 20, 1, 890.00),
(55, 53, 20, 1, 890.00),
(56, 54, 20, 1, 890.00),
(57, 55, 13, 1, 32899.00),
(58, 56, 6, 2, 29999.00),
(59, 57, 20, 1, 890.00),
(60, 58, 20, 1, 890.00),
(61, 59, 21, 1, 2990.00),
(62, 60, 20, 1, 890.00),
(63, 61, 4, 1, 13990.00);

-- --------------------------------------------------------

--
-- Struktura tabulky `permission`
--

CREATE TABLE `permission` (
  `permission_id` int(11) NOT NULL,
  `role_id` varchar(50) NOT NULL,
  `resource_id` varchar(50) NOT NULL,
  `action` varchar(100) NOT NULL,
  `type` set('allow','deny') NOT NULL DEFAULT 'allow'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `permission`
--

INSERT INTO `permission` (`permission_id`, `role_id`, `resource_id`, `action`, `type`) VALUES
(22, 'admin', 'Admin:Category', '', 'allow'),
(21, 'admin', 'Admin:Dashboard', '', 'allow'),
(41, 'admin', 'Admin:Order', '', 'allow'),
(24, 'admin', 'Admin:Product', '', 'allow'),
(42, 'admin', 'Admin:User', '', 'allow'),
(12, 'admin', 'Category', '', 'allow'),
(37, 'admin', 'Front:Cart', '', 'allow'),
(40, 'admin', 'Front:Order', '', 'allow'),
(23, 'admin', 'Product', '', 'allow'),
(28, 'authenticated', 'Admin:Product', '', 'allow'),
(36, 'authenticated', 'Front:Cart', '', 'allow'),
(4, 'authenticated', 'Front:Error', '', 'allow'),
(5, 'authenticated', 'Front:Error4xx', '', 'allow'),
(6, 'authenticated', 'Front:Homepage', '', 'allow'),
(39, 'authenticated', 'Front:Order', '', 'allow'),
(34, 'authenticated', 'Front:Product', '', 'allow'),
(43, 'authenticated', 'Front:User', 'edit', 'allow'),
(9, 'authenticated', 'Front:User', 'login', 'allow'),
(10, 'authenticated', 'Front:User', 'logout', 'allow'),
(27, 'authenticated', 'Product', '', 'allow'),
(26, 'guest', 'Admin:Product', '', 'allow'),
(35, 'guest', 'Front:Cart', '', 'allow'),
(1, 'guest', 'Front:Error', '', 'allow'),
(2, 'guest', 'Front:Error4xx', '', 'allow'),
(3, 'guest', 'Front:Homepage', '', 'allow'),
(38, 'guest', 'Front:Order', '', 'allow'),
(33, 'guest', 'Front:Product', '', 'allow'),
(15, 'guest', 'Front:User', 'facebookLogin', 'allow'),
(13, 'guest', 'Front:User', 'forgottenPassword', 'allow'),
(7, 'guest', 'Front:User', 'login', 'allow'),
(8, 'guest', 'Front:User', 'logout', 'allow'),
(11, 'guest', 'Front:User', 'register', 'allow'),
(14, 'guest', 'Front:User', 'renewPassword', 'allow'),
(25, 'guest', 'Product', '', 'allow');

-- --------------------------------------------------------

--
-- Struktura tabulky `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `category_id` smallint(5) UNSIGNED DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `photo_extension` varchar(10) NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `stock` int(11) NOT NULL DEFAULT 0,
  `name_search` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci COMMENT='Tabulka s nabízenými produkty';

--
-- Vypisuji data pro tabulku `product`
--

INSERT INTO `product` (`product_id`, `category_id`, `title`, `url`, `description`, `price`, `photo_extension`, `available`, `stock`, `name_search`) VALUES
(4, 3, 'Dell AlienWare U2723QE', 'dell-alienware-u2723qe-4k', 'Špičkový 27\" 4K monitor s technologií IPS Black, USB-C hub s napájením, HDR 400.', 13990.00, 'jpeg', 1, 1, 'dell alienware'),
(6, 7, 'Dell XPS 15', 'dell-xps-15-9530-silver', 'Prémiový notebook pro profesionály, Intel Core i7, 15.6\" OLED 3.5K, 32GB RAM, RTX 4050.', 29999.00, 'jpeg', 1, 3, 'dell xps'),
(12, 4, 'iphone', 'iphone', 'nejlepší iphone', 28500.00, 'jpeg', 1, 0, 'iphone'),
(13, 4, 'iphone2', 'iphone-2', 'ještě lepší', 32899.00, 'jpeg', 1, 4, 'iphone2'),
(14, 4, 'iphone3', 'iphone3', 'Tento revoluční smartphone nové generace přináší dokonalou kombinaci elegance, výkonu a inovací, které posouvají hranice moderní technologie. Jeho precizně zpracované tělo z prémiových materiálů nejen skvěle vypadá, ale také perfektně padne do ruky. Minimalistický design je navržen tak, aby zaujal na první pohled, a zároveň poskytoval maximální komfort při každodenním používání.\n\nDisplej nabízí ohromující vizuální zážitek s mimořádnou ostrostí, živými barvami a plynulými přechody, které oceníš při sledování videí, hraní her i běžném prohlížení obsahu. Díky pokročilým technologiím se obraz přizpůsobuje okolnímu světlu, takže je vždy perfektně čitelný, ať už jsi na přímém slunci, nebo v temné místnosti.\n\nUvnitř se skrývá výkonný procesor, který zvládne i ty nejnáročnější úkoly bez zaváhání. Multitasking, graficky náročné aplikace i moderní hry běží hladce a bez zpoždění. Optimalizovaný systém zajišťuje dlouhou výdrž baterie, takže se můžeš spolehnout na svůj telefon po celý den, aniž bys musel neustále hledat nabíječku.\n\nFotoaparát posouvá mobilní fotografii na zcela novou úroveň. Díky inteligentnímu zpracování obrazu, pokročilé stabilizaci a detailnímu snímání dokáže zachytit každý okamžik v ohromující kvalitě. Noční režim, portrétní efekt a široká škála kreativních funkcí ti umožní vytvářet profesionálně vypadající snímky i bez předchozích zkušeností.\n\nBezpečnost je zde na prvním místě. Pokročilé biometrické technologie chrání tvá data a umožňují rychlé a pohodlné odemykání zařízení. Tvůj soukromý svět zůstává opravdu jen tvůj.\n\nTento telefon není jen nástrojem, ale každodenním společníkem, který ti pomůže být produktivnější, kreativnější a propojenější se světem kolem tebe. Ať už ho používáš k práci, zábavě nebo komunikaci, vždy ti nabídne spolehlivý výkon a jedinečný uživatelský zážitek.', 45666.00, 'jpeg', 1, 0, 'iphone3'),
(15, 4, 'iphone4', 'iphone4', 'super', 25635.00, 'jpeg', 1, 0, 'iphone4'),
(16, 4, 'iphone5', 'iphone5', 'taky dobrej', 25896.00, 'jpeg', 1, 0, 'iphone5'),
(18, 6, 'Logitech M185', 'logitech-m185', 'Spolehlivá bezdrátová myš s výdrží baterie až 12 měsíců, Plug & Play nano přijímač', 499.00, 'jpeg', 1, 0, 'logitech m185'),
(20, 6, 'Bezdrátová myš', 'mys-logitech', 'Ergonomická myš. yay', 890.00, 'jpeg', 1, 1, 'bezdratova mys'),
(21, 6, 'Logitech MX Master 3S', 'logitech-mx-master-3s-graphite', 'Profesionální ergonomická myš, 8K DPI senzor, tichá tlačítka, USB-C.', 2990.00, 'jpeg', 1, 2, 'logitech mx master');

-- --------------------------------------------------------

--
-- Struktura tabulky `resource`
--

CREATE TABLE `resource` (
  `resource_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci COMMENT='Tabulka obsahující seznam zdrojů';

--
-- Vypisuji data pro tabulku `resource`
--

INSERT INTO `resource` (`resource_id`) VALUES
('Admin:Category'),
('Admin:Dashboard'),
('Admin:Error4xx'),
('Admin:Order'),
('Admin:Product'),
('Admin:User'),
('Category'),
('Front:Cart'),
('Front:Error'),
('Front:Error4xx'),
('Front:Homepage'),
('Front:Order'),
('Front:Product'),
('Front:User'),
('Product');

-- --------------------------------------------------------

--
-- Struktura tabulky `role`
--

CREATE TABLE `role` (
  `role_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `role`
--

INSERT INTO `role` (`role_id`) VALUES
('admin'),
('authenticated'),
('guest');

-- --------------------------------------------------------

--
-- Struktura tabulky `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL,
  `email` varchar(255) NOT NULL,
  `facebook_id` varchar(100) DEFAULT NULL,
  `role_id` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `street` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `zip` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci COMMENT='Tabulka s daty uživatelů';

--
-- Vypisuji data pro tabulku `user`
--

INSERT INTO `user` (`user_id`, `name`, `email`, `facebook_id`, `role_id`, `password`, `active`, `street`, `city`, `zip`) VALUES
(1, 'admin prejmenovan', 'admin@example.com', NULL, 'admin', '$2y$10$D622o49s0jEdl4O2dFpedua4NOkmi75d5WZ4aa6L47L8umBy2EHee', 1, 'helloworld', 'prague 4', '123 45'),
(2, 'bezny user nene', 'beznyuser@example.org', NULL, 'authenticated', '$2y$10$TEvGI9bUkMSw9lGd8L0nPOvcqeW1gC5Z9Eqi38vzudqZuhd.SG5Zi', 1, NULL, NULL, NULL),
(4, 'second_admin', 'email@admin.cz', NULL, 'admin', '$2y$10$fGHE8YZLdii1vgAy3fj3wO57JQ.8DGT9O6kFULBiL6p7xsbQwS0nK', 1, NULL, NULL, NULL);

--
-- Indexy pro exportované tabulky
--

--
-- Indexy pro tabulku `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexy pro tabulku `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`cart_id`),
  ADD KEY `cart_id` (`cart_id`);

--
-- Indexy pro tabulku `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexy pro tabulku `forgotten_password`
--
ALTER TABLE `forgotten_password`
  ADD PRIMARY KEY (`forgotten_password_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexy pro tabulku `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `unique_order_number` (`number`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Indexy pro tabulku `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_item_order` (`order_id`),
  ADD KEY `fk_order_item_product` (`product_id`);

--
-- Indexy pro tabulku `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`permission_id`),
  ADD UNIQUE KEY `role_id` (`role_id`,`resource_id`,`action`,`type`),
  ADD KEY `permission_ibfk_1` (`resource_id`);

--
-- Indexy pro tabulku `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `url` (`url`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `available` (`available`);

--
-- Indexy pro tabulku `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`resource_id`);

--
-- Indexy pro tabulku `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexy pro tabulku `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `facebook_id` (`facebook_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT pro tabulky
--

--
-- AUTO_INCREMENT pro tabulku `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1185;

--
-- AUTO_INCREMENT pro tabulku `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT pro tabulku `category`
--
ALTER TABLE `category`
  MODIFY `category_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pro tabulku `forgotten_password`
--
ALTER TABLE `forgotten_password`
  MODIFY `forgotten_password_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pro tabulku `order`
--
ALTER TABLE `order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT pro tabulku `order_item`
--
ALTER TABLE `order_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT pro tabulku `permission`
--
ALTER TABLE `permission`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT pro tabulku `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pro tabulku `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Omezení pro exportované tabulky
--

--
-- Omezení pro tabulku `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Omezení pro tabulku `cart_item`
--
ALTER TABLE `cart_item`
  ADD CONSTRAINT `cart_item_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Omezení pro tabulku `forgotten_password`
--
ALTER TABLE `forgotten_password`
  ADD CONSTRAINT `forgotten_password_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Omezení pro tabulku `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Omezení pro tabulku `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `fk_order_item_order` FOREIGN KEY (`order_id`) REFERENCES `order` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_item_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE;

--
-- Omezení pro tabulku `permission`
--
ALTER TABLE `permission`
  ADD CONSTRAINT `permission_ibfk_1` FOREIGN KEY (`resource_id`) REFERENCES `resource` (`resource_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `permission_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Omezení pro tabulku `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE SET NULL;

--
-- Omezení pro tabulku `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
