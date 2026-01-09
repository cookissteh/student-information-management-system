<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
        $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
        $dob = isset($_POST['dob']) ? $_POST['dob'] : '';
        $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $address = isset($_POST['address']) ? trim($_POST['address']) : '';
        $city = isset($_POST['city']) ? trim($_POST['city']) : '';
        $state = isset($_POST['state']) ? trim($_POST['state']) : '';
        $postal_code = isset($_POST['postal_code']) ? trim($_POST['postal_code']) : '';
        
        if (empty($first_name) || empty($last_name)) {
            $error_message = 'First name and last name are required';
        } else {
            // Create user account for student
            $username = strtolower($first_name . '.' . $last_name . rand(100, 999));
            $password = password_hash('student123', PASSWORD_BCRYPT);
            $email = $username . '@school.com';
            $role = 'student';
            
            $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $username, $password, $email, $role);
            
            if ($stmt->execute()) {
                $user_id = $conn->insert_id;
                
                $sql = "INSERT INTO students (user_id, first_name, last_name, date_of_birth, gender, phone, address, city, state, postal_code, enrollment_date) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("isssssssss", $user_id, $first_name, $last_name, $dob, $gender, $phone, $address, $city, $state, $postal_code);
                
                if ($stmt->execute()) {
                    $success_message = 'Student added successfully! Username: ' . $username . ', Default password: student123';
                } else {
                    $error_message = 'Error adding student: ' . $conn->error;
                }
            } else {
                $error_message = 'Error creating user account: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        if ($student_id > 0) {
            $sql = "DELETE FROM students WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $student_id);
            if ($stmt->execute()) {
                $success_message = 'Student deleted successfully';
            } else {
                $error_message = 'Error deleting student: ' . $conn->error;
            }
        }
    }
}

// Get all students
$sql = "SELECT id, first_name, last_name, date_of_birth, gender, phone, address, city, state, postal_code, enrollment_date, status 
        FROM students ORDER BY enrollment_date DESC";
$students = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Student Information Management System</title>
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
                <li><a href="students.php" class="active">Students</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="enrollments.php">Enrollments</a></li>
                <li><a href="attendance.php">Attendance</a></li>
                <li><a href="grades.php">Grades</a></li>
                <li><a href="fees.php">Fees</a></li>
                <li><a href="profile.php">Settings</a></li>
            </ul>
            
            <form method="POST" action="../logout.php" class="logout-form">
                <button type="submit" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</button>
            </form>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Students Management</h1>
                <p>Manage student records and information</p>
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
            
            <!-- Add Student Form -->
            <div class="form-container">
                <h2>Add New Student</h2>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" style="min-height: 70px;"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" id="state" name="state">
                        </div>
                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code">
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Add Student</button>
                </form>
            </div>
            
            <!-- Students List -->
            <div class="card">
                <h2>Student List</h2>
                <input type="text" id="searchInput" placeholder="Search students..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'studentsTable')">
                
                <div class="table-responsive">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($student = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['id']); ?></td>
                                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($student['city']); ?></td>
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
                                    <td>
                                        <a href="edit-student.php?id=<?php echo $student['id']; ?>" class="btn-primary btn-small">Edit</a>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn-danger btn-small" onclick="return confirmDelete();">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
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
