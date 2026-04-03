<?php 
include('connection.php');

$po_id = $_POST['id'];

date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');
$sql = "SELECT * FROM `purchaseditem` WHERE po_id='$po_id'";
$result= mysqli_query($con, $sql);
$r= mysqli_num_rows($result);
$state='complete';
for($i=0; $i<$r; $i++) {
    $row= mysqli_fetch_assoc($result);
if($row['reported']==1){$state='reported';}
}
$sql = "UPDATE `purchaseorder` set `DateReceived`='$d', `status`='$state'  WHERE id='$po_id'";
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