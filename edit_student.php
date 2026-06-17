<?php
// ─────────────────────────────────────────────────────
// edit_student.php — Edit a single student record
// ─────────────────────────────────────────────────────
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: students.php');
    exit;
}

$id = (int) $_GET['id'];

// ── Fetch the student ────────────────────────────────
$stmt   = $conn->prepare("SELECT id, name, email, phone, major FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    header('Location: students.php');
    exit;
}

$message = '';
$msgType = '';

// ── Handle POST (update) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $major = trim($_POST['major'] ?? '');

    if ($name === '' || $email === '') {
        $message = 'Name and Email are required fields.';
        $msgType = 'danger';
    } else {
        $upd = $conn->prepare(
            "UPDATE students SET name = ?, email = ?, phone = ?, major = ? WHERE id = ?"
        );
        $upd->bind_param("ssssi", $name, $email, $phone, $major, $id);

        if ($upd->execute()) {
            header('Location: students.php');
            exit;
        } else {
            $message = 'Update failed. Please try again.';
            $msgType = 'danger';
        }
        $upd->close();
    }

    // Refresh local values so the form stays filled
    $student['name']  = $name;
    $student['email'] = $email;
    $student['phone'] = $phone;
    $student['major'] = $major;
}

include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2"
                     style="background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;">
                    <i class="bi bi-pencil-square" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Edit Student #<?= htmlspecialchars($student['id']) ?></h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="edit_student.php?id=<?= $student['id'] ?>" method="POST" novalidate>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name *</label>
                            <input type="text" id="name" name="name"
                                   class="form-control"
                                   value="<?= htmlspecialchars($student['name']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email *</label>
                            <input type="email" id="email" name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($student['email']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone</label>
                            <input type="tel" id="phone" name="phone"
                                   class="form-control"
                                   value="<?= htmlspecialchars($student['phone']) ?>">
                        </div>

                        <div class="mb-4">
                            <label for="major" class="form-label fw-semibold">Major</label>
                            <input type="text" id="major" name="major"
                                   class="form-control"
                                   value="<?= htmlspecialchars($student['major']) ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="students.php" class="btn btn-outline-secondary">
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