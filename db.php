<?php
$host = "localhost";   // Database host (usually localhost in XAMPP)
$user = "root";        // Your MySQL username (default in XAMPP is 'root')
$pass = "";            // Your MySQL password (default in XAMPP is empty)
$dbname = "health_records"; // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Debugging: Show which DB is being used
// Comment this out in production
//$db_selected = $conn->query("SELECT DATABASE()")->fetch_row()[0];
//echo "✅ Connected to database: " . $db_selected . "<br>";
?>
