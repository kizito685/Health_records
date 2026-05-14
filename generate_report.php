<?php
session_start();
require_once "db.php";

// Require Dompdf
require 'vendor/autoload.php';
use Dompdf\Dompdf;

// Protect dashboard
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['lab_technician', 'admin'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

$from_date = $_POST['from_date'] ?? '';
$to_date = $_POST['to_date'] ?? '';
$status = $_POST['status'] ?? '';

// Build query
$query = "SELECT * FROM lab_tests WHERE 1=1";
$params = [];

if ($from_date) {
    $query .= " AND DATE(created_at) >= ?";
    $params[] = $from_date;
}

if ($to_date) {
    $query .= " AND DATE(created_at) <= ?";
    $params[] = $to_date;
}

if ($status) {
    $query .= " AND status = ?";
    $params[] = $status;
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if ($stmt === false) die("Prepare failed: ".$conn->error);

if ($params) {
    // Dynamically bind parameters
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Generate PDF
if (isset($_POST['generate'])) {
    $html = '<h2 style="text-align:center;">Lab Tests Report</h2>';
    $html .= '<table border="1" width="100%" cellspacing="0" cellpadding="5">';
    $html .= '<tr style="background-color:#f2f2f2;"><th>ID</th><th>Patient</th><th>Test Type</th><th>Status</th><th>Requested By</th><th>Completed By</th><th>Date</th></tr>';

    while($row = $result->fetch_assoc()) {
        $html .= '<tr>
            <td>'.$row['id'].'</td>
            <td>'.htmlspecialchars($row['patient_name']).'</td>
            <td>'.htmlspecialchars($row['test_type']).'</td>
            <td>'.$row['status'].'</td>
            <td>'.htmlspecialchars($row['requested_by']).'</td>
            <td>'.htmlspecialchars($row['completed_by']).'</td>
            <td>'.date("d M Y H:i", strtotime($row['created_at'])).'</td>
        </tr>';
    }

    $html .= '</table>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("lab_report_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Lab Report | Health Records System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: linear-gradient(180deg,#0d6efd,#3d8bfd); color: white; padding-top: 20px; }
        .sidebar a { display: flex; align-items: center; gap:10px; color:white; padding:12px 25px; text-decoration:none; font-weight:500; border-radius:8px; margin:5px 10px;}
        .sidebar a:hover, .sidebar .active { background: rgba(255,255,255,0.15);}
        .content { margin-left:260px; padding:30px;}
        .card { border-radius:15px;}
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-3"><i class="bi bi-flask"></i> Lab Dashboard</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="lab_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="add_test.php"><i class="bi bi-plus-circle"></i> Add Test</a>
        <a href="pending_tests.php"><i class="bi bi-hourglass-split"></i> Pending Tests</a>
        <a href="completed_tests.php"><i class="bi bi-check-circle"></i> Completed Tests</a>
        <a href="test_types.php"><i class="bi bi-list-ul"></i> Manage Test Types</a>
        <a href="upload_result.php"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php" class="active"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-file-earmark-pdf"></i> Generate Lab Report</h3>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <div class="card p-4 shadow-sm">
            <h5><i class="bi bi-funnel"></i> Filter & Generate Report</h5>
            <hr>
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="Pending" <?= $status=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="Completed" <?= $status=='Completed'?'selected':'' ?>>Completed</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" name="generate" class="btn btn-primary w-100"><i class="bi bi-file-earmark-pdf"></i> Generate PDF</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
