<?php
session_start();
require_once "db.php";

// ✅ Only Admin Access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// --- Fetch all drugs ---
$query = "SELECT * FROM drugs ORDER BY date_added DESC";
$result = $conn->query($query);

// --- Calculate total inventory value ---
$total_value = 0;
$drugs = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['total_value'] = $row['quantity'] * $row['unit_price'];
        $total_value += $row['total_value'];
        $drugs[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Report | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4 text-primary">📊 Inventory Report (Pharmacist)</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="admin_dashboard.php" class="btn btn-secondary">← Back</a>
        <a href="inventory_report_download.php" class="btn btn-danger">⬇️ Download PDF Report</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Drug Inventory Summary</div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Drug Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Unit Price (Ksh)</th>
                        <th>Total Value (Ksh)</th>
                        <th>Reorder Level</th>
                        <th>Expiry Date</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($drugs) > 0): ?>
                        <?php foreach ($drugs as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['drug_name']) ?></td>
                                <td><?= htmlspecialchars($row['category']) ?></td>
                                <td><?= htmlspecialchars($row['quantity']) ?></td>
                                <td><?= number_format($row['unit_price'], 2) ?></td>
                                <td><strong><?= number_format($row['total_value'], 2) ?></strong></td>
                                <td><?= htmlspecialchars($row['reorder_level']) ?></td>
                                <td><?= htmlspecialchars($row['expiry_date']) ?></td>
                                <td><?= htmlspecialchars($row['date_added']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-muted">No drug records available.</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="5" class="text-end">💰 <strong>Total Inventory Value:</strong></th>
                        <th colspan="4" class="text-start"><strong>Ksh <?= number_format($total_value, 2) ?></strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</body>
</html>
