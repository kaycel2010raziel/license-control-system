<?php
session_start();
if(!isset($_SESSION['user'])){
 header("Location: modules/auth/login.php");
 exit;
}
header("Location: dashboard.php");
?>