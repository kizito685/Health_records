<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Health Records</title>
  <link href="assets/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🏥 Health Records</a>
    <div class="d-flex">
      <span class="text-white me-3">Hello, <?= $user['username']; ?> (<?= ucfirst($user['role']); ?>)</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-4">📊 Dashboard</h3>

  <div class="row g-4">
    <!-- Patients -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-people-fill text-primary" style="font-size:3rem;"></i>
          <h5 class="mt-3">Patients</h5>
          <p class="text-muted">Manage patient details</p>
          <a href="patients.php" class="btn btn-primary w-100">View Patients</a>
        </div>
      </div>
    </div>

    <!-- Doctors -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-person-badge-fill text-success" style="font-size:3rem;"></i>
          <h5 class="mt-3">Doctors</h5>
          <p class="text-muted">View & manage doctors</p>
          <a href="doctors.php" class="btn btn-success w-100">View Doctors</a>
        </div>
      </div>
    </div>

    <!-- Medical Records -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-file-medical-fill text-danger" style="font-size:3rem;"></i>
          <h5 class="mt-3">Records</h5>
          <p class="text-muted">Access patient records</p>
          <a href="records.php" class="btn btn-danger w-100">View Records</a>
        </div>
      </div>
    </div>

    <!-- Appointments -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="bi bi-calendar-check-fill text-warning" style="font-size:3rem;"></i>
          <h5 class="mt-3">Appointments</h5>
          <p class="text-muted">Schedule & track visits</p>
          <a href="appointments.php" class="btn btn-warning text-white w-100">View Appointments</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
