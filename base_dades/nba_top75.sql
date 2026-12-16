-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-12-2026 a las 19:54:30
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nba_top75`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equips`
--

CREATE TABLE `equips` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `equips`
--

INSERT INTO `equips` (`id`, `nom`) VALUES
(1, 'Atlanta Hawks'),
(2, 'Boston Celtics'),
(3, 'Brooklyn Nets'),
(4, 'Charlotte Hornets'),
(5, 'Chicago Bulls'),
(6, 'Cleveland Cavaliers'),
(7, 'Dallas Mavericks'),
(8, 'Denver Nuggets'),
(9, 'Detroit Pistons'),
(10, 'Golden State Warriors'),
(11, 'Houston Rockets'),
(12, 'Indiana Pacers'),
(13, 'Los Angeles Clippers'),
(14, 'Los Angeles Lakers'),
(15, 'Memphis Grizzlies'),
(16, 'Miami Heat'),
(17, 'Milwaukee Bucks'),
(18, 'Minnesota Timberwolves'),
(19, 'New Orleans Pelicans'),
(20, 'New York Knicks'),
(21, 'Oklahoma City Thunder'),
(22, 'Orlando Magic'),
(23, 'Philadelphia 76ers'),
(24, 'Phoenix Suns'),
(25, 'Portland Trail Blazers'),
(26, 'Sacramento Kings'),
(27, 'San Antonio Spurs'),
(28, 'Toronto Raptors'),
(29, 'Utah Jazz'),
(30, 'Washington Wizards');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadors`
--

CREATE TABLE `jugadors` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `cognoms` varchar(150) NOT NULL,
  `posicio` varchar(50) NOT NULL,
  `any_naixement` year(4) DEFAULT NULL,
  `nacionalitat` varchar(100) DEFAULT NULL,
  `biografia` text DEFAULT NULL,
  `imatge` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `ordre_alfabetic` int(11) NOT NULL,
  `anells` int(11) DEFAULT 0,
  `mvps` int(11) DEFAULT 0,
  `all_stars` int(11) DEFAULT 0,
  `salo_fama` tinyint(1) DEFAULT 0,
  `partits_jugats` int(11) DEFAULT 0,
  `punts` int(11) DEFAULT 0,
  `rebots` int(11) DEFAULT 0,
  `assistencies` int(11) DEFAULT 0,
  `robatoris` int(11) DEFAULT 0,
  `taps` int(11) DEFAULT 0,
  `dobles_dobles` int(11) DEFAULT 0,
  `triples_dobles` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadors`
--

INSERT INTO `jugadors` (`id`, `nom`, `cognoms`, `posicio`, `any_naixement`, `nacionalitat`, `biografia`, `imatge`, `video_url`, `ordre_alfabetic`, `anells`, `mvps`, `all_stars`, `salo_fama`, `partits_jugats`, `punts`, `rebots`, `assistencies`, `robatoris`, `taps`, `dobles_dobles`, `triples_dobles`) VALUES
(2, 'Michael', 'Jordan', 'Escorta', '1963', 'Estats Units', 'Michael Jordan és considerat un dels millors jugadors de la història del bàsquet. Va destacar especialment amb els Chicago Bulls, amb els quals va guanyar sis campionats de l\'NBA. Va destacar per la seva capacitat anotadora, competitivitat i habilitat en els moments decisius.', 'img/jugadors/michael_jordan.webp', 'https://www.youtube.com/watch?v=jbW4f60dCNA', 36, 6, 5, 14, 1, 1072, 32292, 6672, 5633, 2514, 893, 200, 28),
(3, 'Lebron', 'James', 'Aler', '1984', 'Estats Units', 'LeBron James és un jugador professional de bàsquet nascut el 30 de desembre de 1984 a Akron, Ohio. Considerat un dels millors jugadors de la història de l\'NBA, destaca per la seva versatilitat, capacitat física i visió de joc. Ha guanyat quatre campionats de l\'NBA i quatre premis MVP de temporada regular. Ha jugat als Cleveland Cavaliers, Miami Heat, Los Angeles Lakers i Philadelphia 76ers.', 'img/jugadors/lebron_james.webp', 'https://www.youtube.com/watch?v=-9lP95Qo-I0', 33, 4, 0, 22, 0, 1643, 43808, 12230, 12151, 2439, 1197, 626, 126),
(4, 'Kobe', 'Bryant', 'Escorta', '1978', 'Estats Units', 'Kobe Bryant va ser un jugador professional de bàsquet nascut el 23 d\'agost de 1978 a Filadèlfia. Va desenvolupar tota la seva carrera a l\'NBA amb Los Angeles Lakers. Conegut pel seu esperit competitiu i la seva tècnica ofensiva, va guanyar cinc campionats de l\'NBA, un premi MVP de temporada regular i dos MVP de les Finals. Va ingressar al Saló de la Fama el 2020.', 'img/jugadors/kobe_bryant.webp', 'https://www.youtube.com/watch?v=1fjhIWJSxfw', 12, 5, 1, 18, 1, 1346, 33643, 7047, 6306, 1944, 640, 176, 21),
(5, 'Stephen', 'Curry', 'Base', '1988', 'Estats Units', 'Stephen Curry és un jugador professional de bàsquet nascut el 14 de març de 1988 a Akron, Ohio. Juga als Golden State Warriors i és considerat un dels millors tiradors de la història de l\'NBA. Ha revolucionat el joc gràcies a la seva capacitat per anotar triples des de llargues distàncies. Ha guanyat quatre campionats de l\'NBA, dos premis MVP de temporada regular i un MVP de les Finals.', 'img/jugadors/stephen_curry.webp', 'https://www.youtube.com/watch?v=NHhTMh0nURA', 17, 4, 2, 12, 0, 1083, 26940, 5021, 6797, 1613, 285, 170, 10),
(6, 'Magic', 'Johnson', 'Base', '1949', 'Estats Units', 'Earvin \"Magic\" Johnson és un exjugador professional de bàsquet nascut el 14 d\'agost de 1959 a Lansing, Michigan. Va jugar als Los Angeles Lakers durant la seva carrera a l\'NBA i va ser una de les grans figures de l\'era Showtime. Destacava especialment per la seva visió de joc i capacitat de passada. Va guanyar cinc campionats de l\'NBA, tres premis MVP de temporada regular i va ingressar al Saló de la Fama el 2002.', 'img/jugadors/magic_johnson.webp', 'https://www.youtube.com/watch?v=prvjNFHSOj0', 34, 5, 3, 12, 1, 906, 17707, 6559, 10141, 1724, 374, 615, 138),
(7, 'Carmelo', 'Anthony', 'Aler', '1984', 'Estats Units', 'Carmelo Anthony és un exjugador professional de bàsquet nascut el 29 de maig de 1984 a Brooklyn, Nova York. Va destacar especialment per la seva capacitat anotadora i el seu joc ofensiu. Va començar la seva carrera a l\'NBA amb els Denver Nuggets i també va jugar als New York Knicks, Oklahoma City Thunder, Houston Rockets, Portland Trail Blazers i Los Angeles Lakers. Va ser seleccionat deu vegades per disputar l\'All-Star Game i va formar part de l\'equip oficial NBA 75th Anniversary Team.', 'img/jugadors/carmelo_anthony.webp', 'https://www.youtube.com/watch?v=Ut29ViTVqQM', 4, 0, 0, 10, 1, 1260, 28289, 7808, 3422, 1223, 644, 211, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadors_equips`
--

CREATE TABLE `jugadors_equips` (
  `jugador_id` int(11) NOT NULL,
  `equip_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadors_equips`
--

INSERT INTO `jugadors_equips` (`jugador_id`, `equip_id`) VALUES
(2, 5),
(2, 30),
(3, 6),
(3, 14),
(3, 16),
(3, 23),
(4, 14),
(5, 10),
(7, 8),
(7, 11),
(7, 14),
(7, 20),
(7, 21),
(7, 25);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equips`
--
ALTER TABLE `equips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Indices de la tabla `jugadors`
--
ALTER TABLE `jugadors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posicio_top` (`ordre_alfabetic`),
  ADD UNIQUE KEY `ordre_alfabetic` (`ordre_alfabetic`);

--
-- Indices de la tabla `jugadors_equips`
--
ALTER TABLE `jugadors_equips`
  ADD PRIMARY KEY (`jugador_id`,`equip_id`),
  ADD KEY `equip_id` (`equip_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equips`
--
ALTER TABLE `equips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `jugadors`
--
ALTER TABLE `jugadors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `jugadors_equips`
--
ALTER TABLE `jugadors_equips`
  ADD CONSTRAINT `jugadors_equips_ibfk_1` FOREIGN KEY (`jugador_id`) REFERENCES `jugadors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jugadors_equips_ibfk_2` FOREIGN KEY (`equip_id`) REFERENCES `equips` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
