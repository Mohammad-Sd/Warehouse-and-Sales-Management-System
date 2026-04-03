<?php
session_start();
if($_SESSION['rmanagerlogged']==true){
require_once 'connection.php';
$sentId=$_GET['id'];
}
else {
  header('location:../../login/login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Ordered Items</title>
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
		
    <div class="container-fluid">
      <h2 class="text-center">PO#<?php echo $sentId;?></h2>
                    <div class="row">
                      <div class="container">
                              <div class="row">
                              <div class="col-md-8">
                              DateCreated:&nbsp;<span id="DateCreated"></span>
                                  <br>
                                  DateSent:&nbsp;<span id="DateSent"></span>
                                  <br>
                                  Date Received:&nbsp;<span id="DateReceived"></span>
                                  <br>
                                  TotalCost:&nbsp;<span id="TotalCost"></span>
                                  
                                  <br>
                                  Status:&nbsp;<span id="Status"></span>
                                  <br>
                                  Destination:&nbsp;<span id="Destination"></span>  </div>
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
                                      <th>Total Volume</th>
                                      <th>Total Cost</th>
                                      <th>Options</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <div class="text-center">
                          </div>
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
        'serverSide': true,
        'processing': true,
        'paging': true,
        'order': [],
        'ajax': {
          'url': 'fetch_data_details.php',
          'type': 'post',
          'data': {
            sentId: <?php echo $sentId;?>
          }
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [11]
          },

        ]
      });
    });
    
    $(document).on('submit', '#updateUser', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var eq = $('#eq').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      if (eq != '') {
        $.ajax({
          url: "update_user.php",
          type: "post",
          data: {
            eq: eq,
            id: id
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              $('#exampleModal').modal('hide');
              $('#exampleModal').on('hidden.bs.modal', function () {
      location.reload(); // This will reload the page
    });

            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $('#example').on('click', '.editbtn ', function(event) {
      event.preventDefault();
      var button = $(this);
      if (confirm("Are you sure want to confirm this item?")) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      var pid = $(this).data('pid');
      var bid = $(this).data('bid');
      var q = $(this).data('q');
      $.ajax({
        url: "confirm_item.php",
        data: {
          id: id,
          pid: pid,
          bid: bid,
          q: q
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
      location.reload(); // This will reload the page

            } else {
              alert('failed');
            }
          
        }
      })} else {
        return null;
      }
    });

    $(document).on('submit', '#updateUser', function(e) {
      e.preventDefault();
      //var tr = $(this).closest('tr');
      var eq = $('#eq').val();
      var trid = $('#trid').val();
      var id = $('#id').val();
      var pid = $('#pid').val();
      var bid = $('#bid').val();
      var oq = $('#oq').val();
      var eq = $('#eq').val();

      if (eq != '') {
        $.ajax({
          url: "report_quantity.php",
          type: "post",
          data: {
            id: id,
            pid: pid,
            bid: bid,
            oq: oq,
            eq: eq,
          },
          success: function(data) {
            var json = JSON.parse(data);
            var status = json.status;
            if (status == 'true') {
              $('#exampleModal').modal('hide');
              $('#exampleModal').on('hidden.bs.modal', function () {
      location.reload(); // This will reload the page
    });

            } else {
              alert('failed');
            }
          }
        });
      } else {
        alert('Fill all the required fields');
      }
    });
    $('#example').on('click', '.deleteBtn ', function(event) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      var pid = $(this).data('pid');
      var bid = $(this).data('bid');
      var oq = $(this).data('q');

      $('#exampleModal').modal('show');
          $('#id').val(id);
          $('#pid').val(pid);
          $('#bid').val(bid);
          $('#oq').val(oq);
          $('#trid').val(trid);
    });
    $.ajax({
        url: "get_order_data.php",
        data: {
          id: <?php echo $sentId;?>
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#DateCreated').text(json.DateCreated);
          $('#DateSent').text(json.DateSent);
          $('#DateReceived').text(json.DateReceived);
          $('#TotalCost').text(json.TotalCost+' $');


          $('#Status').text(json.status);
          $('#Destination').text(json.destination);

        }
      });

  </script>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Update Item Quantity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateUser">
                <input type="hidden" name="id" id="id" value="">
                <input type="hidden" name="pid" id="pid" value="">
                <input type="hidden" name="bid" id="bid" value="">
                <input type="hidden" name="oq" id="oq" value="">
                <input type="hidden" name="trid" id="trid" value="">
                <div class="mb-3 row">
                <label for="ename" class="col-md-3 form-label">Recieved Quantity</label>
                            <div class="col-md-9">
                            <input type="number" class="form-control" id="eq" name="eq">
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

</body>
</html>




