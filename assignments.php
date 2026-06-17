<?php
// ─────────────────────────────────────────────────────
// assignments.php — Assign Teachers to Courses
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Handle remove assignment ─────────────────────────
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $rid = (int) $_GET['remove'];
    $del = $conn->prepare("DELETE FROM teacher_courses WHERE id = ?");
    $del->bind_param("i", $rid);
    $del->execute();
    $del->close();
    header('Location: assignments.php');
    exit;
}

// ── Handle new assignment ────────────────────────────
$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_id = (int) ($_POST['teacher_id'] ?? 0);
    $course_id  = (int) ($_POST['course_id']  ?? 0);

    if ($teacher_id === 0 || $course_id === 0) {
        $message = 'Please select both a teacher and a course.';
        $msgType = 'danger';
    } else {
        // Check for duplicate
        $check = $conn->prepare(
            "SELECT id FROM teacher_courses WHERE teacher_id = ? AND course_id = ?"
        );
        $check->bind_param("ii", $teacher_id, $course_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $message = 'This teacher is already assigned to this course.';
            $msgType = 'warning';
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO teacher_courses (teacher_id, course_id) VALUES (?, ?)"
            );
            $stmt->bind_param("ii", $teacher_id, $course_id);
            if ($stmt->execute()) {
                header('Location: assignments.php');
                exit;
            } else {
                $message = 'Failed to assign. Please try again.';
                $msgType = 'danger';
            }
            $stmt->close();
        }
    }
}

// ── Fetch all active teachers and courses ────────────
$teachers = $conn->query(
    "SELECT id, name, department FROM teachers WHERE status='active' ORDER BY name ASC"
);
$courses = $conn->query(
    "SELECT id, code, name FROM courses WHERE status='active' ORDER BY code ASC"
);

// ── Fetch current assignments ────────────────────────
$assignments = $conn->query(
    "SELECT tc.id, tc.assigned_at,
            t.name AS teacher_name, t.department,
            c.code AS course_code, c.name AS course_name
     FROM teacher_courses tc
     JOIN teachers t ON t.id = tc.teacher_id
     JOIN courses  c ON c.id = tc.course_id
     ORDER BY c.code ASC, t.name ASC"
);

include 'header.php';
?>

<div class="container py-4">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#0891b2,#06b6d4);color:#fff;">
            <h4 class="mb-0">
                <i class="bi bi-link-45deg me-2"></i>Teacher-Course Assignments
            </h4>
            <span class="badge bg-light text-dark fs-6"><?= $assignments->num_rows ?> Assignment(s)</span>
        </div>
    </div>

    <!-- ── New Assignment Form ─────────────────────── -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-plus-circle me-2 text-success"></i>Assign Teacher to Course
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
                    <label for="teacher_id" class="form-label fw-semibold">Teacher</label>
                    <select id="teacher_id" name="teacher_id" class="form-select" required>
                        <option value="0">-- Select Teacher --</option>
                        <?php while ($t = $teachers->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>">
                                <?= htmlspecialchars($t['name']) ?>
                                (<?= htmlspecialchars($t['department'] ?: 'N/A') ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="course_id" class="form-label fw-semibold">Course</label>
                    <select id="course_id" name="course_id" class="form-select" required>
                        <option value="0">-- Select Course --</option>
                        <?php while ($c = $courses->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['code']) ?> — <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success px-4 w-100">
                        <i class="bi bi-link me-1"></i>Assign Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Current Assignments Table ───────────────── -->
    <div class="card">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-list-check me-2 text-info"></i>Current Assignments
            </h6>
        </div>
        <div class="card-body p-0">
            <?php if ($assignments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Teacher</th>
                                <th>Department</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Assigned Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $assignments->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?= $row['id'] ?></td>
                                <td><i class="bi bi-person me-1 text-primary"></i><?= htmlspecialchars($row['teacher_name']) ?></td>
                                <td><span class="badge" style="background:rgba(124,58,237,.12);color:#7c3aed;"><?= htmlspecialchars($row['department'] ?: 'N/A') ?></span></td>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($row['course_code']) ?></span></td>
                                <td><?= htmlspecialchars($row['course_name']) ?></td>
                                <td><small class="text-muted"><?= $row['assigned_at'] ?></small></td>
                                <td class="text-center">
                                    <a href="assignments.php?remove=<?= $row['id'] ?>"
                                       class="btn btn-delete btn-sm"
                                       onclick="return confirm('Remove this assignment?');">
                                        <i class="bi bi-x-circle"></i> Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-link" style="font-size:3rem;"></i>
                    <h5 class="mt-3">No assignments yet.</h5>
                    <p>Use the form above to assign a teacher to a course.</p>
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