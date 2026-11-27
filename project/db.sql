create database qgenerator;
use qgenerator; 
-- phpMyAdmin SQL Dump
-- version 4.1.4
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2017 at 05:08 PM
-- Server version: 5.6.15-log
-- PHP Version: 5.5.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `qgenerator`
--

-- --------------------------------------------------------

--
-- Table structure for table `chapter`
--

CREATE TABLE IF NOT EXISTS `chapter` (
  `chap_id` int(4) NOT NULL AUTO_INCREMENT,
  `chap_sno` int(2) DEFAULT NULL,
  `chap_name` varchar(50) DEFAULT NULL,
  `csid` int(4) DEFAULT NULL,
  PRIMARY KEY (`chap_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `chapter`
--

INSERT INTO `chapter` (`chap_id`, `chap_sno`, `chap_name`, `csid`) VALUES
(1, 1, 'Optics', 6),
(2, 2, 'Thermodynamic', 6),
(3, 3, 'current & Electricity', 6),
(5, 5, 'Hydrodynamic', 6),
(6, 1, 'A', 26),
(7, 2, 'B', 6),
(8, 2, 'B', 26);

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE IF NOT EXISTS `class` (
  `classid` int(4) NOT NULL AUTO_INCREMENT,
  `class_level` int(2) DEFAULT NULL,
  `classname` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`classid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=18 ;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`classid`, `class_level`, `classname`) VALUES
(1, 1, 'I'),
(2, 2, 'II'),
(14, 3, 'III'),
(5, 8, 'VIII'),
(6, 6, 'VI'),
(7, 7, 'VII'),
(15, 4, 'IV'),
(9, 9, 'IX'),
(10, 10, 'X'),
(11, 11, 'XI PCM'),
(12, 11, 'XI PCB'),
(13, 11, 'XI COMMERCE'),
(16, 5, 'V'),
(17, 12, 'XII PCM');

-- --------------------------------------------------------

--
-- Table structure for table `class_subject`
--

CREATE TABLE IF NOT EXISTS `class_subject` (
  `csid` int(5) NOT NULL AUTO_INCREMENT,
  `sid` int(4) NOT NULL,
  `classid` int(5) NOT NULL,
  PRIMARY KEY (`csid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=27 ;

--
-- Dumping data for table `class_subject`
--

INSERT INTO `class_subject` (`csid`, `sid`, `classid`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 4, 1),
(4, 5, 1),
(5, 3, 1),
(6, 8, 11),
(8, 9, 11),
(9, 4, 11),
(10, 1, 11),
(11, 12, 13),
(12, 13, 13),
(13, 11, 13),
(14, 1, 13),
(15, 9, 12),
(16, 10, 12),
(17, 9, 12),
(18, 5, 12),
(19, 4, 12),
(20, 4, 13),
(21, 5, 13),
(22, 5, 13),
(23, 8, 17),
(24, 9, 17),
(25, 5, 17),
(26, 4, 6);

-- --------------------------------------------------------

--
-- Table structure for table `qtype`
--

CREATE TABLE IF NOT EXISTS `qtype` (
  `qtid` int(4) NOT NULL AUTO_INCREMENT,
  `csid` int(5) DEFAULT NULL,
  `qt_name` varchar(30) DEFAULT NULL,
  `qt_mark` int(3) DEFAULT NULL,
  `qt_sno` int(3) DEFAULT NULL,
  `qt_questions` int(3) DEFAULT NULL,
  PRIMARY KEY (`qtid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `qtype`
--

INSERT INTO `qtype` (`qtid`, `csid`, `qt_name`, `qt_mark`, `qt_sno`, `qt_questions`) VALUES
(1, 6, 'easy', 3, 1, 5),
(2, 6, '3 Marks Question', 3, 2, 10),
(3, 6, '5 Mark Questions', 5, 3, 13),
(5, 26, 'Literature', 5, 1, 2),
(6, 6, 'Grammer', 4, 2, 3),
(7, 26, 'grammer', 3, 2, 2),
(8, 26, 'grammer', 3, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE IF NOT EXISTS `questions` (
  `qid` int(4) NOT NULL AUTO_INCREMENT,
  `csid` int(4) DEFAULT NULL,
  `chap_id` int(4) NOT NULL,
  `qtid` int(4) DEFAULT NULL,
  `qlid` int(4) DEFAULT NULL,
  `question_text` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`qid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`qid`, `csid`, `chap_id`, `qtid`, `qlid`, `question_text`) VALUES
(1, 6, 1, 1, 1, 'Define law of reflection?'),
(4, 6, 1, 1, 1, 'Define law of reflection?'),
(3, 6, 1, 1, 1, 'Define law of reflection?'),
(5, 6, 1, 1, 1, 'Define law of reflection?'),
(6, 6, 1, 1, 1, 'Define law of reflection?'),
(7, 6, 1, 1, 1, 'Define law of reflection?'),
(8, 6, 1, 2, 3, 'what is optica fiber? moderate'),
(9, 6, 1, 3, 5, 'what is merge ? very Hard'),
(10, 6, 1, 0, 0, ''),
(11, 6, 1, 1, 1, 'Define law of refreaction ?'),
(12, 6, 1, 1, 1, 'Define polraziation?'),
(13, 6, 1, 1, 1, 'Define focal length?'),
(14, 6, 1, 2, 3, 'Define Convex lens?'),
(15, 6, 1, 2, 3, 'Define Concave lens?'),
(16, 6, 1, 2, 4, 'Derive focal length of mirror?'),
(17, 6, 1, 3, 5, 'what is Total internal reflection?'),
(18, 26, 6, 5, 1, 'aa'),
(19, 26, 6, 5, 1, 'ab'),
(20, 26, 6, 5, 2, 'ac');

-- --------------------------------------------------------

--
-- Table structure for table `q_level`
--

CREATE TABLE IF NOT EXISTS `q_level` (
  `ql_id` int(4) NOT NULL AUTO_INCREMENT,
  `q_level` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`ql_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `q_level`
--

INSERT INTO `q_level` (`ql_id`, `q_level`) VALUES
(1, 'Very Easy'),
(2, 'Easy'),
(3, 'Moderate'),
(4, 'Hard'),
(5, 'Very Hard');

-- --------------------------------------------------------

--
-- Table structure for table `siteuser`
--

CREATE TABLE IF NOT EXISTS `siteuser` (
  `username` varchar(20) NOT NULL,
  `pwd` varchar(30) DEFAULT NULL,
  `fname` varchar(20) DEFAULT NULL,
  `lname` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(6) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `contact` varchar(10) DEFAULT NULL,
  `hintq` varchar(1) DEFAULT NULL,
  `hinta` varchar(20) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `active` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `siteuser`
--

INSERT INTO `siteuser` (`username`, `pwd`, `fname`, `lname`, `dob`, `gender`, `email`, `contact`, `hintq`, `hinta`, `role`, `active`) VALUES
('admin', '123', 'ramesh', 'verma', '1989-10-05', 'male', 'ramesh@example.com', '1122331122', '1', 'answer', 'admin', 'yes'),
('anupam', 'bhopal', 'anupam', 'nigam', '1991-12-24', 'male', 'anupam@example.com', '1231231243', '3', 'ghar', 'student', 'yes'),
('ashish', '123', 'ashish', 'kapoor', '1996-12-30', 'male', 'ashish@example.com', '1212121', '2', 'happy', 'faculty', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE IF NOT EXISTS `subject` (
  `sid` int(4) NOT NULL AUTO_INCREMENT,
  `subjectname` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`sid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`sid`, `subjectname`) VALUES
(1, 'Mathematics'),
(2, 'Science'),
(3, 'Social Studies'),
(4, 'English'),
(5, 'Hindi'),
(7, 'General Knowledge'),
(8, 'Physics'),
(9, 'Chemistry'),
(10, 'Biology'),
(11, 'History'),
(12, 'Civics'),
(13, 'Geography');

-- --------------------------------------------------------

--
-- Table structure for table `topic`
--

CREATE TABLE IF NOT EXISTS `topic` (
  `tid` int(4) NOT NULL AUTO_INCREMENT,
  `topicname` varchar(30) DEFAULT NULL,
  `cid` int(4) DEFAULT NULL,
  PRIMARY KEY (`tid`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
