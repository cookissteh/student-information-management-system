<?php
echo "PHP is working!<br>";
echo "PHP Version: " . phpversion() . "<br>";

// Test database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error . "<br>";
} else {
    echo "Database connection successful!<br>";
    
    // Count students
    $result = $conn->query("SELECT COUNT(*) as count FROM students");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Number of students in database: " . $row['count'] . "<br>";
    }
    
    // Count users
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Number of users in database: " . $row['count'] . "<br>";
    }
    
    $conn->close();
}
?>
