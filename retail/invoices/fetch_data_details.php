<?php
include('connection.php');
$sentId = $_POST['sentId'];
$output = array();
$columns = array(
    'id',
	'product.productName',
    'product.barcode',
    'product.retailPrice',
    'quantity',
    't'
);

// Main SQL query with JOIN to include brand name
$sql = "SELECT selleditem.id,
    product.id AS pid,
    product.productName AS pn,
    product.barcode AS pb,
    selleditem.quantity, 
    product.costPrice AS cp,
    product.retailPrice AS rp
    FROM selleditem 
    LEFT JOIN product ON selleditem.product_id = product.id
    where receipt_id= $sentId";

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

// Search and order conditions remain the same
// ...
if(isset($_POST['search']['value'])) {
    $search_value = mysqli_real_escape_string($con, $_POST['search']['value']);
    $sql .= " AND (selleditem.id LIKE '%".$search_value."%'";
    $sql .= " OR product.productName LIKE '%".$search_value."%'";
    $sql .= " OR product.barcode LIKE '%".$search_value."%'";
    $sql .= " OR product.retailPrice LIKE '%".$search_value."%'";
    $sql .= " OR selleditem.quantity LIKE '%".$search_value."%')";

}

if(isset($_POST['order'])) {
    $column_index = $_POST['order'][0]['column'];
    $column_name = $columns[$column_index];
    $order_direction = $_POST['order'][0]['dir'];
    $sql .= " ORDER BY ".$column_name." ".$order_direction;
} else {
    $sql .= " ORDER BY selleditem.id DESC";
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
    $sub_array[] = $row['quantity'];
    $t=$row['quantity']*$row['rp'];
    $sub_array[] = $t.'$';
    $sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'"  class="btn btn-info btn-sm editbtn" >Edit</a>
                    <a href="javascript:void();" data-id="'.$row['id'].'"  class="btn btn-danger btn-sm deleteBtn" >Delete</a>';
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


