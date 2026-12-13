CREATE DATABASE IF NOT EXISTS biocraft CHARACTER SET utf8mb4;
USE biocraft;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE biodata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(120) NOT NULL DEFAULT 'My Bio-data',
  full_name VARCHAR(120), dob DATE NULL, gender VARCHAR(20),
  phone VARCHAR(20), email VARCHAR(150), address TEXT,
  objective TEXT,
  education LONGTEXT,      -- JSON list
  skills TEXT,
  projects LONGTEXT,       -- JSON list
  achievements TEXT, hobbies TEXT,
  photo VARCHAR(255) NULL,
  template VARCHAR(20) DEFAULT 'classic',
  font VARCHAR(50) DEFAULT 'Poppins',
  font_size TINYINT DEFAULT 14,
  text_color VARCHAR(7) DEFAULT '#1f2937',
  bg_color VARCHAR(7) DEFAULT '#ffffff',
  align VARCHAR(10) DEFAULT 'left',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);