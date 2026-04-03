<?php include('connection.php');
$id = $_POST['id'];
$sql = "SELECT rr.*, user.username AS nam
FROM salereport rr
LEFT JOIN user ON rr.user_id = user.id where rr.id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
echo json_encode($row);
?>
