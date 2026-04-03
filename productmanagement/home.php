<?php
session_start();
if($_SESSION['pmanagerlogged']==true){
require_once 'connection.php';
}
else {
  header('location:../login/login.php');
}
?><!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Product Management</title>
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
    <h2 style="color: red;">Product Management<h2>
    <ul class="sidebar-list">
    <li class="sidebar-list-item">
  <a href="#poReports" onclick="navigateTo('poReports')">
    <!-- icon -->
    <span>PO Reports</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#stoReports" onclick="navigateTo('stoReports')">
    <!-- icon -->
    <span>STO Reports</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#salesReports" onclick="navigateTo('salesReports')">
    <!-- icon -->
    <span>Sales Reports</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#returnReports" onclick="navigateTo('returnReports')">
    <!-- icon -->
    <span>Return Reports</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#purchaseOrders" onclick="navigateTo('purchaseOrders')">
    <!-- icon -->
    <span>Purchase Orders</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#categories" onclick="navigateTo('categories')">
    <!-- icon -->
    <span>Categories</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#brands" onclick="navigateTo('brands')">
    <!-- icon -->
    <span>Brands</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#products" onclick="navigateTo('products')">
    <!-- icon -->
    <span>Products</span>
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
    
  <div id="poReports" class="section" style="display: none; color: white;">

  <!-- Stylesheets -->
  <link href="poreports/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="poreports/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 style="margin-left: 450px">PO Reports</h2>
    <br><br><br>

    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example5" class="table">
              <thead>
                <tr>
                  <th style="color: white;">PO#</th>
                  <th style="color: white;">DateSent</th>
                  <th style="color: white;">DateReceived</th>
                  <th style="color: white;">Destination</th>
                  <th style="color: white;">Status</th>
                  <th style="color: white;">Print</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div> <!-- end col-md-8 -->
        </div> <!-- end inner row -->
      </div> <!-- end inner container -->
    </div> <!-- end row -->
  </div> <!-- end container-fluid -->

  <!-- JavaScript -->
  <script src="poreports/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="poreports/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="poreports/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example5').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'poreports/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [4]
        }]
      });

      $('#example5').on('click', '#edit5', function (event) {
        var id = $(this).data('id');
        window.location.href = 'http://localhost/w&s management system/productmanagement/poreports/ReportDetails.php?id=' + encodeURIComponent(id);
      });
    });
  </script>

</div>

<div id="stoReports" class="section" style="display: none; margin-right:400px !important; color: white;">
  <link href="STOreport/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="STOreport/css/datatables-1.10.25.min.css" />

  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <div class="container-fluid">
    <h2 style="margin-left: 450px">STO Reports</h2>
    <br><br><br><br><br>

    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example6" class="table">
              <thead>
                <tr>
                  <th style="color: white;">STO#</th>
                  <th style="color: white;">DateSent</th>
                  <th style="color: white;">DateReceived</th>
                  <th style="color: white;">Status</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div> <!-- .col-md-8 -->
        </div> <!-- .row (inside container) -->
      </div> <!-- .container -->
    </div> <!-- .row (outer) -->
  </div> <!-- .container-fluid -->

  <!-- JS Scripts -->
  <script src="STOreport/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="STOreport/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="STOreport/js/dt-1.10.25datatables.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $('#example6').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'STOReport/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [3]
        }]
      });

      $('#example6').on('click', '#edit6', function (event) {
        var id = $(this).data('id');
        window.location.href = 'http://localhost/w&s management system/productmanagement/STOReport/ReportDetails.php?id=' + encodeURIComponent(id);
      });
    });
  </script>
</div>

<div id="salesReports" class="section" style="display: none; color: white;">
  <!-- CSS Includes -->
  <link href="SaleReport/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="SaleReport/css/datatables-1.10.25.min.css" />

  <!-- Custom Styling -->
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <!-- Main Container -->
  <div class="container-fluid">
    <h2 class="text-center">Sales Report</h2>
    <br><br>

    <!-- Table Row -->
    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example7" class="table">
              <thead>
                <tr>
                  <th style="color: white;">SR#</th>
                  <th style="color: white;">User</th>
                  <th style="color: white;">Open Session</th>
                  <th style="color: white;">Close Session</th>
                  <th style="color: white;">Options</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div> <!-- /.col-md-8 -->
        </div> <!-- /.row -->
      </div> <!-- /.container -->
    </div> <!-- /.row -->
  </div> <!-- /.container-fluid -->

  <!-- JavaScript Includes -->
  <script src="SaleReport/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="SaleReport/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="SaleReport/js/dt-1.10.25datatables.min.js"></script>

  <!-- DataTables Initialization -->
  <script type="text/javascript">
    $(document).ready(function () {
      $('#example7').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'SaleReport/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [4]
        }]
      });
    });

    // Row Click Handler
    $('#example7').on('click', '#edit7', function (event) {
      var table = $('#example7').DataTable();
      var trid = $(this).closest('tr').attr('id');
      var id = $(this).data('id');
      $('#exampleModal').modal('show');
      window.location.href = 'http://localhost/w&s management system/productmanagement/SaleReport/ReportDetails.php?id=' + encodeURIComponent(id);
    });
  </script>
</div>

<div id="returnReports" class="section" style="display: none; color: white;">

  <!-- CSS Includes -->
  <link href="returnReport/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="returnReport/css/datatables-1.10.25.min.css" />

  <!-- Custom Styling -->
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

  <!-- Main Container -->
  <div class="container-fluid">
    <h2 class="text-center">Returns Report</h2>
    <br><br>

    <div class="row">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <table id="example8" class="table">
              <thead>
                <tr>
                  <th style="color: white;">RR#</th>
                  <th style="color: white;">User</th>
                  <th style="color: white;">Date Sent</th>
                  <th style="color: white;">Date Received</th>
                  <th style="color: white;">Options</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div> <!-- /.col-md-8 -->
        </div> <!-- /.row -->
      </div> <!-- /.container -->
    </div> <!-- /.row -->
  </div> <!-- /.container-fluid -->

  <!-- JavaScript Includes -->
  <script src="js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>

  <!-- DataTables Initialization -->
  <script type="text/javascript">
    $(document).ready(function () {
      $('#example8').DataTable({
        "fnCreatedRow": function (nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        serverSide: true,
        processing: true,
        paging: true,
        order: [],
        ajax: {
          url: 'returnreport/fetch_data.php',
          type: 'post',
        },
        aoColumnDefs: [{
          bSortable: false,
          aTargets: [4]
        }]
      });
    });

    // Row click handler
    $('#example8').on('click', '#edit8', function (event) {
      var table = $('#example8').DataTable();
      var trid = $(this).closest('tr').attr('id');
      var id = $(this).data('id');
      $('#exampleModal').modal('show');

      window.location.href = 'http://localhost/w&s management system/productmanagement/returnReport/ReportDetails.php?id=' + encodeURIComponent(id);
    });
  </script>
</div>

<div id="purchaseOrders" class="section" style="display: none; margin-right:400px !important; color: white;">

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
          <a href="purchaseorders/neworder.php" class="btn btn-success btn-sm">New Order</a>
        </div>

        <div class="row">
          <div class="col-md-12">
            <table id="example4" class="table">
              <thead>
                <tr>
                  <th style="color: white;">PO#</th>
                  <th style="color: white;">DateCreated</th>
                  <th style="color: white;">DateSent</th>
                  <th style="color: white;">Total Cost</th>
                  <th style="color: white;">Total Volume</th>
                  <th style="color: white;">Status</th>
                  <th style="color: white;">Destination</th>
                  <th style="color: white;">Options</th>
                  <th style="color: white;">Warehouse</th>
                  <th style="color: white;">Retail</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Optional JavaScript -->
  <script src="purchaseorders/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="purchaseorders/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="purchaseorders/js/dt-1.10.25datatables.min.js"></script>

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
          'url': 'purchaseorders/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [7, 8, 9]
        }]
      });
    });

    $('#example4').on('click', '#edit4', function (event) {
      var id = $(this).data('id');
      $('#exampleModal').modal('show');
      window.location.href = 'http://localhost/W&S management system/productmanagement/purchaseorders/ordereditems.php?id=' + encodeURIComponent(id);
    });

    $(document).on('click', '#delete4', function (event) {
      var table = $('#example4').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
          url: "purchaseorders/delete_order.php",
          data: { id: id },
          type: "post",
          success: function (data) {
            var json = JSON.parse(data);
            if (json.status === 'success') {
              var row = table.row($("#" + id).closest('tr'));
              row.remove().draw(false);
            } else {
              alert('Failed');
            }
          }
        });
      }
    });
  </script>
</div>

<div id="categories" class="section" style="display: none;  color: white;">
<link href="categories/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="categories/css/datatables-1.10.25.min.css" /> 
<style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>
<div class="container-fluid">
  <h2 class="text-center">Categories</h2>
  <div class="row">
    <div class="container">
      <div class="btnAdd">
        <!-- Second Add  Button -->
        <a href="#!" data-id="" data-bs-toggle="modal" data-bs-target="#addCatModal" class="btn btn-success btn-sm">Add Category</a>
      </div>
      <div class="row">

        <div class="col-md-8">
          <table id="example" class="table">
            <thead>
              <th style="color:white">Category</th>
              <th style="color:white">Options</th>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
  <br>
  
</div>
  <!-- Optional JavaScript; choose one of the two! -->
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="categories/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="categories/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="categories/js/dt-1.10.25datatables.min.js"></script>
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
          'url': 'categories/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [1]
          },

        ]
      });
    });
    
    $(document).on('submit', '#addCat', function(e) {
      e.preventDefault();
      var cat = $('#addCatField').val();
      if (cat != '') {
        $.ajax({
          url: "categories/add_category.php",
          type: "post",
          data: {
            cat: cat,
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              var mytable = $('#example').DataTable();
              mytable.draw();
              $('#addCatModal').modal('hide');
              $('#addCatField').val('');
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the fields');
      }
    });
    $(document).on('submit', '#updateCat', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var name = $('#nameField').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      if (name != '') {
        $.ajax({
          url: "categories/update_category.php",
          type: "post",
          data: {
            name: name,
            id: id
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              table = $('#example').DataTable();
              // table.cell(parseInt(trid) - 1,0).data(id);
              // table.cell(parseInt(trid) - 1,1).data(username);
              // table.cell(parseInt(trid) - 1,2).data(email);
              // table.cell(parseInt(trid) - 1,3).data(mobile);
              // table.cell(parseInt(trid) - 1,4).data(city);
              var button = '<td><a href="javascript:void();" data-id="' + id + '" class="btn btn-info btn-sm editbtn">Edit</a>  <a href="#!"  data-id="' + id + '"  class="btn btn-danger btn-sm deleteBtn">Delete</a></td>';
              var row = table.row("[id='" + trid + "']");
              $('#exampleModal').modal('hide');
              row.row("[id='" + trid + "']").data([name, button]);
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $('#example').on('click', '#edit1 ', function(event) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal').modal('show');

      $.ajax({
        url: "categories/get_single_data.php",
        data: {
          id: id
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#nameField').val(json.name);
          $('#id').val(id);
          $('#trid').val(trid);
        }
      })
    });
    
    $(document).on('click', '#delete1', function(event) {
      var table = $('#example').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
          url: "categories/delete_category.php",
          data: {
            id: id
          },
          type: "post",
          success: function(data) {
            var json = JSON.parse(data);
  status = json.status;
  if (status == 'success') {
    // Find the row in the DataTable and remove it
    var row = table.row($("#" + id).closest('tr'));
    row.remove().draw(false); // The draw(false) parameter ensures the table is not fully re-drawn
  } else {
    alert('Failed');
    return;
  }
          }
        });
      } else {
        return null;
      }
    })
  </script>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color:black;">Update Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateCat">
            <input type="hidden" name="id" id="id" value="">
            <input type="hidden" name="trid" id="trid" value="">
            <div class="mb-3 row">
              <label for="nameField" class="col-md-3 form-label" style="color:black;">Name</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="nameField" name="name">
              </div>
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
  <!-- Add user Modal -->
  <!-- Corrected HTML and JavaScript -->
  <div class="modal fade" id="addCatModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color:black;">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addCat"> <!-- Specify the server-side script here -->
            <div class="mb-3 row">
              <label for="addCatField" class="col-md-3 form-label" style="color:black;">Category</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="addCatField" name="brand">
              </div>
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
</div>
<div id="brands" class="section" style="display: none; color: white;">
<link href="brands/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="brands/css/datatables-1.10.25.min.css" /> 
<style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>

<div class="container-fluid">
  <h2 class="text-center">Brands</h2>
  <div class="row">
    <div class="container">
      <div class="btnAdd">
        <!-- Second Add  Button -->
        <a href="#!" data-id="" data-bs-toggle="modal" data-bs-target="#addBrandModal" class="btn btn-success btn-sm">Add Brand</a>
      </div>
      <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8" style="margin-left: -150px !important">
          <table id="example2" class="table">
            <thead>
              <th style="color: white;">Brand</th>
              <th style="color: white;">Category</th>
              <th style="color: white;">Options</th>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
        <div class="col-md-2"></div>
      </div>
    </div>
  </div>
  <br>
  
</div>
  <!-- Optional JavaScript; choose one of the two! -->
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="brands/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="brands/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="brands/js/dt-1.10.25datatables.min.js"></script>
  <!-- Option 2: Separate Popper and Bootstrap JS -->
  <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
  -->
  <script type="text/javascript">
    $(document).ready(function() {
      $('#example2').DataTable({
        "fnCreatedRow": function(nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': 'true',
        'processing': 'true',
        'paging': 'true',
        'order': [],
        'ajax': {
          'url': 'brands/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [2]
          },

        ]
      });
    });
    
    $(document).on('submit', '#addBrand', function(e) {
      e.preventDefault();
      var brand = $('#addBrandField').val();
      var bcat = $('#bcat').val();
      if (bcat != '' && brand != '') {
        $.ajax({
          url: "brands/add_brand.php",
          type: "post",
          data: {
            brand: brand,
            bcat: bcat
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              var mytable = $('#example2').DataTable();
              mytable.draw();
              $('#addBrandModal').modal('hide');
              $('#addBrandField').val('');
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the fields');
      }
    });
    $(document).on('submit', '#updateBrand', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var name = $('#nameField2').val();
      var cat = $('#catout').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      if (name != '') {
        $.ajax({
          url: "brands/update_brand.php",
          type: "post",
          data: {
            name: name,
            id: id
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              table = $('#example2').DataTable();
              // table.cell(parseInt(trid) - 1,0).data(id);
              // table.cell(parseInt(trid) - 1,1).data(username);
              // table.cell(parseInt(trid) - 1,2).data(email);
              // table.cell(parseInt(trid) - 1,3).data(mobile);
              // table.cell(parseInt(trid) - 1,4).data(city);
              var button = '<td><a href="javascript:void();" data-id="' + id + '" class="btn btn-info btn-sm editbtn">Edit</a>  <a href="#!"  data-id="' + id + '"  class="btn btn-danger btn-sm deleteBtn">Delete</a></td>';
              var row = table.row("[id='" + trid + "']");
              row.row("[id='" + trid + "']").data([ name, cat, button]);
              $('#exampleModal2').modal('hide');
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $('#example2').on('click', '#edit2 ', function(event) {
      var table = $('#example2').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal2').modal('show');

      $.ajax({
        url: "brands/get_single_data.php",
        data: {
          id: id
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#nameField2').val(json.name);
          $('#catout').val(json.cat_name);
          $('#id').val(id);
          $('#trid').val(trid);
        }
      })
    });
    $(document).ready(function() {
  $.ajax({
    url: 'brands/fetch_cat.php', // Corrected file name
    type: 'GET',
    success: function(data) {
      $('#bcat').html(data); // Populate the dropdown with data received
    },
    error: function(jqXHR, textStatus, errorThrown) {
      console.log(textStatus, errorThrown);
    }
  });
});
$(document).on('click', '#delete2', function(event) {
      var table = $('#example2').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
          url: "brands/delete_brand.php",
          data: {
            id: id
          },
          type: "post",
          success: function(data) {
            var json = JSON.parse(data);
  status = json.status;
  if (status == 'success') {
    // Find the row in the DataTable and remove it
    var row = table.row($("#" + id).closest('tr'));
    row.remove().draw(false); // The draw(false) parameter ensures the table is not fully re-drawn
  } else {
    alert('Failed');
    return;
  }
          }
        });
      } else {
        return null;
      }



    })
  </script>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color: black;">Update Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateBrand">
            <input type="hidden" name="id" id="id" value="">
            <input type="hidden" name="trid" id="trid" value="">
            <div class="mb-3 row">
              <label for="nameField2" class="col-md-3 form-label" style="color: black;">Name</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="nameField2" name="name">
              </div>
            </div>  
              <div class="mb-3 row">
              <label for="catout" class="col-md-3 form-label" style="color: black;">cat</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="catout" name="catout" readonly>
              </div>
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
  <!-- Add Modal -->
  <!-- Corrected HTML and JavaScript -->
  <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color: black;">Add Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addBrand"> <!-- Specify the server-side script here -->
            <div class="mb-3 row">
              <label for="addBrandField" class="col-md-3 form-label" style="color: black;">Brand</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="addBrandField" name="brand">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="bcat" class="col-md-3 form-label" style="color: black;">Category</label>
              <div class="col-md-9">
                <select class="form-control" id="bcat" name="bcat">
                  <!-- Options will be fetched and populated here -->
                </select>
              </div>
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

</div>
<div id="products" class="section" style="display: none; margin-right:400px !important;  color: white;">
  
  <link href="products/css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="products/css/datatables-1.10.25.min.css" />
  <style type="text/css">
    .btnAdd {
      text-align: right;
      width: 83%;
      margin-bottom: 20px;
    }
  </style>
  <div class="container-fluid">
          <h2 class="text-center">Products</h2>
            <div class="row">
              <div class="container">
                <div class="btnAdd">
                  <a href="#!" data-id="" data-bs-toggle="modal" data-bs-target="#addUserModal" class="btn btn-success btn-sm">Add Product</a>
                </div>
                    <div class="row">
                      
                                  <div class="col-md-8">
                                    <table id="example3" class="table">
                                      <thead>
                                        <th style="color: white;">Product#</th>
                                        <th style="color: white;">Item</th>
                                        <th style="color: white;">Category</th>
                                        <th style="color: white;">Brand</th>
                                        <th style="color: white;">CostPrice</th>
                                        <th style="color: white;">RetailPrice</th>
                                        <th style="color: white;">Volume</th>
                                        <th style="color: white;">Barcode</th>
                                        <th style="color: white;">Options</th>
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
  <script src="products/js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="products/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="products/js/dt-1.10.25datatables.min.js"></script>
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
          'url': 'products/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [8]
          },

        ]
      });
    });
    $(document).on('submit', '#addUser', function(e) {
      e.preventDefault();
      var name = $('#pname').val();
      var br_id = $('#productBrand').val();
      var costPrice= $('#costPrice').val();
      var retailPrice = $('#retailPrice').val();
      var length = $('#length').val();
      var width = $('#width').val();
      var height = $('#height').val();
      var volume = (length*width*height)/1000000;
      var barcode = $('#barcode').val();
      var description = $('#description').val();
      if (name != '' && br_id != '' && costPrice != '' && retailPrice != '' && length != '' && width != '' && height != '' && barcode != '' && description != '') {
        $.ajax({
          url: "products/add_product.php",
          type: "post",
          data: {
            name: name,
            br_id: br_id,
            costPrice: costPrice,
            retailPrice: retailPrice,
            volume: volume,
            height: height,
            length: length,
            width: width,
            barcode: barcode,
            description: description
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              mytable = $('#example3').DataTable();
              mytable.draw();
              $('#addUserModal').modal('hide');

              $('#pname').val('');
              $('#productBrand').val('');
              $('#costPrice').val('');
              $('#retailPrice').val('');
              $('#length').val('');
              $('#width').val('');
              $('#height').val('');
              $('#barcode').val('');
              $('#description').val('');
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $(document).on('submit', '#updateUser', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var cat = $('#eproductCategory').val();
      var brand = $('#eproductBrand').val();
      var ename = $('#ename').val();
      var ecostPrice = $('#ecostPrice').val();
      var eretailPrice = $('#eretailPrice').val();
      var elength = $('#elength').val();
      var ewidth = $('#ewidth').val();
      var eheight = $('#eheight').val();
      var evolume = (ewidth*elength*eheight)/1000000;
      var edescription = $('#edescription').val();
      var ebarcode = $('#ebarcode').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      if (ename != '' && ecostPrice != '' && eretailPrice != '' && elength != '' && ewidth != '' && eheight != '' && elength != '' && ewidth != '' && edescription != '' && ebarcode != '') {
        $.ajax({
          url: "products/update_product.php",
          type: "post",
          data: {
            ename: ename,
            ecostPrice: ecostPrice,
            eretailPrice: eretailPrice,
            eheight: eheight,
            elength: elength,
            ewidth: ewidth,
            evolume: evolume,
            ebarcode: ebarcode,
            edescription: edescription,
            id: id
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              table = $('#example3').DataTable();
              // table.cell(parseInt(trid) - 1,0).data(id);
              // table.cell(parseInt(trid) - 1,1).data(username);
              // table.cell(parseInt(trid) - 1,2).data(email);
              // table.cell(parseInt(trid) - 1,3).data(mobile);
              // table.cell(parseInt(trid) - 1,4).data(city);
              var button = '<td><a href="javascript:void();" data-id="' + id + '" class="btn btn-info btn-sm editbtn">Edit</a>  <a href="#!"  data-id="' + id + '"  class="btn btn-danger btn-sm deleteBtn">Delete</a></td>';
              var row = table.row("[id='" + trid + "']");
              row.row("[id='" + trid + "']").data([id, ename, cat, brand, ecostPrice+'$', eretailPrice+'$', evolume+'m³', ebarcode, button]);
              $('#exampleModal3').modal('hide');
            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $('#example3').on('click', '#edit3 ', function(event) {
      var table = $('#example3').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal3').modal('show');

      $.ajax({
        url: "products/get_single_data.php",
        data: {
          id: id
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#ename').val(json.productName);
          $('#eproductCategory').val(json.catName);
          $('#eproductBrand').val(json.brandName);
          $('#ecostPrice').val(json.costPrice);
          $('#eretailPrice').val(json.retailPrice);
          $('#eheight').val(json.boxHeight);
          $('#elength').val(json.boxLength);
          $('#ewidth').val(json.boxWidth);
          $('#ebarcode').val(json.barcode);
          $('#edescription').val(json.description);
          $('#id').val(id);
          $('#trid').val(trid);
        }
      })
    });

    $(document).on('click', '#delete3', function(event) {
      var table = $('#example3').DataTable();
      event.preventDefault();
      var id = $(this).data('id');
      if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
          url: "products/delete_product.php",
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
    $(document).ready(function() {
  $.ajax({
    url: 'products/fetch_cat.php', // Corrected file name
    type: 'GET',
    success: function(data) {
      $('#productCategory').html(data); // Populate the dropdown with data received
    },
    error: function(jqXHR, textStatus, errorThrown) {
      console.log(textStatus, errorThrown);
    }
  });
});
async function addOption() {
    const categoryDropdown = document.getElementById('productCategory');
    const brandDropdown = document.getElementById('productBrand');
    
    brandDropdown.innerHTML = '';
    const selectedCategoryName = categoryDropdown.value;
    const response = await fetch('products/dropdownfetch.php?cat_name=' + selectedCategoryName);
    const data = await response.json();
    
    // Create a new option element
    for (let i = 0; i < data.length; i++) {
        const brands = data[i];
        const option = document.createElement('option');
        option.value = brands.id;
        option.textContent = brands.name;
        brandDropdown.appendChild(option);
    }
    
    // Find the select element and add the new option to it
  }
  </script>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Update Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateUser">
                <input type="hidden" name="id" id="id" value="">
                <input type="hidden" name="trid" id="trid" value="">
          <div class="mb-3 row">
              <label for="ename" class="col-md-3 form-label">Product Name:</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="ename" name="ename">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="eproductCategory" class="col-md-3 form-label">Category:</label>
              <div class="col-md-3 form-label">
                <input class="form-control" id="eproductCategory" name="eproductCategory"readonly>  
              </div>
              <label for="eproductBrand" class="col-md-3 form-label">Brand:</label>
              <div class="col-md-3 form-label">
                <input class="form-control" id="eproductBrand" name="eproductBrand" readonly>  
              </div>
            </div>
            <div class="mb-3 row">
              <label for="ecostPrice" class="col-md-3 form-label">Cost Price:</label>
              <div class="col-md-3 form-label">
                <input type="number" class="form-control" id="ecostPrice" name="ecostPrice">
              </div>
              <label for="eretailPrice" class="col-md-3 form-label">Retail Price:</label>
              <div class="col-md-3 form-label">
                <input type="number" class="form-control" id="eretailPrice" name="eretailPrice">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="elength" class="col-md-2 form-label">Length:cm</label>
              <div class="col-md-2 form-label">
                <input type="number" class="form-control" id="elength" name="elength">
              </div>
              <label for="ewidth" class="col-md-2 form-label">Width:cm</label>
              <div class="col-md-2 form-label">
                <input type="number" class="form-control" id="ewidth" name="ewidth">
              </div>
              <label for="eheight" class="col-md-2 form-label">Hegiht:cm</label>
              <div class="col-md-2 form-label">
                <input type="number" class="form-control" id="eheight" name="eheight">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="ebarcode" class="col-md-3 form-label">Barcode:</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="ebarcode" name="ebarcode">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="edescription" class="col-md-3 form-label">Description:</label>
              <div class="col-md-9">
                <textarea type="text" class="form-control" id="edescription" name="edescription"></textarea>
              </div>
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
    <!-- Add user Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="addUser" action="">
              <div class="mb-3 row">
                <label for="name" class="col-md-3 form-label">Product Name:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="pname" name="pname">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="productCategory" class="col-md-3 form-label">Category:</label>
                <div class="col-md-3 form-label">
                  <select class="form-control" id="productCategory" name="productCategory" onchange="addOption()">
                  </select>  
                </div>
                <label for="productBrand" class="col-md-3 form-label">Brand:</label>
                <div class="col-md-3 form-label">
                  <select class="form-control" id="productBrand" name="productBrand">
                  </select>  
                </div>
              </div>
              <div class="mb-3 row">
                <label for="costPrice" class="col-md-3 form-label">Cost Price:</label>
                <div class="col-md-3 form-label">
                  <input type="number" class="form-control" id="costPrice" name="costPrice">
                </div>
                <label for="retailPrice" class="col-md-3 form-label">Retail Price:</label>
                <div class="col-md-3 form-label">
                  <input type="number" class="form-control" id="retailPrice" name="retailPrice">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="length" class="col-md-2 form-label">Length: cm</label>
                <div class="col-md-2 form-label">
                  <input type="number" class="form-control" id="length" name="length">
                </div>
                <label for="width" class="col-md-2 form-label">Width: cm</label>
                <div class="col-md-2 form-label">
                  <input type="number" class="form-control" id="width" name="width">
                </div>
                <label for="height" class="col-md-2 form-label">Hegiht: cm</label>
                <div class="col-md-2 form-label">
                  <input type="number" class="form-control" id="height" name="height">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="barcode" class="col-md-3 form-label">Barcode:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" id="barcode" name="barcode">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="description" class="col-md-3 form-label">Description:</label>
                <div class="col-md-9">
                  <textarea type="text" class="form-control" id="description" name="description"></textarea>
                </div>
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
