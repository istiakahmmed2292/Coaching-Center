-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2025 at 11:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coaching_center`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_name` varchar(15) NOT NULL,
  `password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `user_id`, `admin_email`, `admin_name`, `password`) VALUES
(1, 1, 'admin@gmail.com', 'Admin', 'Admin_123');

-- --------------------------------------------------------

--
-- Table structure for table `class_section`
--

CREATE TABLE `class_section` (
  `class_id` int(20) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `student_capacity` varchar(20) NOT NULL,
  `student_fee` varchar(20) NOT NULL,
  `total_fees` varchar(20) NOT NULL,
  `session_fee` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_section`
--

INSERT INTO `class_section` (`class_id`, `class_name`, `student_capacity`, `student_fee`, `total_fees`, `session_fee`) VALUES
(1, 'Class 2 - A', '20', '700', '14000', '750'),
(3, 'Class 2 - B', '20', '700', '14000', '700'),
(4, 'Class 3 - A', '30', '800', '24000', '800'),
(5, 'Class 3 - B', '30', '800', '24000', '800'),
(6, 'Class 1 - Morning', '20', '850', '17000', '1000'),
(12, 'Class 4-A', '30', '800', '24000', '1000');

-- --------------------------------------------------------

--
-- Table structure for table `daily_attendance`
--

CREATE TABLE `daily_attendance` (
  `da_id` int(20) NOT NULL,
  `stu_id` varchar(20) NOT NULL,
  `attend_date` date NOT NULL,
  `attend_status` varchar(25) NOT NULL,
  `class` varchar(20) NOT NULL,
  `absense_note` varchar(250) NOT NULL,
  `is_holiday` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_attendance`
--

INSERT INTO `daily_attendance` (`da_id`, `stu_id`, `attend_date`, `attend_status`, `class`, `absense_note`, `is_holiday`) VALUES
(5, '11', '2025-08-07', 'Present', '1', '', 0),
(6, '12', '2025-08-07', 'Present', '3', '', 0),
(7, '12', '2025-08-06', 'Present', '3', '', 0),
(8, '9', '2025-08-07', 'Present', '6', '', 0),
(9, '9', '2025-08-10', 'Present', '6', '', 0),
(10, '10', '2025-08-10', 'Present', '6', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `daily_class_routine`
--

CREATE TABLE `daily_class_routine` (
  `dcr_id` int(20) NOT NULL,
  `class` varchar(20) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `teacher` varchar(30) NOT NULL,
  `period_time` varchar(30) NOT NULL,
  `day` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_class_routine`
--

INSERT INTO `daily_class_routine` (`dcr_id`, `class`, `subject`, `teacher`, `period_time`, `day`) VALUES
(1, '1', 'Bangla 1', '3', '11:00 - 11:45 AM', '1'),
(2, '6', 'English 1', '3', '10:00 - 10:30', '2'),
(3, '3', 'Math', '5', '12:00 - 01:00', '1');

-- --------------------------------------------------------

--
-- Table structure for table `exam_fees_collect`
--

CREATE TABLE `exam_fees_collect` (
  `exam_fc_id` int(20) NOT NULL,
  `stu_id` varchar(20) NOT NULL,
  `class` varchar(20) NOT NULL,
  `exam_id` int(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `month` varchar(20) NOT NULL,
  `init_exam_fees` varchar(20) NOT NULL,
  `exam_fee_discount` varchar(20) NOT NULL,
  `total_exam_fees` varchar(20) NOT NULL,
  `exam_fees_entry_date` date NOT NULL,
  `paym_method` varchar(20) NOT NULL,
  `exam_fc_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_fees_collect`
--

INSERT INTO `exam_fees_collect` (`exam_fc_id`, `stu_id`, `class`, `exam_id`, `year`, `month`, `init_exam_fees`, `exam_fee_discount`, `total_exam_fees`, `exam_fees_entry_date`, `paym_method`, `exam_fc_status`) VALUES
(14, '9', '6', 1, '6', '2', '500', '00', '500.00', '2025-08-06', '5', '1');

-- --------------------------------------------------------

--
-- Table structure for table `exam_list`
--

CREATE TABLE `exam_list` (
  `exam_id` int(20) NOT NULL,
  `exam_name_id` varchar(50) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `exam_class` varchar(30) NOT NULL,
  `exam_teacher` varchar(50) NOT NULL,
  `exam_subject` varchar(150) NOT NULL,
  `exam_fees` varchar(20) NOT NULL,
  `exam_start` date NOT NULL,
  `exam_end` date NOT NULL,
  `exam_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_list`
--

INSERT INTO `exam_list` (`exam_id`, `exam_name_id`, `exam_name`, `exam_class`, `exam_teacher`, `exam_subject`, `exam_fees`, `exam_start`, `exam_end`, `exam_status`) VALUES
(1, 'exam-id-12', 'Annual Exam Of Class 3', '4', '3', 'All Subject', '500', '2025-08-06', '2025-08-13', '1');

-- --------------------------------------------------------

--
-- Table structure for table `expense`
--

CREATE TABLE `expense` (
  `exp_id` int(20) NOT NULL,
  `cat_id` int(20) NOT NULL,
  `memo_no` varchar(50) NOT NULL,
  `exp_name` varchar(100) NOT NULL,
  `exp_details` varchar(250) NOT NULL,
  `exp_amount` varchar(20) NOT NULL,
  `exp_reference` varchar(100) NOT NULL,
  `exp_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense`
--

INSERT INTO `expense` (`exp_id`, `cat_id`, `memo_no`, `exp_name`, `exp_details`, `exp_amount`, `exp_reference`, `exp_date`) VALUES
(1, 1, '100', 'August Wifi Bill 1', 'Bill paid by manger', '1000', 'Manager', '2025-07-31'),
(2, 4, '1002', 'Transport', 'Field work ', '200', '', '2025-08-01'),
(3, 2, '1003', 'Electric bill for July', 'Electric bill for July', '3000', '', '2025-08-02'),
(4, 3, '012', 'Snacks For Staffs', 'Singara,Banana 2pcs*10 person ', '200', 'Manager', '2025-08-06');

-- --------------------------------------------------------

--
-- Table structure for table `exp_category`
--

CREATE TABLE `exp_category` (
  `exp_cat_id` int(20) NOT NULL,
  `exp_cat_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exp_category`
--

INSERT INTO `exp_category` (`exp_cat_id`, `exp_cat_name`) VALUES
(1, 'Wifi Bill'),
(2, 'Electric Bill'),
(3, 'Snacks'),
(4, 'Others1');

-- --------------------------------------------------------

--
-- Table structure for table `fees_collect`
--

CREATE TABLE `fees_collect` (
  `fc_id` int(20) NOT NULL,
  `stu_id` varchar(20) NOT NULL,
  `class` varchar(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `month` varchar(20) NOT NULL,
  `init_fees` varchar(20) NOT NULL,
  `fee_discount` varchar(20) NOT NULL,
  `total_collc_fees` varchar(20) NOT NULL,
  `fees_entry_date` date NOT NULL,
  `paym_method` varchar(20) NOT NULL,
  `fc_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees_collect`
--

INSERT INTO `fees_collect` (`fc_id`, `stu_id`, `class`, `year`, `month`, `init_fees`, `fee_discount`, `total_collc_fees`, `fees_entry_date`, `paym_method`, `fc_status`) VALUES
(10, '10', '6', '6', '1', '800', '100', '700.00', '2025-08-03', '1', '1'),
(11, '11', '6', '6', '1', '800', '00', '800.00', '2025-08-03', '5', '1'),
(12, '11', '6', '6', '2', '800', '00', '800.00', '2025-08-05', '5', '1'),
(13, '9', '6', '6', '2', '850', '00', '850.00', '2025-08-07', '5', '1'),
(14, '10', '6', '6', '2', '850', '50', '800.00', '2025-08-07', '5', '1'),
(15, '12', '3', '6', '1', '700', '100', '600.00', '2025-08-10', '5', '1');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_info`
--

CREATE TABLE `invoice_info` (
  `org_id` int(20) NOT NULL,
  `org_name` varchar(100) NOT NULL,
  `org_address` varchar(100) NOT NULL,
  `org_mobile` varchar(50) NOT NULL,
  `org_email` varchar(50) NOT NULL,
  `org_inv_name` varchar(30) NOT NULL,
  `org_sign` varchar(250) NOT NULL,
  `org_logo` varchar(250) NOT NULL,
  `org_remarks` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_info`
--

INSERT INTO `invoice_info` (`org_id`, `org_name`, `org_address`, `org_mobile`, `org_email`, `org_inv_name`, `org_sign`, `org_logo`, `org_remarks`) VALUES
(1, 'Coaching Center ', '123 Academic Road, Dhaka-1207, Bangladesh', '880 2 9876543', 'info@greenwood.edu', 'CCA', 'Not Required', '6896e5fcd5c902.76031095.webp', 'Session Fees includes\r\n1. Sports Fee\r\n2.Library Fee');

-- --------------------------------------------------------

--
-- Table structure for table `month_list`
--

CREATE TABLE `month_list` (
  `mnth_id` int(11) NOT NULL,
  `month_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `month_list`
--

INSERT INTO `month_list` (`mnth_id`, `month_name`) VALUES
(1, 'January'),
(2, 'February'),
(3, 'March'),
(4, 'April'),
(5, 'May'),
(6, 'June');

-- --------------------------------------------------------

--
-- Table structure for table `news_blog`
--

CREATE TABLE `news_blog` (
  `id` int(11) NOT NULL,
  `news_title` varchar(150) NOT NULL,
  `news_img` varchar(250) NOT NULL,
  `date` date NOT NULL,
  `news_details` varchar(750) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_blog`
--

INSERT INTO `news_blog` (`id`, `news_title`, `news_img`, `date`, `news_details`) VALUES
(3, 'প্রবাসীদের জন্য আজকের বুলেটিন: কর্মসংস্থান, আবহাওয়া ও কমিউনিটি আপডেট (১৭ মে, ২০২৫)', '6827ba6f46c806.81538491.jpg', '2025-05-17', '\r\nজেদ্দা, সৌদি আরব থেকে:\r\nআসসালামু আলাইকুম, প্রবাসী ভাই ও বোনেরা। আশা করি আপনারা সবাই ভালো আছেন। আজকের গুরুত্বপূর্ণ কিছু খবর নিয়ে আমরা হাজির হয়েছি।\r\nস্থানীয় খবর:\r\n * কর্মসংস্থান এবং ভিসা সংক্রান্ত আপডেট: সম্প্রতি সৌদি আরবের শ্রম মন্ত্রণালয় বেশ কিছু নতুন নীতি ঘোষণা করেছে যা প্রবাসী শ্রমিকদের অধিকার এবং সুযোগ-সুবিধা নিশ্চিত করতে সহায়ক হবে বলে আশা করা যাচ্ছে। নিয়োগকর্তা এবং কর্মীদের মধ্যেকার সম্পর্ক আরও উন্নত করার লক্ষ্যে একটি নতুন হেল্পলাইন চালু করা হয়েছে। বিস্তারিত জানতে আপনারা মন্ত্রণালয়ের ওয়েবসাইটে ভিজিট করতে পারেন।\r\n * আবহাওয়ার পূর্বাভাস: জেদ্দার আবহাওয়া দপ্তর জানিয়েছে, আজ দিনের বেলায় তাপমাত্রা কিছুটা বৃদ্ধি পেতে পারে। সকলকে দিনের বেলায় সরাসরি সূর্যের আলো এড়িয়ে চলার এবং পর্যাপ্ত পরিমাণে জল পান করার অনুরোধ করা হচ্ছে।\r\n * ঈদ'),
(4, '৫ হাজারের বেশি পাকিস্তানি ভিক্ষুককে ফেরত পাঠিয়েছে সৌদি', '682b936943d6b4.07759062.jpg', '2025-05-19', 'সৌদি আরব গত ১৬ মাসে মোট ৫ হাজার ৩৩ জন পাকিস্তানি ভিক্ষুককে ফেরত পাঠিয়েছে। তাছাড়া অন্যান্য পাঁচ দেশে আরও ৩৬৩ জনকে আটক করা হয়েছে।\r\n\r\nপাকিস্তান পিপলস পার্টির (পিপিপি) এমএনএ সেহার কামরানের জিজ্ঞাসা করা প্রশ্নের লিখিত জবাবে বুধবার জাতীয় পরিষদে স্বরাষ্ট্রমন্ত্রী মহসিন নকভি এই তথ্য উপস্থাপন করেছেন।'),
(5, 'সৌদি আরবে এআই ক্লিনিক চালু, সেবা দেবে ভার্চুয়াল ডাক্তার', '682b93fc5359c2.56640862.jpg', '2025-05-19', 'সৌদি আরব বিশ্বে প্রথম দেশ হিসেবে কৃত্রিম বুদ্ধিমত্তা (এআই) দ্বারা পরিচালিত একটি ক্লিনিক চালু করেছে, যা ভবিষ্যতের স্বাস্থ্যসেবার সংজ্ঞা নতুনভাবে নির্ধারণ করতে পারে।\r\n\r\nএই ক্লিনিকটি এপ্রিলে চালু হয়েছে। এটি চীনের সাংহাই-ভিত্তিক মেডিকেল টেকনোলজি কোম্পানি সিনি এআই এবং স্থানীয় আলমুসা হেলথ গ্রুপের যৌথ উদ্যোগে তৈরি।'),
(6, 'সৌদি আরবে মোটরসাইকেল দুর্ঘটনায় বাংলাদেশি যুবকের মৃত্যু', '682b945bf03063.68958523.jpg', '2025-05-19', 'সৌদি আরবের জেদ্দায় মোটরসাইকেল দুর্ঘটনায় ইমরান হোসেন (২৫) নামে বাংলাদেশি এক যুবকের মৃত্যু হয়েছে। তার বাড়ি নোয়াখালীর কোম্পানীগঞ্জ উপজেলায়।\r\n\r\nমঙ্গলবার (১৩ মে) সকালে জেদ্দার একটি স্থানীয় হাসপাতালে তার মৃত্যু হয়। নিহত ইমরান উপজেলার সিরাজপুর ইউনিয়নের বিরাহীমপুর গ্রামের মিয়াজান ফরাজী বাড়ির নূরনবীর ছেলে।'),
(7, 'সৌদি আরবের সঙ্গে ১০০ বিলিয়ন ডলারের অস্ত্র চুক্তি হচ্ছে যুক্তরাষ্ট্রের', '682b9509c67f65.34457057.jpg', '2025-05-19', 'যুক্তরাষ্ট্রের প্রেসিডেন্ট ডোনাল্ড ট্রাম্পের চলমান সৌদি আরব সফরে যেসব চুক্তি হচ্ছে তার মধ্যে ১০০ বিলিয়ন ডলারের একটি অস্ত্র চুক্তি রয়েছে বলে খবর পাওয়া যাচ্ছে। এ চুক্তির আওতায় সৌদি আরব যুক্তরাষ্ট্রের কাছ থেকে অস্ত্র ও অন্য সামরিক উপকরণ কিনবে।\r\n\r\nএই প্যাকেজের আওতায় রাডার সিস্টেম ও পরিবহন বিমান কেনার বিষয়টিও রয়েছে বলে জানা যাচ্ছে।');

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `mtd_id` int(20) NOT NULL,
  `mtd_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`mtd_id`, `mtd_name`) VALUES
(1, 'Bkash'),
(2, 'Bank'),
(3, 'Nagad'),
(4, 'Cheque'),
(5, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `pay_salary`
--

CREATE TABLE `pay_salary` (
  `ps_id` int(20) NOT NULL,
  `stuff_id` varchar(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `month` varchar(20) NOT NULL,
  `init_salary` varchar(20) NOT NULL,
  `bonus_salary` varchar(20) NOT NULL,
  `total_pay_sal` varchar(20) NOT NULL,
  `sal_entry_date` date NOT NULL,
  `paym_method` varchar(20) NOT NULL,
  `ps_status` varchar(20) NOT NULL,
  `payment_type` varchar(20) NOT NULL,
  `notes` varchar(250) NOT NULL,
  `is_full_paid` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pay_salary`
--

INSERT INTO `pay_salary` (`ps_id`, `stuff_id`, `year`, `month`, `init_salary`, `bonus_salary`, `total_pay_sal`, `sal_entry_date`, `paym_method`, `ps_status`, `payment_type`, `notes`, `is_full_paid`) VALUES
(22, '1', '6', '1', '5000', '00', '5000', '2025-08-02', '5', 'Full Paid', 'regular', '', 1),
(23, '1', '6', '2', '2500', '0', '2500', '2025-08-02', '5', 'Advance Paid', 'advance', 'Emergency Operation', 0),
(24, '1', '6', '2', '5000', '00', '2500', '2025-08-02', '5', 'Full Paid', 'regular', '', 1),
(25, '4', '6', '1', '4000', '00', '4000', '2025-08-02', '5', 'Full Paid', 'regular', '', 1),
(26, '4', '6', '2', '2000', '0', '2000', '2025-08-02', '1', 'Advance Paid', 'advance', 'kxjvdlfjkhvb', 0),
(27, '4', '6', '2', '4000', '00', '2000', '2025-08-02', '1', 'Full Paid', 'regular', '', 1),
(28, '3', '6', '1', '5500', '0', '5500', '2025-08-10', '5', 'Full Paid', 'regular', '', 1),
(29, '3', '6', '2', '2500', '0', '2500', '2025-08-10', '4', 'Advance Paid', 'advance', 'na', 0),
(30, '3', '6', '2', '5500', '00', '3000', '2025-08-10', '5', 'Full Paid', 'regular', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `session_fees_collect`
--

CREATE TABLE `session_fees_collect` (
  `snf_id` int(20) NOT NULL,
  `stu_id` varchar(20) NOT NULL,
  `class` varchar(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `init_ssn_fees` varchar(20) NOT NULL,
  `ssn_fee_discount` varchar(20) NOT NULL,
  `total_ssn_fees` varchar(20) NOT NULL,
  `ssn_fees_pay_date` date NOT NULL,
  `paym_method` varchar(20) NOT NULL,
  `ssnf_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `session_fees_collect`
--

INSERT INTO `session_fees_collect` (`snf_id`, `stu_id`, `class`, `year`, `init_ssn_fees`, `ssn_fee_discount`, `total_ssn_fees`, `ssn_fees_pay_date`, `paym_method`, `ssnf_status`) VALUES
(1, '1', '1', '6', '700', '00', '700.00', '2025-08-01', '5', '1'),
(2, '9', '3', '6', '700', '00', '700.00', '2025-08-01', '5', '1'),
(3, '1', '1', '6', '700', '00', '700.00', '2025-08-01', '5', '1'),
(4, '1', '1', '6', '700', '00', '700.00', '2025-08-01', '1', '1'),
(5, '1', '1', '6', '700', '00', '700.00', '2025-08-01', '5', '1'),
(6, '1', '1', '6', '700', '00', '700.00', '2025-08-01', '5', '1'),
(7, '10', '6', '6', '1000', '00', '1000.00', '2025-08-02', '5', '1'),
(8, '11', '1', '6', '750', '100', '650.00', '2025-08-05', '2', '1'),
(9, '9', '6', '5', '1000', '00', '1000.00', '2025-08-06', '1', '1'),
(10, '12', '3', '6', '700', '100', '600.00', '2025-08-10', '5', '1');

-- --------------------------------------------------------

--
-- Table structure for table `staff_list`
--

CREATE TABLE `staff_list` (
  `stuff_id` int(20) NOT NULL,
  `stuff_code` varchar(20) NOT NULL,
  `stuff_role` varchar(20) NOT NULL,
  `stuff_name` varchar(100) NOT NULL,
  `stuff_mobile` varchar(20) NOT NULL,
  `stuff_pass` varchar(20) NOT NULL,
  `stuff_email` varchar(50) NOT NULL,
  `stuff_salary` varchar(20) NOT NULL,
  `entry_date` date NOT NULL,
  `st_status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_list`
--

INSERT INTO `staff_list` (`stuff_id`, `stuff_code`, `stuff_role`, `stuff_name`, `stuff_mobile`, `stuff_pass`, `stuff_email`, `stuff_salary`, `entry_date`, `st_status`) VALUES
(3, 'ST 2', 'Teacher', 'Halla Sexton', '01632589645', '123456', 'babyzyzup@mailinator.com', '5500', '2025-07-30', '1'),
(4, 'ST-3', 'Teacher', 'Alexandra Serrano', '01845125213', '123456', 'cejosugavo@mailinator.com', '4000', '2025-08-02', '1'),
(5, 'ST-4', 'Teacher', 'Kirby Guerrero', '01963521420', '123456', 'xovuzig@mailinator.com', '10000', '2025-08-06', '1'),
(6, 'ST-5', 'Asst. Director', 'Aphrodite Holland', '01478964512', '123456', 'tybowymik@mailinator.com', '8000', '2025-08-06', '1'),
(7, 'ST-6', 'Cleaner', 'Guinevere Roach', '01589457456', '12345678', 'ryzalero@mailinator.com', '2000', '2025-08-06', '1');

-- --------------------------------------------------------

--
-- Table structure for table `staff_task`
--

CREATE TABLE `staff_task` (
  `task_id` int(20) NOT NULL,
  `stuff_id` varchar(20) NOT NULL,
  `task_name` varchar(100) NOT NULL,
  `task_details` varchar(300) NOT NULL,
  `assign_date` date NOT NULL,
  `last_date` date NOT NULL,
  `entry_date` date NOT NULL,
  `task_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_task`
--

INSERT INTO `staff_task` (`task_id`, `stuff_id`, `task_name`, `task_details`, `assign_date`, `last_date`, `entry_date`, `task_status`) VALUES
(1, '4', 'Call to Guardian', '  call to gurdian of student STC 2', '2025-08-01', '2025-08-03', '2025-07-31', 'On-Going'),
(2, '3', 'Task 1', '  Task 1 Details', '2025-08-01', '2025-08-04', '2025-07-31', 'Completed'),
(4, '4', 'New Task 1', '  New Task 1 New Task 1', '2025-08-06', '2025-08-14', '2025-08-05', 'Pending'),
(6, '3', 'New Task 1', 'New Task 1 New Task 1 New Task 1', '2025-08-05', '2025-08-13', '2025-08-05', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `student_list`
--

CREATE TABLE `student_list` (
  `stu_id` int(20) NOT NULL,
  `stu_code` varchar(20) NOT NULL,
  `stu_role` varchar(20) NOT NULL,
  `stu_class` varchar(20) NOT NULL,
  `stu_name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `mother_name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `mobile_no` varchar(20) NOT NULL,
  `stu_email` varchar(50) NOT NULL,
  `stu_pass` varchar(20) NOT NULL,
  `entry_date` date NOT NULL,
  `stu_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_list`
--

INSERT INTO `student_list` (`stu_id`, `stu_code`, `stu_role`, `stu_class`, `stu_name`, `father_name`, `mother_name`, `address`, `mobile_no`, `stu_email`, `stu_pass`, `entry_date`, `stu_status`) VALUES
(9, 'STC-2', 'Student', '6', 'Linda Rios', 'quod aspernatur', 'Debitis et consectet', 'Error iusto duis qui', '01519608741', 'videre@mailinator.com', '123456', '2025-08-01', '1'),
(10, 'STC-3', 'Student', '6', 'Ryan Anderson', 'Incidunt possimus ', 'Laboris anim', 'Quas est amet ullam', '01775626608', 'hugigiwyz@mailinator.com', 'Nostrud', '2025-08-02', '1'),
(11, 'STC-4', 'Student', '1', 'Buckminster Baird', 'Corporis commodo', 'Ipsa illo', 'Ex dolorem doloremqu', '01736806896', 'mifybyhe@mailinator.com', '123456', '2025-08-03', '1'),
(12, 'STC-5', 'Student', '3', 'Steven Ferguson', 'Dolore quam a sit e', 'Perspiciatis ex asp', 'In laudantium labor', '01235456789', 'vojiwelid@mailinator.com', '12345678', '2025-08-07', '1');

-- --------------------------------------------------------

--
-- Table structure for table `week_days`
--

CREATE TABLE `week_days` (
  `day_id` int(11) NOT NULL,
  `day_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `week_days`
--

INSERT INTO `week_days` (`day_id`, `day_name`) VALUES
(1, 'Saturday'),
(2, 'Sunday'),
(3, 'Monday'),
(4, 'Tuesday'),
(5, 'Wednesday'),
(6, 'Thursday'),
(7, 'Friday');

-- --------------------------------------------------------

--
-- Table structure for table `year_list`
--

CREATE TABLE `year_list` (
  `year_id` int(11) NOT NULL,
  `year_name` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `year_list`
--

INSERT INTO `year_list` (`year_id`, `year_name`) VALUES
(1, '2020'),
(2, '2021'),
(3, '2022'),
(4, '2023'),
(5, '2024'),
(6, '2025'),
(7, '2026');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_section`
--
ALTER TABLE `class_section`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `daily_attendance`
--
ALTER TABLE `daily_attendance`
  ADD PRIMARY KEY (`da_id`);

--
-- Indexes for table `daily_class_routine`
--
ALTER TABLE `daily_class_routine`
  ADD PRIMARY KEY (`dcr_id`);

--
-- Indexes for table `exam_fees_collect`
--
ALTER TABLE `exam_fees_collect`
  ADD PRIMARY KEY (`exam_fc_id`);

--
-- Indexes for table `exam_list`
--
ALTER TABLE `exam_list`
  ADD PRIMARY KEY (`exam_id`);

--
-- Indexes for table `expense`
--
ALTER TABLE `expense`
  ADD PRIMARY KEY (`exp_id`);

--
-- Indexes for table `exp_category`
--
ALTER TABLE `exp_category`
  ADD PRIMARY KEY (`exp_cat_id`);

--
-- Indexes for table `fees_collect`
--
ALTER TABLE `fees_collect`
  ADD PRIMARY KEY (`fc_id`);

--
-- Indexes for table `invoice_info`
--
ALTER TABLE `invoice_info`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `month_list`
--
ALTER TABLE `month_list`
  ADD PRIMARY KEY (`mnth_id`);

--
-- Indexes for table `news_blog`
--
ALTER TABLE `news_blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`mtd_id`);

--
-- Indexes for table `pay_salary`
--
ALTER TABLE `pay_salary`
  ADD PRIMARY KEY (`ps_id`);

--
-- Indexes for table `session_fees_collect`
--
ALTER TABLE `session_fees_collect`
  ADD PRIMARY KEY (`snf_id`);

--
-- Indexes for table `staff_list`
--
ALTER TABLE `staff_list`
  ADD PRIMARY KEY (`stuff_id`);

--
-- Indexes for table `staff_task`
--
ALTER TABLE `staff_task`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `student_list`
--
ALTER TABLE `student_list`
  ADD PRIMARY KEY (`stu_id`);

--
-- Indexes for table `week_days`
--
ALTER TABLE `week_days`
  ADD PRIMARY KEY (`day_id`);

--
-- Indexes for table `year_list`
--
ALTER TABLE `year_list`
  ADD PRIMARY KEY (`year_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `class_section`
--
ALTER TABLE `class_section`
  MODIFY `class_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `daily_attendance`
--
ALTER TABLE `daily_attendance`
  MODIFY `da_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `daily_class_routine`
--
ALTER TABLE `daily_class_routine`
  MODIFY `dcr_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_fees_collect`
--
ALTER TABLE `exam_fees_collect`
  MODIFY `exam_fc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `exam_list`
--
ALTER TABLE `exam_list`
  MODIFY `exam_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expense`
--
ALTER TABLE `expense`
  MODIFY `exp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exp_category`
--
ALTER TABLE `exp_category`
  MODIFY `exp_cat_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `fees_collect`
--
ALTER TABLE `fees_collect`
  MODIFY `fc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `invoice_info`
--
ALTER TABLE `invoice_info`
  MODIFY `org_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `month_list`
--
ALTER TABLE `month_list`
  MODIFY `mnth_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `news_blog`
--
ALTER TABLE `news_blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `mtd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pay_salary`
--
ALTER TABLE `pay_salary`
  MODIFY `ps_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `session_fees_collect`
--
ALTER TABLE `session_fees_collect`
  MODIFY `snf_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `staff_list`
--
ALTER TABLE `staff_list`
  MODIFY `stuff_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `staff_task`
--
ALTER TABLE `staff_task`
  MODIFY `task_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_list`
--
ALTER TABLE `student_list`
  MODIFY `stu_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `week_days`
--
ALTER TABLE `week_days`
  MODIFY `day_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `year_list`
--
ALTER TABLE `year_list`
  MODIFY `year_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
