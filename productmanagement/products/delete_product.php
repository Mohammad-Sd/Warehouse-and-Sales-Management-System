<?php 
include('connection.php');

$user_id = $_POST['id'];
$sql3 = "DELETE FROM rstock WHERE product_id='$user_id'";
$sql2 = "DELETE FROM wstock WHERE product_id='$user_id'";
$sql = "DELETE FROM product WHERE id='$user_id'";
$delQuery =mysqli_query($con,$sql3);
$delQuery =mysqli_query($con,$sql2);
$delQuery =mysqli_query($con,$sql);
if($delQuery==true)
{
	 $data = array(
        'status'=>'success',
       
    );

    echo json_encode($data);
}
else
{
     $data = array(
        'status'=>'failed',
      
    );

    echo json_encode($data);
} 

?>