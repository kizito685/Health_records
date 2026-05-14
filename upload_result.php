<?php
session_start();
require_once "db.php";

// Protect lab technician dashboard
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$success = $error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_id = intval($_POST['test_id']);
    
    // Handle file upload
    if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === 0) {
        $allowed = ['pdf','jpg','jpeg','png','doc','docx'];
        $filename = $_FILES['result_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = "results/".time()."_".$filename;
            if (!is_dir("results")) mkdir("results", 0777, true);

            if (move_uploaded_file($_FILES['result_file']['tmp_name'], $new_filename)) {
                // Update lab_tests table
                $stmt = $conn->prepare("UPDATE lab_tests SET status='Completed', result_file=?, completed_by=?, completed_at=NOW() WHERE id=?");
                if (!$stmt) die("Prepare failed: ".$conn->error);
                $stmt->bind_param("ssi", $new_filename, $user['name'], $test_id);
                if ($stmt->execute()) {
                    $success = "Result uploaded successfully!";
                } else {
                    $error = "Database error: ".$stmt->error;
                }
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Allowed: ".implode(", ", $allowed);
        }
    } else {
        $error = "Please select a file to upload.";
    }
}

// Fetch pending tests
$pending_tests = $conn->query("SELECT * FROM lab_tests WHERE status='Pending' ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Test Results | Health Records System</title>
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
        <a href="upload_result.php" class="active"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-upload"></i> Upload Test Results</h3>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card p-4 shadow-sm">
            <h5><i class="bi bi-hourglass-split"></i> Pending Tests</h5>
            <hr>
            <?php if($pending_tests && $pending_tests->num_rows > 0): ?>
                <table class="table table-hover table-striped align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Test Type</th>
                            <th>Requested By</th>
                            <th>Date Requested</th>
                            <th>Upload Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $pending_tests->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td><?= htmlspecialchars($row['test_type']) ?></td>
                                <td><?= htmlspecialchars($row['requested_by']) ?></td>
                                <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                                <td>
                                    <form method="POST" enctype="multipart/form-data" class="d-flex gap-2 justify-content-center">
                                        <input type="hidden" name="test_id" value="<?= $row['id'] ?>">
                                        <input type="file" name="result_file" class="form-control form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-upload"></i> Upload</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info text-center">No pending lab tests found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
