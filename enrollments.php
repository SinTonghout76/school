<?php
// ─────────────────────────────────────────────────────
// enrollments.php — Student-Course Enrollments
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Handle remove enrollment ─────────────────────────
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $rid = (int) $_GET['remove'];
    $del = $conn->prepare("DELETE FROM enrollments WHERE id = ?");
    $del->bind_param("i", $rid);
    $del->execute();
    $del->close();
    header('Location: enrollments.php');
    exit;
}

// ── Handle grade update ──────────────────────────────
if (isset($_POST['update_grade'])) {
    $eid   = (int) $_POST['enrollment_id'];
    $grade = trim($_POST['grade']);
    $stmt  = $conn->prepare("UPDATE enrollments SET grade = ? WHERE id = ?");
    $stmt->bind_param("si", $grade, $eid);
    $stmt->execute();
    $stmt->close();
    header('Location: enrollments.php');
    exit;
}

// ── Handle new enrollment ────────────────────────────
$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['update_grade'])) {

    $student_id = (int) ($_POST['student_id'] ?? 0);
    $course_id  = (int) ($_POST['course_id']  ?? 0);

    if ($student_id === 0 || $course_id === 0) {
        $message = 'Please select both a student and a course.';
        $msgType = 'danger';
    } else {
        // Check duplicate
        $check = $conn->prepare(
            "SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?"
        );
        $check->bind_param("ii", $student_id, $course_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $message = 'This student is already enrolled in this course.';
            $msgType = 'warning';
        } else {
            // Check max capacity
            $capCheck = $conn->prepare(
                "SELECT c.max_students, COUNT(e.id) AS enrolled
                 FROM courses c
                 LEFT JOIN enrollments e ON e.course_id = c.id
                 WHERE c.id = ?
                 GROUP BY c.id"
            );
            $capCheck->bind_param("i", $course_id);
            $capCheck->execute();
            $cap = $capCheck->get_result()->fetch_assoc();
            $capCheck->close();

            if ($cap && $cap['enrolled'] >= $cap['max_students']) {
                $message = 'This course has reached its maximum capacity.';
                $msgType = 'danger';
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)"
                );
                $stmt->bind_param("ii", $student_id, $course_id);
                if ($stmt->execute()) {
                    header('Location: enrollments.php');
                    exit;
                } else {
                    $message = 'Failed to enroll. Please try again.';
                    $msgType = 'danger';
                }
                $stmt->close();
            }
        }
    }
}

// ── Fetch data ───────────────────────────────────────
$studentsQ = $conn->query(
    "SELECT id, name FROM students ORDER BY name ASC"
);
$coursesQ = $conn->query(
    "SELECT id, code, name, max_students FROM courses WHERE status='active' ORDER BY code ASC"
);

// Enrollment counts per course for capacity display
$enrollCounts = [];
$ec = $conn->query("SELECT course_id, COUNT(*) AS cnt FROM enrollments GROUP BY course_id");
while ($r = $ec->fetch_assoc()) {
    $enrollCounts[$r['course_id']] = $r['cnt'];
}

// ── Fetch current enrollments ────────────────────────
$enrollments = $conn->query(
    "SELECT e.id, e.grade, e.enrolled_at,
            s.name AS student_name, s.email AS student_email,
            c.code AS course_code, c.name AS course_name, c.max_students
     FROM enrollments e
     JOIN students s ON s.id = e.student_id
     JOIN courses  c ON c.id = e.course_id
     ORDER BY c.code ASC, s.name ASC"
);

include 'header.php';
?>

<div class="container py-4">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#d97706,#f59e0b);color:#fff;">
            <h4 class="mb-0">
                <i class="bi bi-journal-check me-2"></i>Student Enrollments
            </h4>
            <span class="badge bg-light text-dark fs-6"><?= $enrollments->num_rows ?> Enrollment(s)</span>
        </div>
    </div>

    <!-- ── New Enrollment Form ─────────────────────── -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-plus-circle me-2 text-success"></i>Enroll Student in Course
            </h6>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="student_id" class="form-label fw-semibold">Student</label>
                    <select id="student_id" name="student_id" class="form-select" required>
                        <option value="0">-- Select Student --</option>
                        <?php while ($s = $studentsQ->fetch_assoc()): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="course_id" class="form-label fw-semibold">Course</label>
                    <select id="course_id" name="course_id" class="form-select" required>
                        <option value="0">-- Select Course --</option>
                        <?php while ($c = $coursesQ->fetch_assoc()):
                            $enrolled = $enrollCounts[$c['id']] ?? 0;
                        ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['code']) ?> — <?= htmlspecialchars($c['name']) ?>
                                (<?= $enrolled ?>/<?= $c['max_students'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-warning text-white px-4 w-100">
                        <i class="bi bi-journal-plus me-1"></i>Enroll Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Current Enrollments Table ───────────────── -->
    <div class="card">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-list-check me-2 text-info"></i>Current Enrollments
            </h6>
        </div>
        <div class="card-body p-0">
            <?php if ($enrollments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Grade</th>
                                <th>Enrolled Date</th>
                                <th class="text-center" style="width:250px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $enrollments->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?= $row['id'] ?></td>
                                <td><i class="bi bi-person me-1 text-primary"></i><?= htmlspecialchars($row['student_name']) ?></td>
                                <td><small class="text-muted"><?= htmlspecialchars($row['student_email']) ?></small></td>
                                <td>
                                    <span class="badge bg-dark"><?= htmlspecialchars($row['course_code']) ?></span>
                                    <?= htmlspecialchars($row['course_name']) ?>
                                </td>
                                <td>
                                    <span class="badge <?= $row['grade'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($row['grade'] ?: 'N/A') ?>
                                    </span>
                                </td>
                                <td><small class="text-muted"><?= $row['enrolled_at'] ?></small></td>
                                <td class="text-center">
                                    <!-- Inline grade update form -->
                                    <form method="POST" class="d-inline-flex gap-1 align-items-center">
                                        <input type="hidden" name="enrollment_id" value="<?= $row['id'] ?>">
                                        <input type="text" name="grade" class="form-control form-control-sm"
                                               style="width:80px;" placeholder="Grade"
                                               value="<?= htmlspecialchars($row['grade'] ?? '') ?>">
                                        <button type="submit" name="update_grade" class="btn btn-sm btn-primary" title="Update Grade">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <a href="enrollments.php?remove=<?= $row['id'] ?>"
                                       class="btn btn-delete btn-sm ms-1"
                                       onclick="return confirm('Remove this enrollment?');">
                                        <i class="bi bi-x-circle"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-journal" style="font-size:3rem;"></i>
                    <h5 class="mt-3">No enrollments yet.</h5>
                    <p>Use the form above to enroll a student in a course.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> School Management System</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>