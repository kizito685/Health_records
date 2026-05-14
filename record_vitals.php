<?php
session_start();
require_once 'db.php';

// ✅ Restrict access — only nurses allowed
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$nurse = $_SESSION['user'];
$success = $error = "";

/* 🧠 SMART PATIENT FETCHING
   This automatically detects which name column exists (name, full_name, or patient_name)
*/
$patients = null;
$columns = $conn->query("SHOW COLUMNS FROM patients");
$col_names = [];
while ($col = $columns->fetch_assoc()) {
    $col_names[] = $col['Field'];
}

if (in_array('name', $col_names)) {
    $patients = $conn->query("SELECT id, name AS patient_name FROM patients ORDER BY name ASC");
} elseif (in_array('full_name', $col_names)) {
    $patients = $conn->query("SELECT id, full_name AS patient_name FROM patients ORDER BY full_name ASC");
} elseif (in_array('patient_name', $col_names)) {
    $patients = $conn->query("SELECT id, patient_name AS patient_name FROM patients ORDER BY patient_name ASC");
} else {
    die("<div style='margin:30px;color:red;font-weight:bold;'>⚠️ No valid patient name column found. Please ensure your 'patients' table has 'name', 'full_name', or 'patient_name'.</div>");
}

/* 🩺 SAVE VITALS DATA */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $temperature = $_POST['temperature'] ?? '';
    $blood_pressure = $_POST['blood_pressure'] ?? '';
    $pulse_rate = $_POST['pulse_rate'] ?? '';
    $respiration_rate = $_POST['respiration_rate'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $recorded_by = $nurse['name'];

    if ($patient_id && $temperature && $blood_pressure && $pulse_rate && $respiration_rate && $weight) {
        $stmt = $conn->prepare("
            INSERT INTO vitals (patient_id, temperature, blood_pressure, pulse_rate, respiration_rate, weight, recorded_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("idssiis", $patient_id, $temperature, $blood_pressure, $pulse_rate, $respiration_rate, $weight, $recorded_by);

        if ($stmt->execute()) {
            $success = "✅ Vitals successfully recorded for patient ID #$patient_id.";
        } else {
            $error = "❌ Database error: " . $conn->error;
        }
    } else {
        $error = "⚠️ Please fill in all fields before submitting.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Patient Vitals | Nurse Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('hospital_bg.jpg') no-repeat center center/cover;
            backdrop-filter: blur(3px);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 18px;
            box-shadow: 0 0 18px rgba(0,0,0,0.2);
            padding: 40px 45px;
            margin: 70px auto;
            max-width: 700px;
        }
        .page-title {
            color: #007bff;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .form-label {
            font-weight: 500;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 25px;
            padding: 10px 30px;
            font-weight: 500;
        }
        .btn-secondary {
            border-radius: 25px;
            padding: 8px 25px;
        }
    </style>
</head>
<body>
<div class="container form-container">
    <h3 class="text-center page-title mb-4">🩺 Record Patient Vitals</h3>

    <!-- ✅ Feedback Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <!-- 🩸 Record Vitals Form -->
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Select Patient</label>
            <select name="patient_id" class="form-select" required>
                <option value="">-- Choose Patient --</option>
                <?php while ($row = $patients->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['id']) ?>">
                        <?= htmlspecialchars($row['patient_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Temperature (°C)</label>
                <input type="number" step="0.1" name="temperature" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Blood Pressure</label>
                <input type="text" name="blood_pressure" class="form-control" placeholder="e.g., 120/80" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Pulse Rate (bpm)</label>
                <input type="number" name="pulse_rate" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Respiration Rate</label>
                <input type="number" name="respiration_rate" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Weight (kg)</label>
                <input type="number" step="0.1" name="weight" class="form-control" required>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">💾 Save Vitals</button>
            <a href="nurse_dashboard.php" class="btn btn-secondary ms-2">⬅️ Back</a>
        </div>
    </form>
</div>
</body>
</html>
