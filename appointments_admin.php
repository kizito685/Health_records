<?php
session_start();
require_once 'db.php';

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch appointments with patient and doctor names
$query = "
    SELECT a.id, a.patient_id, a.doctor_id, a.appointment_date, a.status,
           p.full_name AS patient_name,
           d.name AS doctor_name
    FROM appointments a
    LEFT JOIN patients p ON a.patient_id = p.id
    LEFT JOIN users d ON a.doctor_id = d.id
    ORDER BY a.appointment_date ASC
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
<title>Appointments - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
.main { padding: 20px; }
.table-hover tbody tr:hover { background-color: #e9ecef; transition: 0.2s; }
.badge-pending { background-color: #ffc107; color: #212529; }
.badge-completed { background-color: #28a745; }
.badge-cancelled { background-color: #dc3545; }
</style>
</head>
<body>

<div class="main">
    <h2 class="mb-4">Appointments</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Appointment Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php 
                            $statusClass = match($row['status']) {
                                'pending' => 'badge-pending',
                                'completed' => 'badge-completed',
                                'cancelled' => 'badge-cancelled',
                                default => 'badge-secondary',
                            };
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($row['doctor_name'] ?? 'N/A') ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['appointment_date'])) ?></td>
                            <td><span class="badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span></td>
                            <td>
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="appointment_actions.php?action=complete&id=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Mark as completed?')"><i class="fa fa-check"></i></a>
                                    <a href="appointment_actions.php?action=cancel&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel appointment?')"><i class="fa fa-ban"></i></a>
                                <?php endif; ?>
                                <a href="appointment_actions.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm" onclick="return confirm('Delete appointment?')"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
