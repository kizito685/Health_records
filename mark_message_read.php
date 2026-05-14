<?php
session_start();
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit(); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_id'])) {
    $mid = intval($_POST['message_id']);
    $stmt = $conn->prepare("UPDATE messages SET status = 1 WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $mid);
        $stmt->execute();
        $stmt->close();
    }
}
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'admin_dashboard.php'));
exit();
