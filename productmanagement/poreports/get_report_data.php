<?php include('connection.php');
$id = $_POST['id'];
$sql = "SELECT po.*, COALESCE(SUM(pi.cost), 0) AS TotalCost, COALESCE(SUM(pi.volume), 0) AS TotalVolume
FROM purchaseorder po
LEFT JOIN purchaseditem pi ON po.id = pi.po_id where po.id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
echo json_encode($row);
?>
