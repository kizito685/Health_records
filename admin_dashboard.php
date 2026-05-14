<?php
session_start();
require_once __DIR__ . '/db.php';

// Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['user'];

// --- helper: log actions ---
function log_action($conn, $user_id, $user_role, $action) {
    if (!$conn) return;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, user_role, action, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("isss", $user_id, $user_role, $action, $ip);
        $stmt->execute();
        $stmt->close();
    }
}

// --- Handle sending messages (private or broadcast) ---
$send_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver_id = isset($_POST['receiver_id']) ? intval($_POST['receiver_id']) : null;
    $message = trim($_POST['message'] ?? '');
    $is_broadcast = ($receiver_id === 0 || isset($_POST['broadcast']));

    if ($is_broadcast) {
        if ($message === '') {
            $send_error = "Message cannot be empty for broadcast.";
        } else {
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at, status) VALUES (?, 0, ?, NOW(), 0)");
            if ($stmt) {
                $stmt->bind_param("is", $admin['id'], $message);
                if ($stmt->execute()) {
                    log_action($conn, $admin['id'], $admin['role'], "Broadcast message sent");
                    echo "<script>alert('Broadcast sent to all users.');</script>";
                } else {
                    $send_error = "Failed to send broadcast: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $send_error = "Prepare failed: " . $conn->error;
            }
        }
    } else {
        if (!$receiver_id || $message === '') {
            $send_error = "Please select a receiver and type a message.";
        } else {
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at, status) VALUES (?, ?, ?, NOW(), 0)");
            if ($stmt) {
                $stmt->bind_param("iis", $admin['id'], $receiver_id, $message);
                if ($stmt->execute()) {
                    log_action($conn, $admin['id'], $admin['role'], "Sent message to user_id={$receiver_id}");
                    echo "<script>alert('Message sent successfully.');</script>";
                } else {
                    $send_error = "Failed to send message: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $send_error = "Prepare failed: " . $conn->error;
            }
        }
    }
}

// --- Roles mapping (without class_rep) ---
$roles = [
    'admin' => 'Admin',
    'doctor' => 'Doctor',
    'nurse' => 'Nurse',
    'pharmacist' => 'Pharmacist',
    'lab_technician' => 'Lab Technician',
    'patient' => 'Patient'
];

// --- Count users per role ---
$counts = [];
foreach ($roles as $dbRole => $label) {
    if ($dbRole === 'patient') {
        $res = $conn->query("SELECT COUNT(*) AS total FROM patients");
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role=?");
        $stmt->bind_param("s", $dbRole);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $counts[$dbRole] = $row['total'] ?? 0;
        $stmt->close();
        continue;
    }
    $counts[$dbRole] = $res ? ($res->fetch_assoc()['total'] ?? 0) : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Hospital System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: url('https://cdn.pixabay.com/photo/2017/06/24/06/27/hospital-2439192_1280.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', sans-serif;
    color: #212529;
    min-height: 100vh;
    backdrop-filter: blur(6px);
}
.sidebar {
    width: 250px;
    background: rgba(0, 71, 171, 0.9);
    color: #fff;
    min-height: 100vh;
    position: fixed;
    box-shadow: 3px 0 8px rgba(0,0,0,0.2);
}
.main { margin-left: 250px; padding: 30px; }
.card-hover { border: none; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
.msg-box { background: rgba(255,255,255,0.98); padding: 12px; border-radius: 8px; max-height: 360px; overflow-y: auto; border: 1px solid #dee2e6; }
.alert-inline { padding: 8px 12px; border-radius: 6px; margin-bottom: 10px; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
    <div class="brand p-3 text-center"><i class="fa fa-hospital"></i> Admin Panel</div>
    <nav class="nav flex-column px-2 overflow-auto" style="flex-grow:1;">
        <a class="nav-link active text-white" href="#dashboard"><i class="fa fa-tachometer-alt me-2"></i> Dashboard</a>
        <hr class="text-light">
        <div class="text-uppercase px-2 text-white-50 small mb-1">Quick Links</div>
        <a class="nav-link text-white" href="appointments_admin.php"><i class="fa fa-calendar-check me-2"></i>Appointments</a>
        <a class="nav-link text-white" href="admin_messages.php"><i class="fa fa-envelope me-2"></i>Messages</a>
        <a class="nav-link text-white" href="inventory_report_admin.php"><i class="fa fa-boxes-stacked me-2"></i>Inventory</a>
        <a class="nav-link text-white" href="audit_logs_admin.php"><i class="fa fa-file-alt me-2"></i>Audit Logs</a>
        <hr class="text-light">
        <a class="nav-link text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>

<!-- Main -->
<div class="main">
    <h2><i class="fa fa-chart-line text-primary me-2"></i>Admin Dashboard</h2>
    <hr>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <?php $colors = ['doctor'=>'primary','nurse'=>'success','pharmacist'=>'info','lab_technician'=>'secondary','patient'=>'danger','admin'=>'dark']; ?>
        <?php foreach($counts as $dbRole => $value): ?>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card bg-<?= $colors[$dbRole] ?? 'secondary' ?> text-white card-hover">
                    <div class="card-body text-center">
                        <h6><?= $roles[$dbRole] ?></h6>
                        <p class="fs-4 mb-0"><?= $value ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Tabs (Users management kept) -->
    <ul class="nav nav-tabs mb-3" id="adminTabs" role="tablist">
        <?php $first = true; foreach ($roles as $dbRole => $label): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $first ? 'active' : '' ?>" id="<?= $dbRole ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= $dbRole ?>" type="button"><?= $label ?>s</button>
            </li>
        <?php $first = false; endforeach; ?>
        <li class="nav-item ms-auto">
            <button class="btn btn-sm btn-outline-light" data-bs-toggle="collapse" data-bs-target="#messagesCard">Toggle Messages</button>
        </li>
    </ul>

    <div class="tab-content">
        <?php $first = true; foreach ($roles as $dbRole => $label): ?>
            <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $dbRole ?>">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold"><?= $label ?>s List</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal" data-role="<?= $dbRole ?>">
                        <i class="fa fa-plus"></i> Add
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Specialization</th><th>Department</th><th>Contact</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($dbRole === 'patient') {
                            $res = $conn->query("SELECT id, full_name AS name, contact AS email, assigned_doctor AS username, status FROM patients ORDER BY id DESC");
                        } else {
                            $res = $conn->query("SELECT * FROM users WHERE role='$dbRole' ORDER BY id DESC");
                        }
                        while($row = $res->fetch_assoc()):
                            $status = $row['status'] ?? 'active';
                        ?>
                            <!-- inside your while($row = $res->fetch_assoc()): loop -->
                                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['username'] ?? ($row['assigned_doctor'] ?? '')) ?></td>
    <td><?= htmlspecialchars($row['specialization'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['department'] ?? '') ?></td>
    <td><?= htmlspecialchars($row['contact'] ?? '') ?></td>
    <td><span class="badge bg-<?= (isset($row['status']) && $row['status']=='active') ? 'success' : 'danger' ?>"><?= ucfirst($row['status'] ?? 'unknown') ?></span></td>
    <td>
        <!-- Edit button: pass only available data attributes -->
        <button
            class="btn btn-info btn-sm editBtn"
            data-id="<?= htmlspecialchars($row['id']) ?>"
            data-role="<?= htmlspecialchars($dbRole) ?>"
            data-name="<?= htmlspecialchars($row['name'] ?? '') ?>"
            data-email="<?= htmlspecialchars($row['email'] ?? '') ?>"
            data-username="<?= htmlspecialchars($row['username'] ?? ($row['assigned_doctor'] ?? '')) ?>"
            data-specialization="<?= htmlspecialchars($row['specialization'] ?? '') ?>"
            data-department="<?= htmlspecialchars($row['department'] ?? '') ?>"
            data-contact="<?= htmlspecialchars($row['contact'] ?? '') ?>"
        >
            <i class="fa fa-edit"></i>
        </button>

        <!-- Delete (include role so backend knows what to delete) -->
        <a href="user_actions.php?action=delete&id=<?= urlencode($row['id']) ?>&role=<?= urlencode($dbRole) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">
            <i class="fa fa-trash"></i>
        </a>

        <!-- Suspend/Activate -->
        <?php $status = strtolower($row['status'] ?? 'active'); ?>
        <?php if ($status === 'active'): ?>
            <a href="user_actions.php?action=suspend&id=<?= urlencode($row['id']) ?>&role=<?= urlencode($dbRole) ?>" class="btn btn-warning btn-sm">
                <i class="fa fa-ban"></i>
            </a>
        <?php else: ?>
            <a href="user_actions.php?action=activate&id=<?= urlencode($row['id']) ?>&role=<?= urlencode($dbRole) ?>" class="btn btn-success btn-sm">
                <i class="fa fa-check"></i>
            </a>
        <?php endif; ?>

        <!-- Reset password -->
        <a href="user_actions.php?action=reset&id=<?= urlencode($row['id']) ?>&role=<?= urlencode($dbRole) ?>" class="btn btn-secondary btn-sm" onclick="return confirm('Reset password to default?')">
            <i class="fa fa-key"></i>
        </a>
    </td>
</tr> 
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php $first = false; endforeach; ?>
    </div>

    <!-- Messages Card (collapsible) -->
    <div id="messagesCard" class="collapse show mt-4">
        <h4 class="section-title"><i class="fa-solid fa-envelope text-primary me-2"></i> Messages Center</h4>
        <div class="card p-4 bg-light shadow-sm">
            <?php if ($send_error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($send_error) ?></div>
            <?php endif; ?>

            <form method="POST" class="mb-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <select name="receiver_id" class="form-select">
                            <option value="">Select Receiver (leave empty to broadcast)</option>
                            <?php
                            $receivers = $conn->query("SELECT id, name, role FROM users WHERE role IN ('doctor','nurse','pharmacist','lab_technician','class_rep') ORDER BY role, name");
                            while ($r = $receivers->fetch_assoc()) {
                                echo "<option value='{$r['id']}'>" . ucfirst($r['role']) . ": " . htmlspecialchars($r['name']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <textarea name="message" class="form-control" placeholder="Type message... (leave receiver blank for broadcast)" required></textarea>
                    </div>

                    <div class="col-md-2 d-grid">
                        <div class="btn-group" role="group" aria-label="Send">
                            <button type="submit" name="send_message" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send</button>
                        </div>
                        <small class="text-muted mt-1 d-block">Tip: Leave receiver blank to broadcast to everyone.</small>
                    </div>
                </div>
            </form>

            <div id="messages" class="msg-box">Loading messages...</div>
        </div>
    </div>

    <footer class="mt-4">&copy; <?= date("Y") ?> Hospital Management System | Admin Panel</footer>
</div>

<!-- Add/Edit user modals remain as before; if you already have them in your file keep them. -->
<!-- For brevity they are not duplicated here; your current modals (Add/Edit) will still work. -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.editBtn').forEach(btn=>{
    btn.addEventListener('click', () => {
        const editModal = document.getElementById('editUserModal');
        if (!editModal) return; // no modal — skip gracefully

        const setIfExists = (selector, value) => {
            const el = editModal.querySelector(selector);
            if (el) el.value = value ?? '';
        };

        setIfExists('[name="id"]', btn.dataset.id);
        setIfExists('[name="role"]', btn.dataset.role);
        setIfExists('[name="name"]', btn.dataset.name);
        setIfExists('[name="email"]', btn.dataset.email);
        setIfExists('[name="username"]', btn.dataset.username);
        setIfExists('[name="specialization"]', btn.dataset.specialization);
        setIfExists('[name="department"]', btn.dataset.department);
        setIfExists('[name="contact"]', btn.dataset.contact);

        new bootstrap.Modal(editModal).show();
    });
});
function loadMessages() {
    fetch('fetch_messages_admin.php')
        .then(res => res.text())
        .then(html => document.getElementById('messages').innerHTML = html);
}
loadMessages();
setInterval(loadMessages, 30000);

// Edit modal population (if you have it)
document.querySelectorAll('.editBtn').forEach(btn=>{
    btn.addEventListener('click', e=>{
        // adapt to your existing modal IDs/names
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const email = btn.dataset.email;
        const username = btn.dataset.username;
        const specialization = btn.dataset.specialization;
        const department = btn.dataset.department;
        const contact = btn.dataset.contact;
        const role = btn.dataset.role;

        // If your edit modal fields exist, populate and show it:
        const editModal = document.getElementById('editUserModal');
        if (editModal) {
            editModal.querySelector('[name="id"]').value = id;
            editModal.querySelector('[name="name"]').value = name;
            editModal.querySelector('[name="email"]').value = email;
            editModal.querySelector('[name="username"]').value = username;
            editModal.querySelector('[name="specialization"]').value = specialization;
            editModal.querySelector('[name="department"]').value = department;
            editModal.querySelector('[name="contact"]').value = contact;
            editModal.querySelector('[name="role"]').value = role;
            new bootstrap.Modal(editModal).show();
        }
    });
});
</script>
</body>
</html>
