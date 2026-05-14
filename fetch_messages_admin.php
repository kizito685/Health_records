<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    exit('<p>Unauthorized</p>');
}

$admin_id = $_SESSION['user']['id'];

// Fetch messages: private to/from admin OR broadcast (receiver_id = 0)
$sql = "SELECT m.*, 
               s.name AS sender_name, s.role AS sender_role,
               r.name AS receiver_name, r.role AS receiver_role
        FROM messages m
        LEFT JOIN users s ON m.sender_id = s.id
        LEFT JOIN users r ON m.receiver_id = r.id
        WHERE (m.sender_id = ? OR m.receiver_id = ? OR m.receiver_id = 0)
        ORDER BY m.sent_at DESC
        LIMIT 200";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $admin_id, $admin_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $sender = ($row['sender_id'] == $admin_id) ? 'You' : htmlspecialchars($row['sender_name'] . ' (' . ucfirst($row['sender_role']) . ')');
        $to = ($row['receiver_id'] == 0) ? 'All (Broadcast)' : (($row['receiver_id'] == $admin_id) ? 'You' : htmlspecialchars($row['receiver_name'] . ' (' . ucfirst($row['receiver_role']) . ')'));
        $statusBadge = $row['status'] == 0 ? '<span class="badge bg-warning text-dark">Unread</span>' : '<span class="badge bg-success">Read</span>';
        echo "<div class='mb-2 p-2 border rounded'>";
        echo "<div><strong>{$sender}</strong> → <em>{$to}</em> {$statusBadge}</div>";
        echo "<div class='mt-1'>" . nl2br(htmlspecialchars($row['message'])) . "</div>";
        echo "<div class='text-muted small mt-1'>{$row['sent_at']}</div>";
        // Add Mark as Read button (only show if unread and admin is receiver or broadcast)
        if ($row['status'] == 0 && ($row['receiver_id'] == $admin_id || $row['receiver_id'] == 0)) {
            echo "<div class='mt-2'><form method='POST' action='mark_message_read.php' style='display:inline'>
                    <input type='hidden' name='message_id' value='" . intval($row['id']) . "'>
                    <button class='btn btn-sm btn-outline-success'>Mark as Read</button>
                  </form></div>";
        }
        echo "</div>";
    }
} else {
    echo "<p class='text-muted text-center'>No messages yet.</p>";
}
$stmt->close();
