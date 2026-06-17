-- ─────────────────────────────────────────────────────
-- db_setup.sql — Create the school_system database
--               and all tables
-- ─────────────────────────────────────────────────────

CREATE DATABASE IF NOT EXISTS school_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE school_system;

-- ── Students Table ───────────────────────────────────
CREATE TABLE IF NOT EXISTS students (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100)  NOT NULL,
    email   VARCHAR(150)  NOT NULL,
    phone   VARCHAR(30)   DEFAULT NULL,
    major   VARCHAR(100)  DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Teachers Table ───────────────────────────────────
CREATE TABLE IF NOT EXISTS teachers (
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

-- ── Courses Table ────────────────────────────────────
CREATE TABLE IF NOT EXISTS courses (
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

-- ── Teacher-Course Assignment (Many-to-Many) ────────
CREATE TABLE IF NOT EXISTS teacher_courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id  INT NOT NULL,
    course_id   INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_assignment (teacher_id, course_id)
) ENGINE=InnoDB;

-- ── Enrollments (Student-Course) ────────────────────
CREATE TABLE IF NOT EXISTS enrollments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT NOT NULL,
    course_id   INT NOT NULL,
    grade       VARCHAR(5)    DEFAULT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
) ENGINE=InnoDB;

-- ── Sample Students ──────────────────────────────────
INSERT INTO students (name, email, phone, major) VALUES
('Alice Johnson',  'alice@example.com',  '012-345-6789', 'Computer Science'),
('Bob Smith',      'bob@example.com',    '012-987-6543', 'Information Technology'),
('Charlie Brown',  'charlie@example.com','011-222-3333', 'Software Engineering');

-- ── Sample Teachers ──────────────────────────────────
INSERT INTO teachers (name, email, phone, department, hire_date, salary, status) VALUES
('Dr. Sarah Williams', 'sarah.w@school.edu', '012-111-2222', 'Computer Science', '2020-01-15', 5500.00, 'active'),
('Prof. James Carter', 'james.c@school.edu', '012-333-4444', 'Mathematics',      '2018-08-20', 6000.00, 'active'),
('Dr. Emily Davis',    'emily.d@school.edu', '012-555-6666', 'Information Tech',  '2021-03-10', 5000.00, 'active');

-- ── Sample Courses ───────────────────────────────────
INSERT INTO courses (code, name, description, credits, semester, schedule, max_students, status) VALUES
('CS101', 'Introduction to Programming', 'Learn the basics of programming with Python', 3, 'Semester 1', 'Mon-Wed 9:00-10:30', 40, 'active'),
('CS201', 'Data Structures',            'Advanced data structures and algorithms',     4, 'Semester 2', 'Tue-Thu 11:00-12:30', 35, 'active'),
('IT301', 'Web Development',            'Full-stack web development with PHP & JS',    3, 'Semester 1', 'Wed-Fri 14:00-15:30', 30, 'active'),
('MA101', 'Calculus I',                 'Introduction to differential calculus',        4, 'Semester 1', 'Mon-Wed-Fri 8:00-9:00', 45, 'active');

-- ── Sample Teacher-Course Assignments ─────────────────
INSERT INTO teacher_courses (teacher_id, course_id) VALUES
(1, 1),
(1, 2),
(3, 3),
(2, 4);

-- ── Sample Enrollments ───────────────────────────────
INSERT INTO enrollments (student_id, course_id, grade) VALUES
(1, 1, 'A'),
(1, 2, 'B+'),
(2, 1, 'B'),
(2, 3, 'A-'),
(3, 4, 'A');