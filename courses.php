<?php
// ─────────────────────────────────────────────────────
// courses.php — Course List (View / Delete / Search)
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Handle delete ────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $del   = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $del->bind_param("i", $delId);
    $del->execute();
    $del->close();
    header('Location: courses.php');
    exit;
}

// ── Handle status toggle ─────────────────────────────
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $cid = (int) $_GET['toggle'];
    $conn->query("UPDATE courses SET status = IF(status='active','inactive','active') WHERE id = $cid");
    header('Location: courses.php');
    exit;
}

// ── Search ───────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = "%{$search}%";
    $stmt = $conn->prepare(
        "SELECT * FROM courses
         WHERE name LIKE ? OR code LIKE ? OR description LIKE ?
         ORDER BY id ASC"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $courses = $stmt->get_result();
    $stmt->close();
} else {
    $courses = $conn->query("SELECT * FROM courses ORDER BY id ASC");
}

// ── Count enrolled students per course ───────────────
$enrollCounts = [];
$ec = $conn->query("SELECT course_id, COUNT(*) AS cnt FROM enrollments GROUP BY course_id");
while ($r = $ec->fetch_assoc()) {
    $enrollCounts[$r['course_id']] = $r['cnt'];
}

// ── Count assigned teachers per course ───────────────
$teacherCounts = [];
$tc = $conn->query("SELECT course_id, COUNT(*) AS cnt FROM teacher_courses GROUP BY course_id");
while ($r = $tc->fetch_assoc()) {
    $teacherCounts[$r['course_id']] = $r['cnt'];
}

include 'header.php';
?>

<div class="container py-4">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;">
            <h4 class="mb-0">
                <i class="bi bi-book-half me-2"></i>Course Management
            </h4>
            <a href="add_course.php" class="btn btn-light px-3">
                <i class="bi bi-plus-circle me-1"></i>Add Course
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control"
                       placeholder="Search by name, code, or description..."
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($search !== ''): ?>
                    <a href="courses.php" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Courses Table -->
    <div class="card">
        <div class="card-body p-4">
            <?php if ($courses->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Semester</th>
                                <th>Schedule</th>
                                <th>Teachers</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th class="text-center" style="width:240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $courses->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?= $row['id'] ?></td>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($row['code']) ?></span></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['name']) ?></strong>
                                    <?php if ($row['description']): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars(mb_strimwidth($row['description'], 0, 60, '...')) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row['credits'] ?></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info"><?= htmlspecialchars($row['semester'] ?: 'N/A') ?></span></td>
                                <td><small><?= htmlspecialchars($row['schedule'] ?: 'N/A') ?></small></td>
                                <td class="text-center">
                                    <span class="badge" style="background:rgba(124,58,237,.12);color:#7c3aed;">
                                        <?= $teacherCounts[$row['id']] ?? 0 ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <?= $enrollCounts[$row['id']] ?? 0 ?> / <?= $row['max_students'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit_course.php?id=<?= $row['id'] ?>"
                                       class="btn btn-edit btn-sm me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="courses.php?toggle=<?= $row['id'] ?>"
                                       class="btn btn-view btn-sm me-1" title="Toggle Status">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="courses.php?delete=<?= $row['id'] ?>"
                                       class="btn btn-delete btn-sm"
                                       onclick="return confirm('Delete this course?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-book" style="font-size:3rem;"></i>
                    <h5 class="mt-3">No courses found.</h5>
                    <a href="add_course.php" class="btn btn-primary mt-2">Add your first course</a>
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