# Student Grade Viewer CMS

A comprehensive and secure web-based Content Management System for viewing and managing student grades. Built with modern web technologies, this system provides separate interfaces for students and teachers with role-based access control.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3, JavaScript
- **Styling**: Custom CSS with modern gradients and responsive design
- **Security**: Password hashing, session management, role-based access control
- **Server**: Apache 2.4+ / Nginx 1.18+ / PHP built-in server

## 📋 Project Overview

The Student Grade Viewer CMS is designed to streamline the process of managing and viewing student grades in educational institutions. It provides a secure, user-friendly interface that separates student and teacher functionalities while maintaining data integrity and security.

The system features a modern, responsive design that works seamlessly across desktop and mobile devices, with an intuitive user interface that makes grade management efficient and straightforward.

## ✨ Key Features

### 🔐 Security Features
- **Password Hashing**: Secure password storage using PHP's built-in functions
- **Input Validation**: Comprehensive input sanitization and validation
- **Session Management**: Secure session handling with timeout protection
- **Role-Based Access**: Strict separation between student and teacher permissions
- **CSRF Protection**: Built-in protection against cross-site request forgery

### 📱 User Interface
- **Responsive Design**: Mobile-first approach with modern CSS
- **Gradient Backgrounds**: Beautiful visual design with smooth transitions
- **Interactive Elements**: Hover effects, animations, and modern button styles
- **Accessibility**: Clean, readable interface with proper contrast ratios

### 📊 Data Management
- **Grade Tracking**: Comprehensive grade recording with comments and feedback
- **Course Management**: Easy course creation and student enrollment
- **Search & Filter**: Advanced search and filtering capabilities
- **Pagination**: Efficient handling of large datasets

## 👥 User Roles

### 🧑‍🏫 Teachers
- **Dashboard Access**: Overview of assigned courses and recent grades
- **Grade Management**: Add, edit, and delete student grades
- **Course Management**: Create and manage course information
- **Student Search**: Find and view student information
- **Grade Analytics**: View grade distributions and statistics

### 👨‍🎓 Students
- **Personal Dashboard**: View individual grades and course information
- **Grade History**: Access complete grade records with feedback
- **Course Overview**: See enrolled courses and teacher information
- **Performance Tracking**: Monitor academic progress over time

## 📁 Project Structure

```
student-grade-cms/
├── config/                 # Configuration files
│   ├── config.php         # Application settings
│   └── database.php       # Database connection
├── includes/              # Core PHP functions
│   └── database_utils.php # Database utility class
├── pages/                 # PHP page files
│   ├── login.php         # User authentication
│   ├── register.php      # User registration
│   ├── teacher_dashboard.php
│   ├── student_dashboard.php
│   ├── manage_grades.php
│   ├── edit_grade.php
│   ├── add_course.php
│   ├── view_students.php
│   ├── search_students.php
│   ├── view_course_grades.php
│   ├── all_grades.php
│   └── logout.php
├── assets/                # Static assets
│   └── css/              # Stylesheets
│       └── style.css     # Main CSS file
├── sql/                   # Database files
│   └── setup.sql         # Database schema
├── index.php              # Main entry point
└── README.md              # This file
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache, Nginx, or PHP built-in server)
- PDO MySQL extension enabled

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/student-grade-cms.git
   cd student-grade-cms
   ```

2. **Database Setup**
   ```sql
   CREATE DATABASE student_grade_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   mysql -u username -p student_grade_cms < sql/setup.sql
   ```

3. **Configuration**
   - Edit `config/database.php` with your database credentials
   - Update `config/config.php` with your application settings

4. **Web Server Setup**
   
   **Option A: Using Apache/Nginx (Recommended)**
   - Place the project folder in your web server's document root (e.g., `htdocs`, `www`, or `public_html`)
   - Ensure the project folder is named `student-grade-cms`
   - Access via: `http://localhost/student-grade-cms`
   
   **Option B: Using PHP built-in server (Development)**
   ```bash
   # Navigate to the project directory
   cd student-grade-cms
   
   # Start the server
   php -S localhost:8000
   ```
   - Access via: `http://localhost:8000` (Note: This won't include the project name in the URL)

5. **Access the Application**
   - Visit: http://localhost/student-grade-cms
   - Default credentials are provided in the database setup

## 🧪 Demo Users Data

For testing purposes, the system includes sample user accounts. You can use these credentials to explore the system:

### 👨‍🏫 Teacher Accounts
| Username | Password | Role | Description |
|----------|----------|------|-------------|
| `teacher1` | `password123` | Teacher | Mathematics Department |
| `teacher2` | `password123` | Teacher | Science Department |
| `teacher3` | `password123` | Teacher | English Department |

### 👨‍🎓 Student Accounts
| Username | Password | Role | Description |
|----------|----------|------|-------------|
| `student1` | `password123` | Student | Grade 10 Student |
| `student2` | `password123` | Student | Grade 11 Student |
| `student3` | `password123` | Student | Grade 12 Student |

### 📚 Sample Courses
- **MATH101**: Introduction to Algebra
- **SCI201**: General Chemistry
- **ENG101**: Composition and Literature
- **HIST101**: World History
- **PHYS201**: Physics Fundamentals

### 📊 Sample Grades
The system includes sample grade data for demonstration purposes, showing various grade levels (A+, A, B+, B, C+, C, D, F) with comments and feedback.

**Note**: These are demo accounts for testing only. Change passwords in production environments.

## 📖 Usage

### For Teachers
1. **Login** with teacher credentials
2. **Access Dashboard** to view assigned courses
3. **Manage Grades** by adding, editing, or deleting grade records
4. **View Students** enrolled in your courses
5. **Search and Filter** through grade data for analysis

### For Students
1. **Login** with student credentials
2. **View Dashboard** with personal grade overview
3. **Check Grades** by course with detailed feedback
4. **Monitor Progress** through grade distribution and statistics

### General Features
- **Responsive Design**: Works on all devices and screen sizes
- **Modern Interface**: Clean, intuitive user experience
- **Secure Access**: Role-based permissions ensure data privacy
- **Real-time Updates**: Immediate reflection of grade changes

## 🎯 Intended Use

This Student Grade Viewer CMS is designed for:

- **Educational Institutions**: Schools, colleges, and universities
- **Teachers**: Educators managing multiple courses and students
- **Students**: Learners tracking their academic progress
- **Administrators**: Staff overseeing grade management systems
- **Small to Medium Organizations**: Institutions with manageable student populations

### Use Cases
- **Grade Recording**: Teachers recording and updating student grades
- **Progress Monitoring**: Students tracking their academic performance
- **Course Management**: Organizing course information and enrollments
- **Academic Reporting**: Generating grade reports and statistics
- **Parent Communication**: Sharing grade information with parents/guardians

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**Note**: This project is designed for educational and demonstration purposes. For production use in educational institutions, please ensure compliance with local data protection and privacy regulations.
