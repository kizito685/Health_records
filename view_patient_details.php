<?php
session_start();
require_once "db.php";

// Restrict access to doctors and nurses only
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor', 'nurse'])) {
    header("Location: login.php");
    exit();
}

// Get patient ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div class='alert alert-danger text-center mt-5'>Invalid patient ID.</div>");
}

$patient_id = intval($_GET['id']);

// Fetch patient details
$stmt = $conn->prepare("SELECT id, full_name, gender, age, contact, assigned_doctor, status, admission_date FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if (!$patient) {
    die("<div class='alert alert-warning text-center mt-5'>Patient record not found.</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Patient | Health Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .patient-card {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .patient-header {
            background: linear-gradient(135deg, #0d6efd, #198754);
            color: white;
            padding: 20px;
        }
        .patient-header h3 {
            margin: 0;
        }
        .patient-body {
            padding: 25px;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #212529;
        }
        .status-badge {
            font-size: 0.95rem;
            padding: 8px 14px;
        }
        .btn-actions {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>

<div class="patient-card">
    <div class="patient-header d-flex justify-content-between align-items-center">
        <h3><i class="bi bi-person-vcard"></i> Patient Details</h3>
        <a href="<?= ($_SESSION['user']['role'] === 'doctor') ? 'doctor_dashboard.php' : 'nurse_dashboard.php' ?>" 
           class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="patient-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="info-label">Full Name</p>
                <p class="info-value"><?= htmlspecialchars($patient['full_name']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="info-label">Gender</p>
                <p class="info-value"><?= htmlspecialchars($patient['gender']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="info-label">Age</p>
                <p class="info-value"><?= htmlspecialchars($patient['age']) ?></p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="info-label">Contact</p>
                <p class="info-value"><?= htmlspecialchars($patient['contact']) ?></p>
            </div>
            <div class="col-md-6">
                <p class="info-label">Assigned Doctor</p>
                <p class="info-value"><?= $patient['assigned_doctor'] ? htmlspecialchars($patient['assigned_doctor']) : 'Not Assigned' ?></p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="info-label">Admission Status</p>
                <p>
                    <span class="badge <?= $patient['status'] == 'Admitted' ? 'bg-success' : 'bg-secondary' ?> status-badge">
                        <?= htmlspecialchars($patient['status']) ?>
                    </span>
                </p>
            </div>
            <div class="col-md-6">
                <p class="info-label">Admission Date</p>
                <p class="info-value"><?= htmlspecialchars($patient['admission_date']) ?></p>
            </div>
        </div>
    </div>

    <div class="btn-actions">
        <a href="add_vitals.php?patient_id=<?= $patient['id'] ?>" class="btn btn-outline-success">
            <i class="bi bi-clipboard-plus"></i> Add Vitals
        </a>
        <a href="view_patient_records.php?patient_id=<?= $patient['id'] ?>" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-medical"></i> View Records
        </a>
        <a href="admit_patient.php?id=<?= $patient['id'] ?>" class="btn btn-outline-warning">
            <i class="bi bi-hospital"></i> Admit / Update Status
        </a>
    </div>
</div>

</body>
</html>
