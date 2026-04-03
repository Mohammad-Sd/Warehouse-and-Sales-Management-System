<?php 
    require_once 'connection.php';
$id = $_GET['orderid'];
 include('connection.php');
$sql = "SELECT sto.*, COALESCE(SUM(si.cost), 0) AS TotalCost, COALESCE(SUM(si.volume), 0) AS TotalVolume
FROM sto sto
LEFT JOIN stoitem si ON sto.id = si.sto_id where sto.id=$id";
$query = mysqli_query($con,$sql);
$row2 = mysqli_fetch_assoc($query);




    echo 
        '                         DateCreated:&nbsp;<span id="DateCreated">'.$row2['DateCreated'].'</span>
        <br>
        DateSent:&nbsp;<span id="DateSent">'.$row2['DateSent'].'</span>
        <br>
        Date Confirmed:&nbsp;<span id="DateConfirmed">'.$row2['DateConfirmed'].'</span>
        <br>
        Date Received:&nbsp;<span id="DateReceived">'.$row2['DateReceived'].'</span>
        <br>
        TotalCost:&nbsp;<span id="TotalCost">'.$row2['TotalCost'].'$</span>
        <br>
        TotalVolume:&nbsp;<span id="TotalVolume">'.round($row2['TotalVolume'],6).'m³</span>
        <br>
        Status:&nbsp;<span id="Status">'.$row2['status'].'</span>
        
                <div style="text-align: center;">
        <h2 class="text-center">STO#'.$id.'</h2>
        </div>
        <div class="cart-table">
    <table>
    <tr>
    <th>Product#</th>
    <th>Item</th>
    <th>Category</th>
    <th>Brand</th>
    <th>CostPrice</th>
    <th>Volume</th>
    <th>Barcode</th>
    <th>Quantity</th>
    <th>Total Volume</th>
    <th>Total Cost</th>
    </tr>';
    $sql = "SELECT stoitem.id,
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
    where sto_id= $id"; // Replace 'cart' with your actual table name
    $query = mysqli_query($con,$sql);
    $r= mysqli_num_rows($query);
    $sum=0;
    $nb=1;
    for($i=0; $i<$r; $i++) {
    $row= mysqli_fetch_assoc($query);
    
    
        echo '<tr>';
        echo "<td>" . $row['pid']. "</td>";
        echo "<td>" . $row["pn"] . "</td>";
        echo "<td>" . $row["catName"] . "</td>";
        echo "<td>" . $row["brandName"] . "</td>";
        echo "<td>" . $row['singlecost']."$</td>";
        echo "<td>" . round($row['singlevolume'],6)."m³</td>";
        echo "<td>" .  $row['pb']."</td>";
        echo "<td>" .  $row['quantity']."</td>";
        echo "<td>" .  round($row['volume'],6)."m³</td>";
        echo "<td>" . $row['cost']."$</td>";
        echo "</tr>";
        $nb++;
      }
      echo '</table>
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
        window.location.href = "http://localhost/w&s management system/warehouse/home.php#sto"; // Replace with the page you want to redirect to
    };
    </script>';




?>