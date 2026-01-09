<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
        
        if ($student_id <= 0 || $course_id <= 0) {
            $error_message = 'Student and course are required';
        } else {
            $sql = "INSERT INTO enrollments (student_id, course_id, enrollment_date, status) 
                    VALUES (?, ?, NOW(), 'Enrolled')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $student_id, $course_id);
            
            if ($stmt->execute()) {
                $success_message = 'Student enrolled successfully';
            } else {
                $error_message = 'Error enrolling student: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $enrollment_id = isset($_POST['enrollment_id']) ? intval($_POST['enrollment_id']) : 0;
        if ($enrollment_id > 0) {
            $sql = "DELETE FROM enrollments WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $enrollment_id);
            if ($stmt->execute()) {
                $success_message = 'Enrollment deleted successfully';
            } else {
                $error_message = 'Error deleting enrollment: ' . $conn->error;
            }
        }
    }
}

// Get all enrollments with student and course info
$sql = "SELECT e.id, s.first_name, s.last_name, c.course_code, c.course_name, e.enrollment_date, e.status, e.grade
        FROM enrollments e
        JOIN students s ON e.student_id = s.id
        JOIN courses c ON e.course_id = c.id
        ORDER BY e.enrollment_date DESC";
$enrollments = $conn->query($sql);

// Get students for dropdown
$sql = "SELECT id, first_name, last_name FROM students ORDER BY first_name, last_name";
$students = $conn->query($sql);
$students_list = array();
while ($student = $students->fetch_assoc()) {
    $students_list[] = $student;
}

// Get courses for dropdown
$sql = "SELECT id, course_code, course_name FROM courses ORDER BY course_name";
$courses = $conn->query($sql);
$courses_list = array();
while ($course = $courses->fetch_assoc()) {
    $courses_list[] = $course;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollments - Student Information Management System</title>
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
                <li><a href="enrollments.php" class="active">Enrollments</a></li>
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
                <h1>Enrollments Management</h1>
                <p>Manage student course enrollments</p>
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
            
            <!-- Add Enrollment Form -->
            <div class="form-container">
                <h2>Enroll Student in Course</h2>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_id">Select Student *</label>
                            <select id="student_id" name="student_id" required>
                                <option value="">Choose a Student</option>
                                <?php foreach ($students_list as $student): ?>
                                    <option value="<?php echo $student['id']; ?>">
                                        <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="course_id">Select Course *</label>
                            <select id="course_id" name="course_id" required>
                                <option value="">Choose a Course</option>
                                <?php foreach ($courses_list as $course): ?>
                                    <option value="<?php echo $course['id']; ?>">
                                        <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Enroll Student</button>
                </form>
            </div>
            
            <!-- Enrollments List -->
            <div class="card">
                <h2>Enrollment List</h2>
                <input type="text" id="searchInput" placeholder="Search enrollments..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'enrollmentsTable')">
                
                <div class="table-responsive">
                    <table id="enrollmentsTable">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $enrollments = $conn->query("SELECT e.id, s.first_name, s.last_name, c.course_code, c.course_name, e.enrollment_date, e.status, e.grade
                                    FROM enrollments e
                                    JOIN students s ON e.student_id = s.id
                                    JOIN courses c ON e.course_id = c.id
                                    ORDER BY e.enrollment_date DESC");
                            while ($enrollment = $enrollments->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($enrollment['first_name'] . ' ' . $enrollment['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['enrollment_date']); ?></td>
                                    <td>
                                        <?php if ($enrollment['status'] === 'Enrolled'): ?>
                                            <span class="badge badge-success">Enrolled</span>
                                        <?php elseif ($enrollment['status'] === 'Completed'): ?>
                                            <span class="badge badge-info">Completed</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Dropped</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($enrollment['grade'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="edit-enrollment.php?id=<?php echo $enrollment['id']; ?>" class="btn-primary btn-small">Edit</a>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="enrollment_id" value="<?php echo $enrollment['id']; ?>">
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
