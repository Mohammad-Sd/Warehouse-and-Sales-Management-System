<?php
$pid = $_GET['pid'];
$q = $_GET['q'];
include('connection.php');


// Update operation in the 'rstock' table
$sql2 = "UPDATE `cart` SET `quantity` = $q WHERE `product_id` = $pid";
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