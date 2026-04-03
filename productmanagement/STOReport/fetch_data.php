<?php include('connection.php');

$output= array();
$sql = "SELECT *
FROM sto
where DateReceived != '-'";

$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

$columns = array(
	0 => 'id',
	1 => 'DateSent',
	2 => 'DateReceived',
);

if(isset($_POST['search']['value']))
{
	$search_value = $_POST['search']['value'];
	$sql .= " AND (id like '%".$search_value."%'";
	$sql .= " OR DateSent like '%".$search_value."%'";
	$sql .= " OR DateReceived like '%".$search_value."%')";
}
$sql .= " GROUP BY id";

if(isset($_POST['order']))
{
	$column_name = $_POST['order'][0]['column'];
	$order = $_POST['order'][0]['dir'];
	$sql .= " ORDER BY ".$columns[$column_name]." ".$order."";
}
else
{
	$sql .= " ORDER BY id desc";
}

if($_POST['length'] != -1)
{
	$start = $_POST['start'];
	$length = $_POST['length'];
	$sql .= " LIMIT  ".$start.", ".$length;
}	

$query = mysqli_query($con,$sql);
$count_rows = mysqli_num_rows($query);
$data = array();
while($row = mysqli_fetch_assoc($query))
{
	$sub_array = array();
	$sub_array[] = '<div style="color:white;">STO#'.$row['id'].'</div>';
	$sub_array[] = '<div style="color:white;">'.$row['DateSent'].'</div>';
	$sub_array[] = '<div style="color:white;">'.$row['DateReceived'].'</div>';
	if($row['status']=='reported'){
	$sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" id="edit6" class="btn btn-info btn-danger btn-sm editbtn" >'.$row['status'].'</a><a href="STOReport/print.php?orderid='.$row['id'].'" class="btn btn-primary btn-sm" onclick="return confirm(\'Are you sure you want to print this order?\');">Print</a>';}
	else{	$sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" id="edit6" class="btn btn-success btn-sm editbtn" >'.$row['status'].'</a><a href="STOReport/print.php?orderid='.$row['id'].'" class="btn btn-primary btn-sm" onclick="return confirm(\'Are you sure you want to print this order?\');">Print</a>';}
		$data[] = $sub_array;
}

$output = array(
	'draw'=> intval($_POST['draw']),
	'recordsTotal' =>$count_rows ,
	'recordsFiltered'=>   $total_all_rows,
	'data'=>$data,
);
echo  json_encode($output);
