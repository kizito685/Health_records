<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lab_technician') {
    exit("Unauthorized");
}

$user_id = $_SESSION['user']['id'];

// Fetch messages sent *to the lab technician*
$query = "SELECT m.id, u.name AS sender_name, u.role AS sender_role, m.message, m.sent_at
          FROM messages m
          JOIN users u ON m.sender_id = u.id
          WHERE m.receiver_id = ?
          ORDER BY m.sent_at DESC
          LIMIT 10";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-muted'>No messages yet.</p>";
} else {
    echo "<ul class='list-group'>";
    while ($msg = $result->fetch_assoc()) {
        echo "<li class='list-group-item'>
                <strong>{$msg['sender_name']} ({$msg['sender_role']})</strong><br>
                {$msg['message']}<br>
                <small class='text-muted'>".date("d M Y, h:i A", strtotime($msg['sent_at']))."</small>
              </li>";
    }
    echo "</ul>";
}
?>
