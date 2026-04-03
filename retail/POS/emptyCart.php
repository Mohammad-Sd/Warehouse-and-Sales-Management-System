<?php 
include('connection.php');
// Assuming $con is the active database connection
$sql2 = "DELETE FROM cart"; // Deletes all records from the cart table
$query2 = mysqli_query($con, $sql2);

if ($query2) {
    // If the query was successful, redirect to POS.php
    header('Location: POS.php');
    exit(); // Ensures no further code is executed after redirection
} else {
    // If the query failed, handle the error
    echo "Error: " . mysqli_error($con);
}
?>
