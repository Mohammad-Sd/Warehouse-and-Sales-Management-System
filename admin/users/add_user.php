<?php 
include('connection.php');
$username = $_POST['username'];
$password = $_POST['password'];
$type = $_POST['type'];

$sql = "INSERT INTO `user` (`username`,`password`,`type`) values ('$username', '$password','$type' )";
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