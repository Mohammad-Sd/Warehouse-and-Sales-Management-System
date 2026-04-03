<?php
include('connection.php');
$sentId = (int)$_POST['sentId'];
$output = array();
$columns = array(
    'id',
	'product.productName',
    'product.barcode',
    'product.retailPrice',
    'product.costPrice',
    'quantity',
    't',
    'tc'
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT returneditem.id,
    product.id AS pid,
    product.productName AS pn,
    product.barcode AS pb,
    returneditem.quantity, 
    product.costPrice AS cp,
    product.retailPrice AS rp
    FROM returneditem 
    LEFT JOIN product ON returneditem.product_id = product.id
    where salereport_id= $sentId";

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

// Search and order conditions remain the same
// ...
if(isset($_POST['search']['value'])) {
    $search_value = mysqli_real_escape_string($con, $_POST['search']['value']);
    $sql .= " AND (returneditem.id LIKE '%".$search_value."%'";
    $sql .= " OR product.productName LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
    $sql .= " OR product.costPrice LIKE '%".$search_value."%'";
    $sql .= " OR product.retailPrice LIKE '%".$search_value."%'";
    $sql .= " OR returneditem.quantity LIKE '%".$search_value."%')";

}

if(isset($_POST['order'])) {
    $column_index = $_POST['order'][0]['column'];
    $column_name = $columns[$column_index];
    $order_direction = $_POST['order'][0]['dir'];
    $sql .= " ORDER BY ".$column_name." ".$order_direction;
} else {
    $sql .= " ORDER BY returneditem.id DESC";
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
    // ... rest of the code ...
	$sub_array[] = $row['pb'];
    $sub_array[] = $row['rp'].'$';
    $sub_array[] = $row['cp'].'$';
    $sub_array[] = $row['quantity'];
    $t=$row['quantity']*$row['rp'];
    $sub_array[] = $t.'$';
    $tc=$row['quantity']*$row['cp'];
    $sub_array[] = $tc.'$';
    $sub_array[] = $t-$tc.'$';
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


