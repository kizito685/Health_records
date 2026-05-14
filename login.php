<?php
session_start();
require_once 'db.php';

// Initialize error variable to avoid warnings
$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validate input
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // Secure query
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            $_SESSION['user'] = $user;

            // Redirect user by role
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'doctor':
                    header("Location: doctor_dashboard.php");
                    break;
                case 'nurse':
                    header("Location: nurse_dashboard.php");
                    break;
                case 'pharmacist':
                    header("Location: pharmacist_dashboard.php");
                    break;
                case 'lab_technician':
                    header("Location: lab_dashboard.php");
                    break;
                default:
                    $error = "Unknown role. Please contact the administrator.";
                    session_unset();
                    session_destroy();
            }
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hospital System Login</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, rgba(13,110,253,0.85), rgba(6,18,50,0.9)), 
                  url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1600&q=80');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
    }

    .login-card {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 18px;
      backdrop-filter: blur(14px);
      box-shadow: 0 8px 32px rgba(0,0,0,0.25);
      padding: 40px 35px;
      width: 400px;
      animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-card h3 {
      text-align: center;
      font-weight: 600;
      color: #fff;
      margin-bottom: 1rem;
      text-shadow: 0 0 12px rgba(255,255,255,0.2);
    }

    .input-group {
      margin-bottom: 18px;
      background: rgba(255,255,255,0.95);
      border-radius: 12px;
      overflow: hidden;
      position: relative;
    }

    .input-group .form-control {
      border: none;
      height: 48px;
      padding-left: 45px;
      background: transparent;
      color: #062033;
    }

    .input-group .fa {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #0d6efd;
      font-size: 1rem;
    }

    .form-control:focus {
      outline: none;
      box-shadow: none;
    }

    .btn-login {
      width: 100%;
      background: linear-gradient(90deg,#0d6efd,#0b5ed7);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 12px;
      font-weight: 600;
      transition: 0.3s ease;
      box-shadow: 0 6px 16px rgba(13,110,253,0.3);
    }

    .btn-login:hover {
      background: linear-gradient(90deg,#0b5ed7,#0a53be);
      transform: translateY(-2px);
    }

    .bottom-text {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.95rem;
      color: #e9f0ff;
    }

    .bottom-text a {
      color: #fff;
      text-decoration: underline;
      font-weight: 600;
    }

    .alert-danger {
      border-radius: 10px;
      font-size: 0.95rem;
      background: rgba(255,0,0,0.1);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.3);
    }

    @media (max-width: 480px) {
      .login-card {
        width: 92%;
        padding: 30px 25px;
      }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3><i class="fa-solid fa-hospital-user me-2"></i>Hospital System</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="position-relative input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      </div>

      <div class="position-relative input-group">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" class="form-control" placeholder="Password" required autocomplete="current-password">
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3 small">
        <label class="text-light">
          <input type="checkbox" class="me-2"> Remember me
        </label>
        <a href="#" class="text-light text-decoration-none">Forgot?</a>
      </div>

      <button class="btn-login" type="submit">Login</button>

      <div class="bottom-text">
        Don’t have an account? <a href="register.php">Register</a>
      </div>
    </form>
  </div>
</body>
</html>
