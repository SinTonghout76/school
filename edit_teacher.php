<?php
// ─────────────────────────────────────────────────────
// edit_teacher.php — Edit a single teacher record
// ─────────────────────────────────────────────────────
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: teachers.php');
    exit;
}

$id = (int) $_GET['id'];

// ── Fetch the teacher ────────────────────────────────
$stmt   = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$teacher) {
    header('Location: teachers.php');
    exit;
}

$message = '';
$msgType = '';

// ── Handle POST (update) ─────────────────────────────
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
        $hireDateVal = $hire_date !== '' ? $hire_date : null;
        $salaryVal   = $salary !== '' ? (float)$salary : null;

        $upd = $conn->prepare(
            "UPDATE teachers SET name=?, email=?, phone=?, department=?,
             hire_date=?, salary=?, status=? WHERE id=?"
        );
        $upd->bind_param("sssssdsi",
            $name, $email, $phone, $department,
            $hireDateVal, $salaryVal, $status, $id
        );

        if ($upd->execute()) {
            header('Location: teachers.php');
            exit;
        } else {
            $message = 'Update failed. Please try again.';
            $msgType = 'danger';
        }
        $upd->close();
    }

    // Keep form filled
    $teacher['name']       = $name;
    $teacher['email']      = $email;
    $teacher['phone']      = $phone;
    $teacher['department'] = $department;
    $teacher['hire_date']  = $hire_date;
    $teacher['salary']     = $salary;
    $teacher['status']     = $status;
}

include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2"
                     style="background:linear-gradient(135deg,#7c3aed,#a855f7);color:#fff;">
                    <i class="bi bi-pencil-square" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Edit Teacher #<?= $teacher['id'] ?></h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="edit_teacher.php?id=<?= $teacher['id'] ?>" method="POST" novalidate>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Name *</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       value="<?= htmlspecialchars($teacher['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email *</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($teacher['email']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                       value="<?= htmlspecialchars($teacher['phone']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label fw-semibold">Department</label>
                                <input type="text" id="department" name="department" class="form-control"
                                       value="<?= htmlspecialchars($teacher['department']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="hire_date" class="form-label fw-semibold">Hire Date</label>
                                <input type="date" id="hire_date" name="hire_date" class="form-control"
                                       value="<?= htmlspecialchars($teacher['hire_date']) ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="salary" class="form-label fw-semibold">Salary ($)</label>
                                <input type="number" id="salary" name="salary" class="form-control"
                                       step="0.01" min="0"
                                       value="<?= htmlspecialchars($teacher['salary']) ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="active" <?= $teacher['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $teacher['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="teachers.php" class="btn btn-outline-secondary">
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