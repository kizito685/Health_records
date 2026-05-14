<?php
require_once "db.php";
session_start();

// Ensure only pharmacist can perform this
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pharmacist') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE prescriptions SET status = 'Dispensed' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Prescription marked as dispensed successfully.";
    } else {
        $_SESSION['error'] = "Error updating prescription.";
    }

    header("Location: view_prescriptions.php");
    exit();
} else {
    header("Location: view_prescriptions.php");
    exit();
}
?>
