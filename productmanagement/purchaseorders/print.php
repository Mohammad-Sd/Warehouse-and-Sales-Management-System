<?php 
    require_once 'connection.php';
$id = $_GET['orderid'];
 include('connection.php');
$sql = "SELECT po.*, COALESCE(SUM(pi.cost), 0) AS TotalCost, COALESCE(SUM(pi.volume), 0) AS TotalVolume
FROM purchaseorder po
LEFT JOIN purchaseditem pi ON po.id = pi.po_id where po.id=$id";
$query = mysqli_query($con,$sql);
$row2 = mysqli_fetch_assoc($query);




    echo 
        '                         DateCreated:&nbsp;<span id="DateCreated">'.$row2['DateCreated'].'</span>
                                  <br>
                                  DateSent:&nbsp;<span id="DateSent">'.$row2['DateSent'].'</span>
                                  <br>
                                  Date Received:&nbsp;<span id="DateReceived">'.$row2['DateReceived'].'</span>
                                  <br>
                                  TotalCost:&nbsp;<span id="TotalCost">'.$row2['TotalCost'].'$</span>
                                  <br>
                                  TotalVolume:&nbsp;<span id="TotalVolume">'.round($row2['TotalVolume'],6).'m³</span>
                                  <br>
                                  Status:&nbsp;<span id="Status">'.$row2['status'].'</span>
                                  <br>
                                  Destination:&nbsp;<span id="Destination">'.$row2['destination'].'</span>
        <div style="text-align: center;">
        <h2 class="text-center">PO#'.$id.'</h2>
        </div>
        <div class="cart-table">
    <table>
    <tr>
    <th>Product#</th>
    <th>Item</th>
    <th>Category</th>
    <th>Brand</th>
    <th>CostPrice</th>
    <th>Height</th>
    <th>Volume</th>
    <th>Barcode</th>
    <th>Quantity</th>
    <th>Total Volume</th>
    <th>Total Cost</th>
    </tr>';
    $sql = "SELECT purchaseditem.id,
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    purchaseditem.singlecost,
    product.boxHeight AS ph,
    purchaseditem.singlevolume,
    product.barcode AS pb,
    purchaseditem.quantity, 
    purchaseditem.volume,
    purchaseditem.cost 
    FROM purchaseditem 
    LEFT JOIN product ON purchaseditem.product_id = product.id
    LEFT JOIN brand ON purchaseditem.br_id = brand.id
    where po_id= $id"; // Replace 'cart' with your actual table name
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
        echo "<td>" . $row['singlecost'].'$' . "</td>";
        echo "<td>" . $row['ph'].'m' . "</td>";
        echo "<td>" . round($row['singlevolume'],6)."m³</td>";
        echo "<td>" . $row["pb"] . "</td>";
        echo "<td>" . $row["quantity"] . "</td>";
        echo "<td>" . round($row['volume'],6)."m³</td>";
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
        window.location.href = "http://localhost/W&S management system/productmanagement/home.php#purchaseOrders"; // Replace with the page you want to redirect to
    };
    </script>';




?>