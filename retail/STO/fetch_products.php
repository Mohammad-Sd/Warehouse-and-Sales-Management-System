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
    'barcode',
    'wstock.quantity'
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT product.id,
product.productName,
brand.cat_name AS catName, 
brand.name AS brandName, 
product.costPrice, 
product.retailPrice, 
product.boxVolume, 
product.barcode,
wstock.quantity AS quantity 
FROM product 
LEFT JOIN brand ON product.brand_Id = brand.id
LEFT JOIN wstock ON product.id = wstock.product_id
";

// Total number of rows without filtering
$totalQuery = "SELECT COUNT(*) as total FROM product";
$totalResult = mysqli_query($con, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total_all_rows = $totalRow['total'];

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
    $sql .= " OR wstock.quantity LIKE '%".$search_value."%'";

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
    $sub_array[] = $row['id'];
    $sub_array[] = $row['productName'];
	$sub_array[] = $row['catName']; // Use the joined brand name
    $sub_array[] = $row['brandName']; // Use the joined brand name
    // ... rest of the code ...
	$sub_array[] = $row['costPrice'].'$';
	$sub_array[] = $row['retailPrice'].'$';
	$sub_array[] = $row['boxVolume'].'m³';
	$sub_array[] = $row['barcode'];
    $sub_array[] = $row['quantity'];
    $sub_array[] = '<input type="number" min="1" max="'.$row['quantity'].'" id="q[]" name="q['.$row['id'].']" class="form-control">';
	$sub_array[] = '<input type="checkbox" id="cb[]" name="cb[]" value="'.$row['id'].'">';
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

