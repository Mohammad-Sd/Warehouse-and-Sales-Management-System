<?php
    require_once 'connection.php';
if (isset($_POST['q'])) {
    if (!empty($_POST['cb'])) {
        
        date_default_timezone_set('Asia/Beirut');
        $d=date('Y-m-d H:i:s');
$sql_add_query = "INSERT INTO purchaseorder (DateCreated,DateSent,DateReceived,status,destination)VALUES('$d','-','-','pending','')"; 
if(mysqli_query($con, $sql_add_query)) {
    $last_id = mysqli_insert_id($con);
    echo "New record created successfully. Last inserted ID is: " . $last_id;
} else {
    die("Could not register. Error: " . mysqli_error($con));
}
        $selectedProducts = $_POST['cb'];
        $quantities = $_POST['q'];

        echo "<h2>Selected Products and Quantities:</h2>";
        echo "<ul>";
        foreach ($selectedProducts as $index => $productName) {
            $quantity = $quantities[$index];
            if ($quantity > 0) { // Only display if quantity is greater than 0
                $query= "SELECT * FROM product where id=$productName";
                $result= mysqli_query($con, $query);
                $row= mysqli_fetch_assoc($result);
                $bid=$row['brand_Id'];
                $scost = $row['costPrice'];
                $cost = $scost*$quantity;
                $svolume = $row['boxVolume'];
                $volume = $svolume*$quantity;
                $sql_add_query = "INSERT INTO purchaseditem (product_id,singlecost,singlevolume,quantity,po_id,br_id,cost,volume,confirmed,reported)VALUES($productName,$scost,$svolume,$quantity,$last_id,$bid,$cost,$volume,0,0)"; 
                if(mysqli_query($con, $sql_add_query) === FALSE) die("Could not register");            
            }
        }
        echo "</ul>";
    } else {
        echo "No products selected.";
    }
}
?>
