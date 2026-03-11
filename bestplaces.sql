-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2024. Nov 20. 16:33
-- Kiszolgáló verziója: 10.4.32-MariaDB
-- PHP verzió: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `bestplaces`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `adminmessages`
--

CREATE TABLE `adminmessages` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `adminmessages`
--

INSERT INTO `adminmessages` (`id`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'jajaj@jaja.hu', '02030341241', 'sziasz admin', '2024-11-13 00:38:04'),
(2, 'satya@kdjsl.com', '324636357537', 'ez a második aminmessages', '2024-11-13 00:51:04'),
(3, 'email@email.hu', '023124241', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Maiores non, nulla deleniti consectetur recusandae omnis porro aut consequatur aliquid delectus necessitatibus eius error, autem culpa, nostrum eum optio doloremque molestias.Lorem ipsum, dolor sit amet consectetur adipisicing elit. Maiores non, nulla deleniti consectetur recusandae omnis porro aut consequatur aliquid delectus necessitatibus eius error, autem culpa, nostrum eum optio doloremque molestias.', '2024-11-19 23:26:07');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `message`, `created_at`) VALUES
(1, 1, 'szia uram', '2024-11-12 22:55:07'),
(2, 1, 'második üzenet', '2024-11-12 22:57:44'),
(3, 3, 'Én vagyok az admin', '2024-11-12 23:43:15'),
(4, 3, 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Et reiciendis consequuntur, dolorum corporis eum labore dicta placeat magnam temporibus ratione voluptatum pariatur esse hic vero fugit, repellat laborum? Recusandae, ab!Lorem ipsum dolor, sit amet consectetur adipisicing elit. Et reiciendis consequuntur, dolorum corporis eum labore dicta placeat magnam temporibus ratione voluptatum pariatur esse hic vero fugit, repellat laborum? Recusandae, ab!', '2024-11-19 19:18:35');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `places`
--

CREATE TABLE `places` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `places`
--

INSERT INTO `places` (`id`, `user_id`, `name`, `address`, `image`, `created_at`) VALUES
(1, 1, 'Hrabal Söröző', '1088BudapestRákóczi út 11.', 'hrabal_sorozo.jpg', '2024-11-17 00:38:02'),
(7, 1, 'Hungi Vigadó', 'Szeged, Stefánia, 6720', 'hungi_vigado.jpg', '2024-11-17 14:13:57'),
(9, 4, 'Három lámpás', ' Kecskemét, Simonyi u. 6, 6000', 'haromlapmas.jpg', '2024-11-18 00:22:35'),
(10, 1, 'Budapest Park', ' Budapest, Fábián Juli tér 1, 1095', 'bppark.jpg', '2024-11-19 20:46:01'),
(12, 1, 'Instant-Fogas', 'Budapest, Akácfa u. 51, 1073', 'instant.jpg', '2024-11-19 21:17:25'),
(13, 1, 'Stifler Ház', 'Budapest, Dob u. 19, 1074', 'stifler.jpg', '2024-11-19 21:18:48');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `isadmin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`, `updated_at`, `isadmin`) VALUES
(1, 'tomi', '$2y$10$cHUjQjmAmPwFsIjw8y2Fje5NnPuQXox2qHxBPQwSf4Ikn6zSkeHQC', 'tomi@tomi.hu', '2024-11-12 21:26:21', '2024-11-12 21:26:21', 0),
(2, 'ati', '$2y$10$sboB0hE0bobPpPBO.3iiv.7X/pSXX1pW.T2AeEVGTrpFRVeMY6Qla', 'ati@ati.hu', '2024-11-12 22:23:08', '2024-11-12 22:23:08', 0),
(3, 'admin', '$2y$10$9msHs9rH1iZO73GrVxHdlOiH/bZYVV1u86nSIH/6H0HLxOsoagJ92', 'admin@admin.hu', '2024-11-12 23:41:48', '2024-11-12 23:42:15', 1),
(4, 'iza', '$2y$10$qoIbOJLry51thgwY2xArf.U77MxMC2Immqtn40PNO6YBpzlANbfxS', 'iza@iza.com', '2024-11-17 23:20:56', '2024-11-17 23:20:56', 0);

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `adminmessages`
--
ALTER TABLE `adminmessages`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `adminmessages`
--
ALTER TABLE `adminmessages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT a táblához `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT a táblához `places`
--
ALTER TABLE `places`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Megkötések a táblához `places`
--
ALTER TABLE `places`
  ADD CONSTRAINT `places_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
