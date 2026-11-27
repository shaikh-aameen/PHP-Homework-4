<?php

include 'db.php';

header("Content-type:text/csv");
header("Content-disposition:attachment; filename= employee.csv");

$output = fopen("php://output","w");
fputcsv($output,array("Employee_ID","Employee_Name","Department","Designation","Salary","Joining_Date","Email"));
$result = $conn->query("select * from employee");
while($row = $result->fetch_assoc()){
    fputcsv($output,$row);
}

?>
