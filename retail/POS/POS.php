<?php
require_once 'connection.php';
$sql = "DELETE From cart WHERE quantity = 0";
$query = mysqli_query($con, $sql);
session_start();
$user = $_SESSION['rmanagerusername'];
$sql = "SELECT * From user WHERE username = '$user'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($query);
$pass= $row['password'];
?>
<!DOCTYPE html>
<html>
<head>
	<title>POS</title>
    <link href="css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/datatables-1.10.25.min.css" />
  <title>Server Side CRUD Ajax Operations</title>
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
	
	<div class="body">
		
        <style>
  .container {
    display: flex;
    flex-direction: row; /* Align flex items horizontally */
    height: 100vh; /* Full height of the viewport */
  }
  .half {
 /* Each half takes up equal space */
    overflow: auto; /* Add scroll if content overflows */
    padding: 0px;
  }
  /* Add some styling for demonstration */
  .left-half {
    flex: 2;
    margin-left: -50px;
    margin-right: 580px;
    background-color: #f2f2f2;
  }
  .right-half {
    flex: 3;
    margin-right: -50px;
    margin-left: -610px;
    background-color: white;
  }
  .col-md-6{
    width:100% !important;
  }
  .col-md-5 {
    width:100% !important;
  }
  .col-md-7 {
    width:100% !important;
  }
  .col-md-12 {
    width:100% !important;
  }
  .ul.pagination {
    padding-left:250px !important;
  }
div.col-sm-12.col-md-5{padding-left:170px !important;}
div.col-sm-12.col-md-7{padding-left:350px !important;}
div.dataTables_wrapper div.dataTables_info{
    width: max-content !important;
}
#rt {
  margin-left: -250px !important;
}
.cart-table {
    width: 100%;
    margin: 0 auto;
  }
  
  .cart-table table {
    width: 80%;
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


<div class="container" style="margin-left: 45px !important">
  <div class="half left-half">
  <?php 
  $sql2 = "SELECT * FROM lbp_rate WHERE id=1";
  $query2 = mysqli_query($con, $sql2);
  $row = mysqli_fetch_assoc($query2);
  $rate = $row['rate'];
		$sql2 = "SELECT * FROM salereport ORDER BY id DESC LIMIT 1";
		$query2 = mysqli_query($con, $sql2);
		$r= mysqli_num_rows($query2);
    $close='';
		if($r>0){
			$row = mysqli_fetch_assoc($query2);
			$close = $row['close'];
		if ($close !=null){echo'<div><span style="font-size: 20px;">Welcome&nbsp'.$user.'</span></div><div>Rate:<input style="width: 75px;" type="number" value="'.$rate.'" onblur=\'redirectToRateUrl(this.value)\'>&nbspLBP</div><br><div><a href="openReport.php" class="btn btn-info" /* Removes the underline */color: black;">Open</a></div>';}
		else{echo'<div><span style="font-size: 20px;">Welcome&nbsp'.$user.'</span></div><div>Rate:<input style="width: 75px;" type="number" value="'.$rate.'" onblur=\'redirectToRateUrl(this.value)\'>&nbspLBP</div><br>opened<div><a href="javascript:void();"  class="btn btn-danger btn-sm editbtn" >Close</a></div>';}
				}
				else{echo'<div><span style="font-size: 20px;">Welcome&nbsp'.$user.'</span></div><div>Rate:<input style="width: 75px;" type="number" value="'.$rate.'" onblur=\'redirectToRateUrl(this.value)\'>&nbspLBP</div><br><div><a href="openReport.php" class="btn btn-info" /* Removes the underline */color: black;">Open</a></div>';}
		?>
    <br>
    <br>
    <div>
    <div class="cart-table">
    <table>
      <tr>
        <th>#</th>
        <th>Item</th>
        <th>Barcode</th>
        <th>U.Price</th>
        <th>Qty</th>
        <th>Total</th>
      </tr>
      
      <?php
include 'connection.php'; // Include your database connection file

$sql = "SELECT 
product.id AS pid,
product.productName AS pn,
product.retailPrice AS rp,
product.barcode AS pbcode,
cart.quantity
FROM cart 
LEFT JOIN product ON cart.product_id = product.id"; // Replace 'cart' with your actual table name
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
    echo "<td>" . $row["rp"] . "$</td>";
    echo "<td><input type='number' style=\"width: 40px;\" id='quantity[". $row['pid'] ."]' name='quantity' value='" . $row["quantity"] . "' onblur='redirectToUrl(this.value," . $row['pid'] . ")'></td>";
    echo "<td>" . $row["rp"]*$row['quantity'] . "$</td>";
    echo "</tr>";
    $sum+=$row["rp"]*$row['quantity'];
    $nb++;
  }
  $sumlbp=$sum*$rate;
?>

      <!-- Repeat for each item in the cart -->
    </table>
</div>
<script>
  function emptyCart() {  location.href = "http://localhost/w&s management system/retail/POS/emptyCart.php";
}
function redirectToRateUrl(rate) {
  location.href = "http://localhost/w&s management system/retail/POS/setRate.php?rate=" + rate;
}
function redirectTopaidlbpUrl(rate) {
  if(rate!=''){
  location.href = "http://localhost/w&s management system/retail/POS/setpaidlbp.php?rate=" + rate;
}
else{  location.href = "http://localhost/w&s management system/retail/POS/setpaidlbp.php?rate=" + 0;
}
}
function redirectTopaidusdUrl(rate) {
  if(rate!=''){
  location.href = "http://localhost/w&s management system/retail/POS/setpaidusd.php?rate=" + rate;
}
else{  location.href = "http://localhost/w&s management system/retail/POS/setpaidusd.php?rate=" + 0;
}
}
function redirectToUrl(quantity, pid) {
  if(quantity>0){
  location.href = "http://localhost/w&s management system/retail/POS/setCart.php?pid=" + pid + "&q=" + quantity;}
  else if (quantity < 0) {
  alert('value must be positive');
  var inputField = document.getElementById('quantity[' + pid + ']');
  inputField.value = '';
}  else{  location.href = "http://localhost/w&s management system/retail/POS/setCart.php?pid=" + pid + "&q=" + 0;}
}</script>
    </div>
    <br>
    <div>
  <span style="display: inline-block; margin: auto;">Total</span>
  <br>
  <span style="display: inline-block; margin: auto;">USD:&nbsp<?php echo $sum?>&nbsp$</span>
  <br>
  <span style="display: inline-block; margin: auto;">LBP:&nbsp<?php echo $sumlbp?>&nbspLBP</span> 
  </div>
                                  <br>
                                                  <div style="margin-left: 10px !important;">
                                                        <form method="POST" action="addtoCartScan.php">
                                                          
                                                            
                                                                <h2>Scan Here</h2>                                                                      
                                                                        <input type="text" id="bcode" name="bcode" placeholder="scan item" autofocus></form>                                                       
                                                                        <?php if ($r>0 && $close==null){
                                                                       echo'<button class="btn btn-danger btn-sm"><a href="emptyCart.php" style="text-decoration: none; /* Removes the underline */color: black;">reset</a></button>&nbsp
                                                                       <button class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to proceed?\')"><a href="submitCart.php" style="text-decoration: none; /* Removes the underline */color: black;">confirm</a></button>&nbsp';
                                                                        }?>
                                                                    
                                                                      
                                                          
                                                        
                                                          
                                                    </div>
                               <br>
                              <?php 
                              $sql2 = "SELECT * FROM paidlbp WHERE id=1";
                              $query2 = mysqli_query($con, $sql2);
                              $row = mysqli_fetch_assoc($query2);
                              $lbp = $row['paidlbp'];

                              $sql2 = "SELECT * FROM paidusd WHERE id=1";
                              $query2 = mysqli_query($con, $sql2);
                              $row = mysqli_fetch_assoc($query2);
                              $usd = $row['paidusd'];

                              echo'<div>Paid(LBP)<input style="width: 100px;" type="number" value="'.$lbp.'" onblur=\'redirectTopaidlbpUrl(this.value)\'>&nbspL.L&nbsp&nbsp&nbsp
                              Paid(USD)<input style="width: 75px;" type="number" value="'.$usd.'" onblur=\'redirectTopaidusdUrl(this.value)\'>&nbsp$</div>';?>
                              <br>
                              <div>Return(LBP):&nbsp<?php echo $lbp-$sumlbp ?>&nbspL.L&nbsp&nbsp&nbsp
                              Return(USD):&nbsp<?php echo $usd-$sum ?>&nbsp$</div>
                              <br>
                              <a href="../home.php" class="btn btn-info" color: black;">Home</a>

  </div>
  
  <div class="half right-half">
  <div class="container-fluid" id="rt">
      <h2 class="text-center">Stocks</h2>
                    <div class="row">
                      <div class="container">
                          <div class="btnAdd">
                          </div>
                              <div class="row">
                                
                                <div class="col-md-8" style="margin-left: -400px !important;margin-right: -600px !important;" >
                                  <table id="example" class="table" style="margin-left: -15px !important;">
                                    <thead>
                                      <th>Select</th>
                                      <th>Item</th>
                                      <th>Category</th>
                                      <th>Brand</th>
                                      <th>Price</th>
                                      <th>Barcode</th>
                                      <th>Quantity</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                  </table>
                                </div>
                                
                      </div>
                    </div>
      </div>
    </div>
  </div>
  <!-- Optional JavaScript; choose one of the two! -->
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>
  <!-- Option 2: Separate Popper and Bootstrap JS -->
  <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
  -->
  <script type="text/javascript">
    $('.editbtn').on('click', function(event) {
	event.preventDefault()
	      $('#exampleModal').modal('show');
});
$(document).on('submit', '#updateUser', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var cap = $('#cap').val();
      if (cap == '<?php echo $pass;?>') {
        $.ajax({
          url: "closeReport.php",
          type: "post",
          success: function(data) {
            
              $('#exampleModal').modal('hide');
      location.reload();
            
          }
        });
      } else {
        alert('wrong');
      }
    });
    $(document).ready(function() {
      $('#example').DataTable({
        "fnCreatedRow": function(nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': 'true',
        'processing': 'true',
        'paging': 'true',
        'order': [],
        'ajax': {
          'url': 'fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [0]
          },

        ]
      });
    });
  </script>
  <br>
    <!-- Right half content goes here -->
  </div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Close System:</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateUser">
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="trid" id="trid" value="">
                <div class="mb-3 row">
                <div class="mb-3 row">
                <label for="cap" class="col-md-3 form-label">Enter Password:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="cap" name="cap">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

