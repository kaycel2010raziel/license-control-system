<?php
$host="db";
$user="licuser";
$password="licpass";
$db="licencias";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){
 die("Error DB");
}
?>