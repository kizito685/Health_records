<?php
session_start();
require_once "db.php";

// Protect lab technician/admin dashboard
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['lab_technician','admin'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Handle Add Test Type
$success = $error = "";
if (isset($_POST['add_test_type'])) {
    $name = trim($_POST['name']);
    if ($name) {
        $stmt = $conn->prepare("INSERT INTO test_types (name, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            $success = "Test type added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Please enter a test type name.";
    }
}

// Handle Delete Test Type
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM test_types WHERE id=$id");
    header("Location: test_types.php");
    exit();
}

// Fetch all test types
$test_types = $conn->query("SELECT * FROM test_types ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Test Types | Health Records System</title>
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
        <a href="test_types.php" class="active"><i class="bi bi-list-ul"></i> Manage Test Types</a>
        <a href="upload_result.php"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-list-ul"></i> Manage Test Types</h3>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Add Test Type Form -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control" placeholder="Enter new test type" required>
                </div>
                <div class="col-md-4 text-end">
                    <button type="submit" name="add_test_type" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Test Type</button>
                </div>
            </form>
        </div>

        <!-- Test Types Table -->
        <div class="card p-4 shadow-sm">
            <h5><i class="bi bi-table"></i> Existing Test Types</h5>
            <hr>
            <?php if($test_types && $test_types->num_rows > 0): ?>
            <div class="table-responsive">
            <table class="table table-hover table-striped align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $test_types->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="test_types.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this test type?')"><i class="bi bi-trash"></i> Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No test types found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
