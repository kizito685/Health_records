<?php
session_start();
require_once "db.php";

// ✅ Allow only pharmacist
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pharmacist') {
    header("Location: login.php");
    exit();
}

$message = "";

// --- Handle Add Drug ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_drug'])) {

    $drug_name = trim($_POST['drug_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $reorder_level = intval($_POST['reorder_level'] ?? 0);
    $expiry_date = $_POST['expiry_date'] ?? '';
    $unit_price = floatval($_POST['unit_price'] ?? 0);

    // Validation
    if (
        !empty($drug_name) &&
        !empty($category) &&
        $quantity > 0 &&
        $reorder_level > 0 &&
        !empty($expiry_date) &&
        $unit_price > 0
    ) {
        // Prepare statement (expiry_date is a string)
        $stmt = $conn->prepare(
            "INSERT INTO drugs 
            (drug_name, category, quantity, reorder_level, expiry_date, unit_price, date_added) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())"
        );

        if ($stmt) {
            $stmt->bind_param("ssiids", $drug_name, $category, $quantity, $reorder_level, $expiry_date, $unit_price);

            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">Drug added successfully!</div>';
            } else {
                $message = '<div class="alert alert-danger">Error: ' . $stmt->error . '</div>';
            }

            $stmt->close();
        } else {
            $message = '<div class="alert alert-danger">Prepare failed: ' . $conn->error . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">
            Please fill in all required fields correctly (Quantity, Reorder Level, Unit Price must be greater than 0).
        </div>';
    }
}

// --- Handle Delete Drug ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM drugs WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Drug deleted successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Delete failed: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    } else {
        $message = '<div class="alert alert-danger">Prepare failed: ' . $conn->error . '</div>';
    }
}

// --- Fetch Drugs ---
$result = $conn->query("SELECT * FROM drugs ORDER BY date_added DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Drugs | Pharmacist Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4 text-success">💊 Manage Drugs</h2>

    <!-- Message Alerts -->
    <?php if(!empty($message)) echo $message; ?>

    <!-- Add New Drug Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">Add New Drug</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Drug Name</label>
                    <input type="text" name="drug_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Reorder Level</label>
                    <input type="number" name="reorder_level" class="form-control" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Unit Price (Ksh)</label>
                    <input type="number" step="0.01" name="unit_price" class="form-control" min="0.01" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="add_drug" class="btn btn-success w-100">Add Drug</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Drugs Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Available Drugs</div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Drug Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Reorder Level</th>
                        <th>Unit Price (Ksh)</th>
                        <th>Expiry Date</th>
                        <th>Date Added</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['drug_name']) ?></td>
                                <td><?= htmlspecialchars($row['category']) ?></td>
                                <td><?= htmlspecialchars($row['quantity']) ?></td>
                                <td><?= htmlspecialchars($row['reorder_level']) ?></td>
                                <td><?= number_format($row['unit_price'], 2) ?></td>
                                <td><?= htmlspecialchars($row['expiry_date']) ?></td>
                                <td><?= htmlspecialchars($row['date_added']) ?></td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this drug?')"
                                       class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-muted">No drugs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
