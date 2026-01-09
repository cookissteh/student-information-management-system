<?php
// Database initialization script
$servername = "localhost";
$username = "root";
$password = "";

// Create connection without database
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Drop and recreate database for fresh data
$sql = "DROP DATABASE IF EXISTS student_management_system";
$conn->query($sql);

$sql = "CREATE DATABASE student_management_system";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->close();

// Connect to the new database
$conn = new mysqli($servername, $username, $password, "student_management_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create all tables
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

$sql = "CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(200),
    city VARCHAR(50),
    state VARCHAR(50),
    postal_code VARCHAR(20),
    enrollment_date DATE NOT NULL,
    status ENUM('Active', 'Inactive', 'Graduated', 'Suspended') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    description TEXT,
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
)";
$conn->query($sql);

$sql = "CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE NOT NULL,
    status ENUM('Active', 'Completed', 'Dropped', 'Withdrawn') DEFAULT 'Active',
    grade VARCHAR(2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late', 'Excused') NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    grade DECIMAL(5,2) NOT NULL,
    exam_type VARCHAR(50),
    exam_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    payment_date DATE,
    status ENUM('Pending', 'Paid', 'Overdue', 'Cancelled') DEFAULT 'Pending',
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    contact_name VARCHAR(100) NOT NULL,
    relationship VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
)";
$conn->query($sql);

echo "All tables created<br><br>";

// INSERT DATA
$adminPassword = password_hash("admin123", PASSWORD_DEFAULT);
$teacherPassword = password_hash("teacher123", PASSWORD_DEFAULT);
$studentPassword = password_hash("student123", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");

// Admin
$stmt->bind_param("ssss", $u, $adminPassword, $e, $r);
$u = "admin"; $e = "admin@school.com"; $r = "admin";
$stmt->execute();

// 20 Teachers
$teachers = [
    ["robert_anderson", "robert.anderson@school.edu"], ["jennifer_martinez", "jennifer.martinez@school.edu"],
    ["william_davis", "william.davis@school.edu"], ["patricia_wilson", "patricia.wilson@school.edu"],
    ["richard_thompson", "richard.thompson@school.edu"], ["mary_miller", "mary.miller@school.edu"],
    ["charles_garcia", "charles.garcia@school.edu"], ["linda_rodriguez", "linda.rodriguez@school.edu"],
    ["christopher_lee", "christopher.lee@school.edu"], ["barbara_walker", "barbara.walker@school.edu"],
    ["daniel_hall", "daniel.hall@school.edu"], ["sarah_allen", "sarah.allen@school.edu"],
    ["matthew_young", "matthew.young@school.edu"], ["nancy_king", "nancy.king@school.edu"],
    ["thomas_wright", "thomas.wright@school.edu"], ["karen_scott", "karen.scott@school.edu"],
    ["steven_green", "steven.green@school.edu"], ["susan_adams", "susan.adams@school.edu"],
    ["paul_nelson", "paul.nelson@school.edu"], ["lisa_turner", "lisa.turner@school.edu"]
];

$stmt->bind_param("ssss", $u, $teacherPassword, $e, $r);
$r = "teacher";
foreach ($teachers as $t) { $u = $t[0]; $e = $t[1]; $stmt->execute(); }

// 50 Students
$students = [
    ["emma_smith1", "emma.smith1@student.edu"], ["liam_johnson2", "liam.johnson2@student.edu"],
    ["olivia_williams3", "olivia.williams3@student.edu"], ["noah_brown4", "noah.brown4@student.edu"],
    ["ava_jones5", "ava.jones5@student.edu"], ["ethan_garcia6", "ethan.garcia6@student.edu"],
    ["sophia_martinez7", "sophia.martinez7@student.edu"], ["mason_rodriguez8", "mason.rodriguez8@student.edu"],
    ["isabella_hernandez9", "isabella.hernandez9@student.edu"], ["james_lopez10", "james.lopez10@student.edu"],
    ["mia_gonzalez11", "mia.gonzalez11@student.edu"], ["benjamin_wilson12", "benjamin.wilson12@student.edu"],
    ["charlotte_anderson13", "charlotte.anderson13@student.edu"], ["lucas_thomas14", "lucas.thomas14@student.edu"],
    ["amelia_taylor15", "amelia.taylor15@student.edu"], ["henry_moore16", "henry.moore16@student.edu"],
    ["harper_jackson17", "harper.jackson17@student.edu"], ["alexander_martin18", "alexander.martin18@student.edu"],
    ["evelyn_lee19", "evelyn.lee19@student.edu"], ["sebastian_perez20", "sebastian.perez20@student.edu"],
    ["abigail_white21", "abigail.white21@student.edu"], ["michael_harris22", "michael.harris22@student.edu"],
    ["emily_clark23", "emily.clark23@student.edu"], ["daniel_lewis24", "daniel.lewis24@student.edu"],
    ["elizabeth_robinson25", "elizabeth.robinson25@student.edu"], ["matthew_walker26", "matthew.walker26@student.edu"],
    ["sofia_young27", "sofia.young27@student.edu"], ["david_allen28", "david.allen28@student.edu"],
    ["avery_king29", "avery.king29@student.edu"], ["joseph_wright30", "joseph.wright30@student.edu"],
    ["ella_scott31", "ella.scott31@student.edu"], ["samuel_green32", "samuel.green32@student.edu"],
    ["scarlett_baker33", "scarlett.baker33@student.edu"], ["jackson_adams34", "jackson.adams34@student.edu"],
    ["victoria_nelson35", "victoria.nelson35@student.edu"], ["carter_hill36", "carter.hill36@student.edu"],
    ["grace_ramirez37", "grace.ramirez37@student.edu"], ["owen_campbell38", "owen.campbell38@student.edu"],
    ["chloe_mitchell39", "chloe.mitchell39@student.edu"], ["wyatt_roberts40", "wyatt.roberts40@student.edu"],
    ["zoey_turner41", "zoey.turner41@student.edu"], ["jack_phillips42", "jack.phillips42@student.edu"],
    ["lily_evans43", "lily.evans43@student.edu"], ["luke_edwards44", "luke.edwards44@student.edu"],
    ["hannah_collins45", "hannah.collins45@student.edu"], ["ryan_stewart46", "ryan.stewart46@student.edu"],
    ["lillian_morris47", "lillian.morris47@student.edu"], ["nathan_rogers48", "nathan.rogers48@student.edu"],
    ["aria_reed49", "aria.reed49@student.edu"], ["christian_cook50", "christian.cook50@student.edu"]
];

$stmt->bind_param("ssss", $u, $studentPassword, $e, $r);
$r = "student";
foreach ($students as $s) { $u = $s[0]; $e = $s[1]; $stmt->execute(); }
$stmt->close();

echo "Users created (1 admin, 20 teachers, 50 students)<br>";

// Get IDs
$result = $conn->query("SELECT id, username FROM users WHERE role='student'");
$studentIds = []; while ($row = $result->fetch_assoc()) $studentIds[$row['username']] = $row['id'];

$result = $conn->query("SELECT id, username FROM users WHERE role='teacher'");
$teacherIds = []; while ($row = $result->fetch_assoc()) $teacherIds[$row['username']] = $row['id'];

// Student details
$details = [
    ["emma_smith1","Emma","Smith","Female","2005-03-15","555-1001","123 Oak St","Boston","MA","02108"],
    ["liam_johnson2","Liam","Johnson","Male","2004-07-22","555-1002","456 Pine Ave","New York","NY","10001"],
    ["olivia_williams3","Olivia","Williams","Female","2005-11-08","555-1003","789 Maple Dr","Chicago","IL","60601"],
    ["noah_brown4","Noah","Brown","Male","2004-02-14","555-1004","321 Elm St","Los Angeles","CA","90001"],
    ["ava_jones5","Ava","Jones","Female","2005-09-30","555-1005","654 Cedar Ln","Houston","TX","77001"],
    ["ethan_garcia6","Ethan","Garcia","Male","2004-12-05","555-1006","987 Birch Rd","Phoenix","AZ","85001"],
    ["sophia_martinez7","Sophia","Martinez","Female","2005-04-18","555-1007","147 Spruce Ct","Philadelphia","PA","19019"],
    ["mason_rodriguez8","Mason","Rodriguez","Male","2004-08-27","555-1008","258 Willow Way","San Antonio","TX","78201"],
    ["isabella_hernandez9","Isabella","Hernandez","Female","2005-01-11","555-1009","369 Ash Blvd","San Diego","CA","92101"],
    ["james_lopez10","James","Lopez","Male","2004-06-03","555-1010","741 Poplar St","Dallas","TX","75201"],
    ["mia_gonzalez11","Mia","Gonzalez","Female","2005-10-25","555-1011","852 Hickory Ave","San Jose","CA","95101"],
    ["benjamin_wilson12","Benjamin","Wilson","Male","2004-03-19","555-1012","963 Walnut Dr","Austin","TX","78701"],
    ["charlotte_anderson13","Charlotte","Anderson","Female","2005-07-07","555-1013","159 Chestnut Ln","Jacksonville","FL","32099"],
    ["lucas_thomas14","Lucas","Thomas","Male","2004-11-12","555-1014","357 Magnolia Rd","Fort Worth","TX","76101"],
    ["amelia_taylor15","Amelia","Taylor","Female","2005-05-29","555-1015","486 Sycamore Ct","Columbus","OH","43004"],
    ["henry_moore16","Henry","Moore","Male","2004-09-16","555-1016","792 Dogwood Way","Charlotte","NC","28201"],
    ["harper_jackson17","Harper","Jackson","Female","2005-02-08","555-1017","135 Redwood Blvd","San Francisco","CA","94102"],
    ["alexander_martin18","Alexander","Martin","Male","2004-04-23","555-1018","246 Sequoia St","Indianapolis","IN","46201"],
    ["evelyn_lee19","Evelyn","Lee","Female","2005-08-14","555-1019","579 Cypress Ave","Seattle","WA","98101"],
    ["sebastian_perez20","Sebastian","Perez","Male","2004-12-31","555-1020","681 Fir Dr","Denver","CO","80201"],
    ["abigail_white21","Abigail","White","Female","2005-06-06","555-1021","913 Juniper Ln","Washington","DC","20001"],
    ["michael_harris22","Michael","Harris","Male","2004-10-20","555-1022","247 Palm Rd","Boston","MA","02109"],
    ["emily_clark23","Emily","Clark","Female","2005-03-04","555-1023","468 Laurel Ct","Nashville","TN","37201"],
    ["daniel_lewis24","Daniel","Lewis","Male","2004-07-17","555-1024","790 Beech Way","El Paso","TX","79901"],
    ["elizabeth_robinson25","Elizabeth","Robinson","Female","2005-11-28","555-1025","135 Alder Blvd","Detroit","MI","48201"],
    ["matthew_walker26","Matthew","Walker","Male","2004-01-09","555-1026","357 Cottonwood St","Memphis","TN","38101"],
    ["sofia_young27","Sofia","Young","Female","2005-05-15","555-1027","681 Mesquite Ave","Portland","OR","97201"],
    ["david_allen28","David","Allen","Male","2004-09-02","555-1028","802 Pinon Dr","Oklahoma City","OK","73101"],
    ["avery_king29","Avery","King","Female","2005-12-11","555-1029","924 Aspen Ln","Las Vegas","NV","89101"],
    ["joseph_wright30","Joseph","Wright","Male","2004-04-27","555-1030","146 Hawthorn Rd","Louisville","KY","40201"],
    ["ella_scott31","Ella","Scott","Female","2005-08-19","555-1031","268 Linden Ct","Baltimore","MD","21201"],
    ["samuel_green32","Samuel","Green","Male","2004-02-05","555-1032","391 Buckeye Way","Milwaukee","WI","53201"],
    ["scarlett_baker33","Scarlett","Baker","Female","2005-06-21","555-1033","517 Ironwood Blvd","Albuquerque","NM","87101"],
    ["jackson_adams34","Jackson","Adams","Male","2004-10-13","555-1034","628 Sweetgum St","Tucson","AZ","85701"],
    ["victoria_nelson35","Victoria","Nelson","Female","2005-01-30","555-1035","749 Basswood Ave","Fresno","CA","93701"],
    ["carter_hill36","Carter","Hill","Male","2004-05-08","555-1036","851 Hackberry Dr","Sacramento","CA","95814"],
    ["grace_ramirez37","Grace","Ramirez","Female","2005-09-24","555-1037","972 Locust Ln","Long Beach","CA","90801"],
    ["owen_campbell38","Owen","Campbell","Male","2004-03-12","555-1038","183 Butternut Rd","Kansas City","MO","64101"],
    ["chloe_mitchell39","Chloe","Mitchell","Female","2005-07-26","555-1039","294 Boxelder Ct","Mesa","AZ","85201"],
    ["wyatt_roberts40","Wyatt","Roberts","Male","2004-11-18","555-1040","416 Catalpa Way","Atlanta","GA","30301"],
    ["zoey_turner41","Zoey","Turner","Female","2005-04-03","555-1041","537 Sassafras Blvd","Virginia Beach","VA","23450"],
    ["jack_phillips42","Jack","Phillips","Male","2004-08-09","555-1042","648 Redbud St","Omaha","NE","68101"],
    ["lily_evans43","Lily","Evans","Female","2005-12-22","555-1043","759 Pawpaw Ave","Colorado Springs","CO","80901"],
    ["luke_edwards44","Luke","Edwards","Male","2004-02-28","555-1044","861 Serviceberry Dr","Raleigh","NC","27601"],
    ["hannah_collins45","Hannah","Collins","Female","2005-06-14","555-1045","982 Persimmon Ln","Miami","FL","33101"],
    ["ryan_stewart46","Ryan","Stewart","Male","2004-10-07","555-1046","193 Mulberry Rd","Oakland","CA","94601"],
    ["lillian_morris47","Lillian","Morris","Female","2005-03-23","555-1047","214 Blackgum Ct","Minneapolis","MN","55401"],
    ["nathan_rogers48","Nathan","Rogers","Male","2004-07-31","555-1048","325 Sumac Way","Tulsa","OK","74101"],
    ["aria_reed49","Aria","Reed","Female","2005-11-16","555-1049","436 Tamarack Blvd","Cleveland","OH","44101"],
    ["christian_cook50","Christian","Cook","Male","2004-05-01","555-1050","547 Mahogany St","Wichita","KS","67201"]
];

$stmt = $conn->prepare("INSERT INTO students (user_id,first_name,last_name,date_of_birth,gender,phone,email,address,city,state,postal_code,enrollment_date,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
foreach ($details as $i => $d) {
    $stmt->bind_param("issssssssssss", $studentIds[$d[0]], $d[1], $d[2], $d[4], $d[3], $d[5], $students[$i][1], $d[6], $d[7], $d[8], $d[9], $enroll, $stat);
    $enroll = "2024-0".(8+($i%3))."-".str_pad(($i%28)+1,2,'0',STR_PAD_LEFT);
    $stat = "Active";
    $stmt->execute();
}
$stmt->close();
echo "Student details added<br>";

// 20 Courses
$courses = [
    ["ENG101","English Composition I",3,"Introduction to college-level writing and composition","robert_anderson"],
    ["MATH101","College Algebra",3,"Fundamental concepts of algebra","jennifer_martinez"],
    ["PHYS101","General Physics I",4,"Introduction to mechanics and thermodynamics","william_davis"],
    ["CHEM101","General Chemistry I",4,"Basic principles of chemistry","patricia_wilson"],
    ["HIST101","World History I",3,"Survey of world history from ancient to modern times","richard_thompson"],
    ["BIO101","General Biology I",4,"Introduction to biological sciences","mary_miller"],
    ["CS101","Introduction to Programming",3,"Fundamentals of computer programming","charles_garcia"],
    ["SPAN101","Spanish I",3,"Introduction to Spanish language and culture","linda_rodriguez"],
    ["PE101","Physical Education",1,"Fitness and wellness activities","christopher_lee"],
    ["ART101","Introduction to Art",3,"Survey of art history and techniques","barbara_walker"],
    ["MUS101","Music Appreciation",2,"Introduction to music theory and appreciation","daniel_hall"],
    ["GEO101","Physical Geography",3,"Study of Earth's physical features and processes","sarah_allen"],
    ["ECON101","Microeconomics",3,"Principles of microeconomic theory","matthew_young"],
    ["PSY101","Introduction to Psychology",3,"Overview of psychological concepts and theories","nancy_king"],
    ["PHIL101","Introduction to Philosophy",3,"Exploration of philosophical thought and reasoning","thomas_wright"],
    ["SOC101","Introduction to Sociology",3,"Study of human society and social behavior","karen_scott"],
    ["POLS101","American Government",3,"Structure and function of American political system","steven_green"],
    ["FREN101","French I",3,"Introduction to French language and culture","susan_adams"],
    ["STAT101","Elementary Statistics",3,"Introduction to statistical methods and analysis","paul_nelson"],
    ["CALC101","Calculus I",4,"Differential and integral calculus","lisa_turner"]
];

$stmt = $conn->prepare("INSERT INTO courses (course_code,course_name,credits,description,teacher_id) VALUES (?,?,?,?,?)");
foreach ($courses as $c) {
    $stmt->bind_param("ssisi", $c[0], $c[1], $c[2], $c[3], $teacherIds[$c[4]]);
    $stmt->execute();
}
$stmt->close();
echo "20 courses created<br>";

// Get course and student IDs
$result = $conn->query("SELECT id,course_code FROM courses");
$courseIds = []; while ($row = $result->fetch_assoc()) $courseIds[$row['course_code']] = $row['id'];

$result = $conn->query("SELECT id FROM students");
$sids = []; while ($row = $result->fetch_assoc()) $sids[] = $row['id'];

// Enrollments
$stmt = $conn->prepare("INSERT INTO enrollments (student_id,course_id,enrollment_date,status) VALUES (?,?,?,?)");
$ckeys = array_keys($courseIds);
foreach ($sids as $i => $sid) {
    $num = 3 + ($i % 3);
    for ($j = 0; $j < $num; $j++) {
        $cid = $courseIds[$ckeys[($i*7+$j) % count($ckeys)]];
        $stmt->bind_param("iiss", $sid, $cid, $edate, $estat);
        $edate = "2024-09-".str_pad(($i%28)+1,2,'0',STR_PAD_LEFT);
        $estat = "Active";
        $stmt->execute();
    }
}
$stmt->close();
echo "Enrollments created<br>";

// Get enrollments
$result = $conn->query("SELECT id,student_id,course_id FROM enrollments");
$enrolls = []; while ($row = $result->fetch_assoc()) $enrolls[] = $row;

// Grades
$stmt = $conn->prepare("INSERT INTO grades (student_id,course_id,grade,exam_type,exam_date) VALUES (?,?,?,?,?)");
$types = ["Midterm","Final","Quiz","Project","Assignment"];
foreach ($enrolls as $i => $e) {
    $num = 2 + ($i % 2);
    for ($j = 0; $j < $num; $j++) {
        $stmt->bind_param("iidss", $e['student_id'], $e['course_id'], $gr, $types[$j%5], $gdate);
        $gr = 70 + ($i % 30);
        $gdate = "2024-".str_pad((9+($j*2)%3),2,'0',STR_PAD_LEFT)."-".str_pad((($i+$j*7)%28)+1,2,'0',STR_PAD_LEFT);
        $stmt->execute();
    }
}
$stmt->close();
echo "Grades created<br>";

// Attendance
$stmt = $conn->prepare("INSERT INTO attendance (student_id,course_id,date,status) VALUES (?,?,?,?)");
$astat = ["Present","Present","Present","Present","Absent","Late","Excused"];
foreach ($enrolls as $i => $e) {
    $num = 5 + ($i % 3);
    for ($j = 0; $j < $num; $j++) {
        $stmt->bind_param("iiss", $e['student_id'], $e['course_id'], $adate, $astat[$j%7]);
        $adate = "2024-09-".str_pad((($i+$j*3)%28)+1,2,'0',STR_PAD_LEFT);
        $stmt->execute();
    }
}
$stmt->close();
echo "Attendance records created<br>";

// Fees
$stmt = $conn->prepare("INSERT INTO fees (student_id,amount,due_date,payment_date,status,description) VALUES (?,?,?,?,?,?)");
$ftypes = ["Tuition Fee","Lab Fee","Library Fee","Activity Fee"];
foreach ($sids as $i => $sid) {
    $num = 2 + ($i % 3);
    for ($j = 0; $j < $num; $j++) {
        $amt = ($j == 0) ? 5500 : (200 + ($i % 5) * 50);
        $stmt->bind_param("idssss", $sid, $amt, $ddate, $pdate, $fstat, $ftypes[$j%4]);
        $ddate = "2024-0".((9+$j)%3+9)."-01";
        $pdate = ($i%3==0) ? "2024-0".((9+$j)%3+9)."-".str_pad(($i%28)+1,2,'0',STR_PAD_LEFT) : null;
        $fstat = ($pdate) ? "Paid" : "Pending";
        $stmt->execute();
    }
}
$stmt->close();
echo "Fees created<br>";

// Emergency contacts
$stmt = $conn->prepare("INSERT INTO emergency_contacts (student_id,contact_name,relationship,phone,email) VALUES (?,?,?,?,?)");
$rels = ["Mother","Father","Guardian","Aunt","Uncle"];
$pnames = ["Sarah","James","Mary","John","Patricia","Robert","Jennifer","Michael","Linda","David"];
foreach ($details as $i => $d) {
    $cname = $pnames[$i%10]." ".$d[2];
    $stmt->bind_param("issss", $sids[$i], $cname, $rels[$i%5], $cphone, $cemail);
    $cphone = "555-".str_pad(3000+$i,4,'0',STR_PAD_LEFT);
    $cemail = strtolower(str_replace(" ",".",$cname))."@example.com";
    $stmt->execute();
}
$stmt->close();
echo "Emergency contacts created<br>";

$conn->close();

echo "<br><br><strong style='font-size:18px'>✓ Database initialization complete!</strong><br>";
echo "<strong>Summary:</strong> 50 students, 20 teachers, 20 courses, plus enrollments, grades, attendance, fees, and emergency contacts<br><br>";
echo "<a href='../login.php' style='padding:10px 20px;background:#1a3a4a;color:white;text-decoration:none;border-radius:4px;margin-right:10px'>Go to Login</a>";
echo "<a href='../show-data.php' style='padding:10px 20px;background:#2a5a6a;color:white;text-decoration:none;border-radius:4px'>View All Data</a>";
?>
