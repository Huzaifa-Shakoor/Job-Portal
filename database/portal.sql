-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2025 at 09:42 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `apply_job`
--

CREATE TABLE `apply_job` (
  `apply_job_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `link` varchar(1000) NOT NULL,
  `CV` varchar(1000) NOT NULL,
  `coverletter` varchar(1000) NOT NULL,
  `user_id_fk` int(11) NOT NULL,
  `job_fk` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `apply_job`
--

INSERT INTO `apply_job` (`apply_job_id`, `username`, `email`, `link`, `CV`, `coverletter`, `user_id_fk`, `job_fk`, `status`) VALUES
(13, 'huzaifabhai57@gmail.com', 'hammad@mail.com', 'http://localhost/VISION-1/userpanel/taskform.php?taskid=2', 'cropped-final-01.webp', 'afrt', 8, 21, 0);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`) VALUES
(4, 'IT'),
(5, 'HR'),
(6, 'Digital Marketing'),
(7, 'Civil Engineer'),
(8, 'Mechanical Engineering'),
(9, 'Acriculture Tecnology And Engineering'),
(10, 'Aircraft Engineering'),
(11, 'Financial Accounting'),
(12, 'Buisness Mangement'),
(13, 'Faculties'),
(14, 'Testing');

-- --------------------------------------------------------

--
-- Table structure for table `company_info`
--

CREATE TABLE `company_info` (
  `comp_id` int(11) NOT NULL,
  `comp_name` varchar(255) NOT NULL,
  `comp_email` varchar(255) NOT NULL,
  `comp_phone` varchar(255) NOT NULL,
  `comp_address` varchar(1000) NOT NULL,
  `comp_website` varchar(1000) NOT NULL,
  `comp_facebook` varchar(1000) NOT NULL,
  `comp_logo` varchar(1000) NOT NULL,
  `comp_password` varchar(255) NOT NULL,
  `comp_reg_date` date NOT NULL,
  `comp_des` varchar(1000) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_info`
--

INSERT INTO `company_info` (`comp_id`, `comp_name`, `comp_email`, `comp_phone`, `comp_address`, `comp_website`, `comp_facebook`, `comp_logo`, `comp_password`, `comp_reg_date`, `comp_des`, `status`) VALUES
(10, 'TECHNOLOGIES', 'technologies@email.com', '340345345', 'Nazimabad No 1', 'www.technologies.com', 'www.technologies.com', 'comment_3.png', '12345678', '2024-08-16', 'My sMALL cOMPANY', 0),
(11, 'HS Solutions', 'hssolutions@email.com', '234534534', 'qasba colony', 'www.hssolutions.com', 'www.hssolutions.com', 'comment_1.png', '12345678', '2024-08-16', 'my smaall company\r\n', 0),
(12, 'Techline Programmers', 'techline@email.com', '4234423234', 'Nazimabad No 1', 'www.techline.com', 'www.techline.com', 'comment_1.png', '12345678', '2024-08-16', 'www.techline.com', 0),
(13, 'Zerotech', 'zerotech@email.com', '2342423', 'Nazimabad No 1', 'www.zerotech.com', 'www.zerotech.com', 'comment_3.png', '12345678', '2024-08-16', 'Digital Marketing Agency', 0),
(14, 'Sparco', 'Sparco@email.com', '24242423234', 'Nazimabad No 1', 'www.Sparco.com', 'www.Sparco.com', 'comment_2.png', '12345678', '2024-08-16', 'www.Sparco.com', 0),
(15, 'Agriculture', 'Agriculture@email.com', '34242423423', 'Nazimabad No 1', 'www.Agriculture.com', 'www.Agriculture.com', 'comment_3.png', '12345678', '2024-08-16', '12234343', 0),
(16, 'Askari Bank', 'AskariBank@email.com', '4524452234', 'Nazimabad No 1', 'www.AskariBank.com', 'www.AskariBank.com', 'comment_1.png', '12345678', '2024-08-16', 'askdmakadkda', 0);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `con_id` int(11) NOT NULL,
  `con_message` varchar(1000) NOT NULL,
  `con_name` varchar(255) NOT NULL,
  `con_email` varchar(1000) NOT NULL,
  `jobscouser_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cv_builder`
--

CREATE TABLE `cv_builder` (
  `cv_id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `feild` varchar(1000) NOT NULL,
  `address` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `phone` int(11) NOT NULL,
  `web_link` varchar(1000) NOT NULL,
  `objective` varchar(1000) NOT NULL,
  `education` varchar(1000) NOT NULL,
  `experience` varchar(1000) NOT NULL,
  `skill` varchar(1000) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv_builder`
--

INSERT INTO `cv_builder` (`cv_id`, `img`, `name`, `feild`, `address`, `email`, `phone`, `web_link`, `objective`, `education`, `experience`, `skill`, `user_id`) VALUES
(14, 'resume-profile.png', 'Muhammad Huzaifa', 'Web Developer', 'Nazimabad No 1 ', 'huzaifabhai57@gmail.com', 2147483647, 'www.anusporfolio.com', 'A CV is a written summary of your career and achievements. CV stands for \'curriculum vitae\', which is Latin for \'course of life\'.', '<ul><li>Sir Syed Universty                                                                                                August  2023     -      <span style=\"color: rgb(109, 110, 141);\">August  2024</span></li><li>Jinnah College                                                                                                      August  2023     -      <span style=\"color: rgb(109, 110, 141);\">August  2024</span></li><li>Helicon Secandory School                                                                                    August  2023     -      <span style=\"color: rgb(109, 110, 141);\">August  2024</span></li></ul><p><strong style=\"color: rgb(109, 110, 141);\">Diploma </strong></p><p>Aptech NN   																								August  2023     -      <span style=\"color: rgb(109, 110, 141);\">August  2024</span></p>', '<h3><span style=\"color: rgb(157, 162, 164);\">2002&nbsp;</span><strong style=\"color: rgb(254, 82, 94);\">/</strong><span style=\"color: rgb(157, 162, 164);\">&nbsp;2007 </span><strong>Brand Manager</strong></h3><h4><strong><em> Web Design Studios, Full-Time</em></strong></h4><p><span style=\"color: rgb(14, 37, 45);\">Donec sollicitudin molestie malesuada. Donec rutrum congue leo eget malesuada.&nbsp;</span><a href=\"http://localhost/VISION-1/resume/cv3/index.php\" target=\"_blank\" style=\"color: rgb(254, 82, 94); background-color: rgb(255, 255, 255);\">Donec sollicitudin&nbsp;</a><span style=\"color: rgb(14, 37, 45);\">molestie malesuada. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Cras ultricies ligula sed magna dictum porta.</span></p><ul><li><span style=\"color: rgb(14, 37, 45);\"> </span>Vivamus vitae libero odio, eu interdum elit</li><li>Cras ultricies ligula sed magna dictum porta</li><li>Donec rutrum congue', '<h3><strong><u>LANGUAGES</u></strong></h3><p><br></p><ol><li>HTML,CSS.JS</li><li>PHP,LARAVEL,MYSQL</li><li>CSHARP,C++</li><li>JAV,RUBY</li></ol><p><br></p><h3><strong><u>Projects</u></strong></h3><p><br></p><ol><li>E-project</li><li>Jobsco</li></ol><p><br></p>', 8);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feed_id` int(11) NOT NULL,
  `feed_msg` varchar(1000) NOT NULL,
  `user_id` int(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feed_id`, `feed_msg`, `user_id`, `user_name`, `status`) VALUES
(2, 'SM ', 0, '1', 1),
(3, 'SADADAASDCAD', 1, 'Anus', 1),
(4, 'Ye Watan Tumhara Hai · Mehdi Hassan\r\n\r\nYe Watan Tumhara Hai\r\n\r\n℗ Indus Productions\r\n\r\nReleased on: 2011-08-14\r\n\r\nComposer: Mehdi Hassan\r\n\r\nAuto-generated by YouTube.', 1, 'Anus', 1),
(5, 'Ye Watan Tumhara Hai · Mehdi Hassan\r\n\r\nYe Watan Tumhara Hai\r\n\r\n℗ Indus Productions\r\n\r\nReleased on: 2011-08-14\r\n\r\nComposer: Mehdi Hassan\r\n\r\nAuto-generated by YouTube.', 1, 'Anus', 1),
(7, 'abcd', 1, 'Anus', 1),
(8, 'abcdefg', 1, 'Anus', 1),
(9, 'abcd\r\n', 1, 'Anus', 1),
(11, 'abcd\r\nefgh', 1, 'Anus', 1),
(12, 'abcddxasa\r\nefgh', 1, 'Anus', 0);

-- --------------------------------------------------------

--
-- Table structure for table `gov_job`
--

CREATE TABLE `gov_job` (
  `gov_id` int(11) NOT NULL,
  `gov_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gov_job`
--

INSERT INTO `gov_job` (`gov_id`, `gov_name`) VALUES
(2, 'Sindh Police'),
(3, 'Sindh Rangers'),
(4, 'Education');

-- --------------------------------------------------------

--
-- Table structure for table `gov_job_post`
--

CREATE TABLE `gov_job_post` (
  `gj_id` int(11) NOT NULL,
  `gj_name` varchar(255) NOT NULL,
  `gj_detail` varchar(1000) NOT NULL,
  `gj_pic` varchar(1000) NOT NULL,
  `gj_logo` varchar(1000) NOT NULL,
  `gj_website` varchar(1000) NOT NULL,
  `g_id_fk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gov_job_post`
--

INSERT INTO `gov_job_post` (`gj_id`, `gj_name`, `gj_detail`, `gj_pic`, `gj_logo`, `gj_website`, `g_id_fk`) VALUES
(4, 'Police Constable', 'Set a specific width for the columns: This helps in managing the space and making sure the content wraps within the defined width.\r\nUse the appropriate CSS properties for wrapping text: word-wrap: break-word;, word-break: break-all;, and white-space: normal;.\r\nHere’s an up', 'images/Capture (1).pdf', 'images/pexels-dacapture-8981524.jpg', 'http://localhost/phpmyadmin/index.php?route=/table/sql&db=portal&table=gov_job_post', 2),
(5, 'BPS-12 Teacher', 'BPS-12 Grade Job teachers teach a physics english math and chemistry ', 'images/Capture (1).pdf', 'images/10.png', 'www.google.com', 4),
(6, 'Rangers Driver BPS-4', 'RANGERS Driver Post Availaible in Sindh Rangers I f you are Intrested so watch the full pdf and visit the refrence websites', 'images/Book1.pdf', 'images/1.png', 'www.google.com', 3),
(7, 'Sindh Police 2', 'CV is a written summary of your career and achievements.\r\n CV stands for \'curriculum vitae\', which is Latin for \'course of life\'\\\r\n.A CV is a written summary of your career and achievements.\r\n CV stands for \'curriculum vitae\', which is Latin for \'course of life\'.', 'images/SSUET book 2.pdf', 'images/Remote-Squad-logo.webp', 'ww.com', 2);

-- --------------------------------------------------------

--
-- Table structure for table `jobsco_user`
--

CREATE TABLE `jobsco_user` (
  `jobsco_id` int(11) NOT NULL,
  `jobsco_name` varchar(255) NOT NULL,
  `jobsco_email` varchar(255) NOT NULL,
  `jobsco_phone` varchar(255) NOT NULL,
  `jobsco_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobsco_user`
--

INSERT INTO `jobsco_user` (`jobsco_id`, `jobsco_name`, `jobsco_email`, `jobsco_phone`, `jobsco_password`) VALUES
(8, 'Muhammad Huzaifa', 'huzaifabhai57@gmail.com', '123', '123'),
(14, 'Muhammad Huzaifa', '123@gmail.com', '312323', '1234'),
(15, 'Hammad', '3433@gmail.com', '1234234', '123'),
(16, 'Muhammad Huzaifa', '345@email.com', '3233232', '3233232'),
(17, 'Muhammad Huzaifa', '343422@email.com', '3323233', '3323233'),
(18, 'Sindh Police', '786@email.com', '3984843', '3984843');

-- --------------------------------------------------------

--
-- Table structure for table `job_city`
--

CREATE TABLE `job_city` (
  `city_id` int(11) NOT NULL,
  `city_name` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_city`
--

INSERT INTO `job_city` (`city_id`, `city_name`) VALUES
(2, 'Karachi'),
(3, 'Lahore'),
(4, 'Islamabad'),
(5, 'Multan');

-- --------------------------------------------------------

--
-- Table structure for table `job_post`
--

CREATE TABLE `job_post` (
  `job_id` int(11) NOT NULL,
  `job_name` varchar(255) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `job_email` varchar(255) NOT NULL,
  `job_des` varchar(1000) NOT NULL,
  `job_respo_fk` int(11) NOT NULL,
  `job_qualification` varchar(1000) NOT NULL,
  `job_benifit` varchar(1000) NOT NULL,
  `job_no_vacancy` varchar(255) NOT NULL,
  `job_min_salary` varchar(255) NOT NULL,
  `job_max_salary` varchar(255) NOT NULL,
  `job_logo` varchar(1000) NOT NULL,
  `job_publish_date` date NOT NULL,
  `job_last_date` date NOT NULL,
  `job_city_fk` int(11) NOT NULL,
  `job_nature` varchar(255) NOT NULL,
  `job_website` varchar(1000) NOT NULL,
  `job_telephone` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `experience` varchar(255) NOT NULL,
  `comp_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_post`
--

INSERT INTO `job_post` (`job_id`, `job_name`, `cat_id`, `job_email`, `job_des`, `job_respo_fk`, `job_qualification`, `job_benifit`, `job_no_vacancy`, `job_min_salary`, `job_max_salary`, `job_logo`, `job_publish_date`, `job_last_date`, `job_city_fk`, `job_nature`, `job_website`, `job_telephone`, `gender`, `experience`, `comp_id`, `status`) VALUES
(17, 'Senior SEO Team Lead - On Page', 4, 'technologies@email.com', 'We are looking for an SEO TEAM LEAD to coordinate SEO efforts, including onsite and offsite optimization and keyword expansion research. You’ll also oversee paid search campaigns to ensure their success.\r\n\r\nWe are looking for an analytical and perceptive professional who is a skilled communicator and able to collaborate with various teams. Current knowledge of SEO practices and techniques is essential to this role', 26, 'Bachelor', 'Proven experience as SEO Manager, SEM Manager or similar role\r\nKnowledge of standard and current SEO practices\r\nKnowledge of HTML/CSS\r\nExperience with SEO reporting', '3', '50,000', '90,000', 'logo (2).png', '2024-08-16', '2024-08-30', 2, 'Full-Time', 'www.technologies.com', '34242342342', '', '', 10, 1),
(18, 'Network Support Engineer', 4, 'hssolutions@email.com', 'We are seeking a skilled and motivated Network Support Engineer to join our team. This role involves providing technical support for our network infrastructure, ensuring smooth operation and resolving any issues that may arise. The ideal candidate should have a strong foundation in computer science, excellent communication skills, and the ability to work both independently and as part of a team. The position is primarily remote, with occasional in-office requirements.', 27, 'Bachelors', 'Collaborate with application developers and architects to design and plan databaseCollaborate with application developers and architects to design and plan database', '3', '135000', '145000', 'blink-logo-150x150.png', '2024-08-16', '2024-09-07', 4, 'Full-Time', 'www.hssolutions.com', '3424234342', '', '', 11, 1),
(19, 'Full Stack Developer - .Net / React.JS', 4, 'techline@email.com', 'As part of the development team and as a specialized .NET Developer you will have the opportunity to take ownership and lead the drive in delivering these high-profile business solutions. You will be integrating these with existing systems and applications as well as building from inception. Working with a team of analysts, architects, project managers and testers you will be taking the solutions through their full development lifecycle and will be working closely with the business', 28, 'Bachelor', 'Bachelor\\\'s degree in Computer Science, Engineering, or a related field.\r\nExtensive hands-on experience in developing high-quality, high-performance applications using .NET technologies.\r\n3-4 years of professional experience in front-end development.\r\nStrong proficiency in React JS and TypeScript.\r\nExpertise in JavaScript, HTML5, and CSS3 and other CSS frameworks.', '8', '100000', '120000', 'cropped-Angels-International-Online-School-Logo-Design-Final-files-01-120x120.png', '2024-08-16', '2024-08-31', 4, 'Full-Time', 'www.techline.com', '324234234', '', '', 12, 1),
(20, 'Senior SEO Team Lead - On Page', 4, 'hssolutions@email.com', 'abcdefg', 29, 'Bachelors', 'bskhslhjlsdhjlss', '2', '20000', '20000', 'comment_1.png', '2024-08-16', '2024-08-23', 3, 'Full Time/Permanent', 'hssolutions.pk', '4747474', '', '', 11, 1),
(21, 'Admin / MIS Assistant', 5, 'zerotech@email.com', '1.      To manage and maintain the database of project related data at District level\r\n\r\n2.      To ensure the development of tools and procedures related to mapping and databases.\r\n\r\n3.      To support field teams in the collection and management of database, verification and update of the collected data.', 30, 'Phd', 'Ensure that the reports produced by the database are in compliance with the requirements of Project.\r\n\r\n6.      Ensure to enter the data on regular basis of all designated UCs.\r\n\r\n7.      Ensure the database has to be matched with the reported numbers by field teams.', '1', '135000', '140000', 'logo (2).png', '2024-08-16', '2024-08-24', 5, 'Full-Time', 'www.jobsco.com', '48272048730457', '', '', 13, 1),
(22, 'Network Support Engineer', 4, 'Sparco@email.com', 'We are seeking a skilled and motivated Network Support Engineer to join our team. This role involves providing technical support for our network infrastructure, ensuring smooth operation and resolving any issues that may arise. The ideal candidate should have a strong foundation in computer science, excellent communication skills, and the ability to work both independently and as part of a team. The position is primarily remote, with occasional in-office requirements.\r\n\r\n', 31, 'Bachelors', 'Monitor and maintain network systems, ensuring optimal performance and uptime.\r\nMonitor and maintain network systems, ensuring optimal performance and uptime.\r\nMonitor and maintain network systems, ensuring optimal performance and uptime.\r\n', '2', '30000', '40000', 'testing.jpeg', '2024-08-16', '2024-08-23', 4, 'Part-time', 'ww.jobsco.pk', '47444849', '', '', 14, 0),
(23, 'Senior SEO Team Lead - On Page', 4, 'technologies@email.com', 'Senior SEO Team Lead - On PageSenior SEO Team Lead - On Page', 32, 'Bachelors', 'Senior SEO Team Lead - On PageSenior SEO Team Lead - On Page', '2', '20000', '20000', 'WhatsApp Image 2024-08-16 at 1.00.08 AM.jpeg', '2024-08-16', '2024-08-30', 3, 'Part-time', 'wwwjobsco.com', '77777', '', '', 10, 1),
(24, 'gscguid', 4, 'technologies@email.com', 'kjdjbjbjkcsdfj', 33, 'matric', 'hcuibueb', '1', '20000', '59999', 'download (2).jpeg', '2024-08-13', '2024-08-30', 4, 'parttime', 'http://localhost/VISION-1/company/Upload_job.php', '767346763785', '', '', 10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `job_respo`
--

CREATE TABLE `job_respo` (
  `job_respo_id` int(11) NOT NULL,
  `respo_1` varchar(1000) NOT NULL,
  `respo_2` varchar(1000) NOT NULL,
  `respo_3` varchar(1000) NOT NULL,
  `respo_4` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_respo`
--

INSERT INTO `job_respo` (`job_respo_id`, `respo_1`, `respo_2`, `respo_3`, `respo_4`) VALUES
(18, 'The applicants should have experience in the following areas.', 'Have sound knowledge of commercial activities.', 'Leadership, analytical, and problem-solving abilities.', 'Perform bank reconciliations and support payroll processing Ensure tax compliance and maintain internal controls'),
(19, 'Maintain financial records and ledgers', 'Process accounts payable/receivable and reconcile discrepancies', 'ADONEOUOusuideuideui eebeubcie cbuiecui i  nui ', 'Perform bank reconciliations and support payroll processing Ensure tax compliance and maintain internal controls'),
(20, 'djwnjnwjo', 'ejdejdejdbwejdb', 'end jked jed wehd ', 'jnejejodnejodnuoedeuod'),
(21, '25-Apr-2024 — Hooks (Grab Attention', '25-Apr-2024 — Hooks (Grab Attention', '25-Apr-2024 — Hooks (Grab Attention', '25-Apr-2024 — Hooks (Grab Attention'),
(22, 'User Research: Conduct user research, including interviews, surveys, and usability testing, to gain insights into user needs, behaviors, and pain points.', 'Wireframing & Prototyping: Create wireframes, mockups, and prototypes to communicate design ideas and validate solutions.', 'Design Implementation: Develop and implement visually compelling and user-friendly interfaces for web and mobile applications.', 'Collaboration: Work closely with product managers, developers, and stakeholders to gather requirements and ensure alignment between design and technical implementation'),
(23, 'Conduct risk assessments to identify and mitigate potential collection risks.', 'Conduct risk assessments to identify and mitigate potential collection risks.', 'Conduct risk assessments to identify and mitigate potential collection risks.', 'Conduct risk assessments to identify and mitigate potential collection risks.'),
(24, 'dfadfad', 'dacdad', 'addadsasd', 'dcdkdkndin'),
(25, 'zcnzjlcnzcjlzc', 'dcm zczjzc', 'zm zn, zcn,', 'z zcm czx'),
(26, 'Develop and execute successful SEO strategies', 'Review technical SEO issues and recommend fixes', 'Conduct keyword research to guide content teams', 'Collect data and report on traffic, rankings and other SEO aspects'),
(27, 'Monitor and maintain network systems, ensuring optimal performance and uptime.', 'Diagnose and troubleshoot network issues, providing timely and effective solutions.', 'Assist in the configuration and maintenance of network hardware and software.', 'Collaborate with other IT professionals to develop and implement network improvements.'),
(28, 'Lead the design, development, and implementation of the process automation workflow engine, ensuring it meets high-quality standards and performance benchmarks.', 'Develop and implement user interfaces for web applications using modern JavaScript frameworks and libraries.', 'Ensure the responsiveness, performance, and cross-browser compatibility of web applications.', 'Conduct code reviews, performance optimizations, and ensure adherence to coding best practices.'),
(29, 'ssads', 'jdjdj', 'djdjddjd', 'djndjdjdd'),
(30, 'S/he has to ensure that the data should be properly maintained in both hard and soft.', 'Ensure the database has to be matched with the reported numbers by field teams.', 'S/he has to ensure that the data should be properly maintained in both hard and soft.', 'MIS officer has to maintain the logs of data and return it back to the relevant field teams after entry.'),
(31, 'Monitor and maintain network systems, ensuring optimal performance and uptime.', 'Monitor and maintain network systems, ensuring optimal performance and uptime.', 'Monitor and maintain network systems, ensuring optimal performance and uptime.', 'Monitor and maintain network systems, ensuring optimal performance and uptime.'),
(32, 'Senior SEO Team Lead - On Page', 'Senior SEO Team Lead - On Page', 'Senior SEO Team Lead - On Page', 'Senior SEO Team Lead - On Page'),
(33, 'hufuefh', 'kjwfhj', 'efwe', 'efwe');

-- --------------------------------------------------------

--
-- Table structure for table `request_task`
--

CREATE TABLE `request_task` (
  `req_task_id` int(11) NOT NULL,
  `req_task_budget` int(11) NOT NULL,
  `link` varchar(1000) NOT NULL,
  `req_task_message` varchar(1000) NOT NULL,
  `task_id_fk` int(11) NOT NULL,
  `user_id_fk` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request_task`
--

INSERT INTO `request_task` (`req_task_id`, `req_task_budget`, `link`, `req_task_message`, `task_id_fk`, `user_id_fk`, `status`) VALUES
(13, 23333, 'http://localhost/VISION-1/userpanel/taskform.php?taskid=2', 'aaaa', 9, 8, 0);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role_name`) VALUES
(1, 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `task_id` int(11) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `task_cat` int(11) NOT NULL,
  `task_des` varchar(1000) NOT NULL,
  `min_budget` varchar(255) NOT NULL,
  `max_budget` varchar(255) NOT NULL,
  `task_duration` varchar(255) NOT NULL,
  `task_pst_date` date NOT NULL,
  `company_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`task_id`, `task_name`, `task_cat`, `task_des`, `min_budget`, `max_budget`, `task_duration`, `task_pst_date`, `company_id`, `status`) VALUES
(9, 'Social Media Visuals', 3, 'We are seeking a talented Freelance Social Media Visual Designer with a keen aesthetic sense to create compelling visuals for our social media platforms.\r\n\r\nThe ideal candidate will have a strong portfolio showcasing their design expertise and creativity.\r\n\r\nThis is a project-based role, and only applicants with a robust portfolio will be considered.\r\n\r\nDesigners or students from NCA, BNU, or related art universities are encouraged. ', '25000', '30000', 'Daily 3 hours From Home', '2024-08-16', 11, 1),
(10, 'Shoot Video For my company AD', 5, 'Bachelor\\\'s degree in Computer Science, Engineering, or a related field.\r\nExtensive hands-on experience in developing high-quality, high-performance applications using .NET technologies.\r\n3-4 years of professional experience in front-end development.\r\nStrong proficiency in React JS and TypeScript.\r\nExpertise in JavaScript, HTML5, and CSS3 and other CSS frameworks.', '40000', '50000', '1 month', '2024-08-16', 12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `task_cat`
--

CREATE TABLE `task_cat` (
  `task_cat_id` int(11) NOT NULL,
  `task_cat_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_cat`
--

INSERT INTO `task_cat` (`task_cat_id`, `task_cat_name`) VALUES
(1, 'Website Design'),
(2, 'Graphic Design'),
(3, 'Digital Marketing'),
(4, 'Wordpress Developer'),
(5, 'Video Editing');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(1000) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `role_fk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `user_email`, `user_password`, `role_fk`) VALUES
(1, 'Huzaifa', 'huzaifabhai57@gmail.com', '123', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apply_job`
--
ALTER TABLE `apply_job`
  ADD PRIMARY KEY (`apply_job_id`),
  ADD KEY `user_id_fk` (`user_id_fk`),
  ADD KEY `job_fk` (`job_fk`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `company_info`
--
ALTER TABLE `company_info`
  ADD PRIMARY KEY (`comp_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`con_id`),
  ADD KEY `jobscouser_id` (`jobscouser_id`);

--
-- Indexes for table `cv_builder`
--
ALTER TABLE `cv_builder`
  ADD PRIMARY KEY (`cv_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feed_id`);

--
-- Indexes for table `gov_job`
--
ALTER TABLE `gov_job`
  ADD PRIMARY KEY (`gov_id`);

--
-- Indexes for table `gov_job_post`
--
ALTER TABLE `gov_job_post`
  ADD PRIMARY KEY (`gj_id`),
  ADD KEY `g_id_fk` (`g_id_fk`);

--
-- Indexes for table `jobsco_user`
--
ALTER TABLE `jobsco_user`
  ADD PRIMARY KEY (`jobsco_id`);

--
-- Indexes for table `job_city`
--
ALTER TABLE `job_city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `job_post`
--
ALTER TABLE `job_post`
  ADD PRIMARY KEY (`job_id`),
  ADD KEY `comp_id` (`comp_id`),
  ADD KEY `cat_id` (`cat_id`),
  ADD KEY `job_city_fk` (`job_city_fk`),
  ADD KEY `job_respo_fk` (`job_respo_fk`);

--
-- Indexes for table `job_respo`
--
ALTER TABLE `job_respo`
  ADD PRIMARY KEY (`job_respo_id`);

--
-- Indexes for table `request_task`
--
ALTER TABLE `request_task`
  ADD PRIMARY KEY (`req_task_id`),
  ADD KEY `task_id_fk` (`task_id_fk`),
  ADD KEY `user_id_fk` (`user_id_fk`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `task_cat` (`task_cat`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `task_cat`
--
ALTER TABLE `task_cat`
  ADD PRIMARY KEY (`task_cat_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role_fk` (`role_fk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apply_job`
--
ALTER TABLE `apply_job`
  MODIFY `apply_job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `company_info`
--
ALTER TABLE `company_info`
  MODIFY `comp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `con_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cv_builder`
--
ALTER TABLE `cv_builder`
  MODIFY `cv_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gov_job`
--
ALTER TABLE `gov_job`
  MODIFY `gov_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gov_job_post`
--
ALTER TABLE `gov_job_post`
  MODIFY `gj_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobsco_user`
--
ALTER TABLE `jobsco_user`
  MODIFY `jobsco_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `job_city`
--
ALTER TABLE `job_city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_post`
--
ALTER TABLE `job_post`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `job_respo`
--
ALTER TABLE `job_respo`
  MODIFY `job_respo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `request_task`
--
ALTER TABLE `request_task`
  MODIFY `req_task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `task_cat`
--
ALTER TABLE `task_cat`
  MODIFY `task_cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apply_job`
--
ALTER TABLE `apply_job`
  ADD CONSTRAINT `apply_job_ibfk_1` FOREIGN KEY (`user_id_fk`) REFERENCES `jobsco_user` (`jobsco_id`),
  ADD CONSTRAINT `apply_job_ibfk_2` FOREIGN KEY (`job_fk`) REFERENCES `job_post` (`job_id`);

--
-- Constraints for table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`jobscouser_id`) REFERENCES `jobsco_user` (`jobsco_id`);

--
-- Constraints for table `cv_builder`
--
ALTER TABLE `cv_builder`
  ADD CONSTRAINT `cv_builder_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `jobsco_user` (`jobsco_id`);

--
-- Constraints for table `gov_job_post`
--
ALTER TABLE `gov_job_post`
  ADD CONSTRAINT `gov_job_post_ibfk_1` FOREIGN KEY (`g_id_fk`) REFERENCES `gov_job` (`gov_id`);

--
-- Constraints for table `job_post`
--
ALTER TABLE `job_post`
  ADD CONSTRAINT `job_post_ibfk_1` FOREIGN KEY (`comp_id`) REFERENCES `company_info` (`comp_id`),
  ADD CONSTRAINT `job_post_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`cat_id`),
  ADD CONSTRAINT `job_post_ibfk_3` FOREIGN KEY (`job_city_fk`) REFERENCES `job_city` (`city_id`),
  ADD CONSTRAINT `job_post_ibfk_4` FOREIGN KEY (`job_respo_fk`) REFERENCES `job_respo` (`job_respo_id`);

--
-- Constraints for table `request_task`
--
ALTER TABLE `request_task`
  ADD CONSTRAINT `request_task_ibfk_1` FOREIGN KEY (`task_id_fk`) REFERENCES `task` (`task_id`),
  ADD CONSTRAINT `request_task_ibfk_2` FOREIGN KEY (`user_id_fk`) REFERENCES `jobsco_user` (`jobsco_id`);

--
-- Constraints for table `task`
--
ALTER TABLE `task`
  ADD CONSTRAINT `task_ibfk_1` FOREIGN KEY (`task_cat`) REFERENCES `task_cat` (`task_cat_id`),
  ADD CONSTRAINT `task_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `company_info` (`comp_id`);

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role_fk`) REFERENCES `role` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
