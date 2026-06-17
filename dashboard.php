<?php
// ─────────────────────────────────────────────────────
// dashboard.php — Main Dashboard with Statistics
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Fetch statistics ─────────────────────────────────
$totalStudents  = $conn->query("SELECT COUNT(*) AS cnt FROM students")->fetch_assoc()['cnt'];
$totalTeachers  = $conn->query("SELECT COUNT(*) AS cnt FROM teachers WHERE status='active'")->fetch_assoc()['cnt'];
$totalCourses   = $conn->query("SELECT COUNT(*) AS cnt FROM courses WHERE status='active'")->fetch_assoc()['cnt'];
$totalEnrolls   = $conn->query("SELECT COUNT(*) AS cnt FROM enrollments")->fetch_assoc()['cnt'];

// ── Recent students ──────────────────────────────────
$recentStudents = $conn->query(
    "SELECT id, name, email, major FROM students ORDER BY id DESC LIMIT 5"
);

// ── Recent teachers ──────────────────────────────────
$recentTeachers = $conn->query(
    "SELECT id, name, email, department FROM teachers ORDER BY id DESC LIMIT 5"
);

// ── Recent enrollments with details ──────────────────
$recentEnrolls = $conn->query(
    "SELECT e.id, s.name AS student_name, c.name AS course_name, c.code, e.grade
     FROM enrollments e
     JOIN students s ON s.id = e.student_id
     JOIN courses  c ON c.id = e.course_id
     ORDER BY e.id DESC LIMIT 5"
);

include 'header.php';
?>

<div class="container py-4">

    <!-- ═══ Page Title ═══════════════════════════════ -->
    <div class="mb-4">
        <h3 class="fw-bold text-dark">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h3>
        <p class="text-muted mb-0">Overview of the school management system</p>
    </div>

    <!-- ═══ Stat Cards ═══════════════════════════════ -->
    <div class="row g-4 mb-4">

        <!-- Students -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Students</div>
                        <h3 class="mb-0 fw-bold"><?= $totalStudents ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teachers -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(124,58,237,.12);color:#7c3aed;">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Active Teachers</div>
                        <h3 class="mb-0 fw-bold"><?= $totalTeachers ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(5,150,105,.12);color:#059669;">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Active Courses</div>
                        <h3 class="mb-0 fw-bold"><?= $totalCourses ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollments -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(8,145,178,.12);color:#0891b2;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Enrollments</div>
                        <h3 class="mb-0 fw-bold"><?= $totalEnrolls ?></h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ═══ Quick Actions ════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Actions
            </h5>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="add_student.php" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>Add Student
                </a>
                <a href="add_teacher.php" class="btn" style="background:#7c3aed;color:#fff;">
                    <i class="bi bi-person-workspace me-1"></i>Add Teacher
                </a>
                <a href="add_course.php" class="btn btn-success">
                    <i class="bi bi-book me-1"></i>Add Course
                </a>
                <a href="assignments.php" class="btn btn-info text-white">
                    <i class="bi bi-link-45deg me-1"></i>Assign Teacher
                </a>
                <a href="enrollments.php" class="btn btn-warning text-white">
                    <i class="bi bi-journal-plus me-1"></i>Enroll Student
                </a>
            </div>
        </div>
    </div>

    <!-- ═══ Recent Data Tables ═══════════════════════ -->
    <div class="row g-4">

        <!-- Recent Students -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-people me-2 text-primary"></i>Recent Students
                    </h6>
                    <a href="students.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Major</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $recentStudents->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary">
                                    <?= htmlspecialchars($row['major'] ?: 'N/A') ?>
                                </span></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Teachers -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-person-workspace me-2" style="color:#7c3aed;"></i>Recent Teachers
                    </h6>
                    <a href="teachers.php" class="btn btn-sm" style="border-color:#7c3aed;color:#7c3aed;">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Department</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $recentTeachers->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><span class="badge" style="background:rgba(124,58,237,.12);color:#7c3aed;">
                                    <?= htmlspecialchars($row['department'] ?: 'N/A') ?>
                                </span></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-journal-check me-2 text-success"></i>Recent Enrollments
                    </h6>
                    <a href="enrollments.php" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Student</th><th>Course</th><th>Code</th><th>Grade</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($recentEnrolls->num_rows > 0): ?>
                            <?php while ($row = $recentEnrolls->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['student_name']) ?></td>
                                <td><?= htmlspecialchars($row['course_name']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['code']) ?></span></td>
                                <td><span class="badge bg-success"><?= htmlspecialchars($row['grade'] ?: 'N/A') ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">No enrollments yet</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> School Management System. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>