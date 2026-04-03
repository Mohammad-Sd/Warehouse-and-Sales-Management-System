<?php 
include('connection.php');
$id = $_POST['id'];
$pid = $_POST['pid'];
$bid = $_POST['bid'];
$q= $_POST['q'];
$sql2 = "SELECT * FROM rstock where product_id = $pid";
$query2 = mysqli_query($con,$sql2);
$row = mysqli_fetch_assoc($query2);
$nq = $row['quantity']+$q;
$sql = "UPDATE `rstock` SET  `quantity`= '$nq'  where product_id = $pid";
$query= mysqli_query($con,$sql);
$sql2 = "SELECT * FROM wstock where product_id = $pid";
$query2 = mysqli_query($con,$sql2);
$row = mysqli_fetch_assoc($query2);
$wnq = $row['quantity']-$q;
$sql = "UPDATE `wstock` SET  `quantity`= '$wnq'  where product_id = $pid";
$query= mysqli_query($con,$sql);
$sql2 = "SELECT * FROM stoitem where id = $id";
$query2 = mysqli_query($con,$sql2);
$row = mysqli_fetch_assoc($query2);
$sentId = $row['sto_id'];
$c = $row['singlecost']*$q;
$sql = "INSERT INTO `storeportquantity` (`stoItem_id`,`product_id`,`br_id`,`quantity`,`cost`,`recieved`,`costOfReceived`,`sto_id`) values ($id, $pid,$bid,$q,$c,$q,$c,$sentId)";
$query= mysqli_query($con,$sql);
$sql = "UPDATE `stoitem` SET  `confirmed`= 1  where id = $id";
$query= mysqli_query($con,$sql);


$cvolume = 0;
$sql10 = "SELECT 
product.boxVolume AS pv,
rstock.quantity
FROM rstock 
LEFT JOIN product ON rstock.product_id = product.id
LEFT JOIN brand ON rstock.brand_id = brand.id";
$query10 = mysqli_query($con, $sql10);
$r10= mysqli_num_rows($query10);
for($i=0; $i<$r10; $i++) {
$row10 = mysqli_fetch_assoc($query10);
$consumed=$row10['quantity']*$row10['pv'];
$cvolume+=$consumed;
}
$sql10 = "SELECT * FROM retailcapacity where id = 1";
$query10= mysqli_query($con,$sql10);
$row10 = mysqli_fetch_assoc($query10);
$cap=$row10['capacity'];

$rem=$cap-$cvolume;
$sql10 = "UPDATE `retailcapacity` SET  `consumed`=$cvolume, `remaining`=$rem WHERE id=1 ";
$query10= mysqli_query($con,$sql10);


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