<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page
    header("Location: admin_login.html");
    exit();
}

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

$message = "";
$error = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Get current user data
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $_SESSION['admin_username']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify current password
        if (password_verify($currentPassword, $user['password'])) {
            // Check if new passwords match
            if ($newPassword === $confirmPassword) {
                // Check password strength (at least 6 characters)
                if (strlen($newPassword) >= 6) {
                    // Hash new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update password in database
                    $updateSql = "UPDATE users SET password = ? WHERE username = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("ss", $hashedPassword, $_SESSION['admin_username']);

                    if ($updateStmt->execute()) {
                        $message = "Password changed successfully!";
                    } else {
                        $error = "Error updating password. Please try again.";
                    }

                    $updateStmt->close();
                } else {
                    $error = "New password must be at least 6 characters long.";
                }
            } else {
                $error = "New password and confirmation do not match.";
            }
        } else {
            $error = "Current password is incorrect.";
        }
    } else {
        $error = "User not found.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(180deg, #E1F5FE, #B3E5FC);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .password-container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin: 30px auto;
            backdrop-filter: blur(5px);
            max-width: 600px;
        }

        .password-header {
            text-align: center;
            margin-bottom: 30px;
            color: #ffffff;
            border-bottom: 2px solid #ffffff;
            padding-bottom: 15px;
            background: linear-gradient(180deg, #072b6f, #0b3a98);
            border-radius: 8px 8px 0 0;
            padding: 20px;
            margin: -40px -40px 30px -40px;
        }

        .password-header h1 {
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .btn-change {
            background: linear-gradient(180deg, #072b6f, #0b3a98);
            border-color: #0b3a98;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: 500;
            color: white;
            width: 100%;
        }

        .btn-change:hover {
            background: linear-gradient(180deg, #0b3a98, #0e4bb7);
            border-color: #0e4bb7;
            color: white;
        }

        .btn-dashboard {
            background: linear-gradient(180deg, #6c757d, #5a6268);
            border-color: #6c757d;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: 500;
            color: white;
            width: 100%;
            margin-top: 10px;
        }

        .btn-dashboard:hover {
            background: linear-gradient(180deg, #5a6268, #495057);
            border-color: #5a6268;
            color: white;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="password-container">
                    <div class="password-header">
                        <h1>Change Password</h1>
                        <p class="">Update your admin account password</p>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="change_password.php" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password"
                                placeholder="Enter your current password" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password"
                                placeholder="Enter your new password" required>
                            <div class="form-text">Password must be at least 6 characters long</div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                placeholder="Confirm your new password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-change">Change Password</button>
                            <a href="admin_dashboard.php" class="btn btn-dashboard">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>