<?php
// ─────────────────────────────────────────────────────
// edit_course.php — Edit a single course record
// ─────────────────────────────────────────────────────
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: courses.php');
    exit;
}

$id = (int) $_GET['id'];

// ── Fetch the course ─────────────────────────────────
$stmt   = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$course) {
    header('Location: courses.php');
    exit;
}

$message = '';
$msgType = '';

// ── Handle POST (update) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $code         = trim($_POST['code']         ?? '');
    $name         = trim($_POST['name']         ?? '');
    $description  = trim($_POST['description']  ?? '');
    $credits      = (int) ($_POST['credits']     ?? 3);
    $semester     = trim($_POST['semester']      ?? '');
    $schedule     = trim($_POST['schedule']      ?? '');
    $max_students = (int) ($_POST['max_students'] ?? 40);
    $status       = trim($_POST['status']        ?? 'active');

    if ($code === '' || $name === '') {
        $message = 'Course Code and Name are required fields.';
        $msgType = 'danger';
    } else {
        $upd = $conn->prepare(
            "UPDATE courses SET code=?, name=?, description=?, credits=?,
             semester=?, schedule=?, max_students=?, status=? WHERE id=?"
        );
        // code(s), name(s), desc(s), credits(i), semester(s), schedule(s), max(i), status(s), id(i)
        $upd->bind_param("sssisissi",
            $code, $name, $description, $credits, $semester, $schedule, $max_students, $status, $id
        );

        if ($upd->execute()) {
            header('Location: courses.php');
            exit;
        } else {
            $message = 'Update failed. Please try again.';
            $msgType = 'danger';
        }
        $upd->close();
    }

    // Keep form filled
    $course['code']         = $code;
    $course['name']         = $name;
    $course['description']  = $description;
    $course['credits']      = $credits;
    $course['semester']     = $semester;
    $course['schedule']     = $schedule;
    $course['max_students'] = $max_students;
    $course['status']       = $status;
}

include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2"
                     style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;">
                    <i class="bi bi-pencil-square" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Edit Course — <?= htmlspecialchars($course['code']) ?></h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="edit_course.php?id=<?= $course['id'] ?>" method="POST" novalidate>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="code" class="form-label fw-semibold">Course Code *</label>
                                <input type="text" id="code" name="code" class="form-control"
                                       value="<?= htmlspecialchars($course['code']) ?>" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="name" class="form-label fw-semibold">Course Name *</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       value="<?= htmlspecialchars($course['name']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3"
                                      ><?= htmlspecialchars($course['description']) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="credits" class="form-label fw-semibold">Credits</label>
                                <input type="number" id="credits" name="credits" class="form-control"
                                       min="1" max="10"
                                       value="<?= $course['credits'] ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="max_students" class="form-label fw-semibold">Max Students</label>
                                <input type="number" id="max_students" name="max_students" class="form-control"
                                       min="1"
                                       value="<?= $course['max_students'] ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="semester" class="form-label fw-semibold">Semester</label>
                                <select id="semester" name="semester" class="form-select">
                                    <option value="">-- Select --</option>
                                    <?php foreach (['Semester 1','Semester 2','Summer'] as $sem): ?>
                                        <option value="<?= $sem ?>" <?= $course['semester'] === $sem ? 'selected' : '' ?>><?= $sem ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="active" <?= $course['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $course['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="schedule" class="form-label fw-semibold">Schedule</label>
                            <input type="text" id="schedule" name="schedule" class="form-control"
                                   value="<?= htmlspecialchars($course['schedule']) ?>"
                                   placeholder="e.g. Mon-Wed 9:00-10:30">
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="courses.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to List
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i>Save Changes
                            </button>
                        </div>

                    </form>
                </div>
            </div>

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