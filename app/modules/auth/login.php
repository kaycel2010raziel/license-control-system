<?php
session_start();
include("../../config/database.php");

if($_POST){
$user=$_POST['usuario'];
$pass=$_POST['password'];

$sql="SELECT * FROM users WHERE usuario='$user'";
$res=$conn->query($sql);

if($res->num_rows>0){
$row=$res->fetch_assoc();

if(password_verify($pass,$row['password'])){
$_SESSION['user']=$row['usuario'];
$_SESSION['rol']=$row['rol_id'];
header("Location: ../../dashboard.php");
}
}
}
?>

<form method="post">
<input name="usuario" placeholder="Usuario">
<input name="password" type="password" placeholder="Password">
<button type="submit">Login</button>
</form>