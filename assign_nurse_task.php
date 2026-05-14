<?php
session_start();
require_once 'db.php';

// Allow only admin or doctor
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin','doctor'])) {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle task assignment
if($_SERVER['REQUEST_METHOD']=='POST') {
    $nurse_id = $_POST['nurse_id'];
    $desc = trim($_POST['task_description']);

    if($nurse_id && $desc) {
        $stmt = $conn->prepare("INSERT INTO nurse_tasks (nurse_id, task_description, status, created_at) VALUES (?, ?, 'Pending', NOW())");
        $stmt->bind_param("is", $nurse_id, $desc);
        $stmt->execute();
        $message = "Task assigned successfully!";
        $stmt->close();
    } else {
        $message = "Please select a nurse and enter a description.";
    }
}

// Fetch nurses for dropdown
$nurses = $conn->query("SELECT id, name FROM users WHERE role='nurse' ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// Fetch all tasks
$tasks = $conn->query("SELECT nt.*, u.name AS nurse_name FROM nurse_tasks nt LEFT JOIN users u ON nt.nurse_id=u.id ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Nurse Tasks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; }
.navbar { background:#007bff; color:#fff; }
.table-hover tbody tr:hover { background:#eaf3ff; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg p-3">
    <a class="navbar-brand">📝 Nurse Tasks Management</a>
    <div class="ms-auto">
        <a href="doctor_dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card p-4 mb-4">
        <?php if($message): ?><div class="alert alert-info"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <h5>Assign New Task</h5>
        <form method="POST">
            <div class="mb-3">
                <label for="nurse_id" class="form-label">Select Nurse</label>
                <select name="nurse_id" id="nurse_id" class="form-select" required>
                    <option value="">-- Select Nurse --</option>
                    <?php foreach($nurses as $n): ?>
                        <option value="<?= $n['id'] ?>"><?= htmlspecialchars($n['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="task_description" class="form-label">Task Description</label>
                <textarea name="task_description" id="task_description" class="form-control" rows="3" required></textarea>
            </div>
            <button class="btn btn-primary">Assign Task</button>
        </form>
    </div>

    <div class="card p-3">
        <h5>All Nurse Tasks</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Nurse</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($tasks): ?>
                        <?php foreach($tasks as $t): ?>
                            <tr>
                                <td><?= $t['id'] ?></td>
                                <td><?= htmlspecialchars($t['nurse_name']) ?></td>
                                <td><?= htmlspecialchars($t['task_description']) ?></td>
                                <td>
                                    <span class="badge <?= $t['status']=='Pending'?'bg-warning text-dark':'bg-success' ?>">
                                        <?= $t['status'] ?>
                                    </span>
                                </td>
                                <td><?= $t['created_at'] ?></td>
                                <td><?= $t['updated_at'] ?? '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No tasks found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
