<?php
session_start();
require_once "db.php";

// Restrict to logged-in users
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];
$user_role = $user['role'];
$user_name = $user['name'];

// --- Send Message ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id'], $_POST['message'])) {
    $receiver_id = intval($_POST['receiver_id']);
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $user_id, $receiver_id, $message);
        $stmt->execute();
    }
}

// --- Fetch All Users for Dropdown ---
$users = [];
$users_sql = $conn->query("SELECT id, name, role FROM users WHERE id != $user_id ORDER BY role, name ASC");
while ($u = $users_sql->fetch_assoc()) {
    $users[] = $u;
}

// --- Fetch Messages (sent or received) ---
$sql = "SELECT m.*, 
               s.name AS sender_name, 
               r.name AS receiver_name 
        FROM messages m
        LEFT JOIN users s ON m.sender_id = s.id
        LEFT JOIN users r ON m.receiver_id = r.id
        WHERE m.sender_id = ? OR m.receiver_id = ?
        ORDER BY m.sent_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$messages = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages | Health Records System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .card { border-radius: 15px; }
        .chat-box { height: 400px; overflow-y: auto; }
        .sent { background-color: #d1e7dd; border-radius: 12px 12px 0 12px; padding: 10px; margin-bottom: 10px; }
        .received { background-color: #f8d7da; border-radius: 12px 12px 12px 0; padding: 10px; margin-bottom: 10px; }
        .msg-meta { font-size: 0.8rem; color: #6c757d; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">💬 Messages Center</h3>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <!-- Send Message Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Send New Message</div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <select name="receiver_id" class="form-select" required>
                            <option value="">-- Select Recipient --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['role']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-success w-100">Send</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Message List -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">Inbox & Sent Messages</div>
        <div class="card-body chat-box">
            <?php if ($messages->num_rows > 0): ?>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                    <div class="<?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>">
                        <strong>
                            <?= $msg['sender_id'] == $user_id ? 'You → ' . htmlspecialchars($msg['receiver_name']) : htmlspecialchars($msg['sender_name']) . ' → You' ?>
                        </strong>
                        <p class="mb-1"><?= htmlspecialchars($msg['message']) ?></p>
                        <p class="msg-meta mb-0"><?= date("d M Y, h:i A", strtotime($msg['sent_at'])) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted text-center">No messages yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
