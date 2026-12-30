-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 27 Eki 2026, 22:55:26
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `araba_galerisi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `arabalar`
--

CREATE TABLE `arabalar` (
  `id` int(11) NOT NULL,
  `marka` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `yil` int(11) NOT NULL,
  `fiyat` decimal(12,2) NOT NULL,
  `aciklama` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `arabalar`
--

INSERT INTO `arabalar` (`id`, `marka`, `model`, `yil`, `fiyat`, `aciklama`) VALUES
(1, 'Toyota', 'Corolla', 2020, 950000.00, 'Bakımlı, temiz aile arabası.'),
(2, 'Renault', 'Clio', 2022, 780000.00, 'Ekonomik ve şehir içi kullanıma uygun.'),
(3, 'Fiat', 'Egea', 2021, 820000.00, 'Geniş bagajlı, düşük kilometreli.'),
(4, 'volkswagen', 'golf', 201, 999999.00, '200k km de temiz kullanılmış');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hasarlar`
--

CREATE TABLE `hasarlar` (
  `id` int(11) NOT NULL,
  `araba_id` int(11) NOT NULL,
  `hasar_tarihi` date NOT NULL,
  `aciklama` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `hasarlar`
--

INSERT INTO `hasarlar` (`id`, `araba_id`, `hasar_tarihi`, `aciklama`) VALUES
(1, 1, '2024-01-01', 'agır hasarlı');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `arabalar`
--
ALTER TABLE `arabalar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `hasarlar`
--
ALTER TABLE `hasarlar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `araba_id` (`araba_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `arabalar`
--
ALTER TABLE `arabalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `hasarlar`
--
ALTER TABLE `hasarlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `hasarlar`
--
ALTER TABLE `hasarlar`
  ADD CONSTRAINT `hasarlar_ibfk_1` FOREIGN KEY (`araba_id`) REFERENCES `arabalar` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
