<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Get dashboard statistics
$stats = array();

// Total Students
$sql = "SELECT COUNT(*) as count FROM students";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$stats['total_students'] = $row['count'];

// Total Courses
$sql = "SELECT COUNT(*) as count FROM courses";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$stats['total_courses'] = $row['count'];

// Total Enrollments
$sql = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'Active'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$stats['total_enrollments'] = $row['count'];

// Pending Fees
$sql = "SELECT COUNT(*) as count FROM fees WHERE status = 'Pending'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$stats['pending_fees'] = $row['count'];

// Recent students
$sql = "SELECT s.id, s.first_name, s.last_name, s.enrollment_date, s.status 
        FROM students s 
        ORDER BY s.enrollment_date DESC 
        LIMIT 5";
$recent_students = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Information Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>SIMS</h2>
                <div class="user-info">
                    <p><strong><?php echo htmlspecialchars($username); ?></strong></p>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                
                <?php if ($role === 'admin' || $role === 'teacher'): ?>
                    <li><a href="pages/students.php">Students</a></li>
                    <li><a href="pages/courses.php">Courses</a></li>
                    <li><a href="pages/enrollments.php">Enrollments</a></li>
                    <li><a href="pages/attendance.php">Attendance</a></li>
                    <li><a href="pages/grades.php">Grades</a></li>
                    <li><a href="pages/fees.php">Fees</a></li>
                <?php endif; ?>
                
                <?php if ($role === 'student'): ?>
                    <li><a href="pages/my-profile.php">My Profile</a></li>
                    <li><a href="pages/my-courses.php">My Courses</a></li>
                    <li><a href="pages/my-grades.php">My Grades</a></li>
                    <li><a href="pages/my-attendance.php">My Attendance</a></li>
                    <li><a href="pages/my-fees.php">My Fees</a></li>
                <?php endif; ?>
                
                <li><a href="pages/profile.php">Settings</a></li>
            </ul>
            
            <form method="POST" action="logout.php" class="logout-form">
                <button type="submit" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</button>
            </form>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                <p>Student Information Management System Dashboard</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_students']; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_courses']; ?></div>
                    <div class="stat-label">Total Courses</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_enrollments']; ?></div>
                    <div class="stat-label">Active Enrollments</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['pending_fees']; ?></div>
                    <div class="stat-label">Pending Fees</div>
                </div>
            </div>
            
            <!-- Recent Students -->
            <div class="card">
                <h2>Recent Student Enrollments</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($student = $recent_students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['id']); ?></td>
                                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['enrollment_date']); ?></td>
                                    <td>
                                        <?php if ($student['status'] === 'Active'): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php elseif ($student['status'] === 'Inactive'): ?>
                                            <span class="badge badge-warning">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge badge-info">Graduated</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Features Overview -->
            <div class="card">
                <h2>Available Features</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Student Records</h3>
                        <p style="font-size: 13px; color: #666;">Manage student information, contact details, and enrollment status</p>
                    </div>
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Course Management</h3>
                        <p style="font-size: 13px; color: #666;">Create and manage courses with course codes and descriptions</p>
                    </div>
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Enrollment System</h3>
                        <p style="font-size: 13px; color: #666;">Handle student course enrollments and track enrollment status</p>
                    </div>
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Attendance Tracking</h3>
                        <p style="font-size: 13px; color: #666;">Record and monitor student attendance for each class</p>
                    </div>
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Grade Management</h3>
                        <p style="font-size: 13px; color: #666;">Track student grades, marks, and performance metrics</p>
                    </div>
                    <div style="border-left: 4px solid #667eea; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h3 style="color: #667eea; margin-bottom: 5px;">Fee Management</h3>
                        <p style="font-size: 13px; color: #666;">Manage student fees, payments, and payment status</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
