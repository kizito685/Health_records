<?php
session_start();
require_once "db.php";

// Protect lab technician dashboard
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Handle form submission
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = intval($_POST['patient_id']);
    $test_type = trim($_POST['test_type']);
    $status = 'Pending';
    $requested_by = $user['name'];

    // Get patient name from patients table
    $patient_query = $conn->query("SELECT full_name FROM patients WHERE id = $patient_id LIMIT 1");
    if ($patient_query && $patient_query->num_rows > 0) {
        $patient_name = $patient_query->fetch_assoc()['full_name'];

        if ($test_type) {
            $stmt = $conn->prepare("INSERT INTO lab_tests (patient_name, test_type, status, requested_by, created_at) VALUES (?, ?, ?, ?, NOW())");
            if (!$stmt) die("Prepare failed: " . $conn->error);
            $stmt->bind_param("ssss", $patient_name, $test_type, $status, $requested_by);
            if ($stmt->execute()) {
                $success = "Lab test added successfully for $patient_name!";
            } else {
                $error = "Error: " . $stmt->error;
            }
        } else {
            $error = "Please select a test type.";
        }
    } else {
        $error = "Invalid patient selected.";
    }
}

// Fetch test types for dropdown
$test_types = $conn->query("SELECT * FROM test_types ORDER BY name ASC");

// Fetch patients for dropdown
$patients = $conn->query("SELECT * FROM patients ORDER BY full_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Lab Test | Health Records System</title>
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
        .content {
            margin-left: 260px;
            padding: 30px;
        }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-3"><i class="bi bi-flask"></i> Lab Dashboard</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="lab_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="add_test.php" class="active"><i class="bi bi-plus-circle"></i> Add Test</a>
        <a href="pending_tests.php"><i class="bi bi-hourglass-split"></i> Pending Tests</a>
        <a href="completed_tests.php"><i class="bi bi-check-circle"></i> Completed Tests</a>
        <a href="test_types.php"><i class="bi bi-list-ul"></i> Manage Test Types</a>
        <a href="upload_result.php"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-plus-circle"></i> Add New Lab Test</h3>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card p-4 shadow-sm">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="patient_id" class="form-label">Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required>
                        <option value="">-- Select Patient --</option>
                        <?php while($p = $patients->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="test_type" class="form-label">Test Type</label>
                    <select name="test_type" id="test_type" class="form-select" required>
                        <option value="">-- Select Test Type --</option>
                        <?php while($row = $test_types->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['name']) ?>"><?= htmlspecialchars($row['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Add Test</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
