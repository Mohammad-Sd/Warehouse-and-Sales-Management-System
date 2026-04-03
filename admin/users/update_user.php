<?php 
include('connection.php');
$username = $_POST['username'];
$password = $_POST['password'];
$type = $_POST['type'];
$id = $_POST['id'];

$sql = "UPDATE `user` SET  `username`='$username' , `password`= '$password', `type`='$type' WHERE id='$id' ";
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