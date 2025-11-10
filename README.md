# Student Enrollment Form with PHP Backend

A responsive student enrollment form with a PHP backend for processing submissions and storing data in a MySQL database.

## Features

- Responsive form interface using Bootstrap 5
- Client-side validation via jQuery Validation plugin
- Server-side validation and data sanitization with PHP
- File upload capability for resumes (PDF, DOC, DOCX)
- MySQL database storage
- Success page redirection

## Setup Instructions

### Prerequisites

- PHP 7.0 or higher
- MySQL database
- Web server (Apache, Nginx, etc.)

### Database Setup

1. Create a MySQL database named `student_enrollment`
2. Run the `database_setup.sql` script to create the required table:

```sql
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
```

### Configuration

1. Update the database connection settings in `save_enrollment.php` if needed:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "student_enrollment";
   ```

2. Ensure the web server has write permissions to the root directory for resume uploads

### Usage

1. Place all files in your web server's document root
2. Access the form through your web browser at `index.html`
3. Fill out the form and submit
4. Uploaded resumes will be stored in the `uploads/` directory
5. Form data will be stored in the MySQL database
6. Users will be redirected to `success.html` upon successful submission

## Form Fields

- Personal Information (Name, Email, Phone, DOB, Gender, Address)
- Academic Background (Degree, Branch, University, Graduation Year, CGPA, Backlogs)
- Skills and Experience (Technical Skills, Internships, Projects)
- Additional Information (LinkedIn, GitHub, Resume Upload)
- Terms and Conditions Agreement

## Security Features

- Server-side data validation and sanitization
- File type validation for resume uploads
- SQL injection prevention through real escape string