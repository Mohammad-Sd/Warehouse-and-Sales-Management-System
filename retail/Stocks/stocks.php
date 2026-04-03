<?php
session_start();
if($_SESSION['rlogged']==true){
require_once 'connection.php';
}
else {
  header('location:../../login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Stocks</title>
    <link rel="stylesheet" type="text/css" href="admin.css">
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
	<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">S&S <b>Retail</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<i class="fa fa-user" aria-hidden="true"></i>
	</header>
	<div class="body">
		<nav class="side-bar">
    <ul style="padding-left: 0px !important; margin-top: 0px !important;">
		<a href="../POS/POS.php" style="text-decoration: none; /* Removes the underline */color: white;">	
			<li>
						<span>POS</span>
				</li>
			</a>
      <a href="../invoices/invoices.php" style="text-decoration: none; /* Removes the underline */color: white;">	
			<li>
						<span>Invoices</span>
				</li>
			</a>
      <a href="../returninvoices/returninvoices.php" style="text-decoration: none; /* Removes the underline */color: white;">	
			<li>
						<span>Return Invoices</span>
				</li>
			</a>	
    <a href="../purchaseorders/purchaseorders.php" style="text-decoration: none; /* Removes the underline */color: white;">	
			<li>
						<span>Purchase Orders</span>
				</li>
			</a>
			<a href="../STO/STO.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>STO</span>
				</li>
				</a>
				<a href="stocks.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li style="background-color: #127b8e !important;">
						<span>Stocks</span>
				</li>
				</a>
				<a href="../logout.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>Log Out</span>
				</li>
				</a>
			</ul>
		</nav>
    <div class="container-fluid">

                    <div class="row">
                    <div class="container">
                    <style>
	
  .container2 {
    width: 80%;
    margin: 20px auto;
    background: #fff;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }
  .progress-container {
    background: #e0e0e0;
    border-radius: 5px;
    margin: 20px 0;
  }
  .progress-bar {
    height: 30px;
    border-radius: 5px;
    transition: width 0.4s ease-in-out;
  }
  .info {
    margin: 10px 0;
    text-align: center;
  }
</style>
<?php 
$sql = "SELECT * FROM retailcapacity where id=1";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($query);
$capacity=$row['capacity'];
$consumed=$row['consumed'];
$remaining=$row['remaining'];

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql);
?>
<div class="container2">
  <div class="info" id="totalCapacity">Total Capacity: <?php echo $capacity?> m³</div> 
  <div class="info" id="consumedSpace"></div>
  <div class="info" id="freeSpace"></div>
  <div class="progress-container">
    <div class="progress-bar" id="progressBar" style="background-color: #52a4b8;"></div>
  </div>
</div>
<script src="js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>

<script type="text/javascript">
	

$('.editbtn').on('click', function(event) {
	event.preventDefault()
	      $('#exampleModal').modal('show');
	  $('#cap').val(<?php echo $capacity?>);
});
$(document).on('submit', '#updateUser', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var cap = $('#cap').val();
      if (cap != '') {
        $.ajax({
          url: "update_user.php",
          type: "post",
          data: {
            cap: cap
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              $('#exampleModal').modal('hide');
      location.reload();
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
  // JavaScript to dynamically set the progress bar width
  function updateProgressBar() {
    var totalCapacity = <?php echo $capacity?>; // Total capacity of the warehouse
    var consumedSpace = <?php echo $consumed?>; // Consumed space in the warehouse

    // Calculate the percentage of consumed space
    var consumedPercentage = (consumedSpace / totalCapacity) * 100;

    // Update the progress bar width and info text
    document.getElementById('progressBar').style.width = consumedPercentage + '%';
    document.getElementById('consumedSpace').innerText = 'Consumed Space: ' + parseFloat(consumedSpace.toFixed(4)) + ' m³ '+ parseFloat(consumedPercentage.toFixed(4)) + '%';
    document.getElementById('freeSpace').innerText = 'Free Space: ' + parseFloat((totalCapacity - consumedSpace).toFixed(4)) + ' m³ '+ parseFloat((100-consumedPercentage).toFixed(4)) + '%';
  }

  // Call the function to set the initial state of the progress bar
  updateProgressBar();
</script>
    <div class="container-fluid">
      <h2 class="text-center">Stocks</h2>
                    <div class="row">
                      <div class="container">
                          <div class="btnAdd">
                          <a href="print.php" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to print this order?')">Print</a>
                          </div>
                              <div class="row">
                                
                                <div class="col-md-8">
                                  <table id="example" class="table">
                                    <thead>
                                    <th>Product#</th>
                                      <th>Item</th>
                                      <th>Category</th>
                                      <th>Brand</th>
                                      <th>CostPrice</th>
                                      <th>Height</th>
                                      <th>Volume</th>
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
        
      });
    });
    
    
    $('#example').on('click', '.editbtn ', function(event) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal').modal('show');

      window.location.href = 'http://localhost/S&S/retail/purchaseorders/ordereditems.php?id=' + encodeURIComponent(id);

    });

    $(document).on('click', '.deleteBtn', function(event) {
      var table = $('#example').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row? ")) {
        $.ajax({
          url: "delete_order.php",
          data: {
            id: id
          },
          type: "post",
          success: function(data) {
            var json = JSON.parse(data);
            status = json.status;
            if (status == 'success') {
              //table.fnDeleteRow( table.$('#' + id)[0] );
              //$("#example tbody").find(id).remove();
              //table.row($(this).closest("tr")) .remove();
              $("#" + id).closest('tr').remove();
            } else {
              alert('Failed');
              return;
            }
          }
        });
      } else {
        return null;
      }
    });
   

  </script>
  
</div>

</body>
</html>




