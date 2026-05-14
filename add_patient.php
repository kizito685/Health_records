<?php
session_start();
require_once 'db.php';

// Allow both doctors and nurses
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['doctor', 'nurse'])) {
    header("Location: login.php");
    exit();
}

$success = $error = "";

// Handle patient submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $status = $_POST['status'];
    $assigned_doctor = $_POST['assigned_doctor'];
    $admission_date = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("INSERT INTO patients (full_name, gender, age, contact, assigned_doctor, status, admission_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissss", $full_name, $gender, $age, $contact, $assigned_doctor, $status, $admission_date);

    if ($stmt->execute()) {
        $success = "✅ Patient added successfully.";
    } else {
        $error = "❌ Error adding patient: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Patient</title>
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
  color: #b5a4dbff;
  font-weight: 600;
  border-radius: 12px;
  transition: 0.3s;
}
.btn-custom:hover {
  background: linear-gradient(90deg, #009dff, #007bff);
  transform: translateY(-1px);
}
h3 i { color: #00d9ff; }
.form-label { font-weight: 500; color: #75a1d6ff; }
input, select {
  background: rgba(255,255,255,0.1)!important;
  border: 1px solid rgba(255,255,255,0.2)!important;
  color: #675b9eff!important;
}
input::placeholder { color: #cbd5e1; }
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
        <h3 class="text-center mb-4"><i class="fa-solid fa-user-plus"></i> Add New Patient</h3>

        <?php if ($success): ?><div class="alert alert-success text-center"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>

        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter patient's full name" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" placeholder="Age" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" name="contact" class="form-control" placeholder="e.g. +254700000000" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Assigned Doctor</label>
                    <?php if ($_SESSION['user']['role'] === 'doctor'): ?>
                        <input type="text" name="assigned_doctor" value="<?= htmlspecialchars($_SESSION['user']['name']); ?>" class="form-control" readonly>
                    <?php else: ?>
                        <input type="text" name="assigned_doctor" class="form-control" placeholder="Doctor's name or leave blank">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option>Admitted</option>
                        <option>Discharged</option>
                        <option>Under Treatment</option>
                        <option>Critical</option>
                    </select>
                </div>
            </div>

            <button class="btn btn-custom w-100 py-2"><i class="fa-solid fa-plus"></i> Add Patient</button>
        </form>
    </div>
</div>
</body>
</html>
