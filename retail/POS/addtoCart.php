<?php
$pid = $_GET['pid'];
include('connection.php');

// Upsert operation in the 'cart' table
$sql = "INSERT INTO cart (`product_id`, `quantity`) VALUES ($pid, 1)
        ON DUPLICATE KEY UPDATE `quantity` = `quantity` + 1";
$query = mysqli_query($con, $sql);

// Update operation in the 'rstock' table


if ($query) {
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