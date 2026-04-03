<?php 
include('connection.php');
$name = $_POST['name'];
$br_id = $_POST['br_id'];
$costPrice = $_POST['costPrice'];
$retailPrice = $_POST['retailPrice'];
$height = $_POST['height'];
$width = $_POST['width'];
$length = $_POST['length'];
$volume = $_POST['volume'];
$barcode = $_POST['barcode'];
$description = $_POST['description'];

$sql = "INSERT INTO `product` (`productName`,`brand_id`,`costPrice`,`retailPrice`,`boxHeight`,`boxLength`,`boxWidth`,`boxVolume`,`barcode`,`description`) values ('$name', $br_id ,$costPrice ,$retailPrice ,$height, $length, $width,$volume ,'$barcode' ,'$description' )";
$query= mysqli_query($con,$sql);
$lastId = mysqli_insert_id($con);
$sql2 = "INSERT INTO `wstock` (`product_id`,brand_id,quantity) values ($lastId,$br_id,0)";
$query2= mysqli_query($con,$sql2);
$sql3 = "INSERT INTO `rstock` (`product_id`,brand_id,quantity) values ($lastId,$br_id,0)";
$query3= mysqli_query($con,$sql3);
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