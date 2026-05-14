<?php
session_start();
require_once "db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM lab_tests WHERE status='Pending' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Tests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container bg-white p-4 rounded shadow">
    <h4><i class="bi bi-hourglass-split"></i> Pending Lab Tests</h4>
    <hr>
    <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr><th>ID</th><th>Patient</th><th>Test</th><th>Requested By</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['test_type']) ?></td>
                <td><?= htmlspecialchars($row['requested_by']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><a href="upload_result.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Upload Result</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?><div class="alert alert-info text-center">No pending tests.</div><?php endif; ?>
</div>
</body>
</html>
