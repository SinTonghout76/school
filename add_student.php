<?php
// ─────────────────────────────────────────────────────
// add_student.php — Insert a new student record
// ─────────────────────────────────────────────────────
require_once 'config.php';

$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $major = trim($_POST['major'] ?? '');

    if ($name === '' || $email === '') {
        $message = 'Name and Email are required fields.';
        $msgType = 'danger';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, phone, major) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $phone, $major);

        if ($stmt->execute()) {
            header('Location: students.php');
            exit;
        } else {
            $message = 'Failed to add student. Please try again.';
            $msgType = 'danger';
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2"
                     style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;">
                    <i class="bi bi-person-plus" style="font-size:1.3rem;"></i>
                    <h5 class="mb-0">Add New Student</h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($message): ?>
                        <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="add_student.php" method="POST" novalidate>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name *</label>
                            <input type="text" id="name" name="name"
                                   class="form-control"
                                   value="<?= htmlspecialchars($name ?? '') ?>"
                                   placeholder="e.g. John Doe" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email *</label>
                            <input type="email" id="email" name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($email ?? '') ?>"
                                   placeholder="e.g. john@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone</label>
                            <input type="tel" id="phone" name="phone"
                                   class="form-control"
                                   value="<?= htmlspecialchars($phone ?? '') ?>"
                                   placeholder="e.g. 012-345-6789">
                        </div>

                        <div class="mb-4">
                            <label for="major" class="form-label fw-semibold">Major</label>
                            <input type="text" id="major" name="major"
                                   class="form-control"
                                   value="<?= htmlspecialchars($major ?? '') ?>"
                                   placeholder="e.g. Computer Science">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="students.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to List
                            </a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>Add Student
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