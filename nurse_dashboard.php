<?php
session_start();
require_once 'db.php';

// ✅ Restrict access to nurses only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// ✅ Fetch all admitted patients
$query = "SELECT * FROM patients WHERE status = 'Admitted' ORDER BY admission_date DESC";
$result = $conn->query($query);
$currentPatients = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// ✅ Handle message sending
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver_id = (int)$_POST['receiver_id'];
    $message = trim($_POST['message']);

    if ($receiver_id && $message !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at) VALUES (?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("iis", $user['id'], $receiver_id, $message);
            $stmt->execute();
            $success = "Message sent successfully!";
        } else {
            $error = "Database error: " . $conn->error;
        }
    } else {
        $error = "Please select a receiver and type a message.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nurse Dashboard | Hospital System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://cdn.pixabay.com/photo/2016/11/29/06/18/medical-1861942_1280.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: rgba(13,110,253,0.95) !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        .navbar-brand, .nav-link, .navbar-text {
            color: white !important;
            font-weight: 600;
        }

        /* 🔹 Fixed header spacer */
        header {
            height: 80px; /* Ensures content starts below navbar */
        }

        /* 🔹 Dashboard container */
        .dashboard-container {
            margin-top: 0; /* handled by header spacer */
            background-color: rgba(255, 255, 255, 0.78);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(6px);
        }

        /* 🔹 Cards */
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
            background-color: rgba(255,255,255,0.9);
        }

        .card:hover {
            transform: scale(1.03);
        }

        /* Footer */
        footer {
            background: rgba(13,110,253,0.9);
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 40px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .section-title {
            font-weight: 600;
            color: #084298;
            margin-top: 30px;
        }

        /* Message box */
        .msg-box {
            background: rgba(255,255,255,0.9);
            padding: 15px;
            border-radius: 10px;
            max-height: 300px;
            overflow-y: auto;
        }

        .alert-inline {
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<!-- 🧭 Navigation -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">🏥 Nurse Dashboard</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text me-3">Welcome, <?= htmlspecialchars($user['name']) ?></span>
            <div class="dropdown me-2">
                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Switch Dashboard
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="doctor_dashboard.php">Doctor Dashboard</a></li>
                    <li><a class="dropdown-item" href="lab_dashboard.php">Lab Technician Dashboard</a></li>
                    <li><a class="dropdown-item" href="pharmacist_dashboard.php">Pharmacist Dashboard</a></li>
                </ul>
            </div>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</nav>

<!-- Spacer to prevent overlap -->
<header></header>

<!-- Dashboard Body -->
<div class="container dashboard-container">
    <h3 class="text-center text-primary mb-4">Hospital Operations Control Panel</h3>

    <!-- Top Action Cards -->
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <a href="add_patient.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-user-plus"></i>
                    <h5>Add Patient</h5>
                    <p class="text-muted">Register new patient details</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="assign_doctor.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-user-doctor"></i>
                    <h5>Assign Doctor</h5>
                    <p class="text-muted">Link patient with available doctor</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="record_vitals.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <h5>Record Vitals</h5>
                    <p class="text-muted">Record patient vital signs</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="view_patient_records.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-folder-open"></i>
                    <h5>View Patient Records</h5>
                    <p class="text-muted">Access medical history & notes</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="search_records.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h5>Search Records</h5>
                    <p class="text-muted">Search any patient, doctor, or nurse</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="pending_lab_tests_nurse.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-vials"></i>
                    <h5>Pending Lab Tests</h5>
                    <p class="text-muted">Check lab tests awaiting results</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="pending_prescriptions.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-pills"></i>
                    <h5>Pending Prescriptions</h5>
                    <p class="text-muted">Check prescriptions to dispense</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="nurse_tasks.php" class="text-decoration-none">
                <div class="card p-3">
                    <i class="fa-solid fa-list-check"></i>
                    <h5>Nurse Tasks</h5>
                    <p class="text-muted">View & update assigned tasks</p>
                </div>
            </a>
        </div>
    </div>

    <hr class="my-4">

    <!-- Current Patients -->
    <h4 class="section-title"><i class="fa-solid fa-bed"></i> Current Patients</h4>
    <div class="card p-3 mb-5">
        <?php if (!empty($currentPatients)): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th><th>Full Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Doctor</th>
                            <th>Status</th><th>Admission Date</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($currentPatients as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['full_name']) ?></td>
                            <td><?= htmlspecialchars($p['age']) ?></td>
                            <td><?= htmlspecialchars($p['gender']) ?></td>
                            <td><?= htmlspecialchars($p['contact']) ?></td>
                            <td><?= htmlspecialchars($p['assigned_doctor'] ?: 'Not Assigned') ?></td>
                            <td><span class="badge bg-success"><?= htmlspecialchars($p['status']) ?></span></td>
                            <td><?= htmlspecialchars($p['admission_date']) ?></td>
                            <td>
                                <a href="assign_doctor.php?patient_id=<?= $p['id'] ?>" class="btn btn-sm btn-warning mb-1"><i class="fa-solid fa-user-md"></i> Assign</a>
                                <a href="add_vital.php?patient_id=<?= $p['id'] ?>" class="btn btn-sm btn-primary mb-1"><i class="fa-solid fa-heart-pulse"></i> Vitals</a>
                                <a href="view_patient_details.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-success mb-1"><i class="fa-solid fa-folder-open"></i> View</a>
                                <a href="discharge_patient.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Discharge this patient?');"><i class="fa-solid fa-door-open"></i> Discharge</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-warning mb-0">No patients currently admitted.</p>
        <?php endif; ?>
    </div>

    <!-- 💬 Messages Section -->
    <h4 class="section-title"><i class="fa-solid fa-envelope"></i> Messages Center</h4>
    <div class="card p-4 mb-5">
        <?php if ($success): ?><div class="alert alert-success alert-inline"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger alert-inline"><?= $error ?></div><?php endif; ?>

        <form method="POST" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="receiver_id" class="form-select" required>
                        <option value="">Select Receiver</option>
                        <?php
                        $receivers = $conn->query("SELECT id, name, role FROM users WHERE role IN ('doctor','lab_technician','pharmacist') ORDER BY role, name");
                        while ($r = $receivers->fetch_assoc()) {
                            echo "<option value='{$r['id']}'>" . ucfirst($r['role']) . ": " . htmlspecialchars($r['name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <textarea name="message" class="form-control" placeholder="Type message..." required></textarea>
                </div>
                <div class="col-md-2 d-grid">
                    <button name="send_message" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send</button>
                </div>
            </div>
        </form>

        <h6 class="text-primary mb-2"><i class="fa-solid fa-inbox"></i> Inbox</h6>
        <div id="messages" class="msg-box">Loading messages...</div>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> RCMRD Hospital | Nurse Dashboard
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadMessages() {
    fetch('fetch_messages_nurse.php')
        .then(res => res.text())
        .then(html => document.getElementById('messages').innerHTML = html);
}
loadMessages();
setInterval(loadMessages, 30000);
</script>
</body>
</html>
