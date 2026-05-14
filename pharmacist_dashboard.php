<?php
session_start();
require_once "db.php";

// Restrict access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pharmacist') {
    header("Location: login.php");
    exit();
}

$pharmacist = $_SESSION['user'];
$search = $_GET['search'] ?? '';

// --- Fetch prescriptions joined with doctors, patients, and nurses ---
$sql = "SELECT pr.*, 
               p.full_name AS patient_name,
               d.name AS doctor_name,
               n.name AS nurse_name
        FROM prescriptions pr
        JOIN patients p ON pr.patient_id = p.id
        JOIN users d ON pr.doctor_id = d.id
        LEFT JOIN users n ON pr.nurse_id = n.id
        WHERE p.full_name LIKE ?
        ORDER BY pr.created_at DESC";

$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9fafb; }
        .sidebar {
            width: 250px; background: #0d6efd; color: white; height: 100vh; position: fixed;
            padding-top: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h4 { text-align: center; margin-bottom: 30px; }
        .sidebar a {
            display: block; color: white; text-decoration: none;
            padding: 12px 20px; border-radius: 8px; margin: 6px 10px;
        }
        .sidebar a:hover, .sidebar a.active { background: #0b5ed7; }
        .main { margin-left: 260px; padding: 20px; }
        .card { border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-sm { border-radius: 8px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>💊 Pharmacist Panel</h4>
        <a href="pharmacist_dashboard.php" class="active">🏠 Dashboard</a>
        <a href="manage_drugs.php">💼 Manage Drugs</a>
        <a href="dispense_drugs.php">🧾 Dispense Drugs</a>
        <a href="inventory_report.php">📊 Inventory Report</a>
        <a href="messages.php">📨 Messages</a>
        <a href="logout.php" class="text-danger">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary">Pharmacist Dashboard</h3>
            <form class="d-flex" method="GET" action="">
                <input type="text" name="search" class="form-control me-2" placeholder="Search patient..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-3">Recent Prescriptions</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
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
                    <tbody>
                        <?php
                        $count = 1;
                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($row['nurse_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['drug_name']) ?></td>
                            <td><?= htmlspecialchars($row['dosage']) ?></td>
                            <td>
                                <span class="badge <?= $row['status'] == 'Dispensed' ? 'bg-success' : 'bg-warning' ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <?php if ($row['status'] !== 'Dispensed'): ?>
                                    <a href="mark_dispensed.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Mark as Dispensed</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Dispensed</button>
                                <?php endif; ?>
                                <a href="view_prescriptions.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">View</a>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                            echo "<tr><td colspan='9' class='text-center text-muted'>No prescriptions found.</td></tr>";
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
