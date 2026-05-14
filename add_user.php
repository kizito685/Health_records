<?php
session_start();
require_once __DIR__ . '/db.php';

// Only admins can add new users
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate
    if (empty($role) || empty($username) || empty($password)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: admin_dashboard.php");
        exit();
    }

    // Check if username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Username already taken!";
        header("Location: admin_dashboard.php");
        exit();
    }
    $check->close();

    // Insert (password is NOT hashed)
    $stmt = $conn->prepare("INSERT INTO users (username, password, role, name, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $password, $role, $name, $email);

    if ($stmt->execute()) {
        $_SESSION['success'] = ucfirst($role) . " added successfully!";
    } else {
        $_SESSION['error'] = "Error adding user: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: admin_dashboard.php");
    exit();
}
