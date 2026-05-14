<?php
session_start();
require_once 'db.php';

// ✅ Protect access — only doctors and nurses can admit patients
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor', 'nurse'])) {
    header("Location: login.php");
    exit();
}

// ✅ Check if patient ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3>⚠️ Invalid Request: No Patient ID Provided</h3>
            <a href='doctor_dashboard.php' style='color:#007bff;'>← Back to Dashboard</a>
         </div>");
}

$patient_id = intval($_GET['id']);
$message = "";

// ✅ Fetch patient details
$stmt = $conn->prepare("SELECT full_name, status FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if (!$patient) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3>❌ Patient not found.</h3>
            <a href='doctor_dashboard.php' style='color:#007bff;'>← Back</a>
         </div>");
}

// ✅ Handle admission form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = 'Admitted';
    $date = date('Y-m-d H:i:s');

    $update = $conn->prepare("UPDATE patients SET status = ?, admission_date = ? WHERE id = ?");
    $update->bind_param("ssi", $status, $date, $patient_id);

    if ($update->execute()) {
        $message = "<div class='alert alert-success text-center'>✅ Patient successfully admitted on $date.</div>";
        $patient['status'] = $status; // Update current display
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Error admitting patient. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 60px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 600px;
        }
        h3 {
            color: #007bff;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }
        .info {
            background: #f8f9fa;
            padding: 15px;
            border-left: 5px solid #007bff;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h3><i class="bi bi-hospital"></i> Admit Patient</h3>
    
    <?= $message ?>

    <div class="info">
        <p><strong>Full Name:</strong> <?= htmlspecialchars($patient['full_name']) ?></p>
        <p><strong>Current Status:</strong> 
            <span class="badge <?= $patient['status'] === 'Admitted' ? 'bg-success' : 'bg-warning' ?>">
                <?= htmlspecialchars($patient['status']) ?>
            </span>
        </p>
    </div>

    <?php if ($patient['status'] !== 'Admitted'): ?>
        <form method="POST">
            <button type="submit" class="btn btn-primary">✅ Admit Patient</button>
        </form>
    <?php else: ?>
        <div class="alert alert-info text-center">
            🏥 This patient is already admitted.
        </div>
    <?php endif; ?>

    <a href="doctor_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
