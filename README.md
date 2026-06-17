# 🎓 School Management System

## Presentation

### 📋 Project Overview

The **School Management System** is a web-based application built with **PHP** and **MySQL** that manages students, teachers, courses, enrollments, and teacher-course assignments. It provides an intuitive dashboard with real-time statistics and full CRUD operations for all entities.

---

### 🛠️ Technology Stack

| Layer       | Technology                          |
|-------------|-------------------------------------|
| Backend     | PHP 8.3                             |
| Database    | MySQL (mysqli)                      |
| Frontend    | Bootstrap 5.3 + Bootstrap Icons     |
| Server      | PHP Built-in Development Server     |

---

### 📁 Project Structure

```
School/
├── config.php              # Database connection
├── header.php              # Shared navigation bar
├── dashboard.php           # Main dashboard with statistics
├── students.php            # Student list (view/search/delete)
├── add_student.php         # Add new student
├── edit_student.php        # Edit student record
├── teachers.php            # Teacher list (view/search/delete/toggle)
├── add_teacher.php         # Add new teacher
├── edit_teacher.php        # Edit teacher record
├── courses.php             # Course list (view/search/delete/toggle)
├── add_course.php          # Add new course
├── edit_course.php         # Edit course record
├── assignments.php         # Teacher-Course assignment management
├── enrollments.php         # Student-Course enrollment & grading
├── db_setup.sql            # Database schema + sample data
├── school_full.sql         # Complete SQL (CREATE + INSERT)
└── README.md               # This file
```

---

### 🗄️ Database Design

#### Entity Relationship Diagram (ERD)

```
┌──────────────┐       ┌──────────────────┐       ┌──────────────┐
│   students   │       │   enrollments    │       │   courses    │
├──────────────┤       ├──────────────────┤       ├──────────────┤
│ id (PK)      │──┐    │ id (PK)          │    ┌──│ id (PK)      │
│ name         │  └──> │ student_id (FK)  │    │  │ code         │
│ email        │       │ course_id (FK)   │<───┘  │ name         │
│ phone        │       │ grade            │       │ description  │
│ major        │       │ enrolled_at      │       │ credits      │
│ created_at   │       └──────────────────┘       │ semester     │
└──────────────┘                                  │ schedule     │
                                                  │ max_students │
┌──────────────┐       ┌──────────────────┐       │ status       │
│  teachers    │       │ teacher_courses  │       │ created_at   │
├──────────────┤       ├──────────────────┤       └──────────────┘
│ id (PK)      │──┐    │ id (PK)          │           ↑
│ name         │  └──> │ teacher_id (FK)  │    ┌──────┘
│ email        │       │ course_id (FK)   │<───┘
│ phone        │       │ assigned_at      │
│ department   │       └──────────────────┘
│ hire_date    │
│ salary       │
│ status       │
│ created_at   │
└──────────────┘
```

#### Tables

| Table            | Description                          | Records |
|------------------|--------------------------------------|---------|
| `students`       | Student information                  | 3       |
| `teachers`       | Teacher information with salary      | 3       |
| `courses`        | Course catalog with scheduling       | 4       |
| `teacher_courses`| Many-to-many: Teacher ↔ Course       | 4       |
| `enrollments`    | Many-to-many: Student ↔ Course + Grade| 5       |

---

### 🚀 Features

#### 1. 📊 Dashboard
- Live statistics cards (Total Students, Active Teachers, Active Courses, Enrollments)
- Quick action buttons for common operations
- Recent data tables showing latest records

#### 2. 👨‍🎓 Student Management
- View all students in a searchable table
- Add new student (Name, Email, Phone, Major)
- Edit existing student records
- Delete students with confirmation
- Search by name, email, or major

#### 3. 👨‍🏫 Teacher Management
- View all teachers with department and salary info
- Add new teacher (Name, Email, Phone, Department, Hire Date, Salary, Status)
- Edit existing teacher records
- Toggle active/inactive status
- Delete teachers with confirmation
- Search by name, email, or department

#### 4. 📚 Course Management
- View all courses with teacher and student counts
- Add new course (Code, Name, Description, Credits, Semester, Schedule, Max Students, Status)
- Edit existing course records
- Toggle active/inactive status
- Delete courses with confirmation
- Search by name, code, or description

#### 5. 🔗 Teacher-Course Assignments
- Assign teachers to courses via dropdown
- Prevent duplicate assignments
- View all current assignments
- Remove assignments with confirmation

#### 6. 📝 Student Enrollments
- Enroll students in courses via dropdown
- Prevent duplicate enrollments
- Max capacity enforcement per course
- Inline grade updating (A, B+, B, etc.)
- Remove enrollments with confirmation

---

### 🎨 UI/UX Design

- **Color Scheme**: Purple/Indigo gradient theme with Bootstrap 5
- **Responsive**: Fully responsive design with Bootstrap grid
- **Navigation**: Sticky top navbar with active page highlighting
- **Icons**: Bootstrap Icons throughout the interface
- **Cards**: Rounded cards with subtle shadows
- **Tables**: Hover effects with styled headers
- **Forms**: Validation feedback with focused styling
- **Footer**: Gradient footer with copyright

---

### 📦 Installation Guide

#### Prerequisites
- PHP 8.0+
- MySQL 5.7+
- A web server (or PHP built-in server)

#### Steps

1. **Clone or copy** the project files to your web server directory

2. **Import the database**:
   ```bash
   mysql -u root -p < school_full.sql
   ```

3. **Configure database connection** in `config.php`:
   ```php
   $host   = 'localhost';
   $dbname = 'school_system';
   $user   = 'root';
   $pass   = 'your_password';
   ```

4. **Start the server**:
   ```bash
   php -S localhost:8000
   ```

5. **Open** `http://localhost:8000` in your browser

---

### 👥 Sample Data

The system comes pre-loaded with:

**Students:**
| Name            | Email               | Major                |
|-----------------|---------------------|----------------------|
| Alice Johnson   | alice@example.com   | Computer Science     |
| Bob Smith       | bob@example.com     | Information Tech     |
| Charlie Brown   | charlie@example.com | Software Engineering |

**Teachers:**
| Name                | Department       | Salary  |
|---------------------|------------------|---------|
| Dr. Sarah Williams  | Computer Science | $5,500  |
| Prof. James Carter  | Mathematics      | $6,000  |
| Dr. Emily Davis     | Information Tech | $5,000  |

**Courses:**
| Code  | Name                        | Credits | Semester   |
|-------|-----------------------------|---------|------------|
| CS101 | Introduction to Programming | 3       | Semester 1 |
| CS201 | Data Structures             | 4       | Semester 2 |
| IT301 | Web Development             | 3       | Semester 1 |
| MA101 | Calculus I                  | 4       | Semester 1 |

---

### 🔐 Security Features

- **Prepared Statements**: All SQL queries use parameterized prepared statements to prevent SQL injection
- **htmlspecialchars()**: All output is escaped to prevent XSS attacks
- **Input Validation**: Server-side validation for required fields
- **Confirmation Dialogs**: Delete actions require user confirmation

---

### 📈 Future Enhancements

- [ ] User authentication (login/logout)
- [ ] Role-based access control (Admin, Teacher, Student)
- [ ] Student attendance tracking
- [ ] Fee management and payment tracking
- [ ] Exam schedule and result management
- [ ] Report generation (PDF/CSV export)
- [ ] Email notifications
- [ ] AJAX-based search and updates
- [ ] API endpoints for mobile app integration

---

### 📄 License

This project is for educational purposes.

---

*Built with ❤️ using PHP, MySQL, and Bootstrap 5*