<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add grade
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
        $assignment_name = isset($_POST['assignment_name']) ? trim($_POST['assignment_name']) : '';
        $marks_obtained = isset($_POST['marks_obtained']) ? floatval($_POST['marks_obtained']) : 0;
        $total_marks = isset($_POST['total_marks']) ? floatval($_POST['total_marks']) : 0;
        
        if ($student_id <= 0 || $course_id <= 0 || empty($assignment_name)) {
            $error_message = 'All required fields must be filled';
        } else {
            $percentage = ($marks_obtained / $total_marks) * 100;
            $sql = "INSERT INTO grades (student_id, course_id, assignment_name, marks_obtained, total_marks, percentage) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissdd", $student_id, $course_id, $assignment_name, $marks_obtained, $total_marks, $percentage);
            
            if ($stmt->execute()) {
                $success_message = 'Grade added successfully';
            } else {
                $error_message = 'Error adding grade: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $grade_id = isset($_POST['grade_id']) ? intval($_POST['grade_id']) : 0;
        if ($grade_id > 0) {
            $sql = "DELETE FROM grades WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $grade_id);
            if ($stmt->execute()) {
                $success_message = 'Grade deleted successfully';
            } else {
                $error_message = 'Error deleting grade: ' . $conn->error;
            }
        }
    }
}

// Get all grades with student and course info
$sql = "SELECT g.id, s.first_name, s.last_name, c.course_code, c.course_name, g.grade, g.exam_type, g.exam_date, g.created_at
        FROM grades g
        JOIN students s ON g.student_id = s.id
        JOIN courses c ON g.course_id = c.id
        ORDER BY g.created_at DESC";
$grades = $conn->query($sql);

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
    <title>Grades - Student Information Management System</title>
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
                <li><a href="grades.php" class="active">Grades</a></li>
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
                <h1>Grades Management</h1>
                <p>Track and manage student grades</p>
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
            
            <!-- Add Grade Form -->
            <div class="form-container">
                <h2>Add Student Grade</h2>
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
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="assignment_name">Assignment/Test Name *</label>
                            <input type="text" id="assignment_name" name="assignment_name" placeholder="e.g., Midterm Exam" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="marks_obtained">Marks Obtained *</label>
                            <input type="number" id="marks_obtained" name="marks_obtained" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="total_marks">Total Marks *</label>
                            <input type="number" id="total_marks" name="total_marks" step="0.01" min="1" required>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Add Grade</button>
                </form>
            </div>
            
            <!-- Grades List -->
            <div class="card">
                <h2>Grade Records</h2>
                <input type="text" id="searchInput" placeholder="Search grades..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'gradesTable')">
                
                <div class="table-responsive">
                    <table id="gradesTable">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Assignment</th>
                                <th>Marks Obtained</th>
                                <th>Total Marks</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($grade = $grades->fetch_assoc()): 
                                $gradeValue = $grade['grade'];
                                if ($gradeValue >= 90) $letter_grade = 'A';
                                elseif ($gradeValue >= 80) $letter_grade = 'B';
                                elseif ($gradeValue >= 70) $letter_grade = 'C';
                                elseif ($gradeValue >= 60) $letter_grade = 'D';
                                else $letter_grade = 'F';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($grade['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($grade['exam_type'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($gradeValue); ?></td>
                                    <td><?php echo htmlspecialchars($gradeValue); ?></td>
                                    <td><?php echo number_format($gradeValue, 2); ?>%</td>
                                    <td><strong><?php echo $letter_grade; ?></strong></td>
                                    <td>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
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
