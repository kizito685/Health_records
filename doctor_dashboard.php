<?php
session_start();
require_once 'db.php';

// ✅ Allow only doctor
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

$doctor = $_SESSION['user'];
$doctor_name = $doctor['name'];

// --- Search & Pagination ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchTerm = "%$search%";

// --- Count patients assigned to doctor ---
$count_sql = "SELECT COUNT(*) AS total FROM patients WHERE assigned_doctor = ? AND full_name LIKE ?";
$stmt_count = $conn->prepare($count_sql);
$stmt_count->bind_param("ss", $doctor_name, $searchTerm);
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// --- Fetch patients + latest lab results ---
$sql = "SELECT p.*, l.test_name, l.findings, l.date_tested, l.technician_name 
        FROM patients p
        LEFT JOIN (
            SELECT patient_id, test_name, findings, date_tested, technician_name
            FROM lab_results 
            WHERE status = 'Completed'
            ORDER BY date_tested DESC
        ) l ON p.id = l.patient_id
        WHERE p.assigned_doctor = ? AND p.full_name LIKE ?
        GROUP BY p.id
        ORDER BY p.id DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $doctor_name, $searchTerm, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();

// --- Fetch counts ---
$pending_prescriptions = $conn->query("SELECT COUNT(*) AS c FROM prescriptions WHERE status='Pending'")->fetch_assoc()['c'];
$pending_lab_tests = $conn->query("SELECT COUNT(*) AS c FROM lab_tests WHERE status='Pending'")->fetch_assoc()['c'];
$pending_nurse_tasks = $conn->query("SELECT COUNT(*) AS c FROM nurse_tasks WHERE status='Pending'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body {
    background: url('https://images.unsplash.com/photo-1587502536263-968e8dc0f3ce?auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
    background-size: cover;
    backdrop-filter: blur(3px);
    font-family: 'Segoe UI', sans-serif;
}
.navbar { background: rgba(0, 123, 255, 0.9); padding: 1rem 2rem; }
.navbar-brand { font-weight: 700; color: #fff !important; }
.stats-card { border-radius: 12px; padding: 1rem; color: #fff; transition: 0.3s; }
.stats-card:hover { transform: scale(1.03); }
.stats-card h5 { margin: 0; font-size: 1.2rem; }
.stats-card p { margin: 0; font-size: 1.5rem; font-weight: bold; }
.table th { background-color: #007bff; color: white; }
.table-hover tbody tr:hover { background-color: #eaf3ff; transition: 0.3s; }
.pagination .page-link { color: #007bff; }
.pagination .active .page-link { background-color: #007bff; border: none; }
.card-messages { background-color: rgba(255,255,255,0.95); }
.notification-badge {
    background: red;
    color: white;
    border-radius: 50%;
    padding: 3px 7px;
    font-size: 0.8rem;
    position: relative;
    top: -10px;
    left: 5px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand">👨‍⚕️ Dr. <?= htmlspecialchars($doctor_name) ?> Dashboard</a>
    <div class="ms-auto">
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card bg-primary shadow-sm">
                <h5>Total Patients</h5>
                <p><?= $total_records ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-success shadow-sm">
                <h5>Pending Lab Tests</h5>
                <p><?= $pending_lab_tests ?: 0 ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-warning shadow-sm text-dark">
                <h5>Pending Prescriptions</h5>
                <p><?= $pending_prescriptions ?: 0 ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-info shadow-sm">
                <h5>Nurse Tasks Pending</h5>
                <p><?= $pending_nurse_tasks ?: 0 ?></p>
            </div>
        </div>
    </div>

    <!-- Doctor Actions -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="add_patient.php" class="btn btn-success">➕ Add Patient</a>
        <a href="add_appointment.php" class="btn btn-primary">📅 Add Appointment</a>
        <a href="pending_lab_tests.php" class="btn btn-warning text-dark">🧪 Lab Tests</a>
        <a href="pending_prescriptions.php" class="btn btn-danger">💊 Prescriptions</a>
        <a href="assign_nurse_task.php" class="btn btn-info text-white">👩‍⚕️ Nurse Tasks</a>
    </div>

    <!-- Real-time Messages -->
    <div class="card card-messages shadow-sm mb-4">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <span>📨 Messages</span>
            <span id="messageCount" class="notification-badge d-none">0</span>
        </div>
        <div class="card-body" id="messagesContainer">
            <p class="text-muted">Loading messages...</p>
        </div>
    </div>

    <!-- Search -->
    <form class="d-flex mb-4" method="GET">
        <input type="search" class="form-control me-2" name="search" placeholder="Search patient by name..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <!-- Patient Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Assigned Patients & Lab Findings
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th><th>Full Name</th><th>Age</th><th>Gender</th><th>Contact</th>
                            <th>Key Vitals</th><th>Lab Findings</th><th>Technician</th><th>Test Date</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['age']) ?></td>
                                <td><?= htmlspecialchars($row['gender']) ?></td>
                                <td><?= htmlspecialchars($row['contact']) ?></td>
                                <td>
                                    <small>
                                        BP: <?= htmlspecialchars($row['blood_pressure'] ?? 'N/A') ?><br>
                                        Temp: <?= htmlspecialchars($row['temperature'] ?? 'N/A') ?><br>
                                        Pulse: <?= htmlspecialchars($row['pulse'] ?? 'N/A') ?>
                                    </small>
                                </td>
                                <td><small><?= htmlspecialchars($row['findings'] ?? 'No findings yet') ?></small></td>
                                <td><?= htmlspecialchars($row['technician_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['date_tested'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status']=='Admitted'?'success':'secondary' ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="view_patient_records.php?patient_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="11" class="text-center text-muted">No patients found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item <?= $i==$page?'active':'' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>
<script>
// ✅ Fetch messages every 30 seconds
function fetchMessages() {
  fetch('fetch_messages.php', {
    credentials: 'include' // ✅ Important for session cookies
  })
  .then(response => response.json())
  .then(data => {
      document.getElementById('messagesContainer').innerHTML = data.html;
      document.getElementById('msgCount').innerText = data.unread_count;
  })
  .catch(err => console.error('Fetch error:', err));
}

setInterval(fetchMessages, 30000);
fetchMessages();
// ✅ Handle mark as read
$(document).on('click', '.mark-read', function() {
    const id = $(this).data('id');
    $.post('mark_message_read.php', { id }, function() {
        loadMessages();
    });
});

// ✅ Handle reply
$(document).on('click', '.reply-btn', function() {
    const id = $(this).data('id');
    const reply = prompt('Enter your reply:');
    if (reply) {
        $.post('reply_message.php', { id, reply }, function() {
            alert('Reply sent!');
            loadMessages();
        });
    }
});
</script>
</body>
</html>
