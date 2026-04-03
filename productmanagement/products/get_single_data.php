<?php include('connection.php');
$id = $_POST['id'];
$sql = "SELECT product.productName, brand.cat_name AS catName, brand.name AS brandName, product.costPrice, product.retailPrice, product.boxHeight, product.boxLength, product.boxWidth, product.boxVolume, product.barcode, product.description FROM product LEFT JOIN brand ON product.brand_Id = brand.id WHERE product.id='$id' LIMIT 1";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
echo json_encode($row);
?>
