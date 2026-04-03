<?php include('connection.php');

$output= array();
$sql = "SELECT po.*, COALESCE(SUM(pi.cost), 0) AS TotalCost, COALESCE(SUM(pi.volume), 0) AS TotalVolume
FROM purchaseorder po
LEFT JOIN purchaseditem pi ON po.id = pi.po_id
WHERE destination='warehouse'";

$totalQuery = mysqli_query($con,$sql);
$total_all_rows = mysqli_num_rows($totalQuery);

$columns = array(
	0 => 'id',
	1 => 'DateSent',
	2 => 'ToatalCost',
	3 => 'ToatalVolume',
	4 => 'status',
	5 => 'destination'
);

if(isset($_POST['search']['value']))
{
	$search_value = $_POST['search']['value'];
	$sql .= " AND (po.id like '%".$search_value."%'";
	$sql .= " OR po.DateSent like '%".$search_value."%'";
	$sql .= " OR po.status like '%".$search_value."%'";
	$sql .= " OR po.destination like '%".$search_value."%')";
}
$sql .= " GROUP BY po.id";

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
	$sub_array[] = '<div style="color:white">'.'PO#'.$row['id'].'</div>';
	$sub_array[] = '<div style="color:white">'.$row['DateSent'].'</div>';
	$sub_array[] = '<div style="color:white">'.$row['TotalCost'].'$'.'</div>';
	$sub_array[] = '<div style="color:white">'.round($row['TotalVolume'],6).'m³'.'</div>';
	if ($row['status']=='reported'){
		$sub_array[] = '<span style="background-color: #ea3939; padding: 3px 3px; color: white; border-radius: 5px;">'.$row['status'].'</span>';}
		else if ($row['status']=='complete'){
			$sub_array[] = '<span style="background-color: green; padding: 3px 3px; color: white; border-radius: 5px;">'.$row['status'].'</span>';}
			else if ($row['status']=='sent'){
				$sub_array[] = '<span style="background-color: rgb(90, 172, 204); padding: 3px 3px; color: white; border-radius: 5px;">'.$row['status'].'</span>';}
						$checkid = $row['id'];
$sql2 = "SELECT * FROM `purchaseditem` WHERE po_id=$checkid";
$result2= mysqli_query($con, $sql2);
$r2= mysqli_num_rows($result2);
$state='confirmed';
for($i=0; $i<$r2; $i++) {
    $row2= mysqli_fetch_assoc($result2);
if($row2['reported']==0 && $row2['confirmed']==0){$state='unconfirmed';}
}
	if ($state == 'confirmed' && $row['status'] == 'sent') {
		$sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" id="edit" class="btn btn-info btn-sm editbtn" >View</a> <a href="javascript:void();" data-id="'.$row['id'].'" id="delete" class="btn btn-success btn-sm deleteBtn" >Confirm</a><a href="purchaseorders/print.php?orderid='.$row['id'].'" class="btn btn-primary btn-sm" onclick="return confirm(\'Are you sure you want to print this order?\');">Print</a>';
    } else {
		$sub_array[] = '<a href="javascript:void();" data-id="'.$row['id'].'" id="edit" class="btn btn-info btn-sm editbtn" >View</a><a href="purchaseorders/print.php?orderid='.$row['id'].'" class="btn btn-primary btn-sm" onclick="return confirm(\'Are you sure you want to print this order?\');">Print</a>';
    }
	$data[] = $sub_array;
}

$output = array(
	'draw'=> intval($_POST['draw']),
	'recordsTotal' =>$count_rows ,
	'recordsFiltered'=>   $total_all_rows,
	'data'=>$data,
);
echo  json_encode($output);
