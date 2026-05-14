<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user'])) exit('Unauthorized');
if (!isset($_POST['id']) || !isset($_POST['reply'])) exit('Missing data');

$doctor = $_SESSION['user'];
$reply = trim($_POST['reply']);
$message_id = (int)$_POST['id'];

// Find sender of original message
$q = $conn->prepare("SELECT sender_id FROM messages WHERE id = ?");
$q->bind_param("i", $message_id);
$q->execute();
$res = $q->get_result();
if ($res->num_rows == 0) exit('Message not found');

$original = $res->fetch_assoc();
$receiver_id = $original['sender_id'];

// Send reply back
$insert = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_at) VALUES (?, ?, ?, NOW())");
$insert->bind_param("iis", $doctor['id'], $receiver_id, $reply);
$insert->execute();

echo "Reply sent";
?>
