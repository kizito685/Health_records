<?php
session_start();
require_once 'db.php';

// Allow only nurse or doctor
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor','nurse'])) {
    header("Location: login.php");
    exit();
}

// User info
$user = $_SESSION['user'];
$user_role = $user['role'];

// --- Pagination & Search ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchTerm = "%$search%";

// --- Count total pending prescriptions ---
$count_sql = "SELECT COUNT(*) AS total 
              FROM prescriptions p
              JOIN patients pt ON p.patient_id = pt.id
              WHERE p.status='Pending' AND pt.full_name LIKE ?";
$stmt_count = $conn->prepare($count_sql);
if(!$stmt_count) { die("Count prepare failed: " . $conn->error); }
$stmt_count->bind_param("s", $searchTerm);
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// --- Fetch pending prescriptions ---
$sql = "SELECT p.id, p.patient_id, pt.full_name AS patient_name, p.doctor_id, p.nurse_id, p.drug_name, p.dosage, p.status, p.created_at
        FROM prescriptions p
        JOIN patients pt ON p.patient_id = pt.id
        WHERE p.status='Pending' AND pt.full_name LIKE ?
        ORDER BY p.created_at DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
if(!$stmt) { die("Fetch prepare failed: " . $conn->error); }
$stmt->bind_param("sii", $searchTerm, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Prescriptions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
.navbar { background: linear-gradient(90deg,#007bff,#00b4d8); padding:1rem 2rem; }
.navbar-brand { font-weight:700; color:#fff !important; }
.table th { background-color:#007bff; color:white; }
.table-hover tbody tr:hover { background-color:#eaf3ff; transition:0.3s; }
.pagination .page-link { color:#007bff; }
.pagination .active .page-link { background-color:#007bff; border:none; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand">💊 Pending Prescriptions</a>
    <div class="ms-auto">
        <a href="<?= $user_role ?>_dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Search -->
    <form class="d-flex mb-4" method="GET">
        <input type="search" class="form-control me-2" name="search" placeholder="Search by patient name..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Pending Prescriptions
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor ID</th>
                        <th>Nurse ID</th>
                        <th>Drug</th>
                        <th>Dosage</th>
                        <th>Date Created</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['doctor_id']) ?></td>
                            <td><?= htmlspecialchars($row['nurse_id']) ?></td>
                            <td><?= htmlspecialchars($row['drug_name']) ?></td>
                            <td><?= htmlspecialchars($row['dosage']) ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $row['status'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center text-muted">No pending prescriptions found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for($i=1; $i<=$total_pages; $i++): ?>
                    <li class="page-item <?= $i==$page?'active':'' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

</body>
</html>
