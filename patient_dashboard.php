<?php
session_start();
require_once 'db.php';

// Ensure user is logged in and role is patient
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$patient = $_SESSION['user'];

// Fetch patient records
$appointments = $conn->query("SELECT * FROM appointments WHERE patient_id='{$patient['id']}' ORDER BY date DESC");
$records = $conn->query("SELECT * FROM medical_records WHERE patient_id='{$patient['id']}' ORDER BY created_at DESC");
$vitals = $conn->query("SELECT * FROM vitals WHERE patient_id='{$patient['id']}' ORDER BY recorded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: url('hospital_bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .card {
            margin-bottom: 20px;
        }
        .dashboard-header {
            margin: 20px 0;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="dashboard-header text-center text-white">
        <h2>Welcome, <?= htmlspecialchars($patient['first_name']); ?> <?= htmlspecialchars($patient['last_name']); ?></h2>
        <p>Patient Dashboard</p>
    </div>

    <!-- Top Cards -->
    <div class="row text-white">
        <div class="col-md-3">
            <div class="card bg-primary text-center p-3">
                <i class="fa-solid fa-calendar-check fa-2x"></i>
                <h5 class="mt-2">Appointments</h5>
                <p><?= $appointments->num_rows; ?> upcoming</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-center p-3">
                <i class="fa-solid fa-notes-medical fa-2x"></i>
                <h5 class="mt-2">Medical Records</h5>
                <p><?= $records->num_rows; ?> total</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-center p-3">
                <i class="fa-solid fa-heart-pulse fa-2x"></i>
                <h5 class="mt-2">Vitals</h5>
                <p><?= $vitals->num_rows; ?> recorded</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-center p-3">
                <i class="fa-solid fa-user fa-2x"></i>
                <h5 class="mt-2">Profile</h5>
                <p>Manage your info</p>
            </div>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fa-solid fa-calendar-check"></i> My Appointments
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($appt = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($appt['date']); ?></td>
                        <td><?= htmlspecialchars($appt['doctor_name']); ?></td>
                        <td><?= htmlspecialchars($appt['department']); ?></td>
                        <td><?= htmlspecialchars($appt['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Medical Records -->
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <i class="fa-solid fa-notes-medical"></i> My Medical Records
        </div>
        <div class="card-body">
            <ul class="list-group">
                <?php while ($record = $records->fetch_assoc()): ?>
                    <li class="list-group-item">
                        <strong><?= htmlspecialchars($record['title']); ?>:</strong>
                        <?= htmlspecialchars($record['description']); ?>
                        <span class="text-muted float-end"><?= $record['created_at']; ?></span>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <!-- Vitals -->
    <div class="card mt-4">
        <div class="card-header bg-warning text-white">
            <i class="fa-solid fa-heart-pulse"></i> My Vitals
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Blood Pressure</th>
                    <th>Heart Rate</th>
                    <th>Temperature</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($vital = $vitals->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($vital['recorded_at']); ?></td>
                        <td><?= htmlspecialchars($vital['blood_pressure']); ?></td>
                        <td><?= htmlspecialchars($vital['heart_rate']); ?></td>
                        <td><?= htmlspecialchars($vital['temperature']); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white mt-4 mb-4">
        &copy; <?= date('Y'); ?> Hospital Management System
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
