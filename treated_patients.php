<?php
session_start();
require_once 'db.php';

// Allow only doctor
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

$doctor = $_SESSION['user'];
$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";

// Fetch all patients assigned to the logged-in doctor
$sql = "SELECT * FROM patients 
        WHERE assigned_doctor = ? 
        AND (full_name LIKE ? OR contact LIKE ?)
        ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $doctor['name'], $search, $search);
$stmt->execute();
$result = $stmt->get_result();

// Handle admission update
if (isset($_GET['admit_id'])) {
    $admit_id = $_GET['admit_id'];
    $update = $conn->prepare("UPDATE patients SET status='Admitted' WHERE id=?");
    $update->bind_param("i", $admit_id);
    $update->execute();
    header("Location: treated_untreated_patients.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Treated / Untreated Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-center text-primary">👨‍⚕️ Treated / Untreated Patients</h3>

    <!-- Search Bar -->
    <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or contact">
        <button class="btn btn-primary">Search</button>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['gender']) ?></td>
                                <td><?= htmlspecialchars($row['age']) ?></td>
                                <td><?= htmlspecialchars($row['contact']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Admitted'): ?>
                                        <span class="badge bg-success">Admitted</span>
                                    <?php elseif ($row['status'] === 'Not Admitted'): ?>
                                        <span class="badge bg-danger">Not Admitted</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="view_record.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View Record</a>
                                    <?php if ($row['status'] !== 'Admitted'): ?>
                                        <a href="?admit_id=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Admit this patient?');">Admit</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted">No patients found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="doctor_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
