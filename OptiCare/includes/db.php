<?php
$conn = new mysqli("localhost","root","","opticare");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>