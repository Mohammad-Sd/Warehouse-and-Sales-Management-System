<?php 
include('connection.php');
$name = $_POST['brand'];
$catname = $_POST['bcat'];


$sql = "INSERT INTO `brand` (`name`,`cat_name`) values ('$name', '$catname')";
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
