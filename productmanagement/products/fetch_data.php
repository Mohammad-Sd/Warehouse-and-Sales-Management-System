<?php
include('connection.php');

$output = array();
$columns = array(
    'id',
    'productName',
	'brand.cat_name',
    'brand.name', // Adjusted to reference the brand name
    'costPrice',
    'retailPrice',
    'boxVolume',
    'barcode'
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT product.id, product.productName, brand.cat_name AS catName, brand.name AS brandName, product.costPrice, product.retailPrice, product.boxHeight, product.boxLength, product.boxWidth, product.boxVolume, product.barcode FROM product LEFT JOIN brand ON product.brand_Id = brand.id";

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

// Search and order conditions remain the same
// ...
if(isset($_POST['search']['value'])) {
    $search_value = mysqli_real_escape_string($con, $_POST['search']['value']);
    $sql .= " WHERE product.id LIKE '%".$search_value."%'";
    $sql .= " OR product.productName LIKE '%".$search_value."%'";
    $sql .= " OR brand.cat_name LIKE '%".$search_value."%'";
    $sql .= " OR brand.name LIKE '%".$search_value."%'";
    $sql .= " OR product.costPrice LIKE '%".$search_value."%'";
    $sql .= " OR product.retailPrice LIKE '%".$search_value."%'";
    $sql .= " OR product.boxVolume LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
}

if(isset($_POST['order'])) {
    $column_index = $_POST['order'][0]['column'];
    $column_name = $columns[$column_index];
    $order_direction = $_POST['order'][0]['dir'];
    $sql .= " ORDER BY ".$column_name." ".$order_direction;
} else {
    $sql .= " ORDER BY product.id DESC";
}

if($_POST['length'] != -1) {
    $start = $_POST['start'];
    $length = $_POST['length'];
    $sql .= " LIMIT ".$start.", ".$length;
}
// Execute the main query
$query = mysqli_query($con, $sql);
$count_rows = mysqli_num_rows($query);

// Prepare the data array
$data = array();
while($row = mysqli_fetch_assoc($query)) {
    $sub_array = array();
    $sub_array[] = '<div style="color:white">'.$row['id'].'</div>';
    $sub_array[] = '<div style="color:white">'.$row['productName'].'</div>';
	$sub_array[] = '<div style="color:white">'.$row['catName'].'</div>'; // Use the joined brand name
    $sub_array[] = '<div style="color:white">'.$row['brandName'].'</div>'; // Use the joined brand name
    // ... rest of the code ...
	$sub_array[] = '<div style="color:white">'.$row['costPrice'].'$</div>';
	$sub_array[] = '<div style="color:white">'.$row['retailPrice'].'$</div>';
	$sub_array[] = '<div style="color:white">'.$row['boxVolume'].'m³</div>';
	$sub_array[] = '<div style="color:white">'.$row['barcode'].'</div>';
	$sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" id="edit3" class="btn btn-info btn-sm editbtn" >Edit</a>  <a href="javascript:void();" data-id="'.$row['id'].'" id="delete3" class="btn btn-danger btn-sm deleteBtn" >Delete</a>';
    $data[] = $sub_array;
}

// Output
$output = array(
    'draw' => intval($_POST['draw']),
    'recordsTotal' => $count_rows,
    'recordsFiltered' => $total_all_rows,
    'data' => $data
);
echo json_encode($output);
?>

