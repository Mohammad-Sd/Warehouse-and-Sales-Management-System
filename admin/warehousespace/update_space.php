<?php 
include('connection.php');
$cap = $_POST['cap'];

$sql = "UPDATE `warehousecapacity` SET  `capacity`=$cap  WHERE id=1 ";
$query= mysqli_query($con,$sql);
$lastId = mysqli_insert_id($con);
if($query ==true)
{
   
    $data = array(
        'status'=>'true',
       
    );

    echo json_encode($data);
}
else
{
     $data = array(
        'status'=>'false',
      
    );

    echo json_encode($data);
} 

?>