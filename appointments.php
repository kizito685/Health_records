<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.status
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        ORDER BY a.appointment_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>📅 Appointments</h2>
    <a href="nurse_dashboard.php" class="btn btn-secondary mb-3">⬅ Back</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['patient'] ?></td>
                <td><?= $row['doctor'] ?></td>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
