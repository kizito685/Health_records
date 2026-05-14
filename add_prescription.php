<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

$doctor = $_SESSION['user'];
$message = "";

// Handle form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $medication = $_POST['medication'];
    $dosage = $_POST['dosage'];
    $instructions = $_POST['instructions'];

    $sql = "INSERT INTO prescriptions (doctor_id, patient_id, medication, dosage, instructions, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("iisss", $doctor['id'], $patient_id, $medication, $dosage, $instructions);
        $message = $stmt->execute() ? "✅ Prescription added successfully!" : "❌ Error: " . $stmt->error;
    } else {
        $message = "❌ Database error: " . $conn->error;
    }
}

// Fetch patients for dropdown
$patients = $conn->query("SELECT id, name FROM patients");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Prescription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container p-4">
    <h2>Add Prescription</h2>
    <?php if ($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">-- Select Patient --</option>
                <?php while ($p = $patients->fetch_assoc()): ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo $p['id'] . " - " . htmlspecialchars($p['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Medication</label>
            <input type="text" name="medication" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dosage</label>
            <input type="text" name="dosage" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Instructions</label>
            <textarea name="instructions" class="form-control" required></textarea>
        </div>
        <button class="btn btn-primary">Save Prescription</button>
        <a href="doctor_dashboard.php" class="btn btn-secondary">
    ← Back
</a>

    </form>
</body>
</html>
