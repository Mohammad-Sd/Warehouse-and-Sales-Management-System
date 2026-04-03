<?php
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');
include('connection.php');
$id=$_GET['stoid'];
echo $id;

$sql = "SELECT sto.*, COALESCE(SUM(si.cost), 0) AS TotalCost, COALESCE(SUM(si.volume), 0) AS TotalVolume
FROM sto sto
LEFT JOIN stoitem si ON sto.id = si.sto_id
WHERE sto.id = '$id'";
$query= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$tv=$row['TotalVolume'];

$sql = "SELECT * FROM retailcapacity where id = 1";
$query= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$rem=$row['remaining'];

if($tv<=$rem){
$sql = "UPDATE `sto` SET  `dateSent`= '$d', `status`= 'sent' WHERE id='$id' ";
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
echo 'done';
$loc='location:../home.php#sto';
header($loc);
?>