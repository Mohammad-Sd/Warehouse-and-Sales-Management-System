<?php
    require_once 'connection.php';
date_default_timezone_set('Asia/Beirut');
$d=date('Y-m-d H:i:s');

$sql2 = "INSERT into receipt (date) values ('$d')";
$query2 = mysqli_query($con, $sql2);

$sql2 = "SELECT id FROM salereport ORDER BY id DESC LIMIT 1";
$query2 = mysqli_query($con, $sql2);
$row = mysqli_fetch_assoc($query2);
$last_id = $row['id'];

$sql = "SELECT * FROM receipt where date='$d'";
$query = mysqli_query($con,$sql);
$row= mysqli_fetch_assoc($query);
$rid = $row['id'];
$date= $row['date'];

// Update operation in the 'rstock' table
$sql2 = "INSERT into selleditem (id,product_id,quantity,date,salereport_id,receipt_id) SELECT id,product_id,quantity,'$d',$last_id,$rid FROM cart";
$query2 = mysqli_query($con, $sql2);


$sql = "SELECT * FROM cart";
$query = mysqli_query($con,$sql);
$r= mysqli_num_rows($query);

for($i=0; $i<$r; $i++) {
$row= mysqli_fetch_assoc($query);
$pid=$row['product_id'];
$q=$row['quantity'];
$sql2 = "UPDATE `rstock` SET `quantity` = `quantity` - $q WHERE `product_id` = $pid";
$query2 = mysqli_query($con, $sql2);
}
session_start();
$user = $_SESSION['rmanagerusername'];
$sql2 = "DELETE FROM cart"; // Deletes all records from the cart table
$query2 = mysqli_query($con, $sql2);
$sql5 = "SELECT * FROM lbp_rate where id =1"; // Replace 'cart' with your actual table name
  $query5 = mysqli_query($con,$sql5);
$row5= mysqli_fetch_assoc($query5);
echo '<span>Date:&nbsp'.$date.'</span>
<br><span>User:&nbsp'.$user.'</span>
<br><span>USD Rate:&nbsp'.$row5['rate'].'&nbspLBP</span>
<div style="text-align: center;">
    <span style="display: inline-block; margin: auto;">Invoice #: '.$rid.'</span>
</div>
    <div class="cart-table">
<table>
<tr>
  <th>#</th>
  <th>Item</th>
  <th>Barcode</th>
  <th>U.Price</th>
  <th>Qty</th>
  <th>Total</th>
</tr>';
$sql = "SELECT 
product.id AS pid,
product.productName AS pn,
product.retailPrice AS rp,
product.barcode AS pbcode,
selleditem.quantity
FROM selleditem 
LEFT JOIN product ON selleditem.product_id = product.id where date='$d'"; // Replace 'cart' with your actual table name
$query = mysqli_query($con,$sql);
$r= mysqli_num_rows($query);
$sum=0;
$nb=1;
for($i=0; $i<$r; $i++) {
$row= mysqli_fetch_assoc($query);


    echo '<tr>';
    echo "<td>" . $nb. "</td>";
    echo "<td>" . $row["pn"] . "</td>";
    echo "<td>" . $row["pbcode"] . "</td>";
    echo "<td>" . $row["rp"] . "</td>";
    echo "<td>" . $row["quantity"] . "</td>";
    echo "<td>" . $row["rp"]*$row['quantity'] . "</td>";
    $sum+=$row["rp"]*$row['quantity'];
    echo "</tr>";
    $nb++;
  }
  echo '</table>';
  $sumlbp=$sum*$row5['rate'];
  $sql2 = "UPDATE `paidlbp` SET `paidlbp` = 0 WHERE `id` = 1";
$query2 = mysqli_query($con, $sql2);
$sql2 = "UPDATE `paidusd` SET `paidusd` = 0 WHERE `id` = 1";
$query2 = mysqli_query($con, $sql2);
  echo '<div>
  <span style="display: inline-block; margin: auto;">Total</span>
  <br>
  <span style="display: inline-block; margin: auto;">USD:&nbsp'.$sum.'&nbsp$</span>
  <br>
  <span style="display: inline-block; margin: auto;">LBP:&nbsp'.$sumlbp.'&nbspLBP</span> 
  </div>
  <style>
  .cart-table {
    width: 100%;
    margin: 0 auto;
  }
  
  .cart-table table {
    width: 100%;
    border-collapse: collapse;
  }
  
  .cart-table th, .cart-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
  }
  
  .cart-table th {
    background-color: #f2f2f2;
  }
  
  input[type=number] {
    width: 60px;
  }
</style> 
</div><script>
document.addEventListener("DOMContentLoaded", function() {
    window.print();
});

window.onafterprint = function() {
    window.location.href = "http://localhost/w&s management system/retail/POS/POS.php"; // Replace with the page you want to redirect to
};
</script>';
  
//$sql2 = "SELECT * FROM cart ";
//$query2 = mysqli_query($con,$sql2);
//$row = mysqli_fetch_assoc($query2);
//$nq = $row['quantity']+$q;
?>