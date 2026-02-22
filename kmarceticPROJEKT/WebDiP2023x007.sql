-- phpMyAdmin SQL Dump
-- version 4.5.4.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Aug 13, 2025 at 03:29 PM
-- Server version: 5.5.62-0+deb8u1
-- PHP Version: 7.2.25-1+0~20191128.32+debian8~1.gbp108445

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `WebDiP2023x007`
--

-- --------------------------------------------------------

--
-- Table structure for table `dnevnik`
--

CREATE TABLE `dnevnik` (
  `dnevnik_id` int(11) NOT NULL,
  `radnja` text NOT NULL,
  `upit` text NOT NULL,
  `datum_vrijeme` datetime NOT NULL,
  `fk_korisnik_korisnik_id` int(11) NOT NULL,
  `fk_tip_tip_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `dnevnik`
--

INSERT INTO `dnevnik` (`dnevnik_id`, `radnja`, `upit`, `datum_vrijeme`, `fk_korisnik_korisnik_id`, `fk_tip_tip_id`) VALUES
(1, 'Unos u bazu podataka', 'INSERT INTO Glasovanje (korisnik_id, termin_id, pjesma_id, datum_glasanja) VALUES (5, 2, 8, NOW());', '2025-06-04 06:15:00', 1, 2),
(2, 'Ažuriranje vrijednosti u atributima', 'UPDATE Pjesma SET status_id = 2 WHERE pjesma_id = 10;', '2025-02-20 13:16:22', 1, 2),
(3, 'Unos u bazu podataka', 'INSERT INTO EmitiranjePjesme (termin_id, pjesma_id, redoslijed) VALUES (4, 12, 1);', '2025-04-24 10:10:16', 1, 2),
(4, 'Brisanje podataka', 'DELETE FROM GlazbenaZelja WHERE status = \'odbijena\';', '2025-05-16 21:47:16', 1, 2),
(5, 'Ažuriranje podataka', 'UPDATE Pjesma SET status_id = 2 WHERE pjesma_id = 10;', '2025-04-17 04:31:37', 1, 2),
(6, '', 'DELETE * FROM GlazbenaZelja;', '2025-04-24 20:11:36', 1, 2),
(7, 'Ispis podataka ', 'SELECT komentar FROM Glasovanje WHERE korisnik_id = 3;', '2025-03-05 14:19:34', 1, 2),
(8, 'Ispis podataka', 'SELECT komentar FROM Glasovanje WHERE korisnik_id = 3;', '2024-12-19 14:22:40', 1, 2),
(9, 'Ispis podataka', 'SELECT email FROM Korisnik WHERE tip = \'administrator\';', '2025-02-25 08:45:20', 1, 2),
(10, 'Ispis podataka', 'SELECT * FROM Statistika WHERE postaja_id = 1 AND broj_prihvacenih > 10;', '2025-06-19 10:07:24', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `emitiranjePjesme`
--

CREATE TABLE `emitiranjePjesme` (
  `emitiranjePjesme_id` int(11) NOT NULL,
  `fk_pjesma_pjesma_id` int(11) NOT NULL,
  `fk_terminEmitiranja_terminEmitiranja_id` int(11) NOT NULL,
  `redoslijed` int(11) NOT NULL,
  `vrijeme_emitiranja` datetime NOT NULL,
  `napomena` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `emitiranjePjesme`
--

INSERT INTO `emitiranjePjesme` (`emitiranjePjesme_id`, `fk_pjesma_pjesma_id`, `fk_terminEmitiranja_terminEmitiranja_id`, `redoslijed`, `vrijeme_emitiranja`, `napomena`) VALUES
(1, 3, 4, 3, '2025-05-15 06:16:22', 'Pozdrav za mladoženje iz Petrinje'),
(2, 2, 7, 2, '2025-06-01 11:18:16', 'Pozdrav za čovjeka iz Zagreba'),
(3, 8, 1, 4, '2025-05-23 13:29:20', 'Normalno emitiranje'),
(4, 5, 10, 10, '2025-05-14 08:00:00', 'Happy hour uskoro počinje!'),
(5, 7, 6, 7, '2025-05-17 13:28:26', 'Pozdrav za ekipu iz Ivanić Grada'),
(6, 4, 2, 1, '2025-05-12 07:18:35', 'Normalno emitiranje'),
(7, 1, 3, 1, '2025-05-14 10:29:30', 'Pozdrav za ljude iz Splita'),
(8, 6, 9, 6, '2025-05-22 11:31:38', 'Normalno emitiranje'),
(9, 9, 5, 5, '2025-05-24 14:22:22', 'Klasično emitiranje'),
(10, 10, 8, 8, '2025-05-19 11:22:21', 'Klasično emitiranje');

-- --------------------------------------------------------

--
-- Table structure for table `glasovanje`
--

CREATE TABLE `glasovanje` (
  `glasovanje_id` int(11) NOT NULL,
  `terminEmitiranja_terminEmitiranja_id` int(11) NOT NULL,
  `fk_korisnik_korisnik_id` int(11) NOT NULL,
  `fk_pjesma_pjesma_id` int(11) DEFAULT NULL,
  `datum_glasanja` datetime NOT NULL,
  `komentar` varchar(45) DEFAULT NULL,
  `glas_gore` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `glasovanje`
--

INSERT INTO `glasovanje` (`glasovanje_id`, `terminEmitiranja_terminEmitiranja_id`, `fk_korisnik_korisnik_id`, `fk_pjesma_pjesma_id`, `datum_glasanja`, `komentar`, `glas_gore`) VALUES
(1, 5, 1, 4, '2025-06-10 10:25:00', 'Pjesma je odlična', 0),
(2, 4, 2, 6, '2025-05-20 12:20:34', NULL, 0),
(3, 6, 8, 6, '2025-06-18 09:22:17', NULL, 0),
(4, 1, 9, 10, '2025-06-18 08:30:00', NULL, 1),
(5, 3, 6, 4, '2025-06-12 12:28:43', NULL, 1),
(6, 7, 3, 7, '2025-05-14 08:16:14', 'Obožavam ovu pjesmu', 1),
(7, 5, 3, 5, '2025-06-12 08:26:34', 'Mrzim ovu pjesmu', 0),
(8, 3, 7, 9, '2025-06-11 16:25:00', NULL, 1),
(9, 8, 6, 8, '2025-05-22 10:18:22', NULL, 1),
(10, 9, 7, 9, '2025-05-22 11:17:00', NULL, 1),
(11, 5, 9, 8, '2025-05-24 13:20:25', NULL, 0),
(12, 6, 7, 3, '2025-05-23 11:16:14', NULL, 0),
(13, 9, 8, 5, '2025-05-24 19:12:34', NULL, 1),
(14, 9, 7, 6, '2025-06-18 09:13:18', NULL, 1),
(15, 7, 7, 8, '2025-06-12 13:17:30', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `glazbenaZelja`
--

CREATE TABLE `glazbenaZelja` (
  `glazbenaZelja_id` int(11) NOT NULL,
  `fk_pjesmaStatus_id` int(11) NOT NULL,
  `fk_korisnik_id` int(11) NOT NULL,
  `fk_terminEmitiranja_id` int(11) NOT NULL,
  `fk_pjesma_pjesma_id` int(11) NOT NULL,
  `datum_zahtjeva` datetime NOT NULL,
  `datum_odgovora` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `glazbenaZelja`
--

INSERT INTO `glazbenaZelja` (`glazbenaZelja_id`, `fk_pjesmaStatus_id`, `fk_korisnik_id`, `fk_terminEmitiranja_id`, `fk_pjesma_pjesma_id`, `datum_zahtjeva`, `datum_odgovora`) VALUES
(1, 1, 7, 7, 4, '2025-05-14 08:50:00', '2025-05-14 09:00:00'),
(2, 1, 9, 4, 9, '2025-05-16 08:30:00', '2025-05-17 09:00:00'),
(3, 1, 7, 4, 1, '2025-05-23 08:00:00', '2025-05-23 08:05:00'),
(4, 2, 1, 5, 2, '2025-05-14 08:00:00', '2025-05-14 10:26:19'),
(5, 3, 2, 9, 1, '2025-06-10 08:00:00', '2025-06-10 08:10:00'),
(6, 1, 9, 5, 9, '2025-06-23 13:41:00', '2025-06-23 13:45:15'),
(7, 1, 6, 6, 2, '2025-05-22 14:52:35', '2025-05-22 15:00:00'),
(8, 1, 3, 5, 6, '2025-05-19 15:34:00', '2025-05-19 16:00:14'),
(9, 3, 8, 3, 6, '2025-06-10 10:18:18', '2025-06-10 10:24:09'),
(10, 1, 11, 4, 6, '2025-06-19 08:14:14', '2025-06-19 09:26:47');

-- --------------------------------------------------------

--
-- Table structure for table `kategorijaPjesme`
--

CREATE TABLE `kategorijaPjesme` (
  `kategorijaPjesme_id` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL,
  `opis` text NOT NULL,
  `prijevod` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `kategorijaPjesme`
--

INSERT INTO `kategorijaPjesme` (`kategorijaPjesme_id`, `naziv`, `opis`, `prijevod`) VALUES
(1, 'Rock and roll', 'Vrsta je popularne glazbe, najčešće s vokalima, električnim i bas-gitarama, te naglašenim, jakim ritmom; u nekim podžanrovima rocka pojavljuju se i drugi instrumenti, primjerice saksofon.', 'Rock and Roll is characterized by a heavy beat and uncomplicated melodies. It first emerged as a fusion of rhythm and blues with country music. Common instruments used for Rock and Roll are the guitar, bass, and drums.'),
(2, 'Hip hop', 'Hip-hop glazba glazbeni je žanr nastao iz hip-hop pokreta, a čimbenici koji su utjecali na rani hip-hop su složeni i brojni. Iako se većini može uzeti korijen iz afričke kulture, multikulturalno društvo New York Cityja rezultiralo je raznim glazbenim utjecajima koji su pronalazili svoj put do hip-hop glazbe.', 'Hip hop dance is a style of street dance form that evolved from hip hop culture and hip hop music. It borrows elements from a number of different styles like African dance, tap, and ballet. Hip hop dance began as a freestyle dance performed in the streets by dance crews, mostly to hip hop music.'),
(3, 'Pop', 'Pop, popularna ili pop-glazba (od eng. popular, omiljen, iz lat. populus, narod), podvrsta je zabavne glazbe koja u pravilu sadrži jednostavne, pamtljive melodije i pripjeve. Često imaju „udicu” – jednu ili više glazbenih, ritmičkih ili vokalnih zamisli osmišljenih da ponavljanjem zakvače slušateljevu pažnju.', 'Pop music is an abbreviation of the word popular. It\'s a contemporary form of music that appeals to a very wide audience. It often includes a danceable tempo, easy to remember lyrics, and simple notation. Pop music is commonly found on mainstream radio stations and across a range of countries and cultures.'),
(4, 'Jazz', 'Jazz (ili džez) je glazbeni žanr koji je nastao u afroameričkim zajednicama New Orleansa, Sjedinjenim Državama, krajem 19. i početkom 20. stoljeća, a svoje je korijene povukao iz bluesa i ragtimea. Od početka doba jazza u 1920-ima, jazz je postao priznat kao veliki oblik glazbenog izričaja. Zajednički smisao afroamerikanaca i euroamerikanaca za nastup i izvedbu povezao je tada neovisnu tradicionalnu i popularnu glazbu', 'Jazz music can be defined as an American style of music, evolved from various musical styles, that makes use of syncopated rhythms, improvisation, and polyphonic ensemble music.'),
(5, 'Electro', 'Elektronička glazba je izraz koji se koristi za svu glazbu nastalu elektroničkim uređajima. Prema definiciji elektronički uređaji su uređaji niske snage koji koriste komponente poput tranzistora i integriranih strujnih krugova. Kroz ovu definiciju lako se odjeljuju instrumenti koji zvuk proizvode elektromehaničkim postupkom od onih koji za proizvodnju zvuka koriste elektroničke komponente. Primjer elektromehaničkog instrumenta je električna gitara, a primjeri elektroničkih instrumenata su sintesajzer i računalo.', 'Electronic music broadly is a group of music genres that employ electronic musical instruments, circuitry-based music technology and software, or general-purpose electronics (such as personal computers) in its creation. It includes both music made using electronic and electromechanical means (electroacoustic music).'),
(6, 'Funk', 'Funk odnosno funky je ritam, u kojem ima veliko značenje sinkopa. Pojavio se krajem šezdesetih godina – izvođači kao James Brown, Sly & The Family Stone i Funkadelic su bili pioniri funky žanra.', 'Funk is a music genre that originated in African-American communities in the mid-1960s when musicians created a rhythmic, danceable new form of music through a mixture of various music genres that were popular among African-Americans in the mid-20th century. It deemphasizes melody and chord progressions and focuses on a strong rhythmic groove of a bassline played by an electric bassist and a drum part played by a percussionist, often at slower tempos than other popular music.'),
(7, 'Country', 'Country glazba američki je glazbeni stil koji uključuje elemente narodne, bluegrass, blues i ruralne plesne glazbe. Povjesničari glazbe potječu iz južnih Apalačkih planina krajem 1920-ih, posebno u istočnom Tennesseeju i jugozapadnoj Virginiji. Tijekom dvadesetog stoljeća žanr se širio u svim smjerovima, posebno prema zapadu, što je navelo neke da ga nazivaju country zapadnom glazbom.', 'Country music is often seen as a style and genre of largely string-accompanied American popular music, usually vocalised, generally simple in form and harmony. The songs in the genre are generally romantic or melancholy ballads, accompanied by acoustic or electric guitar, banjo, violin and harmonicas.'),
(8, 'Blues', 'Blues je glazba naglašeno emotivnog (i manje narativnog) predznaka, čiji stihovi tematiziraju životnu svakodnevicu, od tuge i srdžbe i problema rasne nejednakosti do ljubavne čežnje, komičnih životnih situacija te otvorenih seksualnih aluzija.', 'Blues songs are lyrical rather than narrative; blues singers are expressing feelings rather than telling stories. The emotion expressed is generally one of sadness or melancholy, often due to problems of love but also oppression and hard times'),
(9, 'Heavy metal', 'Heavy metal, genre of rock music that includes a group of related styles that are intense, virtuosic, and powerful. Driven by the aggressive sounds of the distorted electric guitar, heavy metal is arguably the most commercially successful genre of rock music.', 'Heavy metal is traditionally characterized by loud distorted guitars, emphatic rhythms, dense bass-and-drum sound and vigorous vocals. Heavy metal subgenres variously emphasize, alter or omit one or more of these attributes.'),
(10, 'Reggae', 'Reggae je glazbeni žanr nastao na Jamajci u kasnim 1960im. Termin reggae se ponekad koristi u širem smislu i tada se odnosi na više vrsta jamajkanske glazbe, poput ska, dub i rocksteadyja. Reggae kao pojam u užem smislu se koristi kao specifičan naziv za određeni glazbeni stil koji je nastao razvojem rocksteadya. Prema tome reggae se dijeli u dvije podvrste: roots reggae i dancehall reggae, koji je nastao kasnih 1970-ih. Reggae ritam je prepoznatljiv po ritam gitari i bas bubnju koji udara treći beat svake mjere, što je poznato kao one drop. Ritam u reggaeu je sporiji nego kod njegovih prethodnika i često se veže uz rastafari pokret koji je utjecao na mnoge reggae glazbenike u sedamdesetih i osamdesetih godina prošloga stoljeća.', 'Popular music of Jamaican origin that combines native styles with elements of rock and soul music and is performed at moderate tempos with the accent on the offbeat');

-- --------------------------------------------------------

--
-- Table structure for table `konfiguracija`
--

CREATE TABLE `konfiguracija` (
  `konfiguracija_id` int(11) NOT NULL,
  `maksimalniBrojPrijava` int(11) NOT NULL,
  `trajanjeAktivacijskogKoda` int(11) NOT NULL,
  `trajanjeUvjetaKoristenja` int(11) NOT NULL,
  `trajanjeSesije` int(11) NOT NULL,
  `prijevod` varchar(45) DEFAULT NULL,
  `naziv` varchar(45) NOT NULL,
  `vrijednost` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `konfiguracija`
--

INSERT INTO `konfiguracija` (`konfiguracija_id`, `maksimalniBrojPrijava`, `trajanjeAktivacijskogKoda`, `trajanjeUvjetaKoristenja`, `trajanjeSesije`, `prijevod`, `naziv`, `vrijednost`) VALUES
(1, 3, 30, 256, 5400, '', 'trajanjeKolacica', '10800'),
(2, 3, 30, 2560, 5400, NULL, 'trajanjeAktivacijskogKoda', '60'),
(3, 6, 120, 6400, 5400, 'termsOfUseDuration', 'trajanjeUvjetaKoristenja', '4789'),
(4, 6, 3400, 12400, 6400, NULL, 'trajanjeSesije', '12400'),
(5, 5, 9400, 5400, 36000, NULL, 'maksimalniBrojPrijava', '10'),
(6, 10, 9020, 5026, 58943, NULL, 'trajanjeKolacica', '45745'),
(7, 3, 30, 2560, 5400, NULL, 'trajanjeUvjetaKoristenja', '5637'),
(8, 6, 120, 6400, 5400, 'termsOfUseDuration', 'trajanjeUvjetaKoristenja', '68326'),
(9, 6, 3400, 12400, 6400, NULL, 'maksimalniBrojPrijava', '7456'),
(10, 5, 9400, 5400, 36000, NULL, 'trajanjeSesije', '637456785');

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `korisnik_id` int(11) NOT NULL,
  `uloga_id` int(11) NOT NULL,
  `ime` varchar(45) NOT NULL,
  `prezime` varchar(45) NOT NULL,
  `korisnicko_ime` varchar(25) NOT NULL,
  `lozinka` varchar(25) NOT NULL,
  `salt` varchar(45) NOT NULL,
  `lozinka_sha256` char(64) NOT NULL,
  `email` varchar(45) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `aktivacijskiKod` varchar(45) NOT NULL,
  `datum_vrijeme_registracija` datetime DEFAULT NULL,
  `brojNeuspjesnihPrijava` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`korisnik_id`, `uloga_id`, `ime`, `prezime`, `korisnicko_ime`, `lozinka`, `salt`, `lozinka_sha256`, `email`, `status`, `aktivacijskiKod`, `datum_vrijeme_registracija`, `brojNeuspjesnihPrijava`) VALUES
(1, 4, 'Admin', 'Adminić', 'admin', 'admin', 'stolica', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'admin@foi.hr', 1, 'f4bpao2nbosnf45', '2025-05-15 07:06:21', 0),
(2, 3, 'Moderator', 'Moderatorić', 'mod', 'moderator', 'stol', 'cfde2ca5188afb7bdd0691c7bef887baba78b709aadde8e8c535329d5751e6fe', 'mod@foi.hr', 1, 'p2bp5g2naosuf44', '2025-05-13 11:09:13', 0),
(3, 2, 'Registrirani', 'Registriranić', 'registrirani', 'registrirani', 'monitor', '6edc6c724217715b1bc9d468d052e02e6c787f0d6cf41fb1ff1bccaba467a78d', 'registrirani@gmail.com', 1, 'hsoxoicvnoxnvci5', '2025-06-01 14:36:07', 1),
(5, 1, 'Neregistrirani', 'Neregistriranić', 'neregistrirani', 'neregistrirani', 'grebalica', 'd649cd3d86f4fe8cf7f0d5c9833a7fda7114ede18515150a55f890e42a3080e6', 'neregistrirani@hotmail.com', 0, 'gnosdfgniodsnogdfn3', NULL, NULL),
(6, 1, 'Pero', 'Perić', 'pperic', 'auto', 'super', '929260ad9b9ea9fe0f3553dd964f4ff3deb5792efd031a2b90f573fe91f012bb', 'pperic@gmail.com', 1, 'vMkVFKDVaP', NULL, NULL),
(7, 2, 'Matija', 'Potnar', 'mpotnar', 'popis', 'popara', '5ec4d61ecb4a1cec08d3096c31efaac50483d4663eb8434057c4e17e2589eba4', 'mpotnar@gmail.com', 1, '4mEi6Gbn03', '2025-05-14 08:47:13', 1),
(8, 3, 'Luka', 'Martinović', 'lmartinovic', 'trpimir', 'postolje', '17396452372eddcae57cbdc944de4160ba3b58b5f2ffc1e96cf8a6b44522782c', 'lmartinovic@gmail.com', 1, 'Yh6CMG2iai', '2025-05-06 06:03:17', 1),
(9, 4, 'Dominik', 'Strahonja', 'dstrahonja', 'growtopia', 'grow', 'growtopia', 'dstrahonja@foi.hr', 1, 'ns4NY0ZKlb', '2025-04-09 10:40:27', 0),
(10, 2, 'Adrian', 'Pavletovski', 'apavletovski', 'zanimanje', 'posao', '9c34367743273037f0e01a24c57f41bd1bbe4038e789467e8513a4dc90068123', 'apavletovski@hotmail.com', 0, 'VQ41agliZT', '2025-05-19 18:24:28', 5),
(11, 2, 'Luka', 'Bilić', 'lbilic', 'trump', 'orange', 'a60a52382d7077712def2a69eda3ba309b19598944aa459ce418ae53b7fb5d58', 'lbilic@gmail.com', 1, 'gNmZLsJS4j', '2025-05-13 08:25:18', 2);

-- --------------------------------------------------------

--
-- Table structure for table `moderatorPostaje`
--

CREATE TABLE `moderatorPostaje` (
  `fk_radioPostaja_id` int(11) NOT NULL,
  `fk_korisnik_id` int(11) NOT NULL,
  `komentar` varchar(45) DEFAULT NULL,
  `datum_postavljanja` datetime NOT NULL,
  `datum_prestanka` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `moderatorPostaje`
--

INSERT INTO `moderatorPostaje` (`fk_radioPostaja_id`, `fk_korisnik_id`, `komentar`, `datum_postavljanja`, `datum_prestanka`) VALUES
(1, 2, 'Preporučujem ovog moderatora', '2025-04-10 08:00:00', '2025-07-02 08:00:00'),
(2, 8, NULL, '2025-04-04 08:00:00', '2025-07-02 08:00:00'),
(3, 2, 'Promocija moderatora', '2025-05-14 08:00:00', '2025-09-16 08:00:00'),
(4, 8, NULL, '2025-04-20 08:00:00', '2025-05-21 08:00:00'),
(5, 2, NULL, '2025-04-25 08:00:00', '2025-08-06 08:00:00'),
(6, 2, NULL, '2025-04-10 08:00:00', '2025-07-16 08:00:00'),
(7, 8, NULL, '2025-04-19 08:00:00', '2025-05-21 08:00:00'),
(8, 2, NULL, '2025-04-02 08:00:00', NULL),
(9, 8, NULL, '2025-04-23 08:00:00', NULL),
(10, 8, NULL, '2025-04-18 08:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pjesma`
--

CREATE TABLE `pjesma` (
  `pjesma_id` int(11) NOT NULL,
  `fk_pjesmaStatus_id` int(11) NOT NULL,
  `fk_kategorijaPjesme_id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `izvodac` varchar(45) NOT NULL,
  `opis` mediumtext NOT NULL,
  `prijevod` mediumtext,
  `trajanje` int(11) NOT NULL,
  `zvuk_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `pjesma`
--

INSERT INTO `pjesma` (`pjesma_id`, `fk_pjesmaStatus_id`, `fk_kategorijaPjesme_id`, `naziv`, `izvodac`, `opis`, `prijevod`, `trajanje`, `zvuk_url`) VALUES
(1, 1, 3, 'Midnight city', 'M83', 'Midnight City" je pjesma francuskog sastava elektronske glazbe M83. Prvi put je objavljena u Francuskoj 16. kolovoza 2011., kao glavni singl sa šestog studijskog albuma grupe, Hurry Up, We\'re Dreaming (2011). Pjesmu su napisali Anthony Gonzalez, Yann Gonzalez, Morgan Kibby i Justin Meldal-Johnsen.', 'Midnight City" is a song by French electronic music band M83. It was first released in France on 16 August 2011, as the lead single from the group\'s sixth studio album, Hurry Up, We\'re Dreaming (2011). The song was written by Anthony Gonzalez, Yann Gonzalez, Morgan Kibby and Justin Meldal-Johnsen.', 241, 'https://www.youtube.com/watch?v=dX3k_QDnzHE&list=RDl8NHebm4nTY&index=6'),
(2, 1, 1, 'Eminence front', 'The Who', '"Eminence Front" pjesma je grupe Who koju je napisao i otpjevao glavni gitarist Pete Townshend. Pojavljuje se na desetom studijskom albumu grupe It\'s Hard (1982). Singl je ušao na Billboard Hot 100 25. prosinca 1982. dosegnuvši 68. mjesto.', '"Eminence Front" is a song by the Who, written and sung by lead guitarist Pete Townshend. It appears on the group\'s tenth studio album It\'s Hard (1982). The single entered Billboard Hot 100 on 25 December 1982, reaching number 68.', 324, 'https://www.youtube.com/watch?v=xODK_OwxpHM&list=RDl8NHebm4nTY&index=8'),
(3, 1, 9, 'Ich Will', 'Rammstein', '"Ich will" (njemački za "Želim") pjesma je njemačkog Neue Deutsche Härte benda Rammstein s njihovog trećeg studijskog albuma Mutter. Izvorno je objavljen u Njemačkoj 2001. godine. Njemački singl sadrži živu obradu pjesme Ramonesa "Pet Sematary" koju je otpjevao klavijaturist Rammsteina Christian "Flake" Lorenz. To je pjesma Martina Schindlera za europsku turneju', '"Ich will" (German for "I Want") is a song by German Neue Deutsche Härte band Rammstein from their third studio album Mutter. It was originally released in Germany in 2001. The German single contains a live cover of the Ramones song "Pet Sematary" sung by Rammstein keyboardist Christian "Flake" Lorenz. It is the walk-on song for Martin Schindler for the European Tour', 243, 'https://www.youtube.com/watch?v=EOnSh3QlpbQ&list=RDl8NHebm4nTY&index=12'),
(4, 3, 10, '54-46 Was My Number', 'Toots and the Maytals', '"54-46 (To je moj broj)" je pjesma Freda "Tootsa" Hibberta. Snimili su je Toots i Maytals, a izvorno je izdana za etiketu Beverley\'s na Jamajci i izdavačku kuću Pyramid u Velikoj Britaniji. Sljedeća verzija izdana godinu dana kasnije, "54-46 Was My Number", bila je jedna od prvih reggae pjesama koje su stekle široku popularnost izvan Jamajke, te se smatra jednom od pjesama koje definiraju žanr. Više puta je antologizirana, a naslovi nekoliko reggae antologija uključuju "54-46" u naslovu.', '"54-46 (That\'s My Number)" is a song by Fred "Toots" Hibbert. Recorded by Toots and the Maytals, the song was originally released on the Beverley\'s label in Jamaica and the Pyramid label in the UK. A follow-up version released a year later, "54-46 Was My Number", was one of the first reggae songs to receive widespread popularity outside Jamaica, and is seen as being one of the defining songs of the genre. It has been anthologised repeatedly and the titles of several reggae anthologies include "54-46" in their title.', 192, 'https://www.youtube.com/watch?v=h2aaNWe3C8E'),
(5, 1, 2, 'Miami', 'Will Smith', '"Miami" je pjesma američkog repera i glumca Willa Smitha s njegovog debitantskog solo albuma Big Willie Style (1997.). To je uzorak singla Whispersa iz 1979. "And the Beat Goes On". Objavljena kao singl 23. studenog 1998., pjesma je zauzela 17. mjesto Billboard Hot 100 i treće mjesto UK Singles Charta.', '"Miami" is a song by American rapper and actor Will Smith from his debut solo album, Big Willie Style (1997). It samples the Whispers\'s 1979 single "And the Beat Goes On". Released as a single on November 23, 1998, the song charted at number 17 on the Billboard Hot 100 and number three on the UK Singles Chart.', 214, 'https://www.youtube.com/watch?v=IwBS6QGsH_4'),
(6, 1, 4, 'Take five', 'Dave Brubeck', '"Take Five" je jazz standard koji je skladao Paul Desmond u 5 otkucaja po taktu, melodija se oslanja na blues ljestvicu, s harmonijom Es-mol. Prvi put je snimljena 1959. i treća je pjesma na albumu Time Out kvarteta Davea Brubecka. Često obrađivana od raznih izvođača, pjesma je najprodavanija jazz pjesma svih vremena i primljena u Grammy Hall of Fame, a često se smatra najvećim jazz standardom svih vremena.', '"Take Five" is a jazz standard composed by Paul Desmond in 5 beat per measure, the melody relying on the blues scale, with harmony E-flat minor. It was first recorded in 1959 and is the third track on Time Out by the Dave Brubeck Quartet. Frequently covered by a variety of artists, the track is the biggest-selling jazz song of all time and a Grammy Hall of Fame inductee, and is often regarded as the greatest jazz standard of all time.', 434, 'https://www.youtube.com/watch?v=tT9Eh8wNMkw&list=RDGMEMTmC-2iNKH_l8gQ1LHo9FeQ&index=18'),
(7, 3, 5, 'Barbra streisand', 'Duck Sauce', '"Barbra Streisand" je pjesma kanadsko-američkog DJ dua Duck Sauce. Objavljena je 10. rujna 2010. Pjesma je bila na vrhu ljestvica u Austriji, Belgiji, Finskoj, Nizozemskoj, Norveškoj, Škotskoj i Švicarskoj i dospjela među prvih deset ljestvica u Australiji, Danskoj, Francuskoj, Njemačkoj, Izraelu, Italiji, Irskoj, Španjolskoj, Švedskoj i Ujedinjenom Kraljevstvu. 30. studenog 2011. pjesma je nominirana na 54. dodjeli Grammyja za najbolju plesnu snimku. Također je predstavljen na Just Dance 3 za Nintendo Wii i Xbox Kinect.', '"Barbra Streisand" is a song by Canadian-American DJ duo Duck Sauce. It was released on September 10, 2010. The song topped the charts in Austria, Belgium, Finland, the Netherlands, Norway, Scotland, and Switzerland and peaked within the top ten of the charts in Australia, Denmark, France, Germany, Israel, Italy, Ireland, Spain, Sweden, and the United Kingdom. On November 30, 2011, the song received a nomination at the 54th Grammy Awards for Best Dance Recording. It was also featured on Just Dance 3 for the Nintendo Wii and the Xbox Kinect.', 275, 'https://www.youtube.com/watch?v=WK4HHaNhcgU'),
(8, 1, 6, 'Play That Funky Music', 'Wild Cherry', '"Play That Funky Music" je pjesma koju je napisao Rob Parissi, a snimio bend Wild Cherry. Singl je prvi put izdala diskografska kuća Sweet City iz Clevelanda u travnju 1976., a distribuirao ga je Epic Records. Izvođači na snimci su uključivali pjevačicu Parissi, električnu gitaristu Bryana Bassetta, basista Allena Wentza i bubnjara Rona Beitlea, uz session svirače Chucka Berginca, Jacka Brndiara (trube) i Joea Eckerta i Ricka Singera (saksofoni) u rifu rogova koji se provlači kroz stihove pjesme. Singl je bio broj 1 na Billboard Hot 100 18. rujna 1976.; također je bio broj 1 na Billboardovoj ljestvici Hot Soul Singles. Singl je dobio platinasti certifikat od strane Udruge diskografske industrije Amerike za pošiljke od preko 2 milijuna ploča i na kraju je prodano 2,5 milijuna samo u Sjedinjenim Državama.', '"Play That Funky Music" is a song written by Rob Parissi and recorded by the band Wild Cherry. The single was the first released by the Cleveland-based Sweet City record label in April 1976 and distributed by Epic Records. The performers on the recording included lead singer Parissi, electric guitarist Bryan Bassett, bassist Allen Wentz, and drummer Ron Beitle, with session players Chuck Berginc, Jack Brndiar (trumpets), and Joe Eckert and Rick Singer (saxes) on the horn riff that runs throughout the song\'s verses. The single hit No. 1 on the Billboard Hot 100 on September 18, 1976; it was also No. 1 on the Billboard Hot Soul Singles chart. The single was certified platinum by the Recording Industry Association of America for shipments of over 2 million records and eventually sold 2.5 million in the United States alone.', 301, 'https://www.youtube.com/watch?v=JTvlujbJ5vg'),
(9, 1, 7, 'A Bar Song (Tipsy)', 'Shaboozey', 'A Bar Song (Tipsy)" pjesma je američkog country glazbenika Shaboozeyja. Pjesma je objavljena 12. travnja 2024. kao četvrti singl s njegovog trećeg albuma Where I\'ve Been, Isn\'t Where I\'m Going. "A Bar Song (Tipsy)" izjednačila se s pjesmom "Old Town Road" Lil Nas X-a kao najdugovječnijom pjesmom broj jedan svih vremena na Billboard Hot 100 s 19 neuzastopnih tjedana na vrhu ljestvice, i najduže izvan Sjedinjenih Država, "A Bar Song (Tipsy)" bila je na vrhu ljestvica u Australiji, Belgiji (Flandrija), Kanadi, Irskoj, Norveškoj i Švedskoj, a dosegla je vrhunac među prvih deset ljestvica u Austriji, Belgiji (Valonija), Danskoj, Islandu, Nizozemskoj, Novom Zelandu, Južnoj Africi, Švicarska i Ujedinjeno Kraljevstvo.', 'A Bar Song (Tipsy)" is a song by American country musician Shaboozey. The song was released April 12, 2024, as the fourth single from his third album Where I\'ve Been, Isn\'t Where I\'m Going. "A Bar Song (Tipsy)" tied "Old Town Road" by Lil Nas X as the longest-running number-one song of all time on the Billboard Hot 100 with 19 non-consecutive weeks at the top of the chart, and the longest by a solo artist. Outside of the United States, "A Bar Song (Tipsy)" topped the charts in Australia, Belgium (Flanders), Canada, Ireland, Norway, and Sweden, and peaked within the top ten of the charts in Austria, Belgium (Wallonia), Denmark, Iceland, the Netherlands, New Zealand, South Africa, Switzerland, and the United Kingdom.', 152, 'https://www.youtube.com/watch?v=t7bQwwqW-Hc'),
(10, 3, 8, 'Thrill Is Gone', 'BB King', 'Producent Bill Szymczyk – da, isti onaj koji će nekoliko godina kasnije zaraditi milijune s The Eaglesima – izazvao je malu revoluciju kada je ovoj pjesmi dodao žičanu dionicu, inače jednu od mnogih glatkih balada koje je BB King snimio 60-ih. Producent nije imao dvojbe oko poliranja Kingova zvuka, snimanja s vrhunskim studijskim sviračima (umjesto s njegovim cestovnim bendom) i, u ovom slučaju, izgovaranja jednog od njegovih iskrenijih vokala. “Thrill Is Gone” nije bila prva ploča koja je spojila blues s popom, ali je bila najglađa i najuspješnija do sada (dosegnuvši 15. mjesto pop ploče) i postavila je pozornicu za mnoge crossovere koji dolaze. – Brett Milano', 'Producer Bill Szymczyk – yes, the same one who’d make millions a few years later with The Eagles – caused a small revolution when he added a string section to this track, otherwise one of many smooth ballads that BB King recorded in the 60s. The producer had no qualms about polishing King’s sound, recording him with top-flight studio players (instead of his road band) and, in this case, coaxing out one of his more heartfelt vocals. “Thrill Is Gone” wasn’t the first record to fuse blues with pop, but it was the smoothest and most successful to date (hitting No.15 as a pop record) and setting the stage for many crossovers to come. – Brett Milano', 268, 'https://www.youtube.com/watch?v=ioOzsi9aHQQ');

-- --------------------------------------------------------

--
-- Table structure for table `pjesmaStatus`
--

CREATE TABLE `pjesmaStatus` (
  `pjesmaStatus_id` int(11) NOT NULL,
  `vrstaStatusa` varchar(45) NOT NULL,
  `razlogStatusa` mediumtext NOT NULL,
  `opis` mediumtext NOT NULL,
  `datum_kreiranja` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `pjesmaStatus`
--

INSERT INTO `pjesmaStatus` (`pjesmaStatus_id`, `vrstaStatusa`, `razlogStatusa`, `opis`, `datum_kreiranja`) VALUES
(1, 'Prihvaćena', 'Pjesma je odlična!', 'Old school rock and roll koji se uvijek sluša na ovoj radio stanici!', '2025-04-23 14:15:28'),
(2, 'Odbijena od administratora', 'Ne sviđa mi se ova pjesma.', 'Pokušaj preporučiti neku drugu pjesmu, ova me osobno smeta.', '2025-04-11 08:34:13'),
(3, 'Odbijena od moderatora', 'Neprimjeren sadržaj!', 'Ova pjesma ne prati viziju naše radio postaje!', '2025-05-03 15:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `radioPostaja`
--

CREATE TABLE `radioPostaja` (
  `radioPostaja_id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `opis` text NOT NULL,
  `prijevod` text NOT NULL,
  `mjestoRadioPostaje` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `radioPostaja`
--

INSERT INTO `radioPostaja` (`radioPostaja_id`, `naziv`, `opis`, `prijevod`, `mjestoRadioPostaje`) VALUES
(1, 'Radio 101 FM', 'Prva ideja o Radiju pojavila se još 1981. kad su u vodstvu Omladine zagrebačke Pešćenice počeli razgovori o osnivanju novog medijskog prostora za mlade. Nakon Titove smrti, intelektualci i omladinski mediji u Ljubljani i Beogradu počeli su planirati korake prema slobodnijem izražavanju, no u Zagrebu je vladalo jednostranačje pa su politički sukobi bili rješavani unutar partije. Istovremeno, liberalne ideje Zapada dopirale su do mladih gdje je postojala kritična masa onih koji su drugačije gledali na sustav. Pojedinci na vlasti shvatili su da omladincima hitno treba ispušni ventil. Rješenje je bilo stvoriti vlastiti gdje će na jednom mjestu imati sve „problematične“ pod kontrolom.', 'The first idea for Radio appeared in 1981, when the leadership of the Zagreb Youth Pešćenica began discussions about establishing a new media space for young people. After Tito\'s death, intellectuals and youth media in Ljubljana and Belgrade began planning steps towards free expression, but Zagreb was ruled by a single party system, so political conflicts were resolved within the parties. At the same time, liberal ideas from the West reached young people, where there was a critical mass of those who viewed the system differently. Those in power realized that young people urgently needed an outlet. The solution was to create their own, where they would have all the "problematic" ones under control in one place.\r\n', 'Zagreb'),
(2, 'bravo!', 'Vrijeme je za samo glazbu. Svaki radni dan od 17 – 18 sati, taman dok ideš s posla bravo! ne prekida ono najbolje što nudi – i osjećaj i feeling.\r\n\r\nPojačaj bravo! gotov je radni dan – bravo ti!', 'It\'s time for just music. Every weekday from 5-6pm, just as you\'re leaving work, bravo! don\'t interrupt the best it has to offer – both the feeling and the emotion.\r\n\r\nTurn it up, bravo! the workday is over – bravo!', 'Zagreb'),
(3, 'Otvoreni radio', 'Otvoreni radio je privatna radijska postaja prevenstveno glazbene orijentacije, a zvukove dobre glazbe širi ne samo u Hrvatskoj, već i u ostatku Europe, sjevernoj Africi i na Bliskom istoku. Namijenjen je svima koji se uz njihovo društvo žele osjećati GOOD. Početak ove popularne radijske postaje obilježila je pjesma Last Christmas i tako obogatila hrvatsku radijsku scenu za još jednu postaju koja dan-danas ima brojne slušatelje. Otvoreni je također začetnik programa Singlica.com gdje slušatelji mogu saznati koja pjesma trenutno svira te dati svoju ocjenu. Upravo je za taj sjajan marketinški potez radio dobio E-novation priznanje Instituta Ruđer Bošković.', 'Otvoreni Radio is a private radio station with a primarily musical focus, spreading the sounds of good music not only in Croatia, but also in the rest of Europe, North Africa and the Middle East. It is intended for everyone who wants to feel GOOD in their company. The beginning of this popular radio station was marked by the song Last Christmas, thus enriching the Croatian radio scene with another station that still has many listeners today. Otvoreni is also the originator of the Singlica.com program, where listeners can find out what song is currently playing and give their rating. It was for this great marketing move that the radio received the E-novation award from the Ruđer Bošković Institute.', 'Zagreb'),
(4, 'Hrvatski radio', 'Hrvatski radio je sljednik negdašnje Radio-stanice Zagreb, koja je emitiranje započela 15. svibnja 1926. kao prva radiostanica na jugoistoku Europe. Emitiranje koje je započelo samo jednim programom koji se moglo slušati u Zagrebu i sjeverozapadnoj Hrvatskoj danas čini 16 programa, suvremenim distribucijskim kanalima dostupnih diljem svijeta.', 'Croatian Radio is the successor to the former Radio Station Zagreb, which began broadcasting on May 15, 1926, as the first radio station in southeastern Europe. What began with just one program that could be heard in Zagreb and northwestern Croatia, today comprises 16 programs, available worldwide through modern distribution channels.', 'Zagreb'),
(5, 'Radio max', 'Priznanje za 40-godišnje vođenje „Radio postaje Max“ stiglo je 2007. godine od udruženja  HURIN za direktora i vlasnika Dragutina Cerjana, a isto tako te godine i Nagrada Općine Maruševec za promicanje imena Općine. Iz svega navedenog vidljivo je da  nakon Radio Varaždina  odnosno Radio Varteksa kako se ranije zvao „Radio Max“ je drugi radio po starosti u županiji varaždinskoj.\r\n\r\nDanas on ima  pet stalno zaposlenih i emitira 24 sata program  na frekvenciji 99,3 MHz a po mnogim ispitivanjima  slušanosti, uvijek je pri vrhu  u varaždinskoj županiji.', 'Recognition for 40 years of running "Radio Station Max" came in 2007 from the HURIN association for the director and owner Dragutin Cerjan, and also that year the Maruševec Municipality Award for promoting the name of the Municipality. From all of the above, it is clear that after Radio Varaždin, or Radio Varteks as it was previously called, "Radio Max" is the second oldest radio station in the Varaždin County.\r\n\r\nToday, it has five full-time employees and broadcasts 24 hours a day on the frequency of 99.3 MHz, and according to many listening surveys, it is always at the top in the Varaždin County.', 'Varaždin'),
(6, 'Antena Zagreb', 'Antena Zagreb je radio koji emitira program na frekvenciji 89,7 MHz na području Grada Zagreba i Zagrebačke županije od 14. svibnja 2008. godine. Radio je sljedbenik Obiteljskog radija, nastao nakon temeljite promjene programske sheme tog radija.', 'Antena Zagreb is a radio station that broadcasts on the frequency 89.7 MHz in the area of ​​the City of Zagreb and Zagreb County since May 14, 2008. The radio station is a successor to Obiteljski radio, created after a thorough change in that radio\'s programming scheme.', 'Zagreb'),
(7, 'Hrvatski katolički radio', 'Hrvatski katolički radio (HKR) je hrvatska neprofitna radijska postaja s državnom koncesijom, dio Hrvatske katoličke mreže. Donosi cjelovita izvješća o događajima u Katoličkoj Crkvi u Hrvatskoj i svijetu, kao i o svim važnijim društvenim događajima. Program je popraćen svjetovnom i duhovnom glazbom.', 'Croatian Catholic Radio (HKR) is a Croatian non-profit radio station with a state concession, part of the Croatian Catholic Network. It provides comprehensive reports on events in the Catholic Church in Croatia and the world, as well as on all major social events. The program is accompanied by secular and spiritual music.', 'Zagreb'),
(8, 'Radio Kaj', 'Radio Kaj je radijski program koji emitira uglavnom na kajkavskom narječju, a ima veliki utjecaj u sjeverozapadnoj Hrvatskoj. Osnovana je 1995. godine, a danas je zreli medijski igrač sa sjedištem u Zagrebu. Program emitira i preko interneta, što mu omogućuje da doseže slušatelje širom svijeta. ', 'Radio Kaj is a radio program broadcasting mainly in the Kajkavian dialect, and has a large influence in northwestern Croatia. It was founded in 1995, and today it is a mature media player based in Zagreb. The program also broadcasts over the Internet, which allows it to reach listeners around the world.', 'Zagreb'),
(9, 'Radio Dalmacija', 'Radio Dalmacija je radio postaja s centrom u Splitu koja emitira u FM i DAB digitalnom formatu. Osnovana je 1995. godine. Emitiraju glazbu, vijesti i druge informacije. Vlasnik je Ivan Jurić-Kaćunić, a direktor Hrvoje Turić.', 'Radio Dalmacija is a radio station based in Split that broadcasts in FM and DAB digital formats. It was founded in 1995. It broadcasts music, news and other information. The owner is Ivan Jurić-Kaćunić, and the director is Hrvoje Turić.', 'Split'),
(10, 'Radio Vallis Aurea', 'Radio Vallis Aurea je radio u vlasništvu istoimenog poduzeća koji djeluje od 1994. godine i ima koncesiju za šire područje grada Požege. Sa dva odašiljača u Požegi i Pleternici, doseže glavni interesni dio Požeško-slavonske županije.', 'Radio Vallis Aurea is owned by the company of the same name, which has been operating since 1994 and has a concession for the wider area of ​​the city of Požega. With two transmitters in Požega and Pleternica, it reaches the main part of the Požega-Slavonia County.', 'Požega');

-- --------------------------------------------------------

--
-- Table structure for table `sesija`
--

CREATE TABLE `sesija` (
  `sesija_id` int(11) NOT NULL,
  `fk_korisnik_id` int(11) NOT NULL,
  `vrijeme_pocetka` datetime NOT NULL,
  `vrijeme_zavrsetka` datetime NOT NULL,
  `komentar` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `sesija`
--

INSERT INTO `sesija` (`sesija_id`, `fk_korisnik_id`, `vrijeme_pocetka`, `vrijeme_zavrsetka`, `komentar`) VALUES
(1, 1, '2025-05-15 08:00:00', '2025-05-15 10:27:07', 'Izmjene u sustavu'),
(2, 1, '2025-05-16 08:00:00', '2025-06-01 16:30:00', ''),
(3, 2, '2025-05-23 08:00:00', '2025-04-23 13:30:00', 'Moderiranje'),
(4, 3, '2025-06-01 12:30:00', '2025-06-01 18:18:00', NULL),
(5, 5, '2025-04-18 03:10:00', '2025-04-18 04:00:00', NULL),
(6, 6, '2025-05-21 11:00:00', '2025-05-21 16:31:00', NULL),
(7, 7, '2025-05-24 12:34:32', '2025-05-24 15:25:28', NULL),
(8, 8, '2025-05-28 08:00:00', '2025-06-01 17:18:26', 'Moderiranje sadržaja stranice'),
(9, 9, '2025-05-31 06:36:17', '2025-06-02 04:27:48', NULL),
(10, 10, '2025-05-30 10:33:19', '2025-05-30 14:23:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `statistika`
--

CREATE TABLE `statistika` (
  `statistika_id` int(11) NOT NULL,
  `fk_pjesma_pjesma_id` int(11) NOT NULL,
  `fk_radioPostaja_radioPostaja_id` int(11) NOT NULL,
  `razdoblje_od` datetime NOT NULL,
  `razdoblje_do` datetime NOT NULL,
  `broj_prihvacanja` int(11) NOT NULL,
  `broj_odbijanja` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `statistika`
--

INSERT INTO `statistika` (`statistika_id`, `fk_pjesma_pjesma_id`, `fk_radioPostaja_radioPostaja_id`, `razdoblje_od`, `razdoblje_do`, `broj_prihvacanja`, `broj_odbijanja`) VALUES
(1, 3, 7, '2025-04-01 00:00:00', '2025-05-01 00:00:00', 2, 1),
(2, 2, 5, '2025-05-01 00:00:00', '2025-06-01 00:00:00', 5, 0),
(3, 6, 4, '2025-05-01 00:00:00', '2025-06-01 00:00:00', 7, 3),
(4, 9, 1, '2025-06-01 00:00:00', '2025-07-01 00:00:00', 9, 0),
(5, 5, 6, '2025-08-01 00:00:00', '2025-09-01 00:00:00', 3, 7),
(6, 3, 7, '2025-05-01 08:00:00', '2025-05-08 08:00:00', 11, 5),
(7, 7, 4, '2025-05-13 08:00:00', '2025-05-18 08:00:00', 40, 12),
(8, 10, 10, '2025-05-20 08:00:00', '2025-06-17 08:00:00', 55, 46),
(9, 1, 6, '2025-05-21 00:00:00', '2025-05-22 00:00:00', 0, 5),
(10, 7, 7, '2025-05-22 08:00:00', '2025-05-22 14:00:00', 3, 0),
(11, 3, 2, '2025-06-18 08:30:00', '2025-06-18 18:00:00', 7, 0),
(12, 8, 10, '2025-05-19 10:21:00', '2025-05-20 08:00:00', 0, 4),
(13, 4, 7, '2025-05-21 08:00:00', '2025-05-21 14:00:00', 20, 0);

-- --------------------------------------------------------

--
-- Table structure for table `terminEmitiranja`
--

CREATE TABLE `terminEmitiranja` (
  `terminEmitiranja_id` int(11) NOT NULL,
  `fk_radioPostaja_id` int(11) NOT NULL,
  `fk_korisnik_id` int(11) NOT NULL,
  `datum_pocetka` datetime NOT NULL,
  `datum_zavrsetka` datetime NOT NULL,
  `nazivTermina` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `terminEmitiranja`
--

INSERT INTO `terminEmitiranja` (`terminEmitiranja_id`, `fk_radioPostaja_id`, `fk_korisnik_id`, `datum_pocetka`, `datum_zavrsetka`, `nazivTermina`) VALUES
(1, 1, 2, '2025-05-14 05:00:00', '2025-05-14 06:06:10', 'Happy hour '),
(2, 2, 8, '2025-06-03 09:15:00', '2025-06-03 11:06:23', NULL),
(3, 3, 2, '2025-05-21 07:10:00', '2025-05-21 09:04:13', NULL),
(4, 4, 1, '2025-05-15 08:15:00', '2025-05-16 06:13:10', '24 sata emitiranje'),
(5, 5, 2, '2025-05-28 10:00:00', '2025-05-28 19:47:46', NULL),
(6, 6, 8, '2025-05-03 09:30:00', '2025-05-03 10:24:24', NULL),
(7, 7, 2, '2025-06-02 09:30:00', '2025-06-02 11:14:18', NULL),
(8, 8, 1, '2025-05-22 08:30:00', '2025-05-22 12:43:53', NULL),
(9, 9, 1, '2025-05-07 16:30:00', '2025-05-08 00:30:21', NULL),
(10, 10, 2, '2025-05-27 07:30:00', '2025-06-01 12:18:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tipRadnje`
--

CREATE TABLE `tipRadnje` (
  `tip_id` int(11) NOT NULL,
  `name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tipRadnje`
--

INSERT INTO `tipRadnje` (`tip_id`, `name`) VALUES
(1, 'prijava/odjava'),
(2, 'rad s bazom'),
(3, 'ostale radnje');

-- --------------------------------------------------------

--
-- Table structure for table `uloga`
--

CREATE TABLE `uloga` (
  `uloga_id` int(11) NOT NULL,
  `naziv` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `uloga`
--

INSERT INTO `uloga` (`uloga_id`, `naziv`) VALUES
(1, 'Neregistrirani korisnik'),
(2, 'Registrirani korisnik'),
(3, 'Moderator'),
(4, 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `uvjetiKoristenja`
--

CREATE TABLE `uvjetiKoristenja` (
  `uvjetiKoristenja_id` int(11) NOT NULL,
  `fk_korisnik_korisnik_id` int(11) NOT NULL,
  `tekst` text NOT NULL,
  `datum_izmjene` datetime NOT NULL,
  `prijevod` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `uvjetiKoristenja`
--

INSERT INTO `uvjetiKoristenja` (`uvjetiKoristenja_id`, `fk_korisnik_korisnik_id`, `tekst`, `datum_izmjene`, `prijevod`) VALUES
(1, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-06-01 08:27:14', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(2, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-05-14 19:21:20', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(3, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-06-01 12:15:16', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(4, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-06-01 10:12:09', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(5, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-05-23 11:11:13', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(6, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-06-10 08:01:04', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(7, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-04-10 11:11:09', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(8, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-05-27 15:32:24', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(9, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-05-18 08:00:00', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.'),
(10, 1, 'Mi smo Fakultet organizacije i informatike, tvrtka registrirana u Hrvatskoj na adresi Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Naš porezni broj je 02024882310. Upravljamo web stranicom http://www.glazbenoEmitiranje.com ("Site"), mobilnom aplikacijom Glazbeno emitiranje ("Aplikacija"), kao i svim drugim povezanim proizvodima i uslugama koji upućuju ili povezuju na ove pravne uvjete ("Pravni uvjeti") (zajedničkim nazivom "Usluge"). Sustav omogućuje planiranje streamanja vaših glazbenih želja na radio postaji.', '2025-05-09 11:15:16', 'We are Faculty of Organization and Informatics, a company registered in Croatia at Pavlinska ul. 2, Varaždin, Varaždinska županija 42000. Our vat number is 02024882310. We operate the website http://www.glazbenoEmitiranje.com (the "Site"), the mobile application Glazbeno emitiranje (the "App"), as well as any other related products and services that refer or link to these legal terms (the "Legal Terms") (collectively, the "Services"). The system allows for planning of streaming of your music wishes on a radio station.');

-- --------------------------------------------------------

--
-- Table structure for table `virtualnoVrijeme`
--

CREATE TABLE `virtualnoVrijeme` (
  `virtualnoVrijeme_id` int(11) NOT NULL,
  `fk_korisnik_korisnik_id` int(11) NOT NULL,
  `pomak` int(11) NOT NULL,
  `vrijemePostavke` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `virtualnoVrijeme`
--

INSERT INTO `virtualnoVrijeme` (`virtualnoVrijeme_id`, `fk_korisnik_korisnik_id`, `pomak`, `vrijemePostavke`) VALUES
(1, 1, 2056, '2025-05-07 11:19:26'),
(2, 1, 5378, '2025-04-17 15:22:25'),
(3, 1, 3796, '2025-06-01 13:24:00'),
(4, 1, 2547, '2025-06-02 11:33:26'),
(5, 1, 7643, '2025-05-15 13:26:33'),
(6, 1, 4681, '2025-05-22 14:16:00'),
(7, 1, 6894, '2025-05-02 12:18:54'),
(8, 1, 4537, '2025-03-13 16:31:30'),
(9, 1, 5647, '2025-03-20 18:20:24'),
(10, 1, 6321, '2025-03-06 13:29:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dnevnik`
--
ALTER TABLE `dnevnik`
  ADD PRIMARY KEY (`dnevnik_id`,`fk_korisnik_korisnik_id`,`fk_tip_tip_id`),
  ADD KEY `fk_dnevnik_korisnik_idx` (`fk_korisnik_korisnik_id`),
  ADD KEY `fk_dnevnik_tip1_idx` (`fk_tip_tip_id`);

--
-- Indexes for table `emitiranjePjesme`
--
ALTER TABLE `emitiranjePjesme`
  ADD PRIMARY KEY (`emitiranjePjesme_id`),
  ADD KEY `fk_pjesma_has_terminEmitiranja_terminEmitiranja1_idx` (`fk_terminEmitiranja_terminEmitiranja_id`),
  ADD KEY `fk_pjesma_has_terminEmitiranja_pjesma1_idx` (`fk_pjesma_pjesma_id`);

--
-- Indexes for table `glasovanje`
--
ALTER TABLE `glasovanje`
  ADD PRIMARY KEY (`glasovanje_id`,`terminEmitiranja_terminEmitiranja_id`,`fk_korisnik_korisnik_id`),
  ADD KEY `fk_glasovanje_terminEmitiranja1_idx` (`terminEmitiranja_terminEmitiranja_id`),
  ADD KEY `fk_glasovanje_korisnik1_idx` (`fk_korisnik_korisnik_id`),
  ADD KEY `fk_glasovanje_pjesma1_idx` (`fk_pjesma_pjesma_id`);

--
-- Indexes for table `glazbenaZelja`
--
ALTER TABLE `glazbenaZelja`
  ADD PRIMARY KEY (`glazbenaZelja_id`,`fk_pjesmaStatus_id`,`fk_korisnik_id`,`fk_terminEmitiranja_id`,`fk_pjesma_pjesma_id`),
  ADD KEY `fk_glazbenaZelja_pjesmaStatus1_idx` (`fk_pjesmaStatus_id`),
  ADD KEY `fk_glazbenaZelja_korisnik1_idx` (`fk_korisnik_id`),
  ADD KEY `fk_glazbenaZelja_terminEmitiranja1_idx` (`fk_terminEmitiranja_id`),
  ADD KEY `fk_glazbenaZelja_pjesma1_idx` (`fk_pjesma_pjesma_id`);

--
-- Indexes for table `kategorijaPjesme`
--
ALTER TABLE `kategorijaPjesme`
  ADD PRIMARY KEY (`kategorijaPjesme_id`);

--
-- Indexes for table `konfiguracija`
--
ALTER TABLE `konfiguracija`
  ADD PRIMARY KEY (`konfiguracija_id`);

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`korisnik_id`),
  ADD KEY `fk_korisnik_uloga1_idx` (`uloga_id`);

--
-- Indexes for table `moderatorPostaje`
--
ALTER TABLE `moderatorPostaje`
  ADD PRIMARY KEY (`fk_radioPostaja_id`,`fk_korisnik_id`),
  ADD KEY `fk_moderatorPostaje_korisnik1_idx` (`fk_korisnik_id`);

--
-- Indexes for table `pjesma`
--
ALTER TABLE `pjesma`
  ADD PRIMARY KEY (`pjesma_id`,`fk_pjesmaStatus_id`,`fk_kategorijaPjesme_id`),
  ADD KEY `fk_pjesma_pjesmaStatus1_idx` (`fk_pjesmaStatus_id`),
  ADD KEY `fk_pjesma_kategorijaPjesme1_idx` (`fk_kategorijaPjesme_id`);

--
-- Indexes for table `pjesmaStatus`
--
ALTER TABLE `pjesmaStatus`
  ADD PRIMARY KEY (`pjesmaStatus_id`);

--
-- Indexes for table `radioPostaja`
--
ALTER TABLE `radioPostaja`
  ADD PRIMARY KEY (`radioPostaja_id`);

--
-- Indexes for table `sesija`
--
ALTER TABLE `sesija`
  ADD PRIMARY KEY (`sesija_id`,`fk_korisnik_id`),
  ADD KEY `fk_sesija_korisnik1_idx` (`fk_korisnik_id`);

--
-- Indexes for table `statistika`
--
ALTER TABLE `statistika`
  ADD PRIMARY KEY (`statistika_id`,`fk_radioPostaja_radioPostaja_id`),
  ADD KEY `fk_statistika_radioPostaja1_idx` (`fk_radioPostaja_radioPostaja_id`),
  ADD KEY `fk_statistika_pjesma1_idx` (`fk_pjesma_pjesma_id`);

--
-- Indexes for table `terminEmitiranja`
--
ALTER TABLE `terminEmitiranja`
  ADD PRIMARY KEY (`terminEmitiranja_id`,`fk_radioPostaja_id`,`fk_korisnik_id`),
  ADD KEY `fk_terminEmitiranja_radioPostaja1_idx` (`fk_radioPostaja_id`),
  ADD KEY `fk_terminEmitiranja_korisnik1_idx` (`fk_korisnik_id`);

--
-- Indexes for table `tipRadnje`
--
ALTER TABLE `tipRadnje`
  ADD PRIMARY KEY (`tip_id`);

--
-- Indexes for table `uloga`
--
ALTER TABLE `uloga`
  ADD PRIMARY KEY (`uloga_id`);

--
-- Indexes for table `uvjetiKoristenja`
--
ALTER TABLE `uvjetiKoristenja`
  ADD PRIMARY KEY (`uvjetiKoristenja_id`,`fk_korisnik_korisnik_id`),
  ADD KEY `fk_uvjetiKoristenja_korisnik1_idx` (`fk_korisnik_korisnik_id`);

--
-- Indexes for table `virtualnoVrijeme`
--
ALTER TABLE `virtualnoVrijeme`
  ADD PRIMARY KEY (`virtualnoVrijeme_id`,`fk_korisnik_korisnik_id`),
  ADD KEY `fk_virtualnoVrijeme_korisnik1_idx` (`fk_korisnik_korisnik_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dnevnik`
--
ALTER TABLE `dnevnik`
  MODIFY `dnevnik_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `glasovanje`
--
ALTER TABLE `glasovanje`
  MODIFY `glasovanje_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT for table `glazbenaZelja`
--
ALTER TABLE `glazbenaZelja`
  MODIFY `glazbenaZelja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `kategorijaPjesme`
--
ALTER TABLE `kategorijaPjesme`
  MODIFY `kategorijaPjesme_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `konfiguracija`
--
ALTER TABLE `konfiguracija`
  MODIFY `konfiguracija_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `korisnik_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `pjesma`
--
ALTER TABLE `pjesma`
  MODIFY `pjesma_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `pjesmaStatus`
--
ALTER TABLE `pjesmaStatus`
  MODIFY `pjesmaStatus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `radioPostaja`
--
ALTER TABLE `radioPostaja`
  MODIFY `radioPostaja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `sesija`
--
ALTER TABLE `sesija`
  MODIFY `sesija_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `statistika`
--
ALTER TABLE `statistika`
  MODIFY `statistika_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
--
-- AUTO_INCREMENT for table `terminEmitiranja`
--
ALTER TABLE `terminEmitiranja`
  MODIFY `terminEmitiranja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `tipRadnje`
--
ALTER TABLE `tipRadnje`
  MODIFY `tip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `uloga`
--
ALTER TABLE `uloga`
  MODIFY `uloga_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `uvjetiKoristenja`
--
ALTER TABLE `uvjetiKoristenja`
  MODIFY `uvjetiKoristenja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `virtualnoVrijeme`
--
ALTER TABLE `virtualnoVrijeme`
  MODIFY `virtualnoVrijeme_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `dnevnik`
--
ALTER TABLE `dnevnik`
  ADD CONSTRAINT `fk_dnevnik_korisnik` FOREIGN KEY (`fk_korisnik_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_dnevnik_tip1` FOREIGN KEY (`fk_tip_tip_id`) REFERENCES `tipRadnje` (`tip_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `emitiranjePjesme`
--
ALTER TABLE `emitiranjePjesme`
  ADD CONSTRAINT `fk_pjesma_has_terminEmitiranja_pjesma1` FOREIGN KEY (`fk_pjesma_pjesma_id`) REFERENCES `pjesma` (`pjesma_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_pjesma_has_terminEmitiranja_terminEmitiranja1` FOREIGN KEY (`fk_terminEmitiranja_terminEmitiranja_id`) REFERENCES `terminEmitiranja` (`terminEmitiranja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `glasovanje`
--
ALTER TABLE `glasovanje`
  ADD CONSTRAINT `fk_glasovanje_korisnik1` FOREIGN KEY (`fk_korisnik_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_glasovanje_pjesma1` FOREIGN KEY (`fk_pjesma_pjesma_id`) REFERENCES `pjesma` (`pjesma_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_glasovanje_terminEmitiranja1` FOREIGN KEY (`terminEmitiranja_terminEmitiranja_id`) REFERENCES `terminEmitiranja` (`terminEmitiranja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `glazbenaZelja`
--
ALTER TABLE `glazbenaZelja`
  ADD CONSTRAINT `fk_glazbenaZelja_korisnik1` FOREIGN KEY (`fk_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_glazbenaZelja_pjesma1` FOREIGN KEY (`fk_pjesma_pjesma_id`) REFERENCES `pjesma` (`pjesma_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_glazbenaZelja_pjesmaStatus1` FOREIGN KEY (`fk_pjesmaStatus_id`) REFERENCES `pjesmaStatus` (`pjesmaStatus_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_glazbenaZelja_terminEmitiranja1` FOREIGN KEY (`fk_terminEmitiranja_id`) REFERENCES `terminEmitiranja` (`terminEmitiranja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD CONSTRAINT `fk_korisnik_uloga1` FOREIGN KEY (`uloga_id`) REFERENCES `uloga` (`uloga_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `moderatorPostaje`
--
ALTER TABLE `moderatorPostaje`
  ADD CONSTRAINT `fk_moderatorPostaje_korisnik1` FOREIGN KEY (`fk_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_moderatorPostaje_radioPostaja1` FOREIGN KEY (`fk_radioPostaja_id`) REFERENCES `radioPostaja` (`radioPostaja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `pjesma`
--
ALTER TABLE `pjesma`
  ADD CONSTRAINT `fk_pjesma_kategorijaPjesme1` FOREIGN KEY (`fk_kategorijaPjesme_id`) REFERENCES `kategorijaPjesme` (`kategorijaPjesme_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_pjesma_pjesmaStatus1` FOREIGN KEY (`fk_pjesmaStatus_id`) REFERENCES `pjesmaStatus` (`pjesmaStatus_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `sesija`
--
ALTER TABLE `sesija`
  ADD CONSTRAINT `fk_sesija_korisnik1` FOREIGN KEY (`fk_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `statistika`
--
ALTER TABLE `statistika`
  ADD CONSTRAINT `fk_statistika_pjesma1` FOREIGN KEY (`fk_pjesma_pjesma_id`) REFERENCES `pjesma` (`pjesma_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_statistika_radioPostaja1` FOREIGN KEY (`fk_radioPostaja_radioPostaja_id`) REFERENCES `radioPostaja` (`radioPostaja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `terminEmitiranja`
--
ALTER TABLE `terminEmitiranja`
  ADD CONSTRAINT `fk_terminEmitiranja_korisnik1` FOREIGN KEY (`fk_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_terminEmitiranja_radioPostaja1` FOREIGN KEY (`fk_radioPostaja_id`) REFERENCES `radioPostaja` (`radioPostaja_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `uvjetiKoristenja`
--
ALTER TABLE `uvjetiKoristenja`
  ADD CONSTRAINT `fk_uvjetiKoristenja_korisnik1` FOREIGN KEY (`fk_korisnik_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `virtualnoVrijeme`
--
ALTER TABLE `virtualnoVrijeme`
  ADD CONSTRAINT `fk_virtualnoVrijeme_korisnik1` FOREIGN KEY (`fk_korisnik_korisnik_id`) REFERENCES `korisnik` (`korisnik_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
