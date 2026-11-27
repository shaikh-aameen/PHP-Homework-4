<?php

$conn = new mysqli("localhost","root","","php",3306);

if(!$conn){
    echo "Connection failed";
}

?>