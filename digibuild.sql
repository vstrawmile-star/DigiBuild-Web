-- Sample schema for Digibuild (for local testing)
-- Usage: import this file into your MySQL instance (phpMyAdmin or CLI)

CREATE DATABASE IF NOT EXISTS `digibuild` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `digibuild`;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'Active',
  `progress` INT DEFAULT 0,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `milestones` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `project_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `due_date` DATE NULL,
  `completed` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX (`project_id`),
  CONSTRAINT `fk_milestones_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `projects` (`name`, `status`, `progress`, `start_date`, `end_date`)
VALUES
  ('Tech Tower Project', 'Active', 87, '2025-09-01', '2026-06-30')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO `milestones` (`project_id`, `title`, `due_date`, `completed`)
VALUES
  (1, 'Foundation Complete', '2025-12-15', 1),
  (1, 'Structural Framework', '2026-02-28', 0),
  (1, 'Exterior Cladding', '2026-04-30', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);
