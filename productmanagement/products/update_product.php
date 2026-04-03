<?php 
include('connection.php');
$ename = $_POST['ename'];
$ecostPrice= $_POST['ecostPrice'];
$eretailPrice = $_POST['eretailPrice'];
$eheight = $_POST['eheight'];
$elength = $_POST['elength'];
$ewidth = $_POST['ewidth'];
$evolume = $_POST['evolume'];
$ebarcode = $_POST['ebarcode'];
$edescription = $_POST['edescription'];
$id = $_POST['id'];

$sql = "UPDATE `product` SET  `productName`= '$ename', `costPrice`='$ecostPrice' , `retailPrice`='$eretailPrice', `boxHeight`='$eheight', `boxLength`='$elength', `boxWidth`='$ewidth', `boxVolume`='$evolume', `barcode`='$ebarcode', `description`='$edescription' WHERE id='$id' ";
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