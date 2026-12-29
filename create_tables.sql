-- SQL schema for Digibuild users table
-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS db_data CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_data;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects (buildings)
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  progress INT NOT NULL DEFAULT 0,
  model_src VARCHAR(255) NOT NULL DEFAULT 'model.glb',
  walkthrough_src VARCHAR(255) NOT NULL DEFAULT 'walkthrough.glb',
  preview_image VARCHAR(255) NULL,
  risks_json JSON NULL,
  milestones_json JSON NULL,
  stats_json JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Per-project sections data (Design Review / Construction & Safety / Access & Security)
CREATE TABLE IF NOT EXISTS project_sections (
  project_id INT PRIMARY KEY,
  sections_json JSON NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_project_sections_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Comments (users can leave feedback per project + section)
CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  section VARCHAR(50) NOT NULL,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_comments_project_section_created (project_id, section, created_at)
);
