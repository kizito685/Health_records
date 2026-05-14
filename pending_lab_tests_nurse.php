<?php
session_start();
require_once 'db.php';

// ✅ Restrict access to nurses only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$nurse_name = $_SESSION['user']['name'];

// --- Pagination & Search ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchTerm = "%$search%";

// --- Count total pending lab tests assigned to this nurse ---
$count_sql = "SELECT COUNT(*) AS total 
              FROM lab_tests 
              WHERE status='Pending' AND patient_name LIKE ?"; // optionally AND assigned_nurse=?
$stmt_count = $conn->prepare($count_sql);
if (!$stmt_count) { die("Count prepare failed: " . $conn->error); }
$stmt_count->bind_param("s", $searchTerm);
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// --- Fetch pending lab tests ---
$sql = "SELECT id, patient_name, test_type, requested_by, status, created_at, completed_by, completed_at
        FROM lab_tests
        WHERE status='Pending' AND patient_name LIKE ?
        ORDER BY created_at DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
if (!$stmt) { die("Fetch prepare failed: " . $conn->error); }
$stmt->bind_param("sii", $searchTerm, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Lab Tests | Nurse Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
.navbar { background: linear-gradient(90deg,#0d6efd,#00b4d8); padding:1rem 2rem; }
.navbar-brand { font-weight:700; color:#fff !important; }
.table th { background-color:#0d6efd; color:white; }
.table-hover tbody tr:hover { background-color:#eaf3ff; transition:0.3s; }
.pagination .page-link { color:#0d6efd; }
.pagination .active .page-link { background-color:#0d6efd; border:none; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand">🩺 Pending Lab Tests</a>
    <div class="ms-auto">
        <a href="nurse_dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <!-- Search -->
    <form class="d-flex mb-4" method="GET">
        <input type="search" class="form-control me-2" name="search" placeholder="Search by patient name..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <!-- Pending Lab Tests Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Pending Lab Tests
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Test Type</th>
                        <th>Requested By</th>
                        <th>Date Requested</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['test_type']) ?></td>
                            <td><?= htmlspecialchars($row['requested_by']) ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $row['status'] ?></span></td>
                            <td>
                                <a href="upload_result.php?lab_id=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="fa-solid fa-upload"></i> Upload Result
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted">No pending lab tests found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

</body>
</html>
