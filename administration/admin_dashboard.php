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

// Fetch enrollment data
$enrollmentSql = "SELECT * FROM enrollments ORDER BY created_at DESC";
$enrollmentResult = $conn->query($enrollmentSql);

// Fetch referral data
$referralSql = "SELECT * FROM referrals ORDER BY created_at DESC";
$referralResult = $conn->query($referralSql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(180deg, #E1F5FE, #B3E5FC);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 30px auto;
            backdrop-filter: blur(5px);
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 30px;
            color: #ffffff;
            border-bottom: 2px solid #ffffff;
            padding-bottom: 15px;
            background: linear-gradient(180deg, #072b6f, #0b3a98);
            border-radius: 8px 8px 0 0;
            padding: 20px;
            margin: -30px -30px 30px -30px;
        }

        .dashboard-header h1 {
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .nav-link {
            color: #0b3a98;
            font-weight: 500;
        }

        .nav-link.active {
            color: #ffffff;
            background-color: #0b3a98;
        }

        .table-container {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .logout-btn {
            background: linear-gradient(180deg, #dc3545, #c82333);
            border-color: #dc3545;
            padding: 5px 15px;
            font-size: 14px;
            font-weight: 500;
            color: white;
        }

        .logout-btn:hover {
            background: linear-gradient(180deg, #c82333, #bd2130);
            border-color: #bd2130;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="dashboard-container">
                    <div class="dashboard-header d-flex justify-content-between align-items-center">
                        <h1>Admin Dashboard</h1>
                        <div>
                            <span class="me-3 text-white">Welcome, <?php echo $_SESSION['admin_username']; ?>!</span>
                            <a href="change_password.php" class="btn btn-primary me-2">Change Password</a>
                            <a href="admin_logout.php" class="btn logout-btn">Logout</a>
                        </div>
                    </div>

                    <ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="enrollments-tab" data-bs-toggle="tab"
                                data-bs-target="#enrollments" type="button" role="tab">Enrollments</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="referrals-tab" data-bs-toggle="tab" data-bs-target="#referrals"
                                type="button" role="tab">Referrals</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="dashboardTabContent">
                        <!-- Enrollments Tab -->
                        <div class="tab-pane fade show active" id="enrollments" role="tabpanel">
                            <div class="table-container">
                                <h3 class="mb-4">Student Enrollments</h3>
                                <?php if ($enrollmentResult->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Degree</th>
                                                    <th>University</th>
                                                    <th>CGPA</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($row = $enrollmentResult->fetch_assoc()): ?>
                                                    <tr>
                                                        <td><?php echo $row['id']; ?></td>
                                                        <td><?php echo $row['full_name']; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td><?php echo $row['phone']; ?></td>
                                                        <td><?php echo $row['degree']; ?></td>
                                                        <td><?php echo $row['university']; ?></td>
                                                        <td><?php echo $row['cgpa']; ?></td>
                                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p>No enrollment records found.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Referrals Tab -->
                        <div class="tab-pane fade" id="referrals" role="tabpanel">
                            <div class="table-container">
                                <h3 class="mb-4">Referral Requests</h3>
                                <?php if ($referralResult->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>College</th>
                                                    <th>Company</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($row = $referralResult->fetch_assoc()): ?>
                                                    <tr>
                                                        <td><?php echo $row['id']; ?></td>
                                                        <td><?php echo $row['full_name']; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td><?php echo $row['phone']; ?></td>
                                                        <td><?php echo $row['college_name']; ?></td>
                                                        <td><?php echo $row['company_name']; ?></td>
                                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p>No referral records found.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
$conn->close();
?>