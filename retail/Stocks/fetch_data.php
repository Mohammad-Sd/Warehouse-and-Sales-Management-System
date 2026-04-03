<?php
include('connection.php');
$output = array();
$columns = array(
    'product.id',
	'product.productName',
    'brand.cat_name', // Adjusted to reference the brand name
    'brand.name',
    'product.costPrice',
    'product.boxHeight',
    'product.boxVolume',
    'product.barcode',
    'quantity',
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT 
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    product.costPrice AS cp,
    product.boxHeight AS ph,
    product.boxVolume AS pv,
    product.barcode AS pb,
    rstock.quantity
    FROM rstock 
    LEFT JOIN product ON rstock.product_id = product.id
    LEFT JOIN brand ON rstock.brand_id = brand.id";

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
    $sql .= " OR product.boxHeight LIKE '%".$search_value."%'";
    $sql .= " OR product.boxVolume LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
    $sql .= " OR rstock.quantity LIKE '%".$search_value."%'";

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
    $sub_array[] = '<div style="color:white">'.$row['pid'].'</div>';
    $sub_array[] = '<div style="color:white">'.$row['pn'].'</div>';
	$sub_array[] = '<div style="color:white">'.$row['catName'].'</div>'; // Use the joined brand name
    $sub_array[] = '<div style="color:white">'.$row['brandName'].'</div>'; // Use the joined brand name
    // ... rest of the code ...
	$sub_array[] = '<div style="color:white">'.$row['cp'].'$'.'</div>';
	$sub_array[] = '<div style="color:white">'.$row['ph'].'m'.'</div>';
	$sub_array[] = '<div style="color:white">'.$row['pv'].'m³'.'</div>';
	$sub_array[] = '<div style="color:white">'.$row['pb'].'</div>';
	$sub_array[] = '<div style="color:white">'.$row['quantity'].'</div>';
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


