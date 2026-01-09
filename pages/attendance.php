<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
        $attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : '';
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';
        
        if ($student_id <= 0 || $course_id <= 0 || empty($attendance_date) || empty($status)) {
            $error_message = 'All fields are required';
        } else {
            $sql = "INSERT INTO attendance (student_id, course_id, attendance_date, status, remarks) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iisss", $student_id, $course_id, $attendance_date, $status, $remarks);
            
            if ($stmt->execute()) {
                $success_message = 'Attendance recorded successfully';
            } else {
                $error_message = 'Error recording attendance: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $attendance_id = isset($_POST['attendance_id']) ? intval($_POST['attendance_id']) : 0;
        if ($attendance_id > 0) {
            $sql = "DELETE FROM attendance WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $attendance_id);
            if ($stmt->execute()) {
                $success_message = 'Attendance record deleted successfully';
            } else {
                $error_message = 'Error deleting attendance: ' . $conn->error;
            }
        }
    }
}

// Get all attendance records with student and course info
$sql = "SELECT a.id, s.first_name, s.last_name, c.course_code, c.course_name, a.date, a.status, a.notes
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN courses c ON a.course_id = c.id
        ORDER BY a.date DESC";
$attendance_records = $conn->query($sql);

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
    <title>Attendance - Student Information Management System</title>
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
                <li><a href="attendance.php" class="active">Attendance</a></li>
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
                <h1>Attendance Management</h1>
                <p>Record and track student attendance</p>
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
            
            <!-- Record Attendance Form -->
            <div class="form-container">
                <h2>Record Attendance</h2>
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
                            <label for="attendance_date">Attendance Date *</label>
                            <input type="date" id="attendance_date" name="attendance_date" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Late">Late</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea id="remarks" name="remarks" style="min-height: 70px;"></textarea>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Record Attendance</button>
                </form>
            </div>
            
            <!-- Attendance Records List -->
            <div class="card">
                <h2>Attendance Records</h2>
                <input type="text" id="searchInput" placeholder="Search records..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'attendanceTable')">
                
                <div class="table-responsive">
                    <table id="attendanceTable">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($record = $attendance_records->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['first_name'] . ' ' . $record['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($record['date']); ?></td>
                                    <td>
                                        <?php if ($record['status'] === 'Present'): ?>
                                            <span class="badge badge-success">Present</span>
                                        <?php elseif ($record['status'] === 'Late'): ?>
                                            <span class="badge badge-warning">Late</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Absent</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['notes'] ?? ''); ?></td>
                                    <td>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="attendance_id" value="<?php echo $record['id']; ?>">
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
