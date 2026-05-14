<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT v.id, p.name AS patient, v.blood_pressure, v.heart_rate, v.temperature, v.created_at
        FROM vitals v
        JOIN patients p ON v.patient_id = p.id
        ORDER BY v.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vitals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>❤️ Vitals</h2>
    <a href="nurse_dashboard.php" class="btn btn-secondary mb-3">⬅ Back</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Patient</th><th>Blood Pressure</th><th>Heart Rate</th><th>Temperature</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['patient'] ?></td>
                <td><?= $row['blood_pressure'] ?></td>
                <td><?= $row['heart_rate'] ?></td>
                <td><?= $row['temperature'] ?> °C</td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
