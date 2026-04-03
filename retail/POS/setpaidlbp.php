<?php
$lbp = $_GET['rate'];
include('connection.php');

$sql2 = "SELECT * FROM lbp_rate WHERE id=1";
  $query2 = mysqli_query($con, $sql2);
  $row = mysqli_fetch_assoc($query2);
  $rate = $row['rate'];
$usd=$lbp/$rate;

// Update operation in the 'rstock' table
$sql2 = "UPDATE `paidlbp` SET `paidlbp` = $lbp WHERE `id` = 1";
$query2 = mysqli_query($con, $sql2);

$sql2 = "UPDATE `paidusd` SET `paidusd` = $usd WHERE `id` = 1";
$query2 = mysqli_query($con, $sql2);

if ( $query2) {
    echo 'success';
} else {
    // If any query fails, output the error
    die('Error in query: ' . mysqli_error($con));
}
//$sql2 = "SELECT * FROM cart ";
//$query2 = mysqli_query($con,$sql2);
//$row = mysqli_fetch_assoc($query2);
//$nq = $row['quantity']+$q;
$loc='location:POS.php';
header($loc);
?>