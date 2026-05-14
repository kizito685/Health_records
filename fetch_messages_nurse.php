<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'nurse') {
    echo "<p class='text-danger'>Unauthorized</p>";
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Fetch messages involving this nurse
$query = "
    SELECT m.*, 
           s.name AS sender_name, 
           s.role AS sender_role, 
           r.name AS receiver_name 
    FROM messages m
    LEFT JOIN users s ON m.sender_id = s.id
    LEFT JOIN users r ON m.receiver_id = r.id
    WHERE m.receiver_id = ? OR m.sender_id = ?
    ORDER BY m.sent_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-muted'>No messages yet.</p>";
    exit();
}

echo "<div class='list-group'>";
while ($msg = $result->fetch_assoc()) {
    $isSent = $msg['sender_id'] == $user_id;
    $alignment = $isSent ? 'text-end' : 'text-start';
    $bubbleClass = $isSent ? 'bg-primary text-white' : 'bg-light text-dark';
    $role = ucfirst($msg['sender_role'] ?? 'Unknown');

    echo "
        <div class='list-group-item $alignment' style='border:none; background:transparent;'>
            <div class='d-inline-block p-2 rounded $bubbleClass' style='max-width:70%;'>
                <small><strong>{$msg['sender_name']} ($role)</strong></small><br>
                {$msg['message']}<br>
                <small class='text-muted'>" . date('M d, Y h:i A', strtotime($msg['sent_at'])) . "</small>
            </div>
        </div>
    ";
}
echo "</div>";
?>
