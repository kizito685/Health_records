<?php
session_start();
require_once 'db.php';

// ✅ Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['user'];
$admin_id = $admin['id'];

// ✅ Handle message sending
$send_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver_id = intval($_POST['receiver_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($message === '') {
        $send_error = "Message cannot be empty.";
    } else {
        if ($receiver_id === 0) {
            // Broadcast
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at, status) VALUES (?, 0, ?, NOW(), 0)");
            $stmt->bind_param("is", $admin_id, $message);
            $stmt->execute();
            $stmt->close();
        } else {
            // Private message
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at, status) VALUES (?, ?, ?, NOW(), 0)");
            $stmt->bind_param("iis", $admin_id, $receiver_id, $message);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// ✅ Fetch messages (sent, received, and broadcast)
$query = "
    SELECT m.*, 
           s.name AS sender_name, s.role AS sender_role,
           r.name AS receiver_name, r.role AS receiver_role
    FROM messages m
    LEFT JOIN users s ON m.sender_id = s.id
    LEFT JOIN users r ON m.receiver_id = r.id
    WHERE m.sender_id = ? OR m.receiver_id = ? OR m.receiver_id = 0
    ORDER BY m.sent_at DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $admin_id, $admin_id);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();

// ✅ Get list of users for sending
$users = $conn->query("SELECT id, name, role FROM users WHERE role IN ('doctor','nurse','pharmacist','lab_technician') ORDER BY role, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Messages | Hospital System</title>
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
.container {
    background: rgba(255,255,255,0.9);
    margin-top: 70px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.message-box {
    border: 1px solid #ddd;
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    max-height: 500px;
    overflow-y: auto;
}
.message {
    margin-bottom: 15px;
    padding: 10px 15px;
    border-radius: 10px;
}
.sent {
    background: #d1e7dd;
    text-align: right;
}
.received {
    background: #f8d7da;
}
.broadcast {
    background: #cfe2ff;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <h3 class="mb-4"><i class="fa fa-envelope text-primary me-2"></i>Admin Messages</h3>

    <!-- Send form -->
    <?php if ($send_error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($send_error) ?></div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="receiver_id" class="form-select">
                    <option value="0">Broadcast (send to everyone)</option>
                    <?php while($u = $users->fetch_assoc()): ?>
                        <option value="<?= $u['id'] ?>"><?= ucfirst($u['role']) ?> - <?= htmlspecialchars($u['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" name="send_message" class="btn btn-primary"><i class="fa fa-paper-plane"></i> Send</button>
            </div>
        </div>
    </form>

    <!-- Messages -->
    <div class="message-box" id="messageBox">
        <?php while($m = $messages->fetch_assoc()): ?>
            <?php
                $is_sent = $m['sender_id'] == $admin_id;
                $is_broadcast = $m['receiver_id'] == 0;
                $class = $is_broadcast ? 'broadcast' : ($is_sent ? 'sent' : 'received');
            ?>
            <div class="message <?= $class ?>">
                <?php if ($is_broadcast): ?>
                    <strong><i class="fa fa-bullhorn"></i> Broadcast:</strong><br>
                <?php elseif ($is_sent): ?>
                    <strong>To <?= htmlspecialchars($m['receiver_name'] ?? 'Unknown') ?> (<?= ucfirst($m['receiver_role'] ?? '') ?>)</strong><br>
                <?php else: ?>
                    <strong>From <?= htmlspecialchars($m['sender_name'] ?? 'Unknown') ?> (<?= ucfirst($m['sender_role'] ?? '') ?>)</strong><br>
                <?php endif; ?>

                <?= nl2br(htmlspecialchars($m['message'])) ?><br>
                <small class="text-muted"><?= date("d M Y, h:i A", strtotime($m['sent_at'])) ?></small>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="text-center mt-3">
        <a href="admin_dashboard.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</div>

<script>
// Auto-refresh messages every 20 seconds
setInterval(() => {
    fetch('admin_messages.php')
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newBox = doc.querySelector('#messageBox');
        if (newBox) document.querySelector('#messageBox').innerHTML = newBox.innerHTML;
    });
}, 20000);
</script>
</body>
</html>
