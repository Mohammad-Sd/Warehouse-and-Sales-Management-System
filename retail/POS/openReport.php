<?php
    require_once 'connection.php';
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');

session_start();
$user = $_SESSION['rmanagerusername'];
$sql2 = "SELECT id FROM user where username='$user'";
$query2 = mysqli_query($con, $sql2);
$row = mysqli_fetch_assoc($query2);
$user_id = $row['id'];

// Update operation in the 'rstock' table
$sql2 = "INSERT into salereport (open,user_id) values ('$d',$user_id)";
$query2 = mysqli_query($con, $sql2);
$loc='location:POS.php';
header($loc);
?>