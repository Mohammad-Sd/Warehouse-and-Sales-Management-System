<?php
session_start();
if($_SESSION['rmanagerlogged']==true){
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
  <title>Retail</title>
    <link href="css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/datatables-1.10.25.min.css" />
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
    <h2 style="color: red;">Retail Management<h2>
    <ul class="sidebar-list">
    <li class="sidebar-list-item">
  <a href="POS/POS.php">
    <!-- icon -->
    <span>POS</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#invoices" onclick="navigateTo('invoices')">
    <!-- icon -->
    <span>Invoices</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#returnInvoices" onclick="navigateTo('returnInvoices')">
    <!-- icon -->
    <span>Return Invoices</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#purchaseOrders" onclick="navigateTo('purchaseOrders')">
    <!-- icon -->
    <span>Purchase Orders</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#sto" onclick="navigateTo('sto')">
    <!-- icon -->
    <span>STO </span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#stocks" onclick="navigateTo('stocks')">
    <!-- icon -->
    <span>Stocks </span>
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

<div id="warehousespace" class="section" style="display: none; margin-right:400px !important;  color: white;">
  


</div>
<div id="invoices" class="section" style="display: none; color: white;">
  <!-- External CSS should ideally go in the <head>, but kept here if required inline -->
  <link href="invoices/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="invoices/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 class="text-center">Invoices</h2>
    <br><br><br><br><br>

    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example" class="table">
              <thead>
                <tr>
                  <th style="color:white;">Invoice#</th>
                  <th style="color:white;">DateCreated</th>
                  <th style="color:white;">Options</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div> <!-- end inner row -->
      </div> <!-- end inner container -->
    </div> <!-- end outer row -->
  </div> <!-- end container-fluid -->

  <!-- Scripts (should be outside the main content ideally) -->
  <script src="invoices/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="invoices/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="invoices/js/dt-1.10.25datatables.min.js"></script>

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
          'url': 'invoices/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [
          {
            "bSortable": false,
            "aTargets": [2]
          }
        ]
      });

      $('#example').on('click', '#edit', function (event) {
        var table = $('#example').DataTable();
        var trid = $(this).closest('tr').attr('id');
        var id = $(this).data('date');
        $('#exampleModal').modal('show');
        window.location.href = 'http://localhost/w&s management system/retail/invoices/invoiceDetails.php?id=' + id;
      });
    });
  </script>
</div>

<div id="returnInvoices" class="section" style="display: none; color: white;">

  <!-- Stylesheets (should ideally be in the <head>) -->
  <link href="returninvoices/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="returninvoices/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 class="text-center">Return Invoices</h2>
    <br><br>

    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example2" class="table">
              <thead>
                <tr>
                  <th style="color:white;">Invoice#</th>
                  <th style="color:white;">Date</th>
                  <th style="color:white;">Options</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div> <!-- inner row -->
      </div> <!-- inner container -->
    </div> <!-- outer row -->
  </div> <!-- container-fluid -->

  <!-- JavaScript (should be placed before closing </body> tag ideally) -->
  <script src="returninvoices/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="returninvoices/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="returninvoices/js/dt-1.10.25datatables.min.js"></script>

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
          'url': 'returninvoices/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [2]
        }]
      });

      $('#example2').on('click', '#edit2', function (event) {
        var table = $('#example2').DataTable();
        var trid = $(this).closest('tr').attr('id');
        var id = $(this).data('date');
        $('#exampleModal').modal('show');
        window.location.href = 'http://localhost/w&s management system/retail/returninvoices/returnInvoiceDetails.php?id=' + id;
      });
    });
  </script>

</div>


<div id="purchaseOrders" class="section" style="display: none; color: white;">
  <!-- Stylesheets -->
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
          <!-- Add Button can go here if needed -->
        </div>
        <div class="row">
          <div class="col-md-8">
            <table id="example3" class="table">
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
          </div>
        </div> <!-- inner row -->
      </div> <!-- inner container -->
    </div> <!-- outer row -->
  </div> <!-- container-fluid -->

  <!-- Scripts -->
  <script src="purchaseorders/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="purchaseorders/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="purchaseorders/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example3').DataTable({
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

      $('#example3').on('click', '#edit3', function (event) {
        var table = $('#example3').DataTable();
        var trid = $(this).closest('tr').attr('id');
        var id = $(this).data('id');
        $('#exampleModal').modal('show');
        window.location.href = 'http://localhost/w&s management system/retail/purchaseorders/ordereditems.php?id=' + encodeURIComponent(id);
      });

      $(document).on('click', '#delete3', function (event) {
        var table = $('#example3').DataTable();
        event.preventDefault();
        var id = $(this).data('id');
        if (confirm("Are you sure want to confirm this order?")) {
          $.ajax({
            url: "purchaseorders/confirm_order.php",
            data: { id: id },
            type: "post",
            success: function (data) {
              var json = JSON.parse(data);
              var status = json.status;
              if (status === 'success') {
                location.reload();
              } else {
                alert('Failed');
              }
            }
          });
        }
      });
    });
  </script>
</div>


<div id="sto" class="section" style="display: none; color: white;">

  <!-- Stylesheets -->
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
          <a href="STO/newSTO.php" class="btn btn-success btn-sm">New STO</a>
        </div>
        <div class="row">
          <div class="col-md-8">
            <table id="example4" class="table">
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
          </div>
        </div> <!-- inner row -->
      </div> <!-- inner container -->
    </div> <!-- outer row -->
  </div> <!-- container-fluid -->

  <!-- JavaScript -->
  <script src="STO/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="STO/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="STO/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example4').DataTable({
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

      $('#example4').on('click', '#edit4', function (event) {
        var id = $(this).data('id');
        var status = $(this).data('status');
        $('#exampleModal').modal('show');
        if (status == 'sent' || status == 'pending') {
          window.location.href = 'http://localhost/w&s management system/retail/STO/ordereditems.php?id=' + encodeURIComponent(id);
        } else {
          window.location.href = 'http://localhost/w&s management system/retail/STO/confirmOrdereditems.php?id=' + encodeURIComponent(id);
        }
      });

      $(document).on('click', '#delete4', function (event) {
        event.preventDefault();
        var id = $(this).data('id');
        if (confirm("Are you sure want to delete this row?")) {
          $.ajax({
            url: "STO/delete_order.php",
            type: "post",
            data: { id: id },
            success: function (data) {
              var json = JSON.parse(data);
              if (json.status === 'success') {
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
            url: "STO/confirm_STO.php",
            type: "post",
            data: { id: id },
            success: function (data) {
              var json = JSON.parse(data);
              if (json.status === 'success') {
                location.reload();
              } else {
                alert('Failed');
              }
            }
          });
        }
      });

    });
  </script>

</div>


<div id="stocks" class="section" style="display: none; color: white;">

  <!-- Stylesheets -->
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

  <!-- PHP Capacity Section -->
  

  <!-- JavaScript Includes -->
  <script src="Stocks/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="Stocks/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="Stocks/js/dt-1.10.25datatables.min.js"></script>

  <!-- Content -->
  <div class="container-fluid">
    <h2 class="text-center">Stocks</h2>
    <div class="row">
      <div class="container">
        <div class="btnAdd">
          <a href="Stocks/print.php" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to print this order?')">Print</a>
        </div>
        <div class="row">
          <div class="col-md-8">
            <table id="example5" class="table">
              <thead>
                <tr>
                  <th style="color:white;">Product#</th>
                  <th style="color:white;">Item</th>
                  <th style="color:white;">Category</th>
                  <th style="color:white;">Brand</th>
                  <th style="color:white;">CostPrice</th>
                  <th style="color:white;">Height</th>
                  <th style="color:white;">Volume</th>
                  <th style="color:white;">Barcode</th>
                  <th style="color:white;">Quantity</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div> <!-- end row -->
      </div> <!-- end container -->
    </div> <!-- end row -->
  </div> <!-- end container-fluid -->

  <!-- DataTables Initialization -->
  <script type="text/javascript">
    $(document).ready(function () {
      $('#example5').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        serverSide: true,
        processing: true,
        paging: true,
        order: [],
        ajax: {
          url: 'Stocks/fetch_data.php',
          type: 'post'
        }
      });
    });
  </script>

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
