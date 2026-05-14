<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$success = $error = "";

// Fetch doctors
$doctors = $conn->query("SELECT id, name, specialization FROM users WHERE role='doctor'");

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];

    $doctor = $conn->query("SELECT name FROM users WHERE id='$doctor_id'")->fetch_assoc();
    $doctor_name = $doctor['name'] ?? '';

    $sql = "UPDATE patients SET assigned_doctor=?, status='Under Treatment' WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $doctor_name, $patient_id);

    if ($stmt->execute()) {
        $success = "Doctor assigned successfully.";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Fetch patients
$patients = $conn->query("SELECT id, full_name FROM patients WHERE status!='Discharged'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Doctor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #15232d; color: #fff; }
.card { background-color: #1b2838; border-radius: 15px; }
.btn-custom { background-color: #00d9ff; color: #000; font-weight: bold; }
.btn-custom:hover { background-color: #00b5d4; color: #fff; }
</style>
</head>
<body class="p-5">
<div class="container">
    <a href="nurse_dashboard.php" class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <div class="card p-4">
        <h3 class="text-center mb-4"><i class="fa-solid fa-user-md"></i> Assign Doctor to Patient</h3>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Patient</label>
                <select name="patient_id" class="form-select" required>
                    <option value="">Select Patient</option>
                    <?php while ($p = $patients->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Doctor</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">Select Doctor</option>
                    <?php while ($d = $doctors->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['specialization']) ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button class="btn btn-custom w-100">Assign Doctor</button>
        </form>
    </div>
</div>
</body>
</html>
