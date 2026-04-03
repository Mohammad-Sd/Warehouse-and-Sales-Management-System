<?php include('connection.php');
$id = $_POST['id'];
$sql = "SELECT sto.*, COALESCE(SUM(si.cost), 0) AS TotalCost, COALESCE(SUM(si.volume), 0) AS TotalVolume
FROM sto sto
LEFT JOIN stoitem si ON sto.id = si.sto_id where sto.id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
echo json_encode($row);
?>
