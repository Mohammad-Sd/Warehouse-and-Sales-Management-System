<?php
$bid = $_POST['bcode'];
include('connection.php');


$sql2 = "SELECT * FROM product WHERE barcode='$bid'";
$query2 = mysqli_query($con,$sql2);
$row = mysqli_fetch_assoc($query2);
$pid = $row['id'];

$sql2 = "SELECT * FROM rstock WHERE product_id=$pid";
$query2 = mysqli_query($con,$sql2);
$row2 = mysqli_fetch_assoc($query2);
if($row2['quantity']>0){
// Upsert operation in the 'cart' table
$sql = "INSERT INTO cart (`product_id`, `quantity`) VALUES ($pid, 1)
        ON DUPLICATE KEY UPDATE `quantity` = `quantity` + 1";
$query = mysqli_query($con, $sql);}
else{    echo 'outof stock';
}

// Update operation in the 'rstock' table


if ($query2) {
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