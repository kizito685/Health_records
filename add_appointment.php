<?php
session_start();
require_once 'db.php';

// Allow doctors and nurses
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor', 'nurse'])) {
    header("Location: login.php");
    exit();
}

$success = $error = "";

// Fetch all patients for selection
$patients_result = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");

// Fetch all doctors for selection
$doctors_result = $conn->query("SELECT id, name FROM users WHERE role = 'doctor' ORDER BY name ASC");

// Handle appointment creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $status);

    if ($stmt->execute()) {
        $success = "✅ Appointment added successfully.";
    } else {
        $error = "❌ Error adding appointment: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background: linear-gradient(135deg, #0f172a, #1e293b);
  color: #e2e8f0;
  font-family: "Inter", sans-serif;
  min-height: 100vh;
  padding: 40px 0;
}
.card {
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  border: 1px solid rgba(255,255,255,0.15);
  padding: 30px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}
.btn-custom {
  background: linear-gradient(90deg, #00d9ff, #009dff);
  border: none;
  color: #fff;
  font-weight: 600;
  border-radius: 12px;
  transition: 0.3s;
}
.btn-custom:hover {
  background: linear-gradient(90deg, #009dff, #007bff);
  transform: translateY(-1px);
}
h3 i { color: #00d9ff; }
.form-label { font-weight: 500; color: #cbd5e1; }
input, select {
  background: rgba(255,255,255,0.1)!important;
  border: 1px solid rgba(255,255,255,0.2)!important;
  color: #fff!important;
}
a.back-btn {
  color: #00d9ff;
  text-decoration: none;
  font-weight: 600;
}
a.back-btn:hover { text-decoration: underline; }
.alert { border-radius: 10px; }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?php echo $_SESSION['user']['role'] === 'doctor' ? 'doctor_dashboard.php' : 'nurse_dashboard.php'; ?>" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="card mx-auto" style="max-width:700px;">
        <h3 class="text-center mb-4"><i class="fa-solid fa-calendar-plus"></i> Add New Appointment</h3>

        <?php if ($success): ?><div class="alert alert-success text-center"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>

        <form method="POST">
            <!-- Patient -->
            <div class="mb-3">
                <label class="form-label">Select Patient</label>
                <select name="patient_id" class="form-select" required>
                    <option value="">-- Choose Patient --</option>
                    <?php while($p = $patients_result->fetch_assoc()): ?>
                        <option value="<?= $p['id']; ?>"><?= htmlspecialchars($p['full_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Doctor -->
            <div class="mb-3">
                <label class="form-label">Assign Doctor</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">-- Choose Doctor --</option>
                    <?php while($d = $doctors_result->fetch_assoc()): ?>
                        <option value="<?= $d['id']; ?>"
                            <?= ($_SESSION['user']['role'] === 'doctor' && $_SESSION['user']['id'] == $d['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($d['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Appointment Date -->
            <div class="mb-3">
                <label class="form-label">Appointment Date & Time</label>
                <input type="datetime-local" name="appointment_date" class="form-control" required>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option>Scheduled</option>
                    <option>Completed</option>
                    <option>Cancelled</option>
                </select>
            </div>

            <button class="btn btn-custom w-100 py-2">
                <i class="fa-solid fa-plus"></i> Add Appointment
            </button>
        </form>
    </div>
</div>
</body>
</html>
