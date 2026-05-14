<?php
session_start();
require_once "db.php";

// Allow only pharmacist
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pharmacist') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// --- Mark as Dispensed ---
if (isset($_GET['dispense'])) {
    $id = intval($_GET['dispense']);
    $stmt = $conn->prepare("UPDATE prescriptions SET status='Dispensed' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// --- Fetch Prescriptions ---
$sql = "
    SELECT p.id, p.patient_id, p.doctor_id, p.nurse_id, p.drug_name, p.dosage, p.status, p.created_at,
           pa.full_name AS patient_name,
           d.name AS doctor_name,
           n.name AS nurse_name
    FROM prescriptions p
    LEFT JOIN patients pa ON p.patient_id = pa.id
    LEFT JOIN users d ON p.doctor_id = d.id
    LEFT JOIN users n ON p.nurse_id = n.id
    ORDER BY p.created_at DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dispense Drugs | Pharmacist Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .badge-pending { background-color: #ffc107; }
        .badge-done { background-color: #28a745; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">

    <h2 class="text-center text-success mb-4">💊 Dispense Drugs</h2>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            Prescription Records
        </div>
        <div class="card-body">
            <input type="text" id="search" class="form-control mb-3" placeholder="Search patient, doctor, or drug...">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Nurse</th>
                            <th>Drug</th>
                            <th>Dosage</th>
                            <th>Status</th>
                            <th>Prescribed On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['patient_name'] ?? 'Unknown') ?></td>
                                    <td><?= htmlspecialchars($row['doctor_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nurse_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['drug_name']) ?></td>
                                    <td><?= htmlspecialchars($row['dosage']) ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'Pending'): ?>
                                            <span class="badge badge-pending">Pending</span>
                                        <?php else: ?>
                                            <span class="badge badge-done">Dispensed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'Pending'): ?>
                                            <a href="?dispense=<?= $row['id'] ?>" class="btn btn-sm btn-success"
                                               onclick="return confirm('Mark this drug as dispensed?')">Dispense</a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Done</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9" class="text-muted">No prescriptions found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Simple Search Script -->
<script>
document.getElementById('search').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('#table-body tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>

</body>
</html>
