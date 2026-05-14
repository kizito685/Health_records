<?php
session_start();
require_once 'db.php';

// Allow only nurse
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Fetch tasks assigned to this nurse
$stmt = $conn->prepare("SELECT * FROM nurse_tasks WHERE nurse_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$tasks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Update task status
if (isset($_GET['complete_id'])) {
    $task_id = (int)$_GET['complete_id'];
    $stmt = $conn->prepare("UPDATE nurse_tasks SET status='Completed', updated_at=NOW() WHERE id=? AND nurse_id=?");
    $stmt->bind_param("ii", $task_id, $user['id']);
    $stmt->execute();
    header("Location: nurse_tasks.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Nurse Tasks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background:#f4f6f9; }
.navbar { background:#0d6efd; color:#fff; }
.table-hover tbody tr:hover { background:#eaf3ff; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg p-3">
    <a class="navbar-brand">🩺 My Tasks</a>
    <div class="ms-auto">
        <span class="text-white me-3"><?= htmlspecialchars($user['name']) ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Assigned Tasks</h3>
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($tasks): ?>
                    <?php foreach($tasks as $task): ?>
                        <tr>
                            <td><?= $task['id'] ?></td>
                            <td><?= htmlspecialchars($task['task_description']) ?></td>
                            <td>
                                <span class="badge <?= $task['status']=='Pending'?'bg-warning text-dark':'bg-success' ?>">
                                    <?= $task['status'] ?>
                                </span>
                            </td>
                            <td><?= $task['created_at'] ?></td>
                            <td><?= $task['updated_at'] ?? '-' ?></td>
                            <td>
                                <?php if($task['status']=='Pending'): ?>
                                    <a href="?complete_id=<?= $task['id'] ?>" class="btn btn-sm btn-success"
                                       onclick="return confirm('Mark this task as completed?');">
                                        Complete
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Done</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">No tasks assigned.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
