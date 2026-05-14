<?php
session_start();
require_once 'db.php';
require_once 'vendor/autoload.php'; // for Dompdf

use Dompdf\Dompdf;

// Protect page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Check if patient ID is passed
$patient_id = $_GET['id'] ?? null;

// --- If no ID, show patient selection list ---
if (!$patient_id) {
    $patients_sql = "SELECT * FROM patients ORDER BY id ASC";
    $patients_result = $conn->query($patients_sql);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Select Patient</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #f4f6f9; }
            .container { background: #fff; padding: 30px; border-radius: 10px; margin-top: 50px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
            h2 { text-align:center; margin-bottom:30px; color:#343a40; }
            .table th { background-color:#343a40; color:#fff; }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Select a Patient</h2>
            <?php if($patients_result && $patients_result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = $patients_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td>
                                <a href="view_patient_records.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">View Records</a>
                                <a href="download_patient_pdf.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Download PDF</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No patients found.</div>
            <?php endif; ?>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// --- If ID is passed, show that patient’s records ---
$stmt = $conn->prepare("SELECT * FROM patients WHERE id=?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient_result = $stmt->get_result();
$patient = $patient_result->fetch_assoc();

if (!$patient) {
    die("⚠️ Invalid Request: Patient not found.");
}

// Fetch patient records
$records_sql = "SELECT * FROM vitals WHERE patient_id=? ORDER BY recorded_at DESC";
$stmt2 = $conn->prepare($records_sql);
$stmt2->bind_param("i", $patient_id);
$stmt2->execute();
$records_result = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Records - <?= htmlspecialchars($patient['full_name']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background:#f4f6f9; font-family:'Segoe UI',sans-serif; }
    .container { background:#fff; padding:30px; border-radius:12px; margin-top:30px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:20px; }
    .table th { background-color:#343a40; color:#fff; }
    .btn-sm { margin-bottom:3px; }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Patient Records: <?= htmlspecialchars($patient['full_name']) ?></h2>
        <a href="download_patients.php?id=<?= $patient['id'] ?>" class="btn btn-success btn-sm">Download PDF</a>
    </div>

    <div class="card p-3 mb-4">
        <h4>Patient Info</h4>
        <div class="row">
            <div class="col-md-6"><strong>Gender:</strong> <?= htmlspecialchars($patient['gender']) ?></div>
            <div class="col-md-6"><strong>Age:</strong> <?= htmlspecialchars($patient['age']) ?></div>
            <div class="col-md-6"><strong>Contact:</strong> <?= htmlspecialchars($patient['contact']) ?></div>
            <div class="col-md-6"><strong>Assigned Doctor:</strong> <?= htmlspecialchars($patient['assigned_doctor']) ?></div>
            <div class="col-md-6"><strong>Status:</strong> <?= htmlspecialchars($patient['status']) ?></div>
            <div class="col-md-6"><strong>Admission Date:</strong> <?= htmlspecialchars($patient['admission_date']) ?></div>
        </div>
    </div>

    <div class="card p-3">
        <h4>Vitals / Records</h4>
        <?php if($records_result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Temp (°C)</th>
                        <th>BP</th>
                        <th>Pulse</th>
                        <th>Respiration</th>
                        <th>Weight (kg)</th>
                        <th>Recorded By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $records_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['temperature'] ?></td>
                        <td><?= $row['blood_pressure'] ?></td>
                        <td><?= $row['pulse_rate'] ?></td>
                        <td><?= $row['respiration_rate'] ?></td>
                        <td><?= $row['weight'] ?></td>
                        <td><?= htmlspecialchars($row['recorded_by']) ?></td>
                        <td><?= $row['recorded_at'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info text-center">No records found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
