<?php
session_start();
require_once "db.php";

// Protect lab technician dashboard
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Fetch completed tests with uploaded results
$completed_tests = $conn->query("SELECT * FROM lab_tests WHERE status='Completed' ORDER BY completed_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Results | Health Records System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background: linear-gradient(180deg,#0d6efd,#3d8bfd);
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 10px;
        }
        .sidebar a:hover, .sidebar .active {
            background: rgba(255,255,255,0.15);
        }
        .content { margin-left: 260px; padding: 30px; }
        .card { border-radius: 15px; }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-3"><i class="bi bi-flask"></i> Lab Dashboard</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="lab_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="add_test.php"><i class="bi bi-plus-circle"></i> Add Test</a>
        <a href="pending_tests.php"><i class="bi bi-hourglass-split"></i> Pending Tests</a>
        <a href="completed_tests.php"><i class="bi bi-check-circle"></i> Completed Tests</a>
        <a href="test_types.php"><i class="bi bi-list-ul"></i> Manage Test Types</a>
        <a href="upload_result.php"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php" class="active"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-eye"></i> View Lab Results</h3>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <div class="card p-4 shadow-sm">
            <h5><i class="bi bi-table"></i> Completed Tests with Results</h5>
            <hr>
            <?php if($completed_tests && $completed_tests->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Test Type</th>
                                <th>Completed By</th>
                                <th>Completed At</th>
                                <th>Result File</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $completed_tests->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                    <td><?= htmlspecialchars($row['test_type']) ?></td>
                                    <td><?= htmlspecialchars($row['completed_by']) ?></td>
                                    <td><?= date("d M Y H:i", strtotime($row['completed_at'])) ?></td>
                                    <td>
                                        <?php if(!empty($row['result_file']) && file_exists($row['result_file'])): ?>
                                            <a href="<?= htmlspecialchars($row['result_file']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="bi bi-file-earmark-text"></i> View/Download
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">No file</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No completed test results found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
