-- ═══════════════════════════════════════════════════════
-- School Management System — Full Database Setup
-- Complete SQL file with CREATE TABLE and INSERT statements
-- ═══════════════════════════════════════════════════════

-- ── Create Database ───────────────────────────────────
DROP DATABASE IF EXISTS school_system;
CREATE DATABASE school_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE school_system;

-- ═══════════════════════════════════════════════════════
-- TABLE DEFINITIONS
-- ═══════════════════════════════════════════════════════

-- ── Students Table ────────────────────────────────────
CREATE TABLE students (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    phone       VARCHAR(30)   DEFAULT NULL,
    major       VARCHAR(100)  DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Teachers Table ────────────────────────────────────
CREATE TABLE teachers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    phone       VARCHAR(30)   DEFAULT NULL,
    department  VARCHAR(100)  DEFAULT NULL,
    hire_date   DATE          DEFAULT NULL,
    salary      DECIMAL(10,2) DEFAULT NULL,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Courses Table ─────────────────────────────────────
CREATE TABLE courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    code        VARCHAR(20)   NOT NULL,
    name        VARCHAR(150)  NOT NULL,
    description TEXT          DEFAULT NULL,
    credits     INT           DEFAULT 3,
    semester    VARCHAR(20)   DEFAULT NULL,
    schedule    VARCHAR(50)   DEFAULT NULL,
    max_students INT          DEFAULT 40,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Teacher-Course Assignments (Many-to-Many) ─────────
CREATE TABLE teacher_courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id  INT NOT NULL,
    course_id   INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_assignment (teacher_id, course_id)
) ENGINE=InnoDB;

-- ── Student-Course Enrollments (Many-to-Many) ─────────
CREATE TABLE enrollments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT NOT NULL,
    course_id   INT NOT NULL,
    grade       VARCHAR(5)    DEFAULT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
) ENGINE=InnoDB;

-- ═══════════════════════════════════════════════════════
-- SAMPLE DATA
-- ═══════════════════════════════════════════════════════

-- ── Students ──────────────────────────────────────────
INSERT INTO students (name, email, phone, major) VALUES
('Alice Johnson',   'alice@example.com',   '012-345-6789', 'Computer Science'),
('Bob Smith',       'bob@example.com',     '012-987-6543', 'Information Technology'),
('Charlie Brown',   'charlie@example.com', '011-222-3333', 'Software Engineering');

-- ── Teachers ──────────────────────────────────────────
INSERT INTO teachers (name, email, phone, department, hire_date, salary, status) VALUES
('Dr. Sarah Williams',  'sarah.w@school.edu', '012-111-2222', 'Computer Science', '2020-01-15', 5500.00, 'active'),
('Prof. James Carter',  'james.c@school.edu', '012-333-4444', 'Mathematics',      '2018-08-20', 6000.00, 'active'),
('Dr. Emily Davis',     'emily.d@school.edu', '012-555-6666', 'Information Tech',  '2021-03-10', 5000.00, 'active');

-- ── Courses ───────────────────────────────────────────
INSERT INTO courses (code, name, description, credits, semester, schedule, max_students, status) VALUES
('CS101', 'Introduction to Programming', 'Learn the basics of programming with Python',       3, 'Semester 1', 'Mon-Wed 9:00-10:30',      40, 'active'),
('CS201', 'Data Structures',            'Advanced data structures and algorithms',            4, 'Semester 2', 'Tue-Thu 11:00-12:30',     35, 'active'),
('IT301', 'Web Development',            'Full-stack web development with PHP and JavaScript', 3, 'Semester 1', 'Wed-Fri 14:00-15:30',     30, 'active'),
('MA101', 'Calculus I',                 'Introduction to differential calculus',              4, 'Semester 1', 'Mon-Wed-Fri 8:00-9:00',   45, 'active');

-- ── Teacher-Course Assignments ────────────────────────
INSERT INTO teacher_courses (teacher_id, course_id) VALUES
(1, 1),   -- Dr. Sarah Williams  → CS101
(1, 2),   -- Dr. Sarah Williams  → CS201
(3, 3),   -- Dr. Emily Davis     → IT301
(2, 4);   -- Prof. James Carter  → MA101

-- ── Student Enrollments ──────────────────────────────
INSERT INTO enrollments (student_id, course_id, grade) VALUES
(1, 1, 'A'),    -- Alice Johnson  → CS101   (Grade: A)
(1, 2, 'B+'),   -- Alice Johnson  → CS201   (Grade: B+)
(2, 1, 'B'),    -- Bob Smith      → CS101   (Grade: B)
(2, 3, 'A-'),   -- Bob Smith      → IT301   (Grade: A-)
(3, 4, 'A');    -- Charlie Brown  → MA101   (Grade: A)

-- ═══════════════════════════════════════════════════════
-- VERIFICATION QUERIES
-- ═══════════════════════════════════════════════════════

-- Uncomment below to verify data after import:

-- SELECT 'Students' AS entity, COUNT(*) AS total FROM students
-- UNION ALL
-- SELECT 'Teachers',        COUNT(*) FROM teachers
-- UNION ALL
-- SELECT 'Courses',         COUNT(*) FROM courses
-- UNION ALL
-- SELECT 'Assignments',     COUNT(*) FROM teacher_courses
-- UNION ALL
-- SELECT 'Enrollments',     COUNT(*) FROM enrollments;