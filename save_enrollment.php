<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_enrollment";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $fullName = $conn->real_escape_string($_POST['fullName']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $address = $conn->real_escape_string($_POST['address']);
    $degree = $conn->real_escape_string($_POST['degree']);
    $branch = $conn->real_escape_string($_POST['branch']);
    $university = $conn->real_escape_string($_POST['university']);
    $graduationYear = $conn->real_escape_string($_POST['graduationYear']);
    $cgpa = $conn->real_escape_string($_POST['cgpa']);
    $backlogs = $conn->real_escape_string($_POST['backlogs']);
    $skills = $conn->real_escape_string($_POST['skills']);
    $internships = $conn->real_escape_string($_POST['internships']);
    $projects = $conn->real_escape_string($_POST['projects']);
    $linkedin = $conn->real_escape_string($_POST['linkedin']);
    $github = $conn->real_escape_string($_POST['github']);

    // Handle file upload
    $resumePath = "";
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $uploadDir = "uploads/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['resume']['name']);
        $targetFilePath = $uploadDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Allow certain file formats
        $allowTypes = array('pdf', 'doc', 'docx');
        if (in_array($fileType, $allowTypes)) {
            // Upload file to server
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetFilePath)) {
                $resumePath = $targetFilePath;
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "Sorry, only PDF, DOC, DOCX files are allowed to upload.";
        }
    }

    // Insert data into database
    $sql = "INSERT INTO enrollments (
        full_name, email, phone, dob, gender, address, degree, branch, university, 
        graduation_year, cgpa, backlogs, skills, internships, projects, linkedin, github, resume_path
    ) VALUES (
        '$fullName', '$email', '$phone', '$dob', '$gender', '$address', '$degree', '$branch', 
        '$university', '$graduationYear', '$cgpa', '$backlogs', '$skills', '$internships', 
        '$projects', '$linkedin', '$github', '$resumePath'
    )";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        // Redirect back to form or to a thank you page
        // header("Location: index.html?status=success");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>