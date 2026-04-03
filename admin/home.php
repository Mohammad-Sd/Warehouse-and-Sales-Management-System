<?php
session_start();
if($_SESSION['adminlogged']==true){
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
  <title>Admin Page</title>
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
    <h1 style="color: red;">Admin Page<h1>
    <ul class="sidebar-list">
    <li class="sidebar-list-item">
  <a href="#users" onclick="navigateTo('users')">
    <!-- icon -->
    <span>Users</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#warehousespace" onclick="navigateTo('warehousespace')">
    <!-- icon -->
    <span>Warehouse space</span>
  </a>
</li>
<li class="sidebar-list-item">
  <a href="#retailspace" onclick="navigateTo('retailspace')">
    <!-- icon -->
    <span>Retail space</span>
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
    
  <div id="users" class="section" style="display: none; color: white;">

  <div class="container-fluid">
    <h2 class="text-center">Users</h2>
    <div class="row">
      <div class="container">
        <div class="btnAdd">
          <a href="#!" data-id="" data-bs-toggle="modal" data-bs-target="#addUserModal" class="btn btn-success btn-sm">Add User</a>
        </div>
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <table id="example" class="table">
              <thead>
                <th style="color:white;">Id</th>
                <th style="color:white;">Name</th>
                <th style="color:white;">Password</th>
                <th style="color:white;">Type</th>
                <th style="color:white;">Options</th>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
          <div class="col-md-2"></div>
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
          'url': 'users/fetch_data.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [4]
          },

        ]
      });
    });
    $(document).on('submit', '#addUser', function(e) {
      e.preventDefault();
      var username = $('#name').val();
      var password = $('#pw').val();
      var type = $('#type').val();
      if (username != '' && password != '' && type != '') {
        $.ajax({
          url: "users/add_user.php",
          type: "post",
          data: {
            username: username,
            password: password,
            type: type
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              mytable = $('#example').DataTable();
              mytable.draw();
              $('#name').val('');
              $('#pw').val('');
              $('#type').val('');
              $('#addUserModal').modal('hide');

              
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
      var username = $('#ename').val();
      var password = $('#epw').val();
      var type = $('#etype').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      if (username != '' && password != '' && type != '') {
        $.ajax({
          url: "users/update_user.php",
          type: "post",
          data: {
            username: username,
            password: password,
            type: type,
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
              row.row("[id='" + trid + "']").data([id, username, password, type, button]);
              $('#exampleModal').modal('hide');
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
        url: "users/get_single_data.php",
        data: {
          id: id
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#ename').val(json.username);
          $('#epw').val(json.password);
          $('#etype').val(json.type);
          $('#id').val(id);
          $('#trid').val(trid);
        }
      })
    });

    $(document).on('click', '#delete1', function(event) {
    event.preventDefault();

    var table = $('#example').DataTable();
    var id = $(this).data('id');
    var row = $(this).closest('tr'); // Get the row before AJAX

    if (confirm("Are you sure want to delete this row?")) {
        $.ajax({
            url: "users/delete_user.php",
            type: "POST",
            data: { id: id },
            success: function(data) {
                var json = JSON.parse(data);
                if (json.status == 'success') {
                    table.row(row).remove().draw(); // Proper DataTables removal
                } else {
                    alert('Failed to delete');
                }
            },
            error: function() {
                alert('AJAX error');
            }
        });
    }
});

  </script>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color:black">Update User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateUser">
            <input type="hidden" name="id" id="id" value="">
            <input type="hidden" name="trid" id="trid" value="">
            <div class="mb-3 row">
              <label for="ename" class="col-md-3 form-label" style="color:black">Name</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="ename" name="ename">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="epw" class="col-md-3 form-label" style="color:black">Password</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="epw" name="epw">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="etype" class="col-md-3 form-label" style="color:black">Type</label>
              <div class="col-md-9">
                <select class="form-control" id="etype" name="etype">
                  <option value="" disabled selected hidden> </option>
                  <option value="Product Manager">Product Manager</option>
                  <option value="Warehouse Manager">Warehouse Manager</option>
                  <option value="Retail Manager">Retail Manager</option>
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
  <!-- Add user Modal -->
  <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="color:black">Add User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addUser" action="">
            <div class="mb-3 row">
              <label for="name" class="col-md-3 form-label" style="color:black">Name</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="name" name="name">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="pw" class="col-md-3 form-label" style="color:black">Password</label>
              <div class="col-md-9">
                <input type="password" class="form-control" id="pw" name="pw">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="type" class="col-md-3 form-label" style="color:black">Type</label>
              <div class="col-md-9">
              <select class="form-control" id="type" name="type">
              <option value="" disabled selected hidden> </option>
              <option value="Product Manager">Product Manager</option>
              <option value="Warehouse Manager">Warehouse Manager</option>
              <option value="Retail Manager">Retail Manager</option>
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


</div>
<div id="warehousespace" class="section" style="display: none; margin-right:400px !important;  color: white;">
  <style>
	
  .container2 {
    width: 80%;
    margin: 20px auto;
    background: #101827;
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
$sql2 = "SELECT * FROM warehousecapacity where id=1";
$query2 = mysqli_query($con, $sql2);
$row2 = mysqli_fetch_assoc($query2);
$capacity=$row2['capacity'];
$consumed=$row2['consumed'];
$remaining=$row2['remaining'];

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql2);
?>
<div class="container2">
  <h1>Warehouse Space</h1>
  <div class="info" id="totalCapacity">Total Space: <?php echo $capacity?> m³ <a href="javascript:void();"  id="edit2" class="btn btn-danger btn-sm editbtn" >Edit</a></div> 
  <div class="info" id="consumedSpace"></div>
  <div class="info" id="freeSpace"></div>
  <div class="progress-container">
    <div class="progress-bar" id="progressBar" style="background-color: red;"></div>
  </div>
</div>
<script src="js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>

<script type="text/javascript">
	

$('#edit2').on('click', function(event) {
	event.preventDefault()
	      $('#exampleModal2').modal('show');
	  $('#cap').val(<?php echo $capacity?>);
});
$(document).on('submit', '#updateWarehouseCapacity', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var cap = $('#cap').val();
      if (cap != '') {
        $.ajax({
          url: "warehousespace/update_space.php",
          type: "post",
          data: {
            cap: cap
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              $('#exampleModal2').modal('hide');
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


	</div>
	<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel2" style="color:black">Update Capacity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateWarehouseCapacity">
                
                <div class="mb-3 row">
                <label for="ename" class="col-md-3 form-label">Set Capacity</label>
                            <div class="col-md-9">
                            <input type="number" class="form-control" value="" id="cap" name="cap">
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
<div id="retailspace" class="section" style="display: none; margin-right:400px !important;  color: white;">
<style>
	
  .container2 {
    width: 80%;
    margin: 20px auto;
    background: #101827;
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
$sql2 = "SELECT * FROM retailcapacity where id=1";
$query = mysqli_query($con, $sql2);
$row2 = mysqli_fetch_assoc($query);
$capacity2=$row2['capacity'];
$consumed2=$row2['consumed'];
$remaining2=$row2['remaining'];

// Total number of rows without filtering
$totalQuery = mysqli_query($con,$sql2);
?>
<div class="container2">
  <h1>Retail &nbsp; &nbsp; &nbsp; &nbsp; Space</h1>
  <div class="info" id="totalCapacity2">Total Space: <?php echo $capacity2?> m³ <a href="javascript:void();"  id="edit3"class="btn btn-danger btn-sm editbtn" >Edit</a></div> 
  <div class="info" id="consumedSpace2"></div>
  <div class="info" id="freeSpace2"></div>
  <div class="progress-container">
    <div class="progress-bar" id="progressBar2" style="background-color: red;"></div>
  </div>
</div>
<script src="js/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>

<script type="text/javascript">
	

$('#edit3').on('click', function(event) {
	event.preventDefault()
	      $('#exampleModal3').modal('show');
	  $('#cap2').val(<?php echo $capacity2?>);
});
$(document).on('submit', '#updateRetailCapacity', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var cap2 = $('#cap2').val();
      if (cap2 != '') {
        $.ajax({
          url: "retailspace/update_space.php",
          type: "post",
          data: {
            cap2: cap2
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              $('#exampleModal3').modal('hide');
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
  function updateProgressBar2() {
    var totalCapacity2 = <?php echo $capacity2?>; // Total capacity of the retai
    var consumedSpace2 = <?php echo $consumed2?>; // Consumed space in the reatail

    // Calculate the percentage of consumed space
    var consumedPercentage2 = (consumedSpace2 / totalCapacity2) * 100;

    // Update the progress bar width and info text
    document.getElementById('progressBar2').style.width = consumedPercentage2 + '%';
    document.getElementById('consumedSpace2').innerText = 'Consumed Space: ' + parseFloat(consumedSpace2.toFixed(4)) + ' m³ '+ parseFloat(consumedPercentage2.toFixed(4)) + '%';
    document.getElementById('freeSpace2').innerText = 'Free Space: ' + parseFloat((totalCapacity2 - consumedSpace2).toFixed(4)) + ' m³ '+ parseFloat((100-consumedPercentage2).toFixed(4)) + '%';
  }

  // Call the function to set the initial state of the progress bar
  updateProgressBar2();
</script>


	</div>
	<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel3" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel3" style="color:black">Update Capacity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateRetailCapacity">
                
                <div class="mb-3 row">
                <label for="ename" class="col-md-3 form-label">Set Capacity</label>
                            <div class="col-md-9">
                            <input type="number" class="form-control" value="" id="cap2" name="cap2">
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