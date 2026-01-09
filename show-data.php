<?php
// Display all data from the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Data Preview</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { color: #1a3a4a; border-bottom: 2px solid #1a3a4a; padding-bottom: 5px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th { background: #1a3a4a; color: white; padding: 10px; text-align: left; }
        td { border: 1px solid #ddd; padding: 8px; }
        tr:nth-child(even) { background: #f5f1e6; }
        .count { font-size: 18px; font-weight: bold; color: #1a3a4a; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Database Contents</h1>

    <h2>Students</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM students");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Students: $count</p>";
    
    $result = $conn->query("SELECT id, first_name, last_name, email, phone, gender, date_of_birth, city, state, enrollment_date, status FROM students ORDER BY id LIMIT 20");
    echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>DOB</th><th>City</th><th>State</th><th>Enrolled</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['phone']}</td>";
        echo "<td>{$row['gender']}</td>";
        echo "<td>{$row['date_of_birth']}</td>";
        echo "<td>{$row['city']}</td>";
        echo "<td>{$row['state']}</td>";
        echo "<td>{$row['enrollment_date']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 20 of $count students</em></p>";
    ?>

    <h2>Teachers (Users with role='teacher')</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='teacher'");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Teachers: $count</p>";
    
    $result = $conn->query("SELECT id, username, email, created_at FROM users WHERE role='teacher' ORDER BY id");
    echo "<table><tr><th>ID</th><th>Username</th><th>Email</th><th>Created At</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>

    <h2>Courses</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM courses");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Courses: $count</p>";
    
    $result = $conn->query("SELECT c.id, c.course_code, c.course_name, c.credits, c.description, u.username as teacher_name FROM courses c LEFT JOIN users u ON c.teacher_id = u.id ORDER BY c.id");
    echo "<table><tr><th>ID</th><th>Code</th><th>Course Name</th><th>Credits</th><th>Description</th><th>Teacher</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['course_code']}</td>";
        echo "<td>{$row['course_name']}</td>";
        echo "<td>{$row['credits']}</td>";
        echo "<td>{$row['description']}</td>";
        echo "<td>{$row['teacher_name']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>

    <h2>Enrollments</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM enrollments");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Enrollments: $count</p>";
    
    $result = $conn->query("SELECT e.id, s.first_name, s.last_name, c.course_code, c.course_name, e.enrollment_date, e.status FROM enrollments e JOIN students s ON e.student_id = s.id JOIN courses c ON e.course_id = c.id ORDER BY e.id LIMIT 30");
    echo "<table><tr><th>ID</th><th>Student</th><th>Course Code</th><th>Course Name</th><th>Enrolled Date</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>{$row['course_code']}</td>";
        echo "<td>{$row['course_name']}</td>";
        echo "<td>{$row['enrollment_date']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 30 of $count enrollments</em></p>";
    ?>

    <h2>Grades</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM grades");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Grade Records: $count</p>";
    
    $result = $conn->query("SELECT g.id, s.first_name, s.last_name, c.course_code, g.grade, g.exam_type, g.exam_date FROM grades g JOIN students s ON g.student_id = s.id JOIN courses c ON g.course_id = c.id ORDER BY g.id LIMIT 30");
    echo "<table><tr><th>ID</th><th>Student</th><th>Course</th><th>Grade</th><th>Exam Type</th><th>Date</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>{$row['course_code']}</td>";
        echo "<td>{$row['grade']}</td>";
        echo "<td>{$row['exam_type']}</td>";
        echo "<td>{$row['exam_date']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 30 of $count grade records</em></p>";
    ?>

    <h2>Attendance</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM attendance");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Attendance Records: $count</p>";
    
    $result = $conn->query("SELECT a.id, s.first_name, s.last_name, c.course_code, a.date, a.status FROM attendance a JOIN students s ON a.student_id = s.id JOIN courses c ON a.course_id = c.id ORDER BY a.id LIMIT 30");
    echo "<table><tr><th>ID</th><th>Student</th><th>Course</th><th>Date</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>{$row['course_code']}</td>";
        echo "<td>{$row['date']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 30 of $count attendance records</em></p>";
    ?>

    <h2>Fees</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM fees");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Fee Records: $count</p>";
    
    $result = $conn->query("SELECT f.id, s.first_name, s.last_name, f.amount, f.due_date, f.payment_date, f.status, f.description FROM fees f JOIN students s ON f.student_id = s.id ORDER BY f.id LIMIT 30");
    echo "<table><tr><th>ID</th><th>Student</th><th>Amount</th><th>Due Date</th><th>Paid Date</th><th>Status</th><th>Description</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>\${$row['amount']}</td>";
        echo "<td>{$row['due_date']}</td>";
        echo "<td>" . ($row['payment_date'] ?? 'Not paid') . "</td>";
        echo "<td>{$row['status']}</td>";
        echo "<td>{$row['description']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 30 of $count fee records</em></p>";
    ?>

    <h2>Emergency Contacts</h2>
    <?php
    $result = $conn->query("SELECT COUNT(*) as count FROM emergency_contacts");
    $count = $result->fetch_assoc()['count'];
    echo "<p class='count'>Total Emergency Contacts: $count</p>";
    
    $result = $conn->query("SELECT ec.id, s.first_name, s.last_name, ec.contact_name, ec.relationship, ec.phone, ec.email FROM emergency_contacts ec JOIN students s ON ec.student_id = s.id ORDER BY ec.id LIMIT 30");
    echo "<table><tr><th>ID</th><th>Student</th><th>Contact Name</th><th>Relationship</th><th>Phone</th><th>Email</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']}</td>";
        echo "<td>{$row['contact_name']}</td>";
        echo "<td>{$row['relationship']}</td>";
        echo "<td>{$row['phone']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><em>Showing first 30 of $count emergency contacts</em></p>";
    ?>

    <br><br>
    <p><a href="login.php">Go to Login Page</a></p>

</body>
</html>
<?php
$conn->close();
?>
