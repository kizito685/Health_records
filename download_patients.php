<?php
require_once 'db.php';
require_once 'vendor/autoload.php'; // Dompdf

use Dompdf\Dompdf;

// ✅ Check if patient ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("⚠️ Invalid Request: Patient ID missing.");
}

$patient_id = intval($_GET['id']);

// ✅ Fetch patient details
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient_result = $stmt->get_result();
$patient = $patient_result->fetch_assoc();

if (!$patient) {
    die("⚠️ Patient not found.");
}

// ✅ Fetch patient vitals
$stmt2 = $conn->prepare("SELECT * FROM vitals WHERE patient_id = ? ORDER BY recorded_at DESC");
$stmt2->bind_param("i", $patient_id);
$stmt2->execute();
$vitals_result = $stmt2->get_result();

// ✅ Prepare hospital details
$hospital_name = "Regional HealthCare Center";
$hospital_logo = "https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/Blue_caduceus.svg/800px-Blue_caduceus.svg.png"; // Online logo
$date = date("F j, Y, g:i A");

// ✅ Build the HTML for PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header img {
            width: 70px;
        }
        h1 {
            color: #007bff;
            margin: 5px 0;
        }
        h2 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: #fff;
        }
        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="' . $hospital_logo . '" alt="Logo">
    <h1>' . $hospital_name . '</h1>
    <p><strong>Patient Medical Report</strong></p>
</div>

<h2>Patient Information</h2>
<table>
    <tr><th>Full Name</th><td>' . htmlspecialchars($patient['full_name']) . '</td></tr>
    <tr><th>Gender</th><td>' . htmlspecialchars($patient['gender']) . '</td></tr>
    <tr><th>Age</th><td>' . htmlspecialchars($patient['age']) . '</td></tr>
    <tr><th>Contact</th><td>' . htmlspecialchars($patient['contact']) . '</td></tr>
    <tr><th>Assigned Doctor</th><td>' . htmlspecialchars($patient['assigned_doctor']) . '</td></tr>
    <tr><th>Status</th><td>' . htmlspecialchars($patient['status']) . '</td></tr>
    <tr><th>Admission Date</th><td>' . htmlspecialchars($patient['admission_date']) . '</td></tr>
</table>

<h2>Vital Records</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Temperature (°C)</th>
            <th>BP</th>
            <th>Pulse</th>
            <th>Respiration</th>
            <th>Weight (kg)</th>
            <th>Recorded By</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>';

if ($vitals_result->num_rows > 0) {
    while ($row = $vitals_result->fetch_assoc()) {
        $html .= '
        <tr>
            <td>' . $row['id'] . '</td>
            <td>' . htmlspecialchars($row['temperature']) . '</td>
            <td>' . htmlspecialchars($row['blood_pressure']) . '</td>
            <td>' . htmlspecialchars($row['pulse_rate']) . '</td>
            <td>' . htmlspecialchars($row['respiration_rate']) . '</td>
            <td>' . htmlspecialchars($row['weight']) . '</td>
            <td>' . htmlspecialchars($row['recorded_by']) . '</td>
            <td>' . htmlspecialchars($row['recorded_at']) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="8">No vital records found.</td></tr>';
}

$html .= '
    </tbody>
</table>

<div class="footer">
    Generated on ' . $date . ' | © ' . date("Y") . ' ' . $hospital_name . '
</div>

</body>
</html>';

// ✅ Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// ✅ Force download
$filename = "Patient_Report_" . str_replace(' ', '_', $patient['full_name']) . ".pdf";
$dompdf->stream($filename, ["Attachment" => true]);
exit;
?>
