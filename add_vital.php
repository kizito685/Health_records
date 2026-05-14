<?php
session_start();
require_once 'db.php';

// Allow both doctors and nurses
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor', 'nurse'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$recorded_by = $user['name'];
$success = $error = "";

// Fetch all patients for dropdown
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $temperature = $_POST['temperature'];
    $blood_pressure = $_POST['blood_pressure'];
    $pulse_rate = $_POST['pulse_rate'];
    $respiration_rate = $_POST['respiration_rate'];
    $weight = $_POST['weight'];
    $recorded_at = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("INSERT INTO vitals (patient_id, temperature, blood_pressure, pulse_rate, respiration_rate, weight, recorded_by, recorded_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $patient_id, $temperature, $blood_pressure, $pulse_rate, $respiration_rate, $weight, $recorded_by, $recorded_at);

    if ($stmt->execute()) {
        $success = "Vitals recorded successfully.";
    } else {
        $error = "Error recording vitals: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Vitals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: url('https://images.unsplash.com/photo-1588776814546-ec7e531bb4a3?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
}
.overlay {
    background: rgba(0, 0, 0, 0.75);
    min-height: 100vh;
    padding: 40px;
}
.card {
    background-color: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 15px;
    backdrop-filter: blur(10px);
}
label {
    font-weight: 500;
}
.btn-custom {
    background-color: #00d9ff;
    color: #000;
    font-weight: bold;
}
.btn-custom:hover {
    background-color: #00b5d4;
    color: #fff;
}
</style>
</head>
<body>
<div class="overlay d-flex justify-content-center align-items-center">
    <div class="container" style="max-width: 700px;">
        <div class="card p-4 shadow-lg">
            <a href="<?= $user['role'] === 'doctor' ? 'doctor_dashboard.php' : 'nurse_dashboard.php' ?>" class="btn btn-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <h3 class="text-center mb-4"><i class="bi bi-heart-pulse"></i> Record Patient Vitals</h3>

            <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Select Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required>
                        <option value="">-- Choose Patient --</option>
                        <?php while ($p = $patients->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Temperature (°C)</label>
                        <input type="number" step="0.1" name="temperature" class="form-control" placeholder="e.g. 36.8" required>
                    </div>
                    <div class="col-md-6">
                        <label>Blood Pressure (mmHg)</label>
                        <input type="text" name="blood_pressure" class="form-control" placeholder="e.g. 120/80" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Pulse Rate (bpm)</label>
                        <input type="number" name="pulse_rate" class="form-control" placeholder="e.g. 72" required>
                    </div>
                    <div class="col-md-6">
                        <label>Respiration Rate (breaths/min)</label>
                        <input type="number" name="respiration_rate" class="form-control" placeholder="e.g. 18" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Weight (kg)</label>
                    <input type="number" step="0.1" name="weight" class="form-control" placeholder="e.g. 68.5" required>
                </div>

                <div class="mb-3">
                    <label>Recorded By</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($recorded_by) ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Date & Time</label>
                    <input type="text" class="form-control" value="<?= date('Y-m-d H:i:s') ?>" readonly>
                </div>

                <button class="btn btn-custom w-100"><i class="bi bi-save"></i> Save Record</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
