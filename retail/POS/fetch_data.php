<?php
include('connection.php');
$output = array();
$columns = array(
    '',
	'product.productName',
    'brand.cat_name', // Adjusted to reference the brand name
    'brand.name',
    'product.retailPrice',
    'product.barcode',
    'quantity',
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT 
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    product.retailPrice AS rp,
    product.barcode AS pb,
    rstock.quantity
    FROM rstock 
    LEFT JOIN product ON rstock.product_id = product.id
    LEFT JOIN brand ON rstock.brand_id = brand.id
    WHERE rstock.quantity>0";

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

// Search and order conditions remain the same
// ...
if(isset($_POST['search']['value'])) {
    $search_value = mysqli_real_escape_string($con, $_POST['search']['value']);
    $sql .= " AND (product.productName LIKE '%".$search_value."%'";
    $sql .= " OR brand.cat_name LIKE '%".$search_value."%'";
    $sql .= " OR brand.name LIKE '%".$search_value."%'";
    $sql .= " OR product.retailPrice LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
    $sql .= " OR rstock.quantity LIKE '%".$search_value."%')";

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
    $sub_array[] = '<a href="addtoCart.php?pid='.$row['pid'].'">✅</span></a>';
    $sub_array[] = $row['pn'];
	$sub_array[] = $row['catName']; // Use the joined brand name
    $sub_array[] = $row['brandName']; // Use the joined brand name
    // ... rest of the code ...
	$sub_array[] = $row['rp'].'$';
	$sub_array[] = $row['pb'];
	$sub_array[] = $row['quantity'];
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


