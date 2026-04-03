<?php 
    require_once 'connection.php';
 include('connection.php');

    echo 
        '<div style="text-align: center;">
        <h2 class="text-center">Retail Stocks</h2>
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
    </tr>';
    $sql = "SELECT 
    product.id AS pid,
    product.productName AS pn,
    brand.cat_name AS catName,
    brand.name AS brandName,
    product.costPrice AS cp,
    product.boxHeight AS ph,
    product.boxVolume AS pv,
    product.barcode AS pb,
    rstock.quantity
    FROM rstock 
    LEFT JOIN product ON rstock.product_id = product.id
    LEFT JOIN brand ON rstock.brand_id = brand.id"; // Replace 'cart' with your actual table name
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
        echo "<td>" . $row['brandName']."$</td>";
        echo "<td>" . $row['cp']."$</td>";
        echo "<td>" . $row['ph']."m</td>";
        echo "<td>" . $row['pv']."m³</td>";
        echo "<td>" . $row['pb']. "</td>";
        if ($row['quantity']>10){
          echo "<td>" .$row['quantity']."</td>";}
            else {	echo '<td><span style="color: red;">'.$row['quantity'].'</span></td>';
        }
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
        window.location.href = "http://localhost/w&s managment system/retail/home.php#stocks"; // Replace with the page you want to redirect to
    };
    </script>';




?>