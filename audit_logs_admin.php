<?php
session_start();
require_once 'db.php';

// Only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch audit logs with user names
$query = "
    SELECT a.id, a.user_id, a.user_role, a.action, a.ip_address, a.created_at,
           COALESCE(p.full_name, u.name, 'Unknown') AS user_name
    FROM audit_logs a
    LEFT JOIN patients p ON a.user_id = p.id AND a.user_role='patient'
    LEFT JOIN users u ON a.user_id = u.id AND a.user_role IN ('doctor','nurse','admin','pharmacist','lab_technician')
    ORDER BY a.created_at DESC
";

$result = $conn->query($query);

if (!$result) {
    die("<div style='color:red; font-weight:bold;'>Database query failed: " . $conn->error . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Audit Logs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
.main { padding: 20px; }
.table-hover tbody tr:hover { background-color: #e9ecef; transition: 0.2s; }
</style>
</head>
<body>

<div class="main">
    <h2 class="mb-4">Audit Logs</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>IP Address</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= ucfirst($row['user_role']) ?></td>
                            <td><?= htmlspecialchars($row['action']) ?></td>
                            <td><?= htmlspecialchars($row['ip_address']) ?></td>
                            <td><?= date("d M Y H:i:s", strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No audit logs found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
