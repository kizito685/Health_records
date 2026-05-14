<?php
session_start();
require_once 'db.php';

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all pending lab tests
$query = "SELECT lt.id, lt.patient_name, lt.test_type, lt.test_results, lt.requested_by, lt.status, lt.created_at,
                 lt.result_file, lt.completed_by, lt.completed_at
          FROM lab_tests lt
          WHERE lt.status='pending'
          ORDER BY lt.created_at DESC";

$result = $conn->query($query);

if (!$result) {
    die("<div style='color:red; font-weight:bold;'>Database query failed: " . $conn->error . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Lab Tests - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
.main { padding: 20px; }
.table-hover tbody tr:hover { background-color: #e9ecef; transition: 0.2s; }
.badge-status.pending { background-color: #ffc107; color: #212529; }
</style>
</head>
<body>

<div class="main">
    <h2 class="mb-4">Pending Lab Tests</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Test Type</th>
                    <th>Requested By</th>
                    <th>Status</th>
                    <th>Requested At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['test_type']) ?></td>
                            <td><?= htmlspecialchars($row['requested_by']) ?></td>
                            <td><span class="badge badge-status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                            <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="lab_test_actions.php?action=mark_done&id=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Mark this test as completed?')"><i class="fa fa-check"></i></a>
                                <a href="lab_test_actions.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this test?')"><i class="fa fa-trash"></i></a>
                                <?php if(!empty($row['result_file'])): ?>
                                    <a href="<?= htmlspecialchars($row['result_file']) ?>" target="_blank" class="btn btn-info btn-sm"><i class="fa fa-file-pdf"></i> View</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No pending lab tests.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
