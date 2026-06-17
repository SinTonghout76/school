<?php
// ─────────────────────────────────────────────────────
// teachers.php — Teacher List (View / Delete / Search)
// ─────────────────────────────────────────────────────
require_once 'config.php';

// ── Handle delete ────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $del   = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $del->bind_param("i", $delId);
    $del->execute();
    $del->close();
    header('Location: teachers.php');
    exit;
}

// ── Handle status toggle ─────────────────────────────
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $tid = (int) $_GET['toggle'];
    $conn->query("UPDATE teachers SET status = IF(status='active','inactive','active') WHERE id = $tid");
    header('Location: teachers.php');
    exit;
}

// ── Search ───────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = "%{$search}%";
    $stmt = $conn->prepare(
        "SELECT * FROM teachers
         WHERE name LIKE ? OR email LIKE ? OR department LIKE ?
         ORDER BY id ASC"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $teachers = $stmt->get_result();
    $stmt->close();
} else {
    $teachers = $conn->query("SELECT * FROM teachers ORDER BY id ASC");
}

include 'header.php';
?>

<div class="container py-4">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#7c3aed,#a855f7);color:#fff;">
            <h4 class="mb-0">
                <i class="bi bi-person-workspace me-2"></i>Teacher Management
            </h4>
            <a href="add_teacher.php" class="btn btn-success px-3">
                <i class="bi bi-person-plus me-1"></i>Add Teacher
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control"
                       placeholder="Search by name, email, or department..."
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($search !== ''): ?>
                    <a href="teachers.php" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="card">
        <div class="card-body p-4">
            <?php if ($teachers->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Hire Date</th>
                                <th>Salary</th>
                                <th>Status</th>
                                <th class="text-center" style="width:240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $teachers->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td>
                                    <span class="badge" style="background:rgba(124,58,237,.12);color:#7c3aed;">
                                        <?= htmlspecialchars($row['department'] ?: 'N/A') ?>
                                    </span>
                                </td>
                                <td><?= $row['hire_date'] ?: 'N/A' ?></td>
                                <td>$<?= number_format($row['salary'] ?? 0, 2) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit_teacher.php?id=<?= $row['id'] ?>"
                                       class="btn btn-edit btn-sm me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="teachers.php?toggle=<?= $row['id'] ?>"
                                       class="btn btn-view btn-sm me-1"
                                       title="Toggle Status">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="teachers.php?delete=<?= $row['id'] ?>"
                                       class="btn btn-delete btn-sm"
                                       onclick="return confirm('Delete this teacher?');">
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
                    <i class="bi bi-person-workspace" style="font-size:3rem;"></i>
                    <h5 class="mt-3">No teachers found.</h5>
                    <a href="add_teacher.php" class="btn btn-primary mt-2">Add your first teacher</a>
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