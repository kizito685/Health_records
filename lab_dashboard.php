<?php
session_start();
require_once "db.php";

// ✅ Protect lab technician dashboard
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// ✅ Fetch counts
$pending_count   = $conn->query("SELECT COUNT(*) as cnt FROM lab_tests WHERE status='Pending'")->fetch_assoc()['cnt'];
$completed_count = $conn->query("SELECT COUNT(*) as cnt FROM lab_tests WHERE status='Completed'")->fetch_assoc()['cnt'];
$total_tests     = $conn->query("SELECT COUNT(*) as cnt FROM lab_tests")->fetch_assoc()['cnt'];

// ✅ Handle messages
$success = '';
$error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $doctor_id = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
    $message   = isset($_POST['message']) ? trim($_POST['message']) : '';

    if ($doctor_id <= 0 || $message === '') {
        $error = "Please select a doctor and type a message.";
    } else {
        $sql = "INSERT INTO messages (sender_id, receiver_id, message, sent_at) VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error = "Database error: (" . $conn->errno . ") " . $conn->error;
        } else {
            $stmt->bind_param("iis", $user['id'], $doctor_id, $message);
            if ($stmt->execute()) $success = "Message sent successfully!";
            else $error = "Failed to send message: (" . $stmt->errno . ") " . $stmt->error;
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Technician Dashboard | Health Records System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('https://cdn.pixabay.com/photo/2017/08/06/11/34/hospital-2597079_1280.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: #222;
        }
        .overlay {
            backdrop-filter: blur(8px) brightness(0.9);
            min-height: 100vh;
            padding-bottom: 40px;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background: rgba(13, 110, 253, 0.95);
            box-shadow: 3px 0 10px rgba(0,0,0,0.2);
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 10px;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar .active {
            background: rgba(255,255,255,0.25);
            transform: translateX(5px);
        }
        .content {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            border-radius: 15px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .stat-card {
            text-align: center;
            border: none;
            background: linear-gradient(145deg, rgba(255,255,255,0.95), rgba(240,248,255,0.9));
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .msg-box {
            max-height: 320px;
            overflow-y: auto;
            background: rgba(255,255,255,0.95);
            padding: 15px;
            border-radius: 12px;
        }
        .msg-box::-webkit-scrollbar {
            width: 6px;
        }
        .msg-box::-webkit-scrollbar-thumb {
            background: #0d6efd;
            border-radius: 4px;
        }
        .alert-inline {
            padding: 8px 12px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
        h3, h5 { font-weight: 600; }
        .topbar {
            background: rgba(255,255,255,0.8);
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="overlay">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-3"><i class="bi bi-flask"></i> Lab Dashboard</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="lab_dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="add_test.php"><i class="bi bi-plus-circle"></i> Add Test</a>
        <a href="pending_tests.php"><i class="bi bi-hourglass-split"></i> Pending Tests</a>
        <a href="completed_tests.php"><i class="bi bi-check-circle"></i> Completed Tests</a>
        <a href="test_types.php"><i class="bi bi-list-ul"></i> Manage Test Types</a>
        <a href="upload_result.php"><i class="bi bi-upload"></i> Upload Results</a>
        <a href="view_results.php"><i class="bi bi-eye"></i> View Results</a>
        <a href="generate_report.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
        <a href="logout.php" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="topbar mb-4">
            <h4><i class="bi bi-person-badge"></i> Welcome, <?= htmlspecialchars($user['name']) ?></h4>
            <small class="text-muted"><i class="bi bi-clock"></i> <?= date("l, d M Y - h:i A") ?></small>
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card p-3 shadow-sm">
                    <i class="bi bi-hourglass-split text-warning"></i>
                    <h5>Pending Tests</h5>
                    <h3 class="fw-bold text-warning"><?= $pending_count ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-3 shadow-sm">
                    <i class="bi bi-check-circle text-success"></i>
                    <h5>Completed Tests</h5>
                    <h3 class="fw-bold text-success"><?= $completed_count ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-3 shadow-sm">
                    <i class="bi bi-card-list text-primary"></i>
                    <h5>Total Tests</h5>
                    <h3 class="fw-bold text-primary"><?= $total_tests ?></h3>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card p-3 border-0">
                    <h5><i class="bi bi-plus-circle"></i> Add Test</h5>
                    <p>Record a new patient lab test.</p>
                    <a href="add_test.php" class="btn btn-primary w-100">Add New Test</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 border-0">
                    <h5><i class="bi bi-envelope-paper"></i> Send Message to Doctor</h5>

                    <?php if ($success): ?><div class="alert alert-success alert-inline"><?= htmlspecialchars($success) ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger alert-inline"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                    <form method="POST">
                        <select name="doctor_id" class="form-select mb-2" required>
                            <option value="">Select Doctor</option>
                            <?php
                            $doctors = $conn->query("SELECT id, name FROM users WHERE role='doctor' ORDER BY name");
                            while ($d = $doctors->fetch_assoc()) {
                                echo "<option value='{$d['id']}'>" . htmlspecialchars($d['name']) . "</option>";
                            }
                            ?>
                        </select>
                        <textarea name="message" class="form-control mb-2" placeholder="Type message..." required></textarea>
                        <button name="send_message" class="btn btn-success w-100"><i class="bi bi-send"></i> Send</button>
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 border-0">
                    <h5><i class="bi bi-hourglass-split"></i> Pending Tests</h5>
                    <p>View all lab tests awaiting results.</p>
                    <a href="pending_tests.php" class="btn btn-warning w-100">View Pending</a>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card p-4 shadow-sm mt-4">
            <h5><i class="bi bi-activity"></i> Latest Lab Activities</h5>
            <hr>
            <?php
            $recent = $conn->query("SELECT * FROM lab_tests ORDER BY created_at DESC LIMIT 5");
            if ($recent && $recent->num_rows > 0):
            ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th><th>Patient</th><th>Test Type</th><th>Status</th><th>Requested By</th><th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($row = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['test_type']) ?></td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['requested_by']) ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No recent lab activities found.</div>
            <?php endif; ?>
        </div>

        <!-- Messages -->
        <div class="card p-4 shadow-sm mt-4">
            <h5><i class="bi bi-chat-dots"></i> Real-Time Messages & Notifications</h5>
            <hr>
            <div id="messages" class="msg-box"></div>
        </div>
    </div>
</div>

<script>
    function loadMessages() {
        fetch('fetch_messages_lab.php')
            .then(res => res.text())
            .then(html => { document.getElementById('messages').innerHTML = html; });
    }
    loadMessages();
    setInterval(loadMessages, 30000);
</script>
</body>
</html>
