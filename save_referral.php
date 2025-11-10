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
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $collegeName = $conn->real_escape_string($_POST['collegeName']);
    $currentYear = $conn->real_escape_string($_POST['currentYear']);
    $stream = $conn->real_escape_string($_POST['stream']);
    $internshipExperience = $conn->real_escape_string($_POST['internshipExperience']);
    $nepCredit = $conn->real_escape_string($_POST['nepCredit']);
    $companyName = $conn->real_escape_string($_POST['companyName']);
    $whyReferral = $conn->real_escape_string($_POST['whyReferral']);
    $source = $conn->real_escape_string($_POST['source']);
    $interviewCapability = $conn->real_escape_string($_POST['interviewCapability']);

    // Insert data into database
    $sql = "INSERT INTO referrals (
        full_name, phone, email, college_name, current_year, stream, 
        internship_experience, nep_credit, company_name, why_referral, source, interview_capability
    ) VALUES (
        '$fullName', '$phone', '$email', '$collegeName', '$currentYear', '$stream', 
        '$internshipExperience', '$nepCredit', '$companyName', '$whyReferral', '$source', '$interviewCapability'
    )";

    if ($conn->query($sql) === TRUE) {
        // Redirect to success page using the new route
        header("Location: successful-referral/");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>