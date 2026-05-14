<?php
require_once 'db.php';
require_once __DIR__ . '/vendor/autoload.php'; // ✅ If you’re using Dompdf via Composer

use Dompdf\Dompdf;

$sql = "SELECT drug_name, category, quantity, reorder_level, expiry_date, unit FROM inventory ORDER BY drug_name ASC";
$result = $conn->query($sql);

$html = "
<h2 style='text-align:center;'>Pharmacy Inventory Report</h2>
<table border='1' cellspacing='0' cellpadding='5' width='100%'>
<tr style='background:#007bff; color:white;'>
<th>#</th><th>Drug Name</th><th>Category</th><th>Quantity</th><th>Reorder Level</th><th>Expiry Date</th><th>Unit</th>
</tr>";

$i = 1;
while ($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$i}</td>
        <td>{$row['drug_name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['reorder_level']}</td>
        <td>{$row['expiry_date']}</td>
        <td>{$row['unit']}</td>
    </tr>";
    $i++;
}

$html .= "</table>
<p style='margin-top:20px;'>Generated on " . date("F j, Y, g:i a") . "</p>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("inventory_report.pdf", ["Attachment" => true]);
exit;
?>
