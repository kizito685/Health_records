<?php
session_start();
require_once "db.php";

// Restrict access to pharmacist
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pharmacist') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Fetch prescriptions from database
$sql = "SELECT p.id, p.patient_id, p.doctor_id, p.nurse_id, p.drug_name, p.dosage, p.status, p.created_at,
        d.name AS doctor_name, n.name AS nurse_name
        FROM prescriptions p
        LEFT JOIN users d ON p.doctor_id = d.id
        LEFT JOIN users n ON p.nurse_id = n.id
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Prescriptions | Pharmacist Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4 text-success">💊 Pharmacist - View Prescriptions</h2>

    <div class="card shadow-lg p-3 mb-5 bg-white rounded">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Patient ID</th>
                        <th>Doctor</th>
                        <th>Nurse</th>
                        <th>Drug Name</th>
                        <th>Dosage</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['patient_id']) ?></td>
                                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                                <td><?= htmlspecialchars($row['nurse_name']) ?></td>
                                <td><?= htmlspecialchars($row['drug_name']) ?></td>
                                <td><?= htmlspecialchars($row['dosage']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Dispensed'): ?>
                                        <span class="badge bg-success">Dispensed</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <?php if ($row['status'] !== 'Dispensed'): ?>
                                        <form method="POST" action="mark_dispensed.php" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Mark as Dispensed
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Dispensed</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-muted">No prescriptions available.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
