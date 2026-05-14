<?php
require 'db.php';

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'] ?? null;
    $doctor_id = $_POST['doctor_id'] ?? null;
    $diagnosis = $_POST['diagnosis'] ?? '';
    $treatment = $_POST['treatment'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if ($patient_id && $doctor_id && $diagnosis) {
        $stmt = $conn->prepare("INSERT INTO records (patient_id, doctor_id, diagnosis, treatment, notes) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("❌ SQL Prepare Failed: " . $conn->error);
        }
        $stmt->bind_param("iisss", $patient_id, $doctor_id, $diagnosis, $treatment, $notes);

        if ($stmt->execute()) {
            $message = "✅ Record added successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "⚠ Please fill in all required fields.";
    }
}

// Fetch patients & doctors
$patients = $conn->query("SELECT id, name FROM patients");
$doctors = $conn->query("SELECT id, name FROM doctors");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medical Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4>Add Medical Record</h4>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-info"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Select Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required>
                        <option value="">-- Choose Patient --</option>
                        <?php while ($p = $patients->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="doctor_id" class="form-label">Select Doctor</label>
                    <select name="doctor_id" id="doctor_id" class="form-select" required>
                        <option value="">-- Choose Doctor --</option>
                        <?php while ($d = $doctors->fetch_assoc()): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="diagnosis" class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" id="diagnosis" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="treatment" class="form-label">Treatment</label>
                    <textarea name="treatment" id="treatment" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Additional Notes</label>
                    <textarea name="notes" id="notes" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-success">💾 Save Record</button>
                <a href="doctor_dashboard.php" class="btn btn-secondary">⬅ Back</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
