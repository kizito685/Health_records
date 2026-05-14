<?php
session_start();
require_once 'db.php';

// Protect nurse access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$search = "";
$patients = $doctors = $nurses = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search = trim($_POST['search']);

    if (!empty($search)) {
        // Search Patients
        $stmt = $conn->prepare("SELECT * FROM patients WHERE full_name LIKE ? OR id LIKE ?");
        $like = "%" . $search . "%";
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $patients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Search Doctors
        $stmt = $conn->prepare("SELECT * FROM users WHERE role = 'doctor' AND (name LIKE ? OR id LIKE ?)");
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $doctors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Search Nurses
        $stmt = $conn->prepare("SELECT * FROM users WHERE role = 'nurse' AND (name LIKE ? OR id LIKE ?)");
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $nurses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            margin-top: 40px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #198754;
            color: white;
            font-weight: bold;
        }
        .btn-back {
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center text-success mb-4">🔍 Search Hospital Records</h2>

    <form method="POST" class="d-flex justify-content-center mb-4">
        <input type="text" name="search" class="form-control w-50 me-2" placeholder="Enter Patient, Doctor, or Nurse name/ID" value="<?= htmlspecialchars($search) ?>" required>
        <button type="submit" class="btn btn-success">Search</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($patients) && empty($doctors) && empty($nurses)) : ?>
        <div class="alert alert-warning text-center">No records found for <strong><?= htmlspecialchars($search) ?></strong>.</div>
    <?php endif; ?>

    <?php if (!empty($patients)) : ?>
        <div class="card">
            <div class="card-header">🧍 Patient Records</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Contact</th>
                            <th>Doctor</th>
                            <th>Status</th>
                            <th>Admission Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['id']) ?></td>
                            <td><?= htmlspecialchars($p['full_name']) ?></td>
                            <td><?= htmlspecialchars($p['gender']) ?></td>
                            <td><?= htmlspecialchars($p['age']) ?></td>
                            <td><?= htmlspecialchars($p['contact']) ?></td>
                            <td><?= htmlspecialchars($p['assigned_doctor']) ?></td>
                            <td><?= htmlspecialchars($p['status']) ?></td>
                            <td><?= htmlspecialchars($p['admission_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($doctors)) : ?>
        <div class="card">
            <div class="card-header">👨‍⚕️ Doctor Records</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($doctors as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['id']) ?></td>
                            <td><?= htmlspecialchars($d['name']) ?></td>
                            <td><?= htmlspecialchars($d['email']) ?></td>
                            <td><?= htmlspecialchars($d['department'] ?? 'N/A') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($nurses)) : ?>
        <div class="card">
            <div class="card-header">👩‍⚕️ Nurse Records</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nurses as $n): ?>
                        <tr>
                            <td><?= htmlspecialchars($n['id']) ?></td>
                            <td><?= htmlspecialchars($n['name']) ?></td>
                            <td><?= htmlspecialchars($n['email']) ?></td>
                            <td><?= htmlspecialchars($n['department'] ?? 'N/A') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <a href="nurse_dashboard.php" class="btn btn-secondary btn-back">⬅ Back to Dashboard</a>
</div>
</body>
</html>
