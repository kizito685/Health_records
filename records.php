<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT r.id, p.name AS patient, d.name AS doctor, r.notes, r.created_at
        FROM records r
        JOIN patients p ON r.patient_id = p.id
        JOIN doctors d ON r.doctor_id = d.id
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>📋 Records</h2>
    <a href="nurse_dashboard.php" class="btn btn-secondary mb-3">⬅ Back</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Patient</th><th>Doctor</th><th>Notes</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['patient'] ?></td>
                <td><?= $row['doctor'] ?></td>
                <td><?= $row['notes'] ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
