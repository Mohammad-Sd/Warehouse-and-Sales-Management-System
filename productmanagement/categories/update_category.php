<?php 
include('connection.php');
$name = $_POST['name'];
$id = $_POST['id'];

$sql = "SELECT * FROM category where id=$id";
$query= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$oldname = $row['name'];

$sql = "UPDATE `brand` SET  `cat_name`='$name' WHERE cat_name='$oldname' ";
$query= mysqli_query($con,$sql);

$sql = "UPDATE `category` SET  `name`='$name' WHERE id=$id";
$query= mysqli_query($con,$sql);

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