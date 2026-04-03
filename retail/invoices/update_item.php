<?php 
include('connection.php');
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');
$eq = $_POST['eq'];
$id = $_POST['id'];
$sql = "SELECT * FROM selleditem WHERE id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$dif=$row['quantity']-$eq;
$rec_id=$row['receipt_id'];
$pr_id=$row['product_id'];
$sql = "UPDATE `selleditem` SET  `quantity`= '$eq' where id=$id";
$query= mysqli_query($con,$sql);

$sql = "UPDATE `receipt` SET  `returned`= 1 where id=$rec_id";
$query= mysqli_query($con,$sql);

$sql2 = "SELECT id FROM salereport ORDER BY id DESC LIMIT 1";
$query2 = mysqli_query($con, $sql2);
$row = mysqli_fetch_assoc($query2);
$last_id = $row['id'];

$sql = "INSERT INTO returneditem (selleditem_id,product_id,quantity,receipt_id,date,salereport_id) values ($id,$pr_id,$dif,$rec_id,'$d',$last_id)";
$query= mysqli_query($con,$sql);

$sql = "UPDATE `rstock` SET  `quantity`= `quantity`+$dif where product_id=$pr_id";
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