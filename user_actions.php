<?php
require_once __DIR__ . '/db.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

switch ($action) {
  case 'add':
    $stmt = $conn->prepare("INSERT INTO users (name,email,username,password,role,status) VALUES (?,?,?,?,?, 'active')");
    $stmt->bind_param("sssss", $_POST['name'], $_POST['email'], $_POST['username'], $_POST['password'], $_POST['role']);
    $stmt->execute();
    break;

  case 'update':
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, username=?, role=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['name'], $_POST['email'], $_POST['username'], $_POST['role'], $_POST['id']);
    $stmt->execute();
    break;

  case 'delete':
    $conn->query("DELETE FROM users WHERE id='$id'");
    break;

  case 'suspend':
    $conn->query("UPDATE users SET status='suspended' WHERE id='$id'");
    break;

  case 'activate':
    $conn->query("UPDATE users SET status='active' WHERE id='$id'");
    break;

  case 'reset':
    $conn->query("UPDATE users SET password='12345' WHERE id='$id'");
    break;
}

header("Location: admin_dashboard.php");
exit();
