<?php
// ─────────────────────────────────────────────────────
// students.php — Student List (View / Delete / Search)
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Handle delete ────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $del   = $conn->prepare("DELETE FROM students WHERE id = ?");
    $del->bind_param("i", $delId);
    $del->execute();
    $del->close();
    header('Location: students.php');
    exit;
}

// ── Search ───────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = "%{$search}%";
    $stmt = $conn->prepare(
        "SELECT id, name, email, phone, major FROM students
         WHERE name LIKE ? OR email LIKE ? OR major LIKE ?
         ORDER BY id ASC"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $students = $stmt->get_result();
    $stmt->close();
} else {
    $students = $conn->query("SELECT id, name, email, phone, major FROM students ORDER BY id ASC");
}

include 'header.php';
?>

<div class="container py-4">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;">
            <h4 class="mb-0">
                <i class="bi bi-people-fill me-2"></i>Student Management
            </h4>
            <a href="add_student.php" class="btn btn-success px-3">
                <i class="bi bi-person-plus me-1"></i>Add Student
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control"
                       placeholder="Search by name, email, or major..."
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($search !== ''): ?>
                    <a href="students.php" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card">
        <div class="card-body p-4">
            <?php if ($students->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Major</th>
                                <th class="text-center" style="width:200px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $students->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <?= htmlspecialchars($row['major'] ?: 'N/A') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="edit_student.php?id=<?= $row['id'] ?>"
                                       class="btn btn-edit btn-sm me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="students.php?delete=<?= $row['id'] ?>"
                                       class="btn btn-delete btn-sm"
                                       onclick="return confirm('Delete this student?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-people" style="font-size:3rem;"></i>
                    <h5 class="mt-3">No students found.</h5>
                    <a href="add_student.php" class="btn btn-primary mt-2">Add your first student</a>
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