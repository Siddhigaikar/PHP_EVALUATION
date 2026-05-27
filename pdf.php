<?php
include 'db.php';
require 'vendor/autoload.php';

$result=$conn->query("select * from menu_items");

$pdf=new TCPDF();
$pdf->AddPage();
$pdf->SetFont('Times','',12);

$html="<h2>Menu Report</h2><table border='1'>";

while($row=$result->fetch_assoc()){
$html.="
<tr>
<td>{$row['id']}</td>
<td>{$row['item_name']}</td>
<td>{$row['price']}</td>
<td>{$row['category']}</td>
</tr>
";
}

$html.="</table>";

$pdf->writeHTML($html);
$pdf->Output("menu.pdf","D");
?>