<?php
// ─────────────────────────────────────────────────────
// add_course.php — Insert a new course record
// ─────────────────────────────────────────────────────
require_once 'config.php';

$message = '';
$msgType = '';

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
        $stmt = $conn->prepare(
            "INSERT INTO courses (code, name, description, credits, semester, schedule, max_students, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        // code(s), name(s), description(s), credits(i), semester(s), schedule(s), max_students(i), status(s)
        $stmt->bind_param("sssisiss",
            $code, $name, $description, $credits, $semester, $schedule, $max_students, $status
        );

        if ($stmt->execute()) {
            header('Location: courses.php');
            exit;
        } else {
            $message = 'Failed to add course. Please try again.';
            $msgType = 'danger';
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2"
                     style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;">
                    <i class="bi bi-plus-circle" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Add New Course</h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="add_course.php" method="POST" novalidate>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="code" class="form-label fw-semibold">Course Code *</label>
                                <input type="text" id="code" name="code" class="form-control"
                                       value="<?= htmlspecialchars($code ?? '') ?>"
                                       placeholder="e.g. CS101" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="name" class="form-label fw-semibold">Course Name *</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       value="<?= htmlspecialchars($name ?? '') ?>"
                                       placeholder="e.g. Introduction to Programming" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3"
                                      placeholder="Course description..."><?= htmlspecialchars($description ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="credits" class="form-label fw-semibold">Credits</label>
                                <input type="number" id="credits" name="credits" class="form-control"
                                       min="1" max="10"
                                       value="<?= $credits ?? 3 ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="max_students" class="form-label fw-semibold">Max Students</label>
                                <input type="number" id="max_students" name="max_students" class="form-control"
                                       min="1"
                                       value="<?= $max_students ?? 40 ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="semester" class="form-label fw-semibold">Semester</label>
                                <select id="semester" name="semester" class="form-select">
                                    <option value="">-- Select --</option>
                                    <?php foreach (['Semester 1','Semester 2','Summer'] as $sem): ?>
                                        <option value="<?= $sem ?>" <?= ($semester ?? '') === $sem ? 'selected' : '' ?>><?= $sem ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="active" <?= ($status ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="schedule" class="form-label fw-semibold">Schedule</label>
                            <input type="text" id="schedule" name="schedule" class="form-control"
                                   value="<?= htmlspecialchars($schedule ?? '') ?>"
                                   placeholder="e.g. Mon-Wed 9:00-10:30">
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="courses.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to List
                            </a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>Add Course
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