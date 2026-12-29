-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2026 at 08:24 AM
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
-- Database: `db_data`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `section` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `project_id`, `section`, `user_id`, `comment_text`, `created_at`) VALUES
(1, 1, 'review', 2, 'The Roof Level is poor', '2026-01-21 05:49:08'),
(2, 3, 'review', 2, 'Less Innovation', '2026-01-21 05:49:44'),
(3, 1, 'review', 2, 'Pendinggggg', '2026-01-22 01:16:30');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `progress` int(11) NOT NULL DEFAULT 0,
  `model_src` varchar(255) NOT NULL DEFAULT 'model.glb',
  `walkthrough_src` varchar(255) NOT NULL DEFAULT 'walkthrough.glb',
  `risks_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`risks_json`)),
  `milestones_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`milestones_json`)),
  `stats_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`stats_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `progress`, `model_src`, `walkthrough_src`, `risks_json`, `milestones_json`, `stats_json`, `created_at`, `updated_at`) VALUES
(1, 'Tech Tower Project', 87, 'model.glb', 'walkthrough.glb', '[{\"level\":\"low\",\"text\":\"Structural timeline alignment\"},{\"level\":\"medium\",\"text\":\"Material procurement delays\"},{\"level\":\"high\",\"text\":\"Environmental compliance review\"}]', '[{\"title\":\"Foundation inspection\",\"date\":\"Sep 15, 2025\",\"completed\":true},{\"title\":\"Core structural frame\",\"date\":\"Nov 20, 2025\",\"completed\":true},{\"title\":\"Facade installation\",\"date\":\"Feb 10, 2026\",\"completed\":false}]', '{\"budget\":\"$2.4M\",\"budgetPct\":72,\"team\":142,\"teamPct\":89,\"days\":40,\"daysPct\":62}', '2026-01-21 05:31:50', '2026-01-21 23:44:19'),
(2, 'Innovation Hub', 42, 'model2.glb', 'walkthrough2.glb', '[{\"level\":\"medium\",\"text\":\"Subcontractor scheduling risk\"},{\"level\":\"high\",\"text\":\"Permit dependencies\"},{\"level\":\"low\",\"text\":\"Weather delays\"}]', '[{\"title\":\"Site prep\",\"date\":\"Aug 12, 2025\",\"completed\":true},{\"title\":\"Steel delivery\",\"date\":\"Dec 5, 2025\",\"completed\":false},{\"title\":\"Envelope mock-up\",\"date\":\"Jan 18, 2026\",\"completed\":false}]', '{\"budget\":\"$1.1M\",\"budgetPct\":48,\"team\":88,\"teamPct\":64,\"days\":90,\"daysPct\":30}', '2026-01-21 05:31:50', '2026-01-21 05:36:30'),
(3, 'OCC Building', 10, 'model3.glb', 'walkthrough3.glb', '[{\"level\":\"low\",\"text\":\"General site risk\"},{\"level\":\"medium\",\"text\":\"Logistics schedule\"}]', '[{\"title\":\"Kickoff\",\"date\":\"TBD\",\"completed\":false}]', '{\"budget\":\"$0\",\"budgetPct\":0,\"team\":0,\"teamPct\":0,\"days\":0,\"daysPct\":0}', '2026-01-21 05:36:30', '2026-01-21 05:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `project_sections`
--

CREATE TABLE `project_sections` (
  `project_id` int(11) NOT NULL,
  `sections_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`sections_json`)),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_sections`
--

INSERT INTO `project_sections` (`project_id`, `sections_json`, `updated_at`) VALUES
(1, '{\"review\":{\"approvalStatus\":{\"label\":\"Pending Review\",\"type\":\"approval-pending\"},\"clashSummary\":{\"critical\":12,\"minor\":38,\"resolutionRate\":\"89%\"},\"issues\":[{\"severity\":\"Critical\",\"status\":\"Requires Immediate Action\",\"title\":\"Stairwell A - Mechanical Conflict\",\"description\":\"HVAC ductwork conflicts with emergency exit stairwell structural elements. Requires redesign before proceeding.\"},{\"severity\":\"Minor\",\"status\":\"Scheduled for Next Review\",\"title\":\"Parking Level B - Lighting Optimization\",\"description\":\"Lighting fixture placement conflicts with ceiling access panels. Minor adjustment recommended.\"},{\"severity\":\"Resolved\",\"status\":\"Completed\",\"title\":\"Roof Level - HVAC Equipment Access\",\"description\":\"Maintenance clearance requirements addressed. Design updated and approved.\"}]},\"construction\":{\"timeline\":{\"phases\":[{\"title\":\"Foundation\",\"state\":\"completed\",\"note\":\"Excavation & Pouring Complete\"},{\"title\":\"Substructure\",\"state\":\"completed\",\"note\":\"Base Framework Complete\"},{\"title\":\"Structural Framework\",\"state\":\"active\",\"note\":\"68% Complete\"},{\"title\":\"Envelope\",\"state\":\"upcoming\",\"note\":\"Not Started\"}]},\"safety\":{\"criticalAreas\":[\"High-rise crane operation zone\",\"Active excavation zones\",\"Material staging areas\"],\"personnel\":[{\"role\":\"Site Supervisor\",\"status\":\"On Site\"},{\"role\":\"Safety Officer\",\"status\":\"On Site\"},{\"role\":\"Quality Inspector\",\"status\":\"Off Site\"}]}},\"security\":{\"accessCards\":[{\"title\":\"Executive Access\",\"badge\":\"EXECUTIVE\",\"features\":[\"Full project access\",\"VR walkthrough permission\",\"Approval authority\",\"Full data export\"]},{\"title\":\"Management Access\",\"badge\":\"MANAGEMENT\",\"features\":[\"Department-specific access\",\"Limited VR access\",\"Review permissions\",\"Standard data export\"]},{\"title\":\"Team Access\",\"badge\":\"TEAM\",\"features\":[\"Task-specific access\",\"No VR access\",\"Read-only permissions\",\"Basic data view\"]}],\"certifications\":[{\"name\":\"ISO 27001:2022\",\"note\":\"Valid until 2027\"},{\"name\":\"SOC 2 Type II\",\"note\":\"Valid until 2026\"},{\"name\":\"GDPR Compliant\",\"note\":\"Active\"}],\"metrics\":[{\"label\":\"Uptime\",\"value\":\"99.8%\"},{\"label\":\"Security Incidents\",\"value\":\"0\"},{\"label\":\"Authentication\",\"value\":\"2FA\"}],\"sessions\":[{\"name\":\"John Anderson\",\"location\":\"CEO Office\",\"device\":\"Desktop\",\"time\":\"2h 15m\"},{\"name\":\"Sarah Johnson\",\"location\":\"Mobile\",\"device\":\"iPhone\",\"time\":\"45m\"}]},\"commentsModeration\":{\"1\":{\"approved\":true,\"status\":\"in-progress\"},\"3\":{\"approved\":false,\"status\":\"\"}}}', '2026-01-22 02:53:45'),
(2, '{\"review\":{\"approvalStatus\":{\"label\":\"Pending Review\",\"type\":\"approval-pending\"},\"clashSummary\":{\"critical\":12,\"minor\":38,\"resolutionRate\":\"89%\"},\"issues\":[{\"severity\":\"Critical\",\"status\":\"Requires Immediate Action\",\"title\":\"Stairwell A - Mechanical Conflict\",\"description\":\"HVAC ductwork conflicts with emergency exit stairwell structural elements. Requires redesign before proceeding.\"},{\"severity\":\"Minor\",\"status\":\"Scheduled for Next Review\",\"title\":\"Parking Level B - Lighting Optimization\",\"description\":\"Lighting fixture placement conflicts with ceiling access panels. Minor adjustment recommended.\"},{\"severity\":\"Resolved\",\"status\":\"Completed\",\"title\":\"Roof Level - HVAC Equipment Access\",\"description\":\"Maintenance clearance requirements addressed. Design updated and approved.\"}]},\"construction\":{\"timeline\":{\"phases\":[{\"title\":\"Structural Framework\",\"state\":\"active\",\"note\":\"68% Complete\"},{\"title\":\"Envelope\",\"state\":\"upcoming\",\"note\":\"Not Started\"}]},\"safety\":{\"criticalAreas\":[\"High-rise crane operation zone\",\"Active excavation zones\",\"Material staging areas\"],\"personnel\":[{\"role\":\"Site Supervisor\",\"status\":\"On Site\"},{\"role\":\"Safety Officer\",\"status\":\"On Site\"},{\"role\":\"Quality Inspector\",\"status\":\"Off Site\"}]}},\"security\":{\"accessCards\":[{\"title\":\"Executive Access\",\"badge\":\"EXECUTIVE\",\"features\":[\"Full project access\",\"VR walkthrough permission\",\"Approval authority\",\"Full data export\"]},{\"title\":\"Management Access\",\"badge\":\"MANAGEMENT\",\"features\":[\"Department-specific access\",\"Limited VR access\",\"Review permissions\",\"Standard data export\"]},{\"title\":\"Team Access\",\"badge\":\"TEAM\",\"features\":[\"Task-specific access\",\"No VR access\",\"Read-only permissions\",\"Basic data view\"]}],\"certifications\":[{\"name\":\"ISO 27001:2022\",\"note\":\"Valid until 2027\"},{\"name\":\"SOC 2 Type II\",\"note\":\"Valid until 2026\"},{\"name\":\"GDPR Compliant\",\"note\":\"Active\"}],\"metrics\":[{\"label\":\"Uptime\",\"value\":\"99.8%\"},{\"label\":\"Security Incidents\",\"value\":\"0\"},{\"label\":\"Authentication\",\"value\":\"2FA\"}],\"sessions\":[{\"name\":\"John Anderson\",\"location\":\"CEO Office\",\"device\":\"Desktop\",\"time\":\"2h 15m\"},{\"name\":\"Sarah Johnson\",\"location\":\"Mobile\",\"device\":\"iPhone\",\"time\":\"45m\"}]}}', '2026-01-22 03:03:47'),
(3, '{\"review\":{\"approvalStatus\":{\"label\":\"Pending Review\",\"type\":\"approval-pending\"},\"clashSummary\":{\"critical\":12,\"minor\":38,\"resolutionRate\":\"89%\"},\"issues\":[{\"severity\":\"Critical\",\"status\":\"Requires Immediate Action\",\"title\":\"Stairwell A - Mechanical Conflict\",\"description\":\"HVAC ductwork conflicts with emergency exit stairwell structural elements. Requires redesign before proceeding.\"},{\"severity\":\"Minor\",\"status\":\"Scheduled for Next Review\",\"title\":\"Parking Level B - Lighting Optimization\",\"description\":\"Lighting fixture placement conflicts with ceiling access panels. Minor adjustment recommended.\"},{\"severity\":\"Resolved\",\"status\":\"Completed\",\"title\":\"Roof Level - HVAC Equipment Access\",\"description\":\"Maintenance clearance requirements addressed. Design updated and approved.\"}]},\"construction\":{\"timeline\":{\"current\":\"Phase 3: Structural Framework\",\"phases\":[{\"number\":1,\"title\":\"Foundation\",\"note\":\"Excavation & Pouring Complete\",\"state\":\"completed\"},{\"number\":2,\"title\":\"Substructure\",\"note\":\"Base Framework Complete\",\"state\":\"completed\"},{\"number\":3,\"title\":\"Structural Framework\",\"note\":\"68% Complete\",\"state\":\"active\"},{\"number\":4,\"title\":\"Envelope\",\"note\":\"Not Started\",\"state\":\"upcoming\"}]},\"safety\":{\"criticalAreas\":[\"High-rise crane operation zone\",\"Active excavation zones\",\"Material staging areas\"],\"compliance\":{\"rate\":\"98%\",\"openIssues\":3,\"incidents\":0},\"personnel\":[{\"role\":\"Site Supervisor\",\"status\":\"On Site\",\"state\":\"active\"},{\"role\":\"Safety Officer\",\"status\":\"On Site\",\"state\":\"active\"},{\"role\":\"Quality Inspector\",\"status\":\"Off Site\",\"state\":\"off-site\"}]}},\"security\":{\"accessCards\":[{\"title\":\"Executive Access\",\"badge\":\"EXECUTIVE\",\"features\":[\"Full project access\",\"VR walkthrough permission\",\"Approval authority\",\"Full data export\"]},{\"title\":\"Management Access\",\"badge\":\"MANAGEMENT\",\"features\":[\"Department-specific access\",\"Limited VR access\",\"Review permissions\",\"Standard data export\"]},{\"title\":\"Team Access\",\"badge\":\"TEAM\",\"features\":[\"Task-specific access\",\"No VR access\",\"Read-only permissions\",\"Basic data view\"]}],\"certifications\":[{\"name\":\"ISO 27001:2022\",\"note\":\"Valid until 2027\"},{\"name\":\"SOC 2 Type II\",\"note\":\"Valid until 2026\"},{\"name\":\"GDPR Compliant\",\"note\":\"Active\"}],\"metrics\":[{\"label\":\"Uptime\",\"value\":\"99.8%\"},{\"label\":\"Security Incidents\",\"value\":\"0\"},{\"label\":\"Authentication\",\"value\":\"2FA\"}],\"sessions\":[{\"name\":\"John Anderson\",\"location\":\"CEO Office\",\"device\":\"Desktop\",\"time\":\"2h 15m\"},{\"name\":\"Sarah Johnson\",\"location\":\"Mobile\",\"device\":\"iPhone\",\"time\":\"45m\"}]}}', '2026-01-21 05:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin@digibuild.local', '$2y$10$WIABr0wE5cQRoAUtDo7Vu.aWCdheljGIR9rtJ9ZaADFFlesjYE2Rm', 'admin', '2026-01-21 00:49:11'),
(2, 'Miles', 'Milesadmin@digibuild.local', '$2y$10$KhcyndR9ztgHPPrC3PPNAelY6f83HT1MzLlHnqy/TbJRXzec.WGEC', 'user', '2026-01-21 01:28:09'),
(3, 'Admin User', 'admin@example.com', '', 'admin', '2026-01-22 01:53:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comments_user` (`user_id`),
  ADD KEY `idx_comments_project_section_created` (`project_id`,`section`,`created_at`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_sections`
--
ALTER TABLE `project_sections`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_sections`
--
ALTER TABLE `project_sections`
  ADD CONSTRAINT `fk_project_sections_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
