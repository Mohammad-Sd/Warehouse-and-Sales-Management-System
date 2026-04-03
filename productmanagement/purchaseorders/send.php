<?php
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');
include('connection.php');
$id=$_GET['orderid'];
echo $id;

$sql = "SELECT po.*, COALESCE(SUM(pi.cost), 0) AS TotalCost, COALESCE(SUM(pi.volume), 0) AS TotalVolume
FROM purchaseorder po
LEFT JOIN purchaseditem pi ON po.id = pi.po_id
WHERE po.id = '$id'";
$query= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$tv=$row['TotalVolume'];

$sql = "SELECT * FROM warehousecapacity where id = 1";
$query= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$rem=$row['remaining'];

if($tv<=$rem){
$sql = "UPDATE `purchaseorder` SET  `dateSent`= '$d', `destination`= 'warehouse', `status`= 'sent' WHERE id='$id' ";
$query= mysqli_query($con,$sql);
$data = array(
    'status'=>'true',
);
echo json_encode($data);
}
else{ 
    $data = array(
        'status'=>'false',
    );
    echo json_encode($data);
}
$loc='location:../home.php#purchaseOrders';
header($loc);
?>