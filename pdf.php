<?php

include 'db.php';
require 'vendor/autoload.php';

$result = $conn->query("select * from Hospital");
$pdf = new TCPDF();
$pdf->setPrintHeader(false);
$pdf->AddPage();
$pdf->SetFont("times","I",12);
$html = '<table border="2" cellpadding="20">
            <tr>
                <td>Appointment ID</td>
                <td>Patient Name</td>
                <td>Doctor Name</td>
                <td>Department</td>
                <td>Appointment Date</td>
                <td>Appointment Time</td>
                <td>Appointment Status</td>
            </tr>';
while($row = $result->fetch_assoc()){
$html .= '<tr>
            <td>'.$row["id"].'</td>
            <td>'.$row["pname"].'</td>
            <td>'.$row["dname"].'</td>
            <td>'.$row["dept"].'</td>
            <td>'.$row["date"].'</td>
            <td>'.$row["time"].'</td>
            <td>'.$row["status"].'</td>
        </tr>';
}
$html .= '</table>';
$pdf->writeHtml($html,true,false,true,false,'');
$pdf->Output("Hospital_Appointment_Details.pdf","D");
?>