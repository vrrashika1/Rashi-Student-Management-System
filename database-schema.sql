-- ============================================================
-- Rashi - Student Management System
-- Future MySQL Database Schema Plan (for PHP / MySQL integration)
-- ============================================================

CREATE DATABASE IF NOT EXISTS rashi_student_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rashi_student_management;

-- 1. Admins Table
-- Primary Key: admin_id
CREATE TABLE admins (
  admin_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL, -- Store bcrypt/Argon2 hashes via PHP password_hash()
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (admin_id),
  UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB;

-- 2. Courses Table
-- Primary Key: course_id
CREATE TABLE courses (
  course_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_name VARCHAR(120) NOT NULL,
  course_code VARCHAR(20) NOT NULL,
  department VARCHAR(100) NOT NULL,
  duration VARCHAR(40) NOT NULL,
  description TEXT NULL,
  PRIMARY KEY (course_id),
  UNIQUE KEY uq_courses_code (course_code)
) ENGINE=InnoDB;

-- 3. Students Table
-- Primary Key: student_id
-- Foreign Key: course_id -> courses(course_id)
CREATE TABLE students (
  student_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  register_number VARCHAR(30) NOT NULL,
  student_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  department VARCHAR(100) NOT NULL,
  year VARCHAR(20) NOT NULL,
  course_id INT UNSIGNED NOT NULL,
  address TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id),
  UNIQUE KEY uq_students_register_number (register_number),
  UNIQUE KEY uq_students_email (email),
  KEY idx_students_course_id (course_id),
  CONSTRAINT fk_students_course
    FOREIGN KEY (course_id) REFERENCES courses (course_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Sample Courses Seed
INSERT INTO courses (course_name, course_code, department, duration, description) VALUES
('B.Sc Computer Science', 'CS101', 'Computer Science', '3 Years', 'Core programming, algorithms, databases, and software engineering.'),
('BCA (Computer Applications)', 'CA201', 'Computer Applications', '3 Years', 'Web technologies, mobile development, and enterprise applications.'),
('B.Com (General)', 'CM301', 'Commerce', '3 Years', 'Financial accounting, taxation, banking, and corporate finance.'),
('BBA (Business Administration)', 'BA401', 'Management', '3 Years', 'Marketing, HR operations, and organizational strategy.'),
('B.E Electronics & Communication', 'EC501', 'Electronics', '4 Years', 'Digital circuits, embedded systems, and wireless networks.'),
('M.Sc Data Science', 'DS601', 'Computer Science', '2 Years', 'Statistics, machine learning, and data engineering.');
