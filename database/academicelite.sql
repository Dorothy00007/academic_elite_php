-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2024 at 03:21 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `academicelite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(5) NOT NULL,
  `aname` varchar(10) NOT NULL,
  `aemail` varchar(30) NOT NULL,
  `apassword` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `aname`, `aemail`, `apassword`) VALUES
(1, 'admin2', 'academicelite123@gmail.com', 'academicelite@123'),
(4, 'admin3', 'admin156@gmail.com', 'admin156'),
(5, 'admin3', 'admin13@gmail.com', 'admin13');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `cid` int(10) NOT NULL,
  `cname` varchar(20) NOT NULL,
  `cfee` varchar(10) NOT NULL,
  `cstdate` date NOT NULL,
  `cday` varchar(20) NOT NULL,
  `ctime` varchar(20) NOT NULL,
  `cduration` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`cid`, `cname`, `cfee`, `cstdate`, `cday`, `ctime`, `cduration`) VALUES
(1, 'Elementary', '700000', '2024-02-28', 'Wed/Thu', '9:00-11:00 (am)', 4),
(2, 'Pre-Intermediate', '150000', '2024-02-09', 'Fri,Sat', '4:00-6:00 (pm)', 4),
(3, 'Intermediate', '200000', '2024-04-25', 'Sat,Sun', '9:00-11:30 (am)', 5),
(4, 'Upper-Intermediate', '250000', '2024-03-20', 'Wed,Thu,Fri', '9:00-10:00 (am)', 5),
(5, 'Advanced', '300000', '2024-05-07', 'Tue,Wed', '1:00-3:30 (pm)', 6),
(6, 'Mastery', '350000', '2024-04-23', 'Tue,Wed,Thu', '4:00-6:00 (pm)', 7);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `eid` int(10) NOT NULL,
  `ename` varchar(30) NOT NULL,
  `eemail` varchar(30) NOT NULL,
  `ephone` varchar(12) NOT NULL,
  `ecourse` varchar(20) NOT NULL,
  `eaddress` text NOT NULL,
  `edate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`eid`, `ename`, `eemail`, `ephone`, `ecourse`, `eaddress`, `edate`) VALUES
(1, 'Zin Yadanar', 'zin@gmail.com', '09796681742', 'Elementary', 'Nattalin', '2024-02-04'),
(2, 'Nway Oo Nilar', 'nilar@gmail.com', '09965235458', 'Elementary', 'No 2 Myo Thit , Pyay', '2024-02-11'),
(3, 'Htet Aung Shine', 'htet23@gmail.com', '09523654896', 'Mastery', 'Nay Kyaw Tan Street, Pyay', '2024-02-01'),
(4, 'Hsu Nadi', 'nadi32@gmail.com', '09854123659', 'Pre-intermediate', 'Thegon', '2024-02-09'),
(5, 'Han Thawtar Phyu', 'hanthaw1345@gmail.com', '09854256985', 'Advanced', 'Paungdale', '2024-02-02'),
(6, 'Naing Lin Aung', 'naing544@gmail.com', '09785693214', 'Elementary', 'Shwedaung', '2024-02-13'),
(7, 'Kyaw Wunna', 'kyaw12@gmail.com', '09771985454', 'Pre-intermediate', 'Paungde', '2024-02-01'),
(8, 'Su Yadi Hlaing', 'yadi55@gmail.com', '09257337511', 'Advanced', 'Zigon', '2024-01-17'),
(9, 'Kay Thi Aung', 'kaythi44@gmail.com', '09681378989', 'Upper-intermediate', 'Aunglan', '2024-01-25'),
(10, 'Shin Thant Mon', 'shin677@gmail.com', '09421171170', 'Elementary', 'Shwedaung', '2024-01-20'),
(11, 'Ko Ko Aung', 'ko89@gmail.com', '09262724889', 'Elementary', 'Wetpoke', '2024-01-06'),
(12, 'Shwe Zin Tun', 'shwe99@gmail.com', '09887335465', 'Advanced', 'Myanaung', '2024-02-14'),
(13, 'Tun Tun Oo', 'tun88@gmail.com', '09258665311', 'Elementary', 'Thayet', '2024-02-23'),
(14, 'Shwe Sin Oo', 'shwe76@gmail.com', '09654128989', 'Intermediate', 'Paukkhaung', '2024-02-19'),
(15, 'Saw Akari', 'akari66@gmail.com', '094213785643', 'Upper-intermediate', 'Nattalin', '2024-02-10'),
(16, 'Hnin Shwe Zin', 'hnin38@gmail.com', '09765422231', 'Elementary', 'Minhla', '2024-02-14'),
(17, 'Phoo Phoo', 'Phoo67@gamil.com', '09896761212', 'Upper-intermediate', 'OakshitPin', '2024-02-23'),
(18, 'Arkar Zaw', 'arkar89@gmail.com', '09436668732', 'Advanced', 'Pyay', '2024-02-28'),
(19, 'Zaw Myo Tun', 'zaw33@gmail.com', '09768177732', 'Mastery', 'Thegon', '2024-02-28'),
(20, 'Hein Wai Yan', 'hein76@gmail.com', '09762204161', 'Intermediate', 'Pyay', '2024-02-20'),
(21, 'Thian Bhone Htet', 'thian456@gmail.com', '09455342312', 'Elementary', 'Nattalin', '2024-02-22'),
(22, 'Shwe Yee', 'shwe478@gmail.com', '09783245612', 'Intermediate', 'Htain Taw', '2024-02-13'),
(23, 'Myat Theingi', 'myat842@gmail.com', '094236894933', 'Advanced', 'Letpandan', '2024-02-01'),
(24, 'Eaindra', 'eain490@gmail.com', '09796845681', 'Intermediate', 'Thayet', '2024-02-15'),
(25, 'Yadanar', 'yadanar367@gmail.com', '09787230334', 'Pre-Intermediate', 'Paukkhaung', '2024-02-06'),
(26, 'Naing Min Latt', 'naing236@gmail.com', '09427036112', 'Elementary', 'Pyay', '2024-02-10'),
(27, 'Zon Pwint Phyu', 'zon578@gmail.com', '09682347890', 'Advanced', 'Paungde', '2024-02-13'),
(28, 'Kyi Phyu Han', 'kyi974@gmail.com', '0978435126', 'Mastery', 'Yangon', '2024-02-22'),
(29, 'Zin Wutt Yee Zaw', 'zin379@gmail.com', '09796681742', 'Mastery', 'Nattalin', '2024-02-07'),
(30, 'Yoon Pa Pa', 'yoon774@gmail.com', '09427087939', 'Advanced', 'Nattalin', '2024-02-13'),
(31, 'Yu Yu May', 'yu989@gmail.com', '09891888819', 'Intermediate', 'Pyay', '2024-02-21'),
(32, 'Thiha Zaw', 'thiha77@gmail.com', '09798177788', 'Upper-intermediate', 'Pyay', '2024-02-15'),
(33, 'Zaw Wanna', 'zaw10@gmail.com', '09453768491', 'Mastery', 'Thayet', '2024-02-13'),
(34, 'Wint Yamone Hlaing', 'yamone880@gmail.com', '09672341212', 'Advanced', 'Shwedaung', '2024-02-15'),
(35, 'Aye Sabal', 'sabal78@gmail.com', '09433675688', 'Pre-intermediate', 'Zigon', '2024-02-09'),
(36, 'Soe Moe Aung', 'soe676@gmail.com', '09760431243', 'Elementary', 'Letpandan', '2024-02-20'),
(37, 'Thae Thae', 'thae22@gmail.com', '09768177781', 'Advanced', 'Aunglan', '2024-02-14'),
(38, 'Min Thiha Zaw', 'zaw11@gmail.com', '09257777543', 'Pre-intermediate', 'Paungde', '2024-02-20'),
(39, 'Phoo Phoo', 'phoo99@gmail.com', '09876433219', 'Mastery', 'Paukkhoung', '2024-02-10'),
(40, 'Myint Myint Khine', 'khine19@gmail.com', '09260672311', 'Intermediate', 'Minhla', '2024-02-14'),
(41, 'Zaw Min Aung', 'zaw33@gmail.com', '0925111170', 'Elementary', 'OakshitPin', '2024-02-21'),
(42, 'Shwe Yi Oo', 'shwe67@gmail.com', '09798173421', 'Upper-intermediate', 'Wetpoke', '2024-02-07'),
(43, 'Thu Ya Zaw', 'zaw99@gmail.com', '09678452241', 'Elementary', 'Myanaung', '2024-02-09'),
(44, 'Myo Min Zaw', 'myo48@gmail.com', '09953994604', 'Mastery', 'Pyay', '2024-02-21'),
(45, 'Htet Htet Zin', 'htet89@gmail.com', '09871286512', 'Elementary', 'Paungdae', '2024-02-09'),
(46, 'Tun Tun', 'tun55@gmail.com', '0943098992', 'Mastery', 'OakshitPin', '2024-02-08'),
(47, 'Pan Yaung', 'pan66@gmail.com', '0949027883', 'Advanced', 'Letpandan', '2024-02-14'),
(48, 'Zayar Tun', 'zayar44@gamil.com', '09267724398', 'Upper-intermediate', 'Aunglan', '2024-02-09'),
(49, 'Phyo Kyaw', 'phyo224@gmail.com', '09245778431', 'Pre-intermediate', 'Pyay', '2024-02-07'),
(50, 'Akari Htet Myat', 'htet34@gmail.com', '09245249331', 'Pre-intermediate', 'Thayet', '2024-02-09'),
(51, 'Min Hein Wai', 'apple45@gmail.com', '09250817087', 'Elementary', 'Paungde', '2024-02-14'),
(52, 'Chit San Thu', 'chitchit2gmail.com', '09453778655', 'Elementary', 'Nattalin', '2024-02-09'),
(53, 'Chan', 'chan2@gmail.com', '09267756478', 'Advanced', 'Aunglan', '2024-02-07'),
(54, 'Aung Kaung Min', 'aungkaungmin@gmail.com', '09423751744', 'Advanced', 'Minhla', '2024-02-09'),
(55, 'Min Thuya Aung', 'minmin@gmail.com', '09675432978', 'Advanced', 'Pyay', '2024-02-08'),
(56, 'Kaung Myat Thu', 'kaungkaung23@gmail.com', '09659821643', 'Pre-intermediate', 'Inn Ma', '2024-02-21'),
(57, 'Hnin Thit Sar Aung', 'thitsar34@gmail.com', '09954276109', 'Advanced', 'Sinde', '2024-02-10'),
(58, 'Mu Mu Thin', 'thin@gmail.com', '09965432879', 'Elementary', 'Sinmizwe', '2024-02-14'),
(59, 'Muyar Hnin', 'mumu@gmail.com', '09965380754', 'Elementary', 'Gyo Gone', '2024-02-07'),
(60, 'Moe Thae Pwint', 'thaemoe@gmail.com', '09678543021', 'Pre-intermediate', 'Bo Lel Gone', '2024-02-03'),
(61, 'Myint Zu Khin', 'zuzu34@gmail.com', '09264539052', 'Advanced', 'Htankone', '2024-02-07'),
(62, 'Min Kaday Aung', 'kaday56@gmail.com', '09452337894', 'Elementary', 'Kyee Thea', '2024-02-08'),
(63, 'Ahraun Yuki', 'yuki@gmail.com', '09423861324', 'Advanced', 'Thayetthonepin', '2024-02-09'),
(64, 'Ei Ei Phyo', 'phyoe45@gmail.com', '09245387601', 'Mastery', 'Padigon', '2024-02-05'),
(65, 'Aung Myat Moe', 'myatmoe@gmail.com', '09267734523', 'Elementary', 'Tititut', '2024-02-09'),
(66, 'Aung Min Soe', 'aungmin@gmail.com', '09682736449', 'Advanced', 'Shwedaung', '2024-02-04'),
(67, 'May Hnin Kyi', 'mayhnin@gmail.com', '09766865331', 'Mastery', 'Daung Sun', '2024-02-05'),
(68, 'Moe Myint Thu', 'moemyint@gmail.com', '09267745096', 'Advanced', 'Padaung', '2024-02-06'),
(69, 'Aung Thwin Oo', 'aung5@gmail.com', '09452789021', 'Elementary', 'Pyay', '2024-02-08'),
(70, 'Chuu Chuu', 'chu@gmail.com', '09562876390', 'Pre-intermediate', 'Minhla', '2024-02-04'),
(71, 'Aye Myat Thu', 'ayemt@gmail.com', '09459064201', 'Elementary', 'Wetpok', '2024-02-06'),
(72, 'Chuu Myat Noe', 'chuumn@gmail.com', '09463546309', 'Pre-intermediate', 'Inn Ma', '2024-02-07'),
(73, 'Chue Shwe Sin Min', 'shwe@gmail.com', '09457645767', 'Elementary', 'Shwe Daung', '2024-02-08'),
(74, 'Dar Dar Naing', 'dar@gmail.com', '09467372467', 'Elementary', 'Sinde', '2024-02-08'),
(75, 'Aye Sandar Wai', 'ayes@gmail.com', '09457630924', 'Advanced', 'Nyaungbinzeik', '2024-02-08'),
(76, 'Ei Thanzar Mon', 'eitz@gmail.com', '09236524767', 'Upper-intermediate', 'Kamma', '2024-02-07'),
(77, 'Hnin Wint Yee', 'hnina@gmail.com', '09347376788', 'Advanced', 'Oke Shit Pin', '2024-02-13'),
(78, 'Khin Thuzar Aung', 'khint@gmail.com', '09465745767', 'Elementary', 'Pyay', '2024-02-15'),
(79, 'Kyi Zin Thant', 'kyi45@gmail.com', '09250817687', 'Advanced', 'Pyay', '2024-02-21'),
(80, 'Kyu May', 'kyu34@gmail.com', '09678545621', 'Mastery', 'Pyay', '2024-02-19'),
(81, 'Hnin Yu Paing', 'hnin2@gmail.com', '09245888431', 'Elementary', 'Sinde', '2024-02-08'),
(82, 'Hein Khant Thaw', 'hein1@gmail.com', '09678443021', 'Pre-intermediate', 'Shwe Daung', '2024-02-13'),
(83, 'Han Ni', 'han224@gmail.com', '09267723478', 'Elementary', 'Myanaung', '2024-02-10'),
(84, 'Ei Shwe Sin', 'kaungkaung89@gmail.com', '09987821643', 'Elementary', 'Ye Nan Thar', '2024-02-13'),
(85, 'Zin Wutt Ye Theint', 'zinzin@gmail.com', '09245098431', 'Elementary', 'Kyaungu', '2024-02-08'),
(86, 'Zwe Htet Naing', 'zwe@gmail.com', '09453778547', 'Elementary', 'Paungdale', '2024-02-07'),
(87, 'Yair Yint Aung', 'yair24@gmail.com', '09245789431', 'Advanced', 'Thegon', '2024-02-02'),
(88, 'Thae Su Mon', 'thae3@gmail.com', '09659821453', 'Pre-intermediate', 'Inawgon', '2024-02-13'),
(89, 'Shine Si Thu Tun', 'shine34@gmail.com', '09954276109', 'Elementary', 'Gyobingauk', '2024-02-21'),
(90, 'Pyae	', 'pyae5@gmail.com', '09965432845', 'Elementary', 'Htanshitpin', '2024-02-20'),
(91, 'Nay Chi', 'naychi@gmail.com', '09954276091', 'Elementary', 'Minhla', '2024-02-21'),
(92, 'Saint Yati', 'saintyati@gmail.com', '09659821543', 'Mastery', 'Gyobinguak', '2024-02-21'),
(93, 'Aye Thiri Aung', 'ayethiri@gmail.com', '09872310653', 'Elementary', 'Paungde', '2024-02-27'),
(94, 'Aye Nandar Myint', 'aye45@gmail.com', '09245287631', 'Elementary', 'Pyay', '2024-02-17'),
(95, 'Axel', 'aa@gmail.com', '09543901764', 'Pre-intermediate', 'Monyo', '2024-02-19'),
(96, 'Aye Myat San', 'ayem@gmail.com', '09245249221', 'Advanced', 'Monyo', '2024-02-27'),
(97, 'Kaung Myat Shein', 'kaung12@gmail.com', '09267734578', 'Elementary', 'Okpho', '2024-02-07'),
(98, 'Chaw Su', 'chaw@gmail.com', '094237512444', 'Elementary', 'Nattalin', '2024-02-15'),
(99, 'May July Moe', 'may224@gmail.com', '09259717087', 'Elementary', 'Sit Kwin', '2024-02-13'),
(100, 'May Zin Kyaw', 'may2@gmail.com', '09453779744', 'Elementary', 'Othegon', '2024-02-09'),
(101, 'Phyo Thuzar Lin', 'ph45@gmail.com', '09954276139', 'Advanced', 'Letpadan', '2024-02-14'),
(102, 'Paing Zin Moe', 'pzin@gmail.com', '09423751655', 'Elementary', 'Tharrawaddy', '2024-02-19'),
(103, 'Yoon Hay Marn Htun', 'yo224@gmail.com', '09250817078', 'Elementary', 'Pyay', '2024-02-09'),
(104, 'Zu Zu Hlaing', 'mo@gmail.com', '09678546781', 'Elementary', 'Paungde', '2024-02-20'),
(105, 'Zin Poeei Phyu', 'zin45@gmail.com', '09250817034', 'Elementary', 'Pyay', '2024-02-12'),
(106, 'Shwe Ya Min Htun', 'shwe23@gmail.com', '09678540978', 'Elementary', 'Sinde', '2024-02-14'),
(107, 'Si Thu Phyo', 'si45@gmail.com', '09954276786', 'Elementary', 'Wetpok', '2024-02-13'),
(108, 'Se Sar Moe Myint Wai', 'se23@gmail.com', '09965431279', 'Elementary', 'Minhla', '2024-02-08'),
(109, 'Ei Thinzar Phyo', 'ei224@gmail.com', '09675432969', 'Elementary', 'Othegon', '2024-02-19'),
(110, 'Su Hlaing Thin', 'hlaing@gmail.com', '09965464379', 'Elementary', 'Letpandan', '2024-02-15'),
(111, 'Aye Mya Mya Kyi', 'mya@gmail.com', '09250817056', 'Elementary', 'Okpho', '2024-02-05'),
(112, 'Hmue Hmue', 'hmue@gmail.com', '09678556021', 'Elementary', 'Sit Kwin', '2024-02-13'),
(113, 'Naing Lin Aung', 'ngne2435@gmail.com', '09785693214', 'Advanced', 'No 3, Min Road, Nattalin ', '2024-02-24'),
(114, 'May Mi Oo', 'maym35@gmail.com', '09898489456', 'Pre-intermediate', 'No 3, Min Road, Nattalin ', '2024-02-24'),
(115, 'Nilar Nwe', 'nilar23@gmail.com', '09456892312', 'Intermediate', 'PaYaGyi St, Paundge', '2024-02-26'),
(116, 'MIn Thein Kha', 'ziaih561@gmail.com', '09856478592', 'Upper-intermediate', 'Myo Thit St , Pyay', '2024-02-26'),
(117, 'Myo Min Thura', 'myominthu441@gmail.com', '09754826315', 'Advanced', 'Shwedaung', '2024-02-26'),
(118, 'Min Min Tun', 'min451@gmail.com', '09475121315', 'Advanced', 'Shwedaung', '2024-02-26'),
(119, 'Swe Nilar', 'swe51@gmail.com', '09895654854', 'Elementary', 'Pyay', '2024-02-26'),
(122, 'ouu', 'mail324@gmail.com', '09898454654', 'Pre-intermediate', 'ajsgng', '2024-02-27'),
(124, 'hhofgojg', 'gaoigj@gmail.com', '09427087939', 'Pre-intermediate', '4874gan0gj', '2024-02-27'),
(125, 'Mar Mar Wai', 'mar344@gmail.com', '09427087939', 'Intermediate', 'Pyay', '2024-02-28'),
(126, 'Zin Zin', 'zin87@gmail.com', '09956847899', 'Pre-intermediate', 'Pyay', '2024-02-28'),
(127, 'Yati', 'yati78@gmail.com', '09956845151', 'Pre-intermediate', 'Pyay', '2024-02-28'),
(128, 'Eaint Yupar', 'eaint78@gmail.com', '09956845157', 'Intermediate', 'Letpadan', '2024-02-28'),
(129, 'Ye Yint Aung', 'yeyint88@gmail.com', '09956845677', 'Upper-intermediate', 'Nattalin', '2024-02-28'),
(130, 'Shoon Lae Naychi', 'shoon676@gmail.com', '09956849812', 'Advanced', 'Paukkhaung', '2024-02-28'),
(131, 'Arkar Kyaw', 'arkar90@gmail.com', '09898458766', 'Mastery', 'Zigon', '2024-02-28'),
(132, 'Khun La Yaung', 'khun344@gmail.com', '09687725336', 'Upper-intermediate', 'Paungde', '2024-02-28'),
(133, 'Myo Min Zaw', 'myo23@gmail.com', '09234509548', 'Upper-intermediate', 'Pyay', '2024-02-28'),
(134, 'Yoon Moe Swe', 'moes23@gmail.com', '09675429713', 'Intermediate', 'Pyay', '2024-02-28'),
(135, 'Swe Swe', 'swe@gmail.com', '09543065209', 'Pre-intermediate', 'Pyay', '2024-02-28'),
(136, 'Yoon Myat Thiri', 'myatth@gmail.com', '09407954044', 'Upper-intermediate', 'Wetpoke', '2024-02-28'),
(137, 'Ava Hmue', 'ava@gmail.com', '09435432875', 'Pre-intermediate', 'Aunglan', '2024-02-28'),
(138, 'Htet Paing Kyaw', 'htet23@gmail.com', '09466787489', 'Upper-intermediate', 'Aunglan', '2024-02-28'),
(139, 'Zeuri', 'zeuri@gmail.com', '09657884787', 'Upper-intermediate', 'Paungde', '2024-02-28'),
(140, 'Su Yati Moe', 'yati67@gmail.com', '09543543243', 'Upper-intermediate', 'Pyay', '2024-02-28'),
(141, 'Phue Thinzar Soe', 'phue@gmail.com', '09435432865', 'Upper-intermediate', 'Pyay', '2024-02-28'),
(142, 'Min Min ', 'min@gmail.com', '09771985445', 'Intermediate', 'Pyay', '2024-02-28'),
(143, 'Aye Aye', 'aye23@gmail.com', '09567788890', 'Intermediate', 'Pyay', '2024-02-28'),
(144, 'Zon Zon', 'zon2@gmail.com', '09257337523', 'Intermediate', 'Pyay', '2024-02-28'),
(145, 'Aye Hla Moe', 'aye34@gmail.com', '09567788458', 'Intermediate', 'Pyay', '2024-02-28'),
(146, 'Htet Htet', 'htet34@gmail.com', '09771985443', 'Intermediate', 'Pyay', '2024-02-28'),
(147, 'Hla Myo Nwe', 'aye34@gmail.com', '09567788454', 'Intermediate', 'Pyay', '2024-02-28'),
(148, 'Su May Moe', 'maymoe@gmail.com', '09457897643', 'Intermediate', 'Pyay', '2024-02-28'),
(149, 'Moe Sett', 'sett@gmail.com', '09567788347', 'Intermediate', 'Pyay', '2024-02-28'),
(150, 'Su Min San', 'san@gmail.com', '09457897623', 'Intermediate', 'Pyay', '2024-02-28'),
(151, 'Aye San', 'aye3@gmail.com', '09567788334', 'Intermediate', 'Pyay', '2024-02-28'),
(152, 'Yoon Pa ', 'yoon76@gmail.com', '09785693214', 'Pre-intermediate', 'Pyay', '2024-02-28'),
(153, 'Htet Phoo Khing', 'phoo67@gmail.com', '09673210328', 'Upper-intermediate', 'Htonebo', '2024-02-28'),
(154, 'Hlaing Myat Mon', 'hlaing56@gmail.com', '09875645656', 'Upper-intermediate', 'Paungdae', '2024-02-28');

-- --------------------------------------------------------

--
-- Table structure for table `imagetable`
--

CREATE TABLE `imagetable` (
  `id` int(10) NOT NULL,
  `filename` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `imagetable`
--

INSERT INTO `imagetable` (`id`, `filename`) VALUES
(1, 0x6861696b7975752e6a7067),
(2, 0x6d6f7269617274792e6a7067),
(3, 0x6c6f6e646f6e2e6a7067),
(4, 0x6b656e6d612e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `rid` int(10) NOT NULL,
  `rname` varchar(30) NOT NULL,
  `remail` varchar(20) NOT NULL,
  `rpassword` varchar(20) NOT NULL,
  `rcpw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`rid`, `rname`, `remail`, `rpassword`, `rcpw`) VALUES
(1, 'Ma Pa Pa Win Thwin', 'rosie766@gmail.com', '9988rosie', '9988rosie'),
(2, 'Ma Zin Wut Yee Zaw', 'wutyee99@gmail.com', '666dorothy', '666dorothy'),
(3, 'Ma Zon Pwint Phyu', 'zpwint18@gmail.com', 'zeuri9090', 'zeuri9090'),
(4, 'Mg Aung Min Thu', 'aung9090@gmail.com', 'aung2222', 'aung2222'),
(5, 'Mg Zwe  Pyae Phyo', 'zwe898@gmail.com', '321zwe', '321zwe'),
(6, 'Dorothy', 'dorothy231@gmail.com', 'dd@123', 'dd@123'),
(7, 'Zon Pwint Phyu', 'zonpwint45@gmail.com', 'zon@#45', 'zon@#45'),
(8, 'Naing Nain', 'naing18@gmail.com', '4546511@na', '4546511@na'),
(9, 'may thingyan', 'may32@gmail.com', 'may#345', 'may#345'),
(10, 'Min Min Naing', 'min457@gmail.com', 'min@168', 'min@168'),
(11, 'Ei Khaing', 'ei57@gmail.com', 'ei454@168', 'ei454@168'),
(12, 'Yu Nandar', 'yun34@gmail.com', 'yu!345@pw', 'yu!345@pw'),
(13, 'Jue Jue', 'jue45@gmail.com', 'jue#w3', 'jue#w3'),
(14, 'Nan Khan Khin', 'khan463@gmail.com', 'khan463@', 'khan463@'),
(15, 'Marlar Win', 'mar26@gmail.com', 'marlar23', 'marlar23'),
(16, 'Jue Nandar', 'jue34@gmail.com', 'jue#23', 'jue#23'),
(17, 'Thu Thu Nwe', 'thu234@gmail.com', 'thu$345', 'thu$345'),
(18, 'Yun Pa Pa', 'yun23@gmail.com', '12345', '12345'),
(19, 'ei myat', 'eimyat23@gmail.com', '123456', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `tid` int(10) NOT NULL,
  `timg` varchar(50) NOT NULL,
  `tname` varchar(20) NOT NULL,
  `temail` varchar(20) NOT NULL,
  `tnrc` varchar(20) NOT NULL,
  `tphone` varchar(12) NOT NULL,
  `tcourse` varchar(25) NOT NULL,
  `taddress` varchar(100) NOT NULL,
  `tsalary` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`tid`, `timg`, `tname`, `temail`, `tnrc`, `tphone`, `tcourse`, `taddress`, `tsalary`) VALUES
(1, 'pf5.jpg', 'U Nay Myo Aung', 'aung965@email.com', '7/patata(N)155256', '09956231456', 'Elementary, Intermediate', 'No 2, Jasmine Street, Pyay.', '650000'),
(2, 'pf8.jpg', 'Daw Nwe Nwe', 'pa786@gmail.com', '14/maapa(N)089654', '09745896214', 'Advanced', 'No 32, Min Ye Kyaw Swar st Pyay.', '300000'),
(3, 'pf9.jpg', 'Daw Win Aye', 'win888@gmail.com', '12/pamana(N)005213', '09452365987', 'Upper-Intermediate', 'No 9, Shwe SaPal St, Pyay.', '300000'),
(4, 'pf6.jpg', 'Daw Su Su Htwe', 'su788@gmail.com', '8/malama(N)125364', '09785214635', 'Pre-Intermediate', 'No 2, Kabar Soe st, Pyay', '300000'),
(5, 'pf4.jpg', 'U Thian Bhone Htet', 'thian23@gmail.com', '3/napata(N)120325', '09985642312', 'Mastery', 'No 23. Min Road Nattalin.', '350000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `imagetable`
--
ALTER TABLE `imagetable`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`tid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `cid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `eid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT for table `imagetable`
--
ALTER TABLE `imagetable`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `rid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `tid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
