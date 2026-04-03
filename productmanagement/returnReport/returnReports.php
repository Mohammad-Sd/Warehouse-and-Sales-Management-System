<?php
session_start();
if($_SESSION['plogged']==true){
require_once 'connection.php';
}
else {
  header('location:../../login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Return Reports</title>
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
		<h2 class="u-name">S&S <b>Product Manager</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<i class="fa fa-user" aria-hidden="true"></i>
	</header>
	<div class="body">
		<nav class="side-bar">
    <ul style="padding-left: 0px !important; margin-top: 0px !important;">
			<a href="../categories/categories.php" style="text-decoration: none; /* Removes the underline */color: white;">
      <li>
						<span>Categories</span>
				</li>
  </a>
  <a href="../brands/brands.php" style="text-decoration: none; /* Removes the underline */color: white;">
      <li>
						<span>Brands</span>
				</li>
  </a>
  <a href="../products/products.php" style="text-decoration: none; /* Removes the underline */color: white;">
        <li>
						<span>Products</span>
				</li>
  </a>
  <a href="../purchaseorders/purchaseorders.php" style="text-decoration: none; /* Removes the underline */color: white;">
        <li>
						<span>Purchase Orders</span>
				</li>
  </a>
  <a href="../POReport/POReports.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>PO Reports</span>
				</li>
			</a>
      <a href="../STOReport/STOReports.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>STO Reports</span>
				</li>
			</a>
      <a href="../SaleReport/SaleReports.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>Sales Reports</span>
				</li>
			</a>
      <a href="SaleReports.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li style="background-color: #127b8e !important;">
						<span>Return Reports</span>
				</li>
			</a>
      <a href="../Stocks/stocks.php" style="text-decoration: none; /* Removes the underline */color: white;">
				<li>
						<span>All Stocks</span>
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
      <h2 class="text-center">Returns Report</h2>
      <br>
      <br>

                    <div class="row">
                      <div class="container">
                          
                              <div class="row">
                                
                                <div class="col-md-8">
                                  <table id="example" class="table">
                                    <thead>
                                      <th>RR#</th>
                                      <th>User</th>
                                      <th>DateSent</th>
                                      <th>DateReceived</th>
                                      <th>Options</th>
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
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [4]
          },

        ]
      });
    });
    
    
    $('#example').on('click', '.editbtn ', function(event) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal').modal('show');

      window.location.href = 'http://localhost/S&S/productmanager/returnReport/ReportDetails.php?id=' + encodeURIComponent(id);

    });

    $(document).on('click', '.deleteBtn', function(event) {
      var table = $('#example').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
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




