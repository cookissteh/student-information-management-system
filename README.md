# Student Information Management System (SIMS)

A comprehensive web-based student information management system built with HTML, CSS, JavaScript, and PHP. This system provides complete management of student records, courses, enrollments, attendance, grades, and fees.

## Features

### Core Features
- **User Authentication & Authorization**
  - Secure login system
  - Role-based access control (Admin, Teacher, Student, Parent)
  - Password management

- **Student Management**
  - Add, edit, and delete student records
  - Store personal information (contact, address, demographics)
  - Track enrollment status and history

- **Course Management**
  - Create and manage courses
  - Assign course codes and credits
  - Allocate teachers to courses
  - Course descriptions

- **Enrollment System**
  - Enroll students in courses
  - Track enrollment status (Enrolled, Completed, Dropped)
  - View enrollment history

- **Attendance Tracking**
  - Record student attendance for each class
  - Mark Present, Absent, Late
  - Add remarks and notes
  - Track attendance patterns

- **Grade Management**
  - Record marks and grades
  - Calculate percentages automatically
  - Support multiple assignments and tests
  - Generate letter grades (A-F)

- **Fee Management**
  - Track various fee types (Tuition, Library, Lab, etc.)
  - Record payment status (Pending, Paid, Overdue)
  - Due date tracking
  - Payment history

- **Dashboard**
  - Overview statistics
  - Recent activities
  - Quick access to all modules

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (XAMPP)

## Installation & Setup

### Prerequisites
- XAMPP installed on your system
- MySQL/MariaDB running
- PHP 7.4 or higher
- A web browser

### Steps

1. **Extract the project folder**
   - Place the `student-information` folder in `C:\xampp\htdocs\`

2. **Initialize the Database**
   - Open your browser and go to: `http://localhost/student-information/database/init.php`
   - This will create the database and necessary tables
   - Default admin account will be created automatically

3. **Access the Application**
   - Go to: `http://localhost/student-information/login.php`
   - Login with demo credentials:
     - Username: `admin`
     - Password: `admin123`

## Default User Accounts

### Admin Account
- **Username**: admin
- **Password**: admin123
- **Role**: Admin (Full Access)

Additional user accounts can be created through the system.

## File Structure

```
student-information/
├── index.php                 # Redirects to login
├── login.php                 # Login page
├── dashboard.php             # Main dashboard
├── logout.php                # Logout script
│
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   └── js/
│       └── script.js         # JavaScript functions
│
├── includes/
│   ├── db.php               # Database connection
│   └── config.php           # Session & auth config
│
├── pages/
│   ├── students.php         # Student management
│   ├── courses.php          # Course management
│   ├── enrollments.php      # Enrollment management
│   ├── attendance.php       # Attendance tracking
│   ├── grades.php           # Grade management
│   ├── fees.php             # Fee management
│   └── profile.php          # User profile & settings
│
└── database/
    └── init.php             # Database initialization script
```

## Database Tables

1. **users** - User accounts and authentication
2. **students** - Student information
3. **courses** - Course details
4. **enrollments** - Student course enrollments
5. **attendance** - Attendance records
6. **grades** - Student grades and marks
7. **fees** - Fee records and payment status
8. **emergency_contacts** - Emergency contact information

## Usage

### Admin/Teacher Functions
1. **Manage Students**: Add, edit, and delete student records
2. **Manage Courses**: Create courses and assign teachers
3. **Enroll Students**: Add students to courses
4. **Track Attendance**: Record and monitor attendance
5. **Record Grades**: Input marks and grades
6. **Manage Fees**: Track and record fee payments

### Student Functions (when available)
- View own profile
- View enrolled courses
- Check grades and performance
- Track attendance
- View fee status

## Key Features Explained

### Authentication
- Secure password hashing using bcrypt
- Session management
- Login required for all pages except login.php
- Automatic logout functionality

### Data Validation
- Client-side validation using JavaScript
- Server-side validation using PHP
- Input sanitization to prevent SQL injection
- Prepared statements for database queries

### User Interface
- Responsive design
- Sidebar navigation
- Search functionality for tables
- Status badges and indicators
- Alert messages for success/error

### Database Security
- Encrypted passwords
- SQL injection prevention
- User authentication checks
- Role-based access control

## Customization

### Adding New Fee Types
Edit the fee type dropdown in `pages/fees.php`:
```php
<option value="Your Fee Type">Your Fee Type</option>
```

### Changing Database Connection
Edit `includes/db.php`:
```php
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "student_management_system";
```

### Styling
All CSS is in `assets/css/style.css`. Modify colors, fonts, and layouts there.

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `includes/db.php`
- Verify database was created by running `database/init.php`

### Login Issues
- Clear browser cache and cookies
- Ensure default admin user was created
- Check if sessions are enabled in PHP

### Page Not Found
- Verify all files are in correct directories
- Check file paths in require statements
- Ensure .htaccess is not blocking access

## Security Recommendations

1. Change default admin password immediately after first login
2. Use strong passwords for all user accounts
3. Regularly backup your database
4. Keep PHP and MySQL updated
5. Use HTTPS in production environment
6. Implement rate limiting for login attempts
7. Add CSRF tokens for form submissions

## Future Enhancements

- Student parent login portal
- SMS/Email notifications
- Advanced reporting and analytics
- Export data to PDF/Excel
- Mobile application
- Integration with payment gateways
- Two-factor authentication
- Academic calendar management

## Support

For issues or questions, review the code structure and ensure:
- All files are properly placed
- Database has been initialized
- PHP sessions are enabled
- MySQL is running

## License

This project is open-source and can be modified for your needs.

## Version

Version 1.0 - January 2026

---

**Built with ❤️ for educational management**
