-- ============================================================
-- Rashi - Student Management System
-- Future MySQL Database Schema Plan (NOT used today)
-- ============================================================

CREATE DATABASE IF NOT EXISTS rashi_student_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rashi_student_management;

CREATE TABLE admins (
  admin_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (admin_id),
  UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB;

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

CREATE TABLE students (
  student_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  roll_number VARCHAR(30) NOT NULL,
  register_number VARCHAR(30) NOT NULL,
  student_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(10) NOT NULL,
  admission_date DATE NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  department VARCHAR(100) NOT NULL,
  year VARCHAR(20) NOT NULL,
  course_id INT UNSIGNED NOT NULL,
  address TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id),
  UNIQUE KEY uq_students_roll_number (roll_number),
  UNIQUE KEY uq_students_register_number (register_number),
  UNIQUE KEY uq_students_email (email),
  KEY idx_students_course_id (course_id),
  CONSTRAINT fk_students_course
    FOREIGN KEY (course_id) REFERENCES courses (course_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;
