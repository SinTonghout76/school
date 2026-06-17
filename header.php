<?php
// ─────────────────────────────────────────────────────
// header.php — Shared navigation header
// ─────────────────────────────────────────────────────

// Determine active page for nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #7c3aed;
            --success: #059669;
            --info: #0891b2;
            --warning: #d97706;
            --danger: #dc2626;
        }
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #f0f4ff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* ── Navbar ─────────────────────────── */
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 2px 15px rgba(79,70,229,.3);
            padding: .75rem 0;
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff !important;
        }
        .navbar-custom .nav-link {
            color: rgba(255,255,255,.8) !important;
            font-weight: 500;
            padding: .5rem 1rem !important;
            border-radius: .5rem;
            transition: all .2s;
            margin: 0 .15rem;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,.15);
        }
        .navbar-custom .nav-link.active {
            background: rgba(255,255,255,.25);
        }
        /* ── Cards ──────────────────────────── */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08);
        }
        .card-header {
            border-radius: 1rem 1rem 0 0 !important;
            padding: 1.25rem 1.5rem;
        }
        /* ── Table ──────────────────────────── */
        .table thead th {
            background: #f1f0fb;
            color: var(--primary);
            font-weight: 600;
            border-bottom: 2px solid #e0e0e0;
        }
        /* ── Buttons ────────────────────────── */
        .btn-primary   { background-color: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
        .btn-edit      { background-color: var(--secondary); color: #fff; }
        .btn-edit:hover { background-color: #6d28d9; color: #fff; }
        .btn-delete    { background-color: var(--danger); color: #fff; }
        .btn-delete:hover { background-color: #b91c1c; color: #fff; }
        .btn-view      { background-color: var(--info); color: #fff; }
        .btn-view:hover { background-color: #0e7490; color: #fff; }
        /* ── Form ───────────────────────────── */
        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 .2rem rgba(129,140,248,.25);
        }
        /* ── Stat Cards ─────────────────────── */
        .stat-card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 .25rem 1rem rgba(0,0,0,.08);
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        /* ── Footer ─────────────────────────── */
        .footer {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: rgba(255,255,255,.8);
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>

<!-- ═══ Navigation ═══════════════════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="bi bi-mortarboard-fill me-2"></i>School System
        </a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"
                       href="dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'students.php' || in_array($currentPage, ['add_student.php','edit_student.php']) ? 'active' : '' ?>"
                       href="students.php">
                        <i class="bi bi-people-fill me-1"></i>Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'teachers.php' || in_array($currentPage, ['add_teacher.php','edit_teacher.php']) ? 'active' : '' ?>"
                       href="teachers.php">
                        <i class="bi bi-person-workspace me-1"></i>Teachers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'courses.php' || in_array($currentPage, ['add_course.php','edit_course.php']) ? 'active' : '' ?>"
                       href="courses.php">
                        <i class="bi bi-book-half me-1"></i>Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'assignments.php' ? 'active' : '' ?>"
                       href="assignments.php">
                        <i class="bi bi-link-45deg me-1"></i>Assignments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'enrollments.php' ? 'active' : '' ?>"
                       href="enrollments.php">
                        <i class="bi bi-journal-check me-1"></i>Enrollments
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>