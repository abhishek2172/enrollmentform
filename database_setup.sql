-- Create database
CREATE DATABASE IF NOT EXISTS student_enrollment;

-- Use database
USE student_enrollment;

-- Create enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    degree VARCHAR(50) NOT NULL,
    branch VARCHAR(100) NOT NULL,
    university VARCHAR(100) NOT NULL,
    graduation_year YEAR NOT NULL,
    cgpa DECIMAL(3,2) NOT NULL,
    backlogs INT DEFAULT 0,
    skills TEXT NOT NULL,
    internships TEXT,
    projects TEXT,
    linkedin VARCHAR(255),
    github VARCHAR(255),
    resume_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);