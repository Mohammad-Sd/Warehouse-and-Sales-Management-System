<?php
include('connection.php');
$sentId = (int)$_POST['sentId'];
$output = array();
$columns = array(
    'product.id',
	'product.productName',
    'brand.cat_name', // Adjusted to reference the brand name
    'brand.name',
    'singlecost',
    'singlevolume',
    'product.barcode',
    'quantity',
    'volume',
    'cost'
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT stoitem.id,
    stoitem.br_id,
    stoitem.confirmed,
    stoitem.reported,
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    stoitem.singlecost,
    product.boxHeight AS ph,
    stoitem.singlevolume,
    product.barcode AS pb,
    stoitem.quantity, 
    stoitem.volume,
    stoitem.cost 
    FROM stoitem 
    LEFT JOIN product ON stoitem.product_id = product.id
    LEFT JOIN brand ON stoitem.br_id = brand.id
    where sto_id= $sentId";

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

// Search and order conditions remain the same
// ...
if(isset($_POST['search']['value'])) {
    $search_value = mysqli_real_escape_string($con, $_POST['search']['value']);
    $sql .= " AND (product.id LIKE '%".$search_value."%'";
    $sql .= " OR product.productName LIKE '%".$search_value."%'";
    $sql .= " OR brand.cat_name LIKE '%".$search_value."%'";
    $sql .= " OR brand.name LIKE '%".$search_value."%'";
    $sql .= " OR stoitem.singlecost LIKE '%".$search_value."%'";
    $sql .= " OR stoitem.singlevolume LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
    $sql .= " OR stoitem.quantity LIKE '%".$search_value."%'";
    $sql .= " OR stoitem.volume LIKE '%".$search_value."%'";
    $sql .= " OR stoitem.cost LIKE '%".$search_value."%')";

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
    $sub_array[] = $row['pid'];
    $sub_array[] = $row['pn'];
	$sub_array[] = $row['catName']; // Use the joined brand name
    $sub_array[] = $row['brandName']; // Use the joined brand name
    // ... rest of the code ...
	$sub_array[] = $row['singlecost'].'$';
	$sub_array[] = round($row['singlevolume'],6).'m³';
	$sub_array[] = $row['pb'];
	$sub_array[] = $row['quantity'];
    $sub_array[] = round($row['volume'],6).'m³';
    $sub_array[] = $row['cost'].'$';
	if ($row['confirmed'] == 0 && $row['reported'] == 0) {
        $sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" data-pid="'.$row['pid'].'" data-bid="'.$row['br_id'].'" data-q="'.$row['quantity'].'"  class="btn btn-info btn-sm editbtn" >Confirm</a><a href="javascript:void();" data-id="'.$row['id'].'" data-pid="'.$row['pid'].'" data-bid="'.$row['br_id'].'" data-q="'.$row['quantity'].'"  class="btn btn-danger btn-sm deleteBtn" >Report Quantity</a>';
    } else {
        $sub_array[] = ''; // Do not render the button
    }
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


