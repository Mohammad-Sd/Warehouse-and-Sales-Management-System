<?php
session_start();
$_SESSION['adminlogged']=false;
header('location:../login/login.php');
?>


