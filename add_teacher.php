<?php
// ─────────────────────────────────────────────────────
// add_teacher.php — Insert a new teacher record
// ─────────────────────────────────────────────────────
require_once 'config.php';

$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = trim($_POST['name']       ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $department = trim($_POST['department']  ?? '');
    $hire_date  = trim($_POST['hire_date']   ?? '');
    $salary     = trim($_POST['salary']      ?? '');
    $status     = trim($_POST['status']      ?? 'active');

    if ($name === '' || $email === '') {
        $message = 'Name and Email are required fields.';
        $msgType = 'danger';
    } else {
        $hireDateVal  = $hire_date !== '' ? $hire_date : null;
        $salaryVal    = $salary !== '' ? (float)$salary : null;

        $stmt = $conn->prepare(
            "INSERT INTO teachers (name, email, phone, department, hire_date, salary, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssds",
            $name, $email, $phone, $department,
            $hireDateVal, $salaryVal, $status
        );

        if ($stmt->execute()) {
            header('Location: teachers.php');
            exit;
        } else {
            $message = 'Failed to add teacher. Please try again.';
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
                     style="background:linear-gradient(135deg,#7c3aed,#a855f7);color:#fff;">
                    <i class="bi bi-person-plus" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Add New Teacher</h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="add_teacher.php" method="POST" novalidate>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Name *</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       value="<?= htmlspecialchars($name ?? '') ?>"
                                       placeholder="e.g. Dr. John Smith" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email *</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($email ?? '') ?>"
                                       placeholder="e.g. john@school.edu" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                       value="<?= htmlspecialchars($phone ?? '') ?>"
                                       placeholder="e.g. 012-345-6789">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label fw-semibold">Department</label>
                                <input type="text" id="department" name="department" class="form-control"
                                       value="<?= htmlspecialchars($department ?? '') ?>"
                                       placeholder="e.g. Computer Science">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="hire_date" class="form-label fw-semibold">Hire Date</label>
                                <input type="date" id="hire_date" name="hire_date" class="form-control"
                                       value="<?= htmlspecialchars($hire_date ?? '') ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="salary" class="form-label fw-semibold">Salary ($)</label>
                                <input type="number" id="salary" name="salary" class="form-control"
                                       step="0.01" min="0"
                                       value="<?= htmlspecialchars($salary ?? '') ?>"
                                       placeholder="e.g. 5000.00">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="teachers.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to List
                            </a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>Add Teacher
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