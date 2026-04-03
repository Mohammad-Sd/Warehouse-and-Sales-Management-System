<?php
session_start();
$_SESSION['pmanagerlogged']=false;
header('location:../login/login.php');
?>


