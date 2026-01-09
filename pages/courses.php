<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $course_code = isset($_POST['course_code']) ? trim($_POST['course_code']) : '';
        $course_name = isset($_POST['course_name']) ? trim($_POST['course_name']) : '';
        $credits = isset($_POST['credits']) ? intval($_POST['credits']) : 0;
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $teacher_id = isset($_POST['teacher_id']) ? intval($_POST['teacher_id']) : null;
        
        if (empty($course_code) || empty($course_name)) {
            $error_message = 'Course code and course name are required';
        } else {
            $sql = "INSERT INTO courses (course_code, course_name, credits, description, teacher_id) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiss", $course_code, $course_name, $credits, $description, $teacher_id);
            
            if ($stmt->execute()) {
                $success_message = 'Course added successfully';
            } else {
                $error_message = 'Error adding course: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
        if ($course_id > 0) {
            $sql = "DELETE FROM courses WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $course_id);
            if ($stmt->execute()) {
                $success_message = 'Course deleted successfully';
            } else {
                $error_message = 'Error deleting course: ' . $conn->error;
            }
        }
    }
}

// Get all courses with teacher info
$sql = "SELECT c.id, c.course_code, c.course_name, c.credits, c.description, c.created_at, u.username as teacher_name 
        FROM courses c 
        LEFT JOIN users u ON c.teacher_id = u.id 
        ORDER BY c.created_at DESC";
$courses = $conn->query($sql);

// Get teachers for dropdown
$sql = "SELECT id, username, email FROM users WHERE role = 'teacher'";
$teachers = $conn->query($sql);
$teachers_list = array();
while ($teacher = $teachers->fetch_assoc()) {
    $teachers_list[] = $teacher;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Student Information Management System</title>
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
                <li><a href="courses.php" class="active">Courses</a></li>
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
                <h1>Courses Management</h1>
                <p>Manage academic courses</p>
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
            
            <!-- Add Course Form -->
            <div class="form-container">
                <h2>Add New Course</h2>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_code">Course Code *</label>
                            <input type="text" id="course_code" name="course_code" required>
                        </div>
                        <div class="form-group">
                            <label for="course_name">Course Name *</label>
                            <input type="text" id="course_name" name="course_name" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="credits">Credits</label>
                            <input type="number" id="credits" name="credits" min="1" max="10">
                        </div>
                        <div class="form-group">
                            <label for="teacher_id">Assign Teacher</label>
                            <select id="teacher_id" name="teacher_id">
                                <option value="">Select a Teacher</option>
                                <?php foreach ($teachers_list as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" style="min-height: 80px;"></textarea>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Add Course</button>
                </form>
            </div>
            
            <!-- Courses List -->
            <div class="card">
                <h2>Course List</h2>
                <input type="text" id="searchInput" placeholder="Search courses..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'coursesTable')">
                
                <div class="table-responsive">
                    <table id="coursesTable">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Credits</th>
                                <th>Teacher</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($course = $courses->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($course['credits']); ?></td>
                                    <td><?php echo htmlspecialchars($course['teacher_name'] ?? 'Unassigned'); ?></td>
                                    <td><?php echo htmlspecialchars($course['created_at']); ?></td>
                                    <td>
                                        <a href="edit-course.php?id=<?php echo $course['id']; ?>" class="btn-primary btn-small">Edit</a>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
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
