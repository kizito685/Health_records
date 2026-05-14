<?php
session_start();
require_once "db.php";

// Allow pharmacist or admin
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['pharmacist', 'admin'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// --- Fetch all drugs ---
$sql = "SELECT id, drug_name, category, quantity, reorder_level, expiry_date, unit_price, date_added 
        FROM drugs ORDER BY drug_name ASC";
$result = $conn->query($sql);

// --- Calculate totals ---
$total_drugs = 0;
$total_stock_value = 0;
while ($row = $result->fetch_assoc()) {
    $total_drugs++;
    $total_stock_value += ($row['quantity'] * $row['unit_price']);
    $drugs[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Report | Pharmacy System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 15px; }
        .badge-low { background-color: #dc3545; }
        .badge-ok { background-color: #198754; }
        .badge-expired { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-success">📦 Inventory Report</h3>
        <div>
            <a href="pharmacist_dashboard.php" class="btn btn-outline-secondary me-2">← Back</a>
            <button class="btn btn-primary" onclick="window.print()">🖨️ Print / Export</button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Drugs</h5>
                    <h2 class="fw-bold text-success"><?= number_format($total_drugs) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Stock Value</h5>
                    <h2 class="fw-bold text-primary">Ksh <?= number_format($total_stock_value, 2) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <strong>Drug Inventory Details</strong>
        </div>
        <div class="card-body">
            <input type="text" id="search" class="form-control mb-3" placeholder="Search drug or category...">

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Drug Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Reorder Level</th>
                            <th>Expiry Date</th>
                            <th>Unit Price (Ksh)</th>
                            <th>Total Value (Ksh)</th>
                            <th>Status</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (!empty($drugs)): ?>
                            <?php foreach ($drugs as $row): 
                                $status = '';
                                $badge = '';

                                // Determine expiry and stock status
                                $is_expired = (strtotime($row['expiry_date']) < time());
                                if ($is_expired) {
                                    $status = "Expired";
                                    $badge = "badge-expired";
                                } elseif ($row['quantity'] <= $row['reorder_level']) {
                                    $status = "Low Stock";
                                    $badge = "badge-low";
                                } else {
                                    $status = "In Stock";
                                    $badge = "badge-ok";
                                }
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['drug_name']) ?></td>
                                <td><?= htmlspecialchars($row['category'] ?? '-') ?></td>
                                <td><?= $row['quantity'] ?></td>
                                <td><?= $row['reorder_level'] ?></td>
                                <td><?= htmlspecialchars($row['expiry_date']) ?></td>
                                <td><?= number_format($row['unit_price'], 2) ?></td>
                                <td><?= number_format($row['quantity'] * $row['unit_price'], 2) ?></td>
                                <td><span class="badge <?= $badge ?>"><?= $status ?></span></td>
                                <td><?= htmlspecialchars($row['date_added']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="text-muted">No drugs found in inventory.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Live Search -->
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
