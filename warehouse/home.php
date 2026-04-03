<?php
session_start();
if($_SESSION['wmanagerlogged']==true){
require_once 'connection.php';
}
else {
  header('location:../login/login.php');
}
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Warehouse</title>
    <link href="purchaseorders/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="purchaseorders/css/datatables-1.10.25.min.css" />
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
<link rel="stylesheet" href="style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<div class="app-container">
  <div class="sidebar">
    <h2 style="color: red;">Warehouse Management<h2>
    <ul class="sidebar-list">
    <li class="sidebar-list-item">
  <a href="#purchaseOrders" onclick="navigateTo('purchaseOrders')">
    <!-- icon -->
    <span>Purchase Orders</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#sto" onclick="navigateTo('sto')">
    <!-- icon -->
    <span>STO</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#stocks" onclick="navigateTo('stocks')">
    <!-- icon -->
    <span>Stocks</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="logout.php">
    <!-- icon -->
    <span>Logout</span>
  </a>
</li>
    </ul>
  </div>
  <div class="app-content">
    
<div id="purchaseOrders" class="section" style="display: none; color: white;">
  <link href="purchaseorders/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="purchaseorders/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 class="text-center">Purchase Orders</h2>
    <div class="row">
      <div class="container">
        <div class="btnAdd">
          <!-- Add button here if needed -->
        </div>
        <div class="row">
          <div class="col-md-8">
            <table id="example" class="table">
              <thead>
                <tr>
                  <th style="color:white;">PO#</th>
                  <th style="color:white;">DateSent</th>
                  <th style="color:white;">Total Cost</th>
                  <th style="color:white;">Total Volume</th>
                  <th style="color:white;">Status</th>
                  <th style="color:white;">Options</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div> <!-- .col-md-8 -->
        </div> <!-- .row -->
      </div> <!-- .container -->
    </div> <!-- .row -->
  </div> <!-- .container-fluid -->

  <!-- JavaScript -->
  <script src="purchaseorders/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="purchaseorders/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="purchaseorders/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'purchaseorders/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [5]
        }]
      });
    });

    $('#example').on('click', '#edit', function (event) {
      var id = $(this).data('id');
      $('#exampleModal').modal('show');
      window.location.href = 'http://localhost/w&s management system/warehouse/purchaseorders/ordereditems.php?id=' + encodeURIComponent(id);
    });

    $(document).on('click', '#delete', function (event) {
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to confirm this order?")) {
        $.ajax({
          url: "purchaseorders/confirm_order.php",
          data: { id: id },
          type: "post",
          success: function (data) {
            var json = JSON.parse(data);
            if (json.status == 'success') {
              location.reload();
            } else {
              alert('Failed');
            }
          }
        });
      }
    });
  </script>
</div>

<div id="sto" class="section" style="display: none; margin-right:400px !important; color: white;">
  <link href="STO/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="STO/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 class="text-center">STOs</h2>
    <div class="row">
      <div class="container">
        <div class="btnAdd">
          <!-- Add STO button if needed -->
        </div>
        <div class="row">
          <div class="col-md-8">
            <table id="example2" class="table">
              <thead>
                <tr>
                  <th style="color:white;">STO#</th>
                  <th style="color:white;">DateCreated</th>
                  <th style="color:white;">DateSent</th>
                  <th style="color:white;">DateConfirmed</th>
                  <th style="color:white;">Total Cost</th>
                  <th style="color:white;">Total Volume</th>
                  <th style="color:white;">Status</th>
                  <th style="color:white;">Options</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div> <!-- .col-md-8 -->
        </div> <!-- .row -->
      </div> <!-- .container -->
    </div> <!-- .row -->
  </div> <!-- .container-fluid -->

  <!-- JavaScript -->
  <script src="STO/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="STO/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="STO/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example2').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'STO/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [7]
        }]
      });
    });

    $('#example2').on('click', '#edit2', function (event) {
      var id = $(this).data('id');
      $('#exampleModal2').modal('show');
      window.location.href = 'http://localhost/w&s management system/warehouse/STO/ordereditems.php?id=' + encodeURIComponent(id);
    });

    $(document).on('click', '#delete2', function (event) {
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
          url: "STO/delete_order.php",
          data: { id: id },
          type: "post",
          success: function (data) {
            var json = JSON.parse(data);
            if (json.status == 'success') {
              $("#" + id).closest('tr').remove();
            } else {
              alert('Failed');
            }
          }
        });
      }
    });

    $(document).on('click', '.confBtn', function (event) {
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to confirm this order?")) {
        $.ajax({
          url: "STO/confirm_order.php",
          data: { id: id },
          type: "post",
          success: function (data) {
            var json = JSON.parse(data);
            if (json.status == 'success') {
              location.reload();
            } else {
              alert('Failed');
            }
          }
        });
      }
    });
  </script>
</div>

<div id="stocks" class="section" style="display: none;  color: white;">
<link href="Stocks/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="Stocks/css/datatables-1.10.25.min.css" />
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>
  <div class="container-fluid">

                    <div class="row">
                    <div class="container">
                    
<script src="Stocks/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="Stocks/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="Stocks/js/dt-1.10.25datatables.min.js"></script>

<script type="text/javascript">
	



  // JavaScript to dynamically set the progress bar width
  
</script>


	</div>
                  </div>
                      <div class="container">
                          <div class="btnAdd">
                          <a href="Stocks/print.php" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to print this order?')">Print</a>
                          </div>
                              <div class="row">
                                
                                <div class="col-md-8">
                                  <table id="example3" class="table">
                                    <thead>
                                    <th style="color:white;">Product#</th>
                                      <th style="color:white;">Item</th>
                                      <th style="color:white;">Category</th>
                                      <th style="color:white;">Brand</th>
                                      <th style="color:white;">CostPrice</th>
                                      <th style="color:white;">Volume</th>
                                      <th style="color:white;">Barcode</th>
                                      <th style="color:white;">Quantity</th>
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
  <script src="Stocks/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="Stocks/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="Stocks/js/dt-1.10.25datatables.min.js"></script>
  <!-- Option 2: Separate Popper and Bootstrap JS -->
  <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
  -->
  <script type="text/javascript">
    $(document).ready(function() {
      $('#example3').DataTable({
        "fnCreatedRow": function(nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': 'true',
        'processing': 'true',
        'paging': 'true',
        'order': [],
        'ajax': {
          'url': 'Stocks/fetch_data.php',
          'type': 'post',
        },
        
      });
    });
    
    
    

    
   

  </script>
  
</div>
</div>
<div id="logout" class="section" style="display: none; color: white;">
  <h2>Logout</h2>
</div>
  </div>
</div>
<!-- partial -->
<script>
  function navigateTo(section) {
    // Hide all sections
    document.querySelectorAll('.section').forEach(sec => {
      sec.style.display = 'none';
    });

    // Remove active class from all sidebar items
    document.querySelectorAll('.sidebar-list-item').forEach(item => {
      item.classList.remove('active');
    });

    // Show the selected section
    document.getElementById(section).style.display = 'block';

    // Add active class to the clicked item
    const link = document.querySelector(`a[href="#${section}"]`);
    if (link && link.parentElement.classList.contains('sidebar-list-item')) {
      link.parentElement.classList.add('active');
    }
  }
</script>


</body>
</html>
