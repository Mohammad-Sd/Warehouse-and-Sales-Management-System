<?php
session_start();
$_SESSION['wmangerlogged']=false;
header('location:../login/login.php');
?>


