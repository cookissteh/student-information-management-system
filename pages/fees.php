<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

requireLogin();

$success_message = '';
$error_message = '';

// Handle add fee
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $fee_type = isset($_POST['fee_type']) ? trim($_POST['fee_type']) : '';
        $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
        $due_date = isset($_POST['due_date']) ? $_POST['due_date'] : '';
        
        if ($student_id <= 0 || empty($fee_type) || $amount <= 0 || empty($due_date)) {
            $error_message = 'All fields are required';
        } else {
            $sql = "INSERT INTO fees (student_id, fee_type, amount, due_date, payment_status) 
                    VALUES (?, ?, ?, ?, 'Pending')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isds", $student_id, $fee_type, $amount, $due_date);
            
            if ($stmt->execute()) {
                $success_message = 'Fee record added successfully';
            } else {
                $error_message = 'Error adding fee: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'mark_paid') {
        $fee_id = isset($_POST['fee_id']) ? intval($_POST['fee_id']) : 0;
        if ($fee_id > 0) {
            $sql = "UPDATE fees SET payment_status = 'Paid', paid_date = NOW() WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $fee_id);
            if ($stmt->execute()) {
                $success_message = 'Fee marked as paid';
            } else {
                $error_message = 'Error updating fee: ' . $conn->error;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        $fee_id = isset($_POST['fee_id']) ? intval($_POST['fee_id']) : 0;
        if ($fee_id > 0) {
            $sql = "DELETE FROM fees WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $fee_id);
            if ($stmt->execute()) {
                $success_message = 'Fee deleted successfully';
            } else {
                $error_message = 'Error deleting fee: ' . $conn->error;
            }
        }
    }
}

// Get all fees with student info
$sql = "SELECT f.id, s.first_name, s.last_name, f.description, f.amount, f.due_date, f.payment_date, f.status, f.created_at
        FROM fees f
        JOIN students s ON f.student_id = s.id
        ORDER BY f.due_date DESC";
$fees = $conn->query($sql);

// Get students for dropdown
$sql = "SELECT id, first_name, last_name FROM students ORDER BY first_name, last_name";
$students = $conn->query($sql);
$students_list = array();
while ($student = $students->fetch_assoc()) {
    $students_list[] = $student;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees - Student Information Management System</title>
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
                <li><a href="fees.php" class="active">Fees</a></li>
                <li><a href="profile.php">Settings</a></li>
            </ul>
            
            <form method="POST" action="../logout.php" class="logout-form">
                <button type="submit" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</button>
            </form>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Fees Management</h1>
                <p>Track and manage student fees and payments</p>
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
            
            <!-- Add Fee Form -->
            <div class="form-container">
                <h2>Add Fee Record</h2>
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
                            <label for="fee_type">Fee Type *</label>
                            <select id="fee_type" name="fee_type" required>
                                <option value="">Select Fee Type</option>
                                <option value="Tuition">Tuition</option>
                                <option value="Library">Library</option>
                                <option value="Laboratory">Laboratory</option>
                                <option value="Sports">Sports</option>
                                <option value="Transportation">Transportation</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Amount *</label>
                            <input type="number" id="amount" name="amount" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="due_date">Due Date *</label>
                            <input type="date" id="due_date" name="due_date" required>
                        </div>
                    </div>
                    
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn-primary">Add Fee</button>
                </form>
            </div>
            
            <!-- Fees List -->
            <div class="card">
                <h2>Fee Records</h2>
                <input type="text" id="searchInput" placeholder="Search fees..." style="padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; width: 100%; max-width: 300px;" onkeyup="searchTable('searchInput', 'feesTable')">
                
                <div class="table-responsive">
                    <table id="feesTable">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Fee Type</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Payment Status</th>
                                <th>Paid Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($fee = $fees->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($fee['description']); ?></td>
                                    <td>$<?php echo number_format($fee['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($fee['due_date']); ?></td>
                                    <td>
                                        <?php if ($fee['status'] === 'Paid'): ?>
                                            <span class="badge badge-success">Paid</span>
                                        <?php elseif ($fee['status'] === 'Overdue'): ?>
                                            <span class="badge badge-danger">Overdue</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($fee['payment_date'] ?? '-'); ?></td>
                                    <td>
                                        <?php if ($fee['status'] !== 'Paid'): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="mark_paid">
                                                <input type="hidden" name="fee_id" value="<?php echo $fee['id']; ?>">
                                                <button type="submit" class="btn-primary btn-small">Mark Paid</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="fee_id" value="<?php echo $fee['id']; ?>">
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
