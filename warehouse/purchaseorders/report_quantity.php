<?php 
include('connection.php');
$id = $_POST['id'];
$pid = $_POST['pid'];
$bid = $_POST['bid'];
$oq = $_POST['oq'];
$eq= $_POST['eq'];

$sql = "SELECT * FROM wstock where product_id = $pid";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$nq = $row['quantity']+$eq;
$sql2 = "UPDATE `wstock` SET  `quantity`= '$nq'  where product_id = $pid";
$query2= mysqli_query($con,$sql2);
$sql3 = "SELECT * FROM purchaseditem where id = $id";
$query3 = mysqli_query($con,$sql3);
$row = mysqli_fetch_assoc($query3);
$sentId = $row['po_id'];
$sc = $row['singlecost'];
$c = $sc*$oq;
$cr = $sc*$eq;
$sql4 = "INSERT INTO `reportquantity` (`pi_id`,`product_id`,`br_id`,`quantity`,`cost`,`recieved`,`costOfReceived`,`po_id`) values ($id, $pid,$bid,$oq,$c,$eq,$cr,$sentId)";
$query4= mysqli_query($con,$sql4);
$sql5 = "UPDATE `purchaseditem` SET  `reported`= 1  where id = $id";
$query5= mysqli_query($con,$sql5);

$cvolume = 0;
$sql10 = "SELECT 
product.boxVolume AS pv,
wstock.quantity
FROM wstock 
LEFT JOIN product ON wstock.product_id = product.id
LEFT JOIN brand ON wstock.brand_id = brand.id";
$query10 = mysqli_query($con, $sql10);
$r10= mysqli_num_rows($query10);
for($i=0; $i<$r10; $i++) {
$row10 = mysqli_fetch_assoc($query10);
$consumed=$row10['quantity']*$row10['pv'];
$cvolume+=$consumed;
}
$sql10 = "SELECT * FROM warehousecapacity where id = 1";
$query10= mysqli_query($con,$sql10);
$row10 = mysqli_fetch_assoc($query10);
$cap=$row10['capacity'];

$rem=$cap-$cvolume;
$sql10 = "UPDATE `warehousecapacity` SET  `consumed`=$cvolume, `remaining`=$rem WHERE id=1 ";
$query10= mysqli_query($con,$sql10);

if($query5 ==true)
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