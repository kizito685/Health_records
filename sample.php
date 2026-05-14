<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'lecturer') {
    header("Location: login.php");
    exit();
}

$lecturer = $_SESSION['user'];
$user_id = $lecturer['id'];

// Fetch updated lecturer details (including profile photo)
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$lecturer = $result->fetch_assoc();

// Profile picture path
$profile_pic = !empty($lecturer['profile_pic']) ? 'uploads/' . $lecturer['profile_pic'] : 'assets/default-avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lecturer Dashboard | RCTI Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6fa;
            font-family: 'Poppins', sans-serif;
        }
        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #002B5B, #00458B);
            color: #fff;
            position: fixed;
            width: 250px;
            padding-top: 30px;
            transition: 0.3s;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .sidebar .profile {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar .profile img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid #fff;
            object-fit: cover;
        }
        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 15px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #1e3c72;
            border-left: 5px solid #ffc107;
        }
        /* Main content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: 0.3s;
        }
        .collapsed + .main-content {
            margin-left: 80px;
        }
        /* Topbar */
        .topbar {
            background: #fff;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h4 {
            margin: 0;
            font-weight: 600;
            color: #002B5B;
        }
        .topbar .icons i {
            margin-left: 20px;
            font-size: 18px;
            color: #002B5B;
            cursor: pointer;
        }
        /* Dashboard Cards */
        .dashboard-cards .card {
            border: none;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .dashboard-cards .card:hover {
            transform: translateY(-5px);
        }
        .dashboard-cards i {
            font-size: 40px;
            margin-bottom: 15px;
        }
        /* Footer */
        footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 14px;
            padding: 10px 0;
            border-top: 1px solid #ddd;
        }
        footer a {
            color: #00458B;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
        .toggle-btn {
            background: none;
            border: none;
            color: #002B5B;
            font-size: 22px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <h4>RCTI Lecturer</h4>
    <div class="profile">
        <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture">
        <h6 class="mt-2"><?php echo htmlspecialchars($lecturer['name']); ?></h6>
        <p style="font-size:13px;"><?php echo htmlspecialchars($lecturer['department']); ?></p>
    </div>
    <a href="lecturer_dashboard.php" class="active"><i class="fa-solid fa-home"></i> Dashboard</a>
    <a href="timetable.php"><i class="fa-solid fa-calendar"></i> Timetable</a>
    <a href="attendance_records.php"><i class="fa-solid fa-clipboard-list"></i> Attendance Records</a>
    <a href="mark_attendance.php"><i class="fa-solid fa-check"></i> Mark Attendance</a>
    <a href="manage_courses.php"><i class="fa-solid fa-book"></i> Manage Courses</a>
    <a href="upload_materials.php"><i class="fa-solid fa-upload"></i> Upload Materials</a>
    <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
    <a href="logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <div class="topbar">
        <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
        <h4>Welcome, <?php echo htmlspecialchars($lecturer['name']); ?></h4>
        <div class="icons">
            <i class="fa-solid fa-bell"></i>
            <i class="fa-solid fa-gear"></i>
        </div>
    </div>

    <div class="dashboard-cards row mt-4 g-4">
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-book text-primary"></i>
                <h5 class="mt-2">Your Courses</h5>
                <p>Manage and view all your assigned courses easily.</p>
                <a href="manage_courses.php" class="btn btn-primary btn-sm">Go</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-check text-success"></i>
                <h5 class="mt-2">Mark Attendance</h5>
                <p>Record daily attendance for your students.</p>
                <a href="mark_attendance.php" class="btn btn-success btn-sm">Go</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-calendar text-warning"></i>
                <h5 class="mt-2">Timetable</h5>
                <p>View and manage your class schedule.</p>
                <a href="timetable.php" class="btn btn-warning btn-sm text-white">Go</a>
            </div>
        </div>
    </div>

    <div class="dashboard-cards row mt-4 g-4">
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-upload text-info"></i>
                <h5 class="mt-2">Upload Materials</h5>
                <p>Share course materials and resources with students.</p>
                <a href="upload_materials.php" class="btn btn-info btn-sm text-white">Go</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-user text-secondary"></i>
                <h5 class="mt-2">Profile</h5>
                <p>View and edit your lecturer profile.</p>
                <a href="profile.php" class="btn btn-secondary btn-sm">Go</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <i class="fa-solid fa-clipboard-list text-danger"></i>
                <h5 class="mt-2">Attendance Records</h5>
                <p>Access and review your attendance logs.</p>
                <a href="attendance_records.php" class="btn btn-danger btn-sm">Go</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5">
        <p>&copy; <?php echo date('Y'); ?> RCTI Attendance System. Designed by <a href="#">Dennis Kizito</a>.</p>
    </footer>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('main-content');
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('collapsed');
    }
</script>

</body>
</html>
