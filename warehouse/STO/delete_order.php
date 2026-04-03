<?php 
include('connection.php');

$user_id = $_POST['id'];
$sql2 = "DELETE FROM stoitem WHERE sto_id='$user_id'";
$delQuery =mysqli_query($con,$sql2);
$sql = "DELETE FROM sto WHERE id='$user_id'";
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