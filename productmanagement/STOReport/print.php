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
        TotalCost:&nbsp;<span id="TotalCost">'.$row2['TotalCost'].'</span>
        <br>
        TotalVolume:&nbsp;<span id="TotalVolume">'.$row2['TotalVolume'].'</span>
        <br>
        Status:&nbsp;<span id="Status">'.$row2['status'].'</span>
        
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
    <th>Barcode</th>
    <th>Quantity</th>
    <th>Cost</th>
    <th>Received</th>
    <th>Cost</th>
    </tr>';
    $sql = "SELECT storeportquantity.id,
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    product.barcode AS pb,
    storeportquantity.quantity, 
    storeportquantity.cost ,
    storeportquantity.recieved, 
    storeportquantity.costOfReceived
    FROM storeportquantity 
    LEFT JOIN product ON storeportquantity.product_id = product.id
    LEFT JOIN brand ON storeportquantity.br_id = brand.id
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
        echo "<td>" . $row["pb"] . "</td>";
        echo "<td>" . $row['quantity']. "</td>";
        echo "<td>" . $row['cost']."$</td>";
        if($row['quantity']!=$row['recieved']){
          echo '<td><span style="background-color: red; padding: 3px 3px; color: white; border-radius: 5px;">'.$row['recieved'].'</span></td>';}
          else {echo '<td><span style="background-color: green; padding: 3px 3px; color: white; border-radius: 5px;">'.$row['recieved'].'</span></td>';}
        echo "<td>" . $row['costOfReceived']."$</td>";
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
        window.location.href = "http://localhost/w&s management system/productmanagement/home.php#stoReports"; // Replace with the page you want to redirect to
    };
    </script>';




?>