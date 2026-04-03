<?php
session_start();
$_SESSION['rmanagerlogged']=false;
header('location:../login/login.php');
?>


