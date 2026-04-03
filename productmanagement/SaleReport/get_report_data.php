<?php include('connection.php');
$id = $_POST['id'];
$sql = "SELECT sr.*, user.username AS nam
FROM salereport sr
LEFT JOIN user ON sr.user_id = user.id where sr.id=$id";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
echo json_encode($row);
?>
