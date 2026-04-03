<?php 
include('connection.php');

$po_id = $_POST['id'];

date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');
$sql = "UPDATE `sto` set `DateConfirmed`='$d', `status`='confirmed'  WHERE id='$po_id'";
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