<?php 
    require_once 'connection.php';
$id = $_GET['orderid'];
 include('connection.php');
$sql ="SELECT * FROM receipt WHERE id=$id";
$query = mysqli_query($con,$sql);
$row2 = mysqli_fetch_assoc($query);




    echo 
        'Date:&nbsp;<span id="date">'.$row2['date'].'</span>
                <div style="text-align: center;">
        <h2 class="text-center">Invoice#'.$id.'</h2>
        </div>
        <div class="cart-table">
    <table>
    <tr>
    <th>Product#</th>
    <th>Item</th>
    <th>Barcode</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    </tr>';
    $sql = "SELECT returneditem.id,
    product.id AS pid,
    product.productName AS pn,
    product.barcode AS pb,
    returneditem.quantity, 
    product.costPrice AS cp,
    product.retailPrice AS rp
    FROM returneditem 
    LEFT JOIN product ON returneditem.product_id = product.id
    where receipt_id= $id"; // Replace 'cart' with your actual table name
    $query = mysqli_query($con,$sql);
    $r= mysqli_num_rows($query);
    $sum=0;
    $nb=1;
    for($i=0; $i<$r; $i++) {
    $row= mysqli_fetch_assoc($query);
    
    
        echo '<tr>';
        echo "<td>" . $row['pid']. "</td>";
        echo "<td>" . $row["pn"] . "</td>";
        echo "<td>" . $row["pb"] . "</td>";
        echo "<td>" . $row["rp"] ."$</td>";
        echo "<td>" . $row['quantity']. "</td>";
        echo "<td>" . $row['quantity']*$row['rp']."$</td>";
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
        window.location.href = "http://localhost/w&s management system/retail/home.php#returnInvoices"; // Replace with the page you want to redirect to
    };
    </script>';




?>