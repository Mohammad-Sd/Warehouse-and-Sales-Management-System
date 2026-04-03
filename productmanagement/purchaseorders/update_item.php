<?php 
include('connection.php');
$eq = $_POST['eq'];
$id = $_POST['id'];
$sql = "SELECT * FROM purchaseditem WHERE id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$volume=$row['singlevolume']*$eq;
$cost=$row['singlecost']*$eq;
$sql = "UPDATE `purchaseditem` SET  `quantity`= '$eq', `volume`= '$volume', `cost`= '$cost' WHERE id='$id' ";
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