<?php
    require_once 'connection.php';
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');

$sql2 = "SELECT id FROM salereport ORDER BY id DESC LIMIT 1";
$query2 = mysqli_query($con, $sql2);
$row = mysqli_fetch_assoc($query2);
$last_id = $row['id'];

// Update operation in the 'rstock' table
$sql = "UPDATE `salereport` set `close` = '$d' WHERE `id` = $last_id";
$query = mysqli_query($con, $sql);
$loc='location:POS.php';
header($loc);
?>