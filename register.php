<?php
session_start();
require_once __DIR__ . '/db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username'] ?? '');
    $password = $conn->real_escape_string($_POST['password'] ?? '');
    $role     = $conn->real_escape_string($_POST['role'] ?? 'patient');

    // check exists
    $check = $conn->query("SELECT id FROM users WHERE username='$username' LIMIT 1");
    if ($check && $check->num_rows > 0) {
        $error = "Username already exists.";
    } else {
        $insert = $conn->query("INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
        if ($insert) {
            $success = "Account created — you can now login.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    html,body{height:100%;margin:0;font-family:'Inter',sans-serif;}
    body{
      background-image: url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1650&q=80');
      background-size: cover; background-position:center; position:relative;
    }
    body::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(6,18,50,0.2),rgba(6,18,50,0.28));}
    .wrap{position:relative;z-index:1;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px;}
    .glass{width:420px;padding:26px;border-radius:14px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.18);backdrop-filter:blur(10px);}
    .glass .tab{position:absolute;left:50%;transform:translateX(-50%);top:-18px;background:#fff;color:#062033;padding:6px 22px;border-radius:12px;font-weight:600;}
    .input-wrap{position:relative;margin-bottom:14px;}
    .input-wrap .fa{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(6,18,30,0.55);}
    .form-control{padding-left:44px;height:48px;border-radius:10px;border:none;background:rgba(255,255,255,0.95);color:#062033;}
    .btn-primary{width:100%;padding:12px;border-radius:12px;border:none;font-weight:700;}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="glass" style="position:relative;">
      <div class="tab">Register</div>
      <h3 style="text-align:center;color:#f6fbff;margin-top:6px;margin-bottom:14px;">Create Account</h3>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="input-wrap">
          <i class="fa-solid fa-user fa"></i>
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="input-wrap">
          <i class="fa-solid fa-lock fa"></i>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="input-wrap">
          <i class="fa-solid fa-user-shield fa"></i>
          <select name="role" class="form-control" required style="appearance:auto; padding-left:44px; height:48px;">
            <option value="patient">Patient</option>
            <option value="doctor">Doctor</option>
            <option value="nurse">Nurse</option>
            <option value="admin">Admin</option>
          </select>
        </div>

        <button class="btn btn-primary" type="submit">Create account</button>

        <p style="text-align:center;color:rgba(246,251,255,0.9);margin-top:12px;">
          Have an account? <a href="login.php" style="color:#dfefff;text-decoration:none;font-weight:600;">Login</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
