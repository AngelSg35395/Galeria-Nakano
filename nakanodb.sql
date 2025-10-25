-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-10-2025 a las 17:58:03
-- Versión del servidor: 8.0.42
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nakanodb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id_admin` int NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(50) NOT NULL,
  `security_key` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id_admin`, `username`, `password`, `security_key`) VALUES
(1, 'admin', '12345678', '1A2B3C4D');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes`
--

CREATE TABLE `imagenes` (
  `id_image` int NOT NULL,
  `path` varchar(300) NOT NULL DEFAULT '/imgns/null.webp',
  `descripcion` text NOT NULL,
  `username` varchar(30) NOT NULL,
  `likes` int NOT NULL DEFAULT '0',
  `category` enum('anime','manga','comunity') NOT NULL,
  `allPublic` tinyint(1) NOT NULL DEFAULT '1',
  `pub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `imagenes`
--

INSERT INTO `imagenes` (`id_image`, `path`, `descripcion`, `username`, `likes`, `category`, `allPublic`, `pub_date`) VALUES
(14, '/imgns/68ef1d542186c_1760501076.webp', 'Miku Nakano descansando en la cama, recostada sobre almohadas blancas, vistiendo una sudadera turquesa holgada. Su expresión es tranquila y relajada mientras duerme plácidamente.', 'MikuMatcha_39', 0, 'comunity', 1, '2025-10-15 04:04:36'),
(15, '/imgns/68ef1d7b8a2b4_1760501115.webp', 'Miku Nakano con un estilo moderno y casual, luciendo un top asimétrico en tonos azules y blancos. Su pose es coqueta con una mano bajo su barbilla, sobre un fondo azul decorado con estrellas.', 'WarriorPrincess_Miku', 0, 'comunity', 1, '2025-10-15 04:05:15'),
(16, '/imgns/68ef1d9e634b1_1760501150.webp', 'Miku Nakano en traje de Santa Claus, con un vestido rojo y blanco navideño junto a un árbol de Navidad decorado. Sostiene un osito de peluche mientras regala una sonrisa festiva.', 'HeadphoneQueen', 0, 'comunity', 1, '2025-10-15 04:05:50'),
(17, '/imgns/68ef1dccbad33_1760501196.webp', 'Miku Nakano con un adorable kimono estampado en tonos morados y rosas, decorado con patrones geométricos. Lleva un lazo con diseño de mariposa en su cabello y muestra una expresión dulce y tímida.', 'Miku_Sengoku', 0, 'comunity', 1, '2025-10-15 04:06:36'),
(18, '/imgns/68ef1df53ae84_1760501237.webp', 'Miku Nakano base. Su expresión es seria pero tranquila.', 'ChillVibes_Nakano', 0, 'comunity', 1, '2025-10-15 04:07:17'),
(20, '/imgns/68ef1e38e8e7a_1760501304.webp', 'Miku Nakano en un ambiente interior luminoso, vistiendo un crop top azul claro con botones y medias negras. Su pose es dinámica con un brazo levantado.', 'SilentWarrior_Miku', 0, 'comunity', 1, '2025-10-15 04:08:24'),
(21, '/imgns/68ef1e53103be_1760501331.webp', 'Miku Nakano disfrutando de una bebida de boba tea, vistiendo ropa casual y llevando audífonos. La iluminación cálida crea una atmósfera acogedora.', 'BluHeadphones', 0, 'comunity', 1, '2025-10-15 04:08:51'),
(22, '/imgns/68ef1e7376dc8_1760501363.webp', 'Miku Nakano con un look adorable, sosteniendo una taza rosa mientras lleva audífonos azules. Tiene un lazo decorativo en su cabello y una expresión dulce.', 'Nakano_Dreamer', 0, 'comunity', 1, '2025-10-15 04:09:23'),
(23, '/imgns/68ef1e8a2c879_1760501386.webp', 'Miku Nakano con una sudadera blanca con detalles azules y capucha puesta. Lleva audífonos y muestra una expresión tímida ante una pared de ladrillos.', 'MikuMelody_JP', 0, 'comunity', 1, '2025-10-15 04:09:46'),
(30, '/imgns/68ef1f6d72ec3_1760501613.webp', 'Miku Nakano con una sudadera azul clara con capucha, llevando audífonos alrededor de su cuello. Su expresión es tímida con un ligero sonrojo.', 'MikuVibes_Chill', 0, 'comunity', 1, '2025-10-15 04:13:33'),
(31, '/imgns/68ef1f9689ac2_1760501654.webp', 'Miku Nakano vistiendo un elegante kimono floral en tonos azules y verdes con adornos florales en su cabello. La imagen tiene un ambiente festivo y tradicional japonés.', 'ThirdSister_Miku', 0, 'comunity', 1, '2025-10-15 04:14:14'),
(32, '/imgns/68ef1faf186b9_1760501679.webp', 'Miku Nakano con audífonos y una sudadera azul clara, rodeada de elementos gráficos festivos. La composición tiene un estilo alegre y colorido.', 'SamuraiSoul_Nakano', 0, 'comunity', 1, '2025-10-15 04:14:39'),
(33, '/imgns/68ef1fca41815_1760501706.webp', 'Miku Nakano en un elaborado vestido estilo wa-lolita en tonos rosas y blancos, sosteniendo un abanico tradicional. El outfit incluye accesorios florales y lazos decorativos.', 'MikuWave_Aesthetic', 0, 'comunity', 1, '2025-10-15 04:15:06'),
(34, '/imgns/68ef215210274_1760502098.jpg', 'Miku sentada en una pose casual con sus característicos audífonos, vistiendo un suéter holgado y una falda oscura.', 'MangaArtist_Yuki', 0, 'manga', 1, '2025-10-15 04:21:38'),
(37, '/imgns/68ef22355085f_1760502325.jpg', 'Versión navideña de Miku vistiendo gorro de Santa, bufanda a rayas y abrigo oscuro con detalles de piel. Rodeada de copos de nieve, hace un gesto acogedor con sus manos. El texto dice \"メリクリ\" (Meri Kuri / \"Feliz Navidad\").', 'WinterQuint_Arts', 0, 'manga', 1, '2025-10-15 04:25:25'),
(39, '/imgns/68ef237b93193_1760502651.jpg', 'Miku Nakano haciendo uno de sus clásicos y lindos pucheros.', 'FanMiku_gg', 0, 'anime', 1, '2025-10-15 04:30:51'),
(42, '/imgns/68efc90ed63e3_1760545038.jpg', 'Miku', 'Gato Negro', 0, 'manga', 1, '2025-10-15 16:17:18'),
(49, '/imgns/68f62aa70b026_1760963239.webp', 'Miku Nakano amaneciendo con ropa bastante provocativa y sexy.', 'Nakano_ED', 0, 'comunity', 0, '2025-10-20 12:27:19'),
(52, '/imgns/68f69e8f28895_1760992911.jpg', 'Miku Nakano en una posición no muy family frindly', 'MikuSex', 0, 'comunity', 0, '2025-10-20 20:41:51'),
(53, '/imgns/68f6c35bc2aa0_1761002331.jpg', 'Miku en una ropa medica bastante sexi, lista para cuidarte amorosamente <3', 'MikuFan', 0, 'comunity', 1, '2025-10-20 23:18:51'),
(54, '/imgns/68f6c5d1a15b1_1761002961.jpg', 'Miku en una hermosa noche estrellada, aunque no tan linda como ella', 'StarMiku', 0, 'comunity', 1, '2025-10-20 23:29:21'),
(57, '/imgns/68f6c729a4e23_1761003305.jpg', 'Miku (//0w0//)', 'Futaroou Alterno', 0, 'comunity', 0, '2025-10-20 23:35:05'),
(58, '/imgns/68f6c760453f8_1761003360.png', 'Miku desnuda 😍💕 ', 'MikuFan', 0, 'comunity', 0, '2025-10-20 23:36:00'),
(59, '/imgns/68f6c78d0f3df_1761003405.jpg', 'Miku vestida de forma provocativa y sexy para ti 🥴😘', 'MikuLoveU', 0, 'comunity', 0, '2025-10-20 23:36:45'),
(60, '/imgns/68f713b9ae9a2_1761022905.png', 'Miku in a very compromising position ', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:01:45'),
(62, '/imgns/68f713edbf6a2_1761022957.png', 'Miku little devil ready to punish you ', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:02:38'),
(63, '/imgns/68f714721cc22_1761023090.jpg', 'Really Sexual Food', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:04:50'),
(64, '/imgns/68f714a24aea3_1761023138.jpg', 'A beautiful morning with the cute Miku', 'MikuFan', 0, 'comunity', 0, '2025-10-21 05:05:38'),
(65, '/imgns/68f714cdd3aac_1761023181.jpg', 'Miku\'s Attack ', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:06:22'),
(66, '/imgns/68f714ec42678_1761023212.jpg', 'Brotherhood is beautiful', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:06:52'),
(67, '/imgns/68f71508bae1e_1761023240.jpg', 'The Nakano', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:07:20'),
(68, '/imgns/68f71522bcfc0_1761023266.jpg', 'Shower party', 'NakanoR34', 0, 'comunity', 0, '2025-10-21 05:07:47'),
(69, '/imgns/68f715506c0be_1761023312.jpg', 'Miku swordsman ', 'StarMiku', 0, 'comunity', 0, '2025-10-21 05:08:32'),
(70, '/imgns/68f718486fbce_1761024072.jpg', 'Miku con el cabello negro.\r\n\r\nSe ve hermosa dio mío 🥺', 'Angel_Sg', 0, 'comunity', 1, '2025-10-21 05:21:12'),
(71, '/imgns/68f827164cbe6_1761093398.jpg', 'Miku recién levantada ', 'Elisa', 0, 'comunity', 1, '2025-10-22 00:36:38'),
(75, '/imgns/68fc41468409e_1761362246.jpg', 'Nosé que poner XD 👏', 'AlEXIS', 0, 'anime', 1, '2025-10-25 03:17:26'),
(76, '/imgns/68fc4225e47df_1761362469.jpg', 'Nosé que poner x2', 'AlEXIS', 0, 'anime', 1, '2025-10-25 03:21:09'),
(77, '/imgns/68fc42a0b29ce_1761362592.jpg', '\"NAH, I\'D WIN.\" ', 'AlEXIS', 0, 'manga', 1, '2025-10-25 03:23:12'),
(78, '/imgns/68fc42c286e09_1761362626.jpg', 'Nosé x3 ', 'AlEXIS', 0, 'manga', 1, '2025-10-25 03:23:46'),
(79, '/imgns/68fc433ac694c_1761362746.jpg', 'Yo...', 'AlEXIS', 0, 'comunity', 1, '2025-10-25 03:25:46'),
(80, '/imgns/68fc439b2f818_1761362843.jpg', 'Miku God ', 'AlEXIS', 0, 'comunity', 1, '2025-10-25 03:27:23'),
(81, '/imgns/68fc53a7ba542_1761366951.webp', 'fdvfdvf', 'fdvfvfd', 0, 'manga', 1, '2025-10-25 04:35:51');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indices de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  ADD PRIMARY KEY (`id_image`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  MODIFY `id_image` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
