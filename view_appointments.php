<?php
session_start();
require_once "db.php";

// Protect nurse access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Fetch all appointments (joined with patient + doctor names)
$query = "
    SELECT 
        a.id, 
        p.full_name AS patient_name, 
        u.name AS doctor_name, 
        a.appointment_date, 
        a.status
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.id
    LEFT JOIN users u ON a.doctor_id = u.id
    ORDER BY a.appointment_date DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nurse - View All Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1588776814546-3e8e40b9d9f6?auto=format&fit=crop&w=1500&q=80') 
                no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            background: rgba(255, 255, 255, 0.93);
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            margin-bottom: 20px;
        }
        h3 {
            color: #0d6efd;
            font-weight: 600;
        }
        .table th {
            background-color: #0d6efd;
            color: white;
        }
        .btn-back {
            margin-top: 10px;
        }
        .badge {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card p-4">
        <h3 class="mb-3"><i class="fa-solid fa-calendar-check"></i> All Booked Appointments</h3>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient Name</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $count++; ?></td>
                                <td><?= htmlspecialchars($row['patient_name']); ?></td>
                                <td><?= htmlspecialchars($row['doctor_name'] ?? '—'); ?></td>
                                <td><?= date("d M Y, h:i A", strtotime($row['appointment_date'])); ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Scheduled'): ?>
                                        <span class="badge bg-info"><?= $row['status']; ?></span>
                                    <?php elseif ($row['status'] === 'Completed'): ?>
                                        <span class="badge bg-success"><?= $row['status']; ?></span>
                                    <?php elseif ($row['status'] === 'Cancelled'): ?>
                                        <span class="badge bg-danger"><?= $row['status']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= $row['status'] ?? 'Pending'; ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fa-solid fa-info-circle"></i> No appointments have been booked yet.
            </div>
        <?php endif; ?>

        <a href="nurse_dashboard.php" class="btn btn-primary btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>
</body>
</html>
