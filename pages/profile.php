<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';
$user_id = $_SESSION['user_id'];

// Get current user info
$sql = "SELECT u.username, u.email, u.role FROM users u WHERE u.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Get current password from database
    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_user = $result->fetch_assoc();
    
    if (!password_verify($current_password, $current_user['password'])) {
        $error_message = 'Current password is incorrect';
    } elseif ($new_password !== $confirm_password) {
        $error_message = 'New passwords do not match';
    } elseif (strlen($new_password) < 5) {
        $error_message = 'New password must be at least 5 characters long';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $hashed_password, $user_id);
        if ($stmt->execute()) {
            $success_message = 'Password changed successfully';
        } else {
            $error_message = 'Error changing password: ' . $conn->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - Student Information Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>SIMS</h2>
                <div class="user-info">
                    <p><strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="enrollments.php">Enrollments</a></li>
                <li><a href="attendance.php">Attendance</a></li>
                <li><a href="grades.php">Grades</a></li>
                <li><a href="fees.php">Fees</a></li>
                <li><a href="profile.php" class="active">Settings</a></li>
            </ul>
            
            <form method="POST" action="../logout.php" class="logout-form">
                <button type="submit" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</button>
            </form>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Profile Settings</h1>
                <p>Manage your account settings</p>
            </div>
            
            <?php if ($success_message): ?>
                <div class="card" style="background: #d4edda; border-left: 4px solid #28a745;">
                    <p style="color: #155724; margin: 0;"><?php echo htmlspecialchars($success_message); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="card" style="background: #f8d7da; border-left: 4px solid #dc3545;">
                    <p style="color: #721c24; margin: 0;"><?php echo htmlspecialchars($error_message); ?></p>
                </div>
            <?php endif; ?>
            
            <!-- User Information -->
            <div class="form-container">
                <h2>Account Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" value="<?php echo ucfirst(htmlspecialchars($user['role'])); ?>" disabled>
                    </div>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="form-container">
                <h2>Change Password</h2>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_password">Current Password *</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password">New Password *</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="change_password">
                    <button type="submit" class="btn-primary">Change Password</button>
                </form>
            </div>
            
            <!-- System Information -->
            <div class="card">
                <h2>System Information</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    <div>
                        <p style="color: #666; font-size: 13px; margin: 0;">System Name</p>
                        <h3 style="margin: 5px 0 0 0; color: #333;">Student Information Management System (SIMS)</h3>
                    </div>
                    <div>
                        <p style="color: #666; font-size: 13px; margin: 0;">Current Session</p>
                        <h3 style="margin: 5px 0 0 0; color: #333;">Active</h3>
                    </div>
                    <div>
                        <p style="color: #666; font-size: 13px; margin: 0;">Last Login</p>
                        <h3 style="margin: 5px 0 0 0; color: #333;">Today</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
