<?php
session_start();
if($_SESSION['pmanagerlogged']==true){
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
	<title>Report Details</title>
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
                                  Destination:&nbsp;<span id="Destination"></span>
  </div>
                                <div class="col-md-8" style="margin-left: -150px !important;">
                                  <br>
                                  <table id="example" class="table">
                                    <thead>
                                      <th>Product#</th>
                                      <th>Item</th>
                                      <th>Category</th>
                                      <th>Brand</th>
                                      <th>Barcode</th>
                                      <th>Quantity</th>
                                      <th>Cost</th>
                                      <th>Received</th>
                                      <th>Cost</th>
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
        }
      });
    });
    
    
    $('#example').on('click', '.editbtn ', function(event) {
      var table = $('#example').DataTable();
      var trid = $(this).closest('tr').attr('id');
      // console.log(selectedRow);
      var id = $(this).data('id');
      $('#exampleModal').modal('show');

      $.ajax({
        url: "get_single_data.php",
        data: {
          id: id
        },
        type: 'post',
        success: function(data) {
          var json = JSON.parse(data);
          $('#eq').val(json.quantity);
          $('#id').val(id);
          $('#trid').val(trid);
        }
      })
    });

    
    $.ajax({
        url: "get_report_data.php",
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
  
</div>

</body>
</html>




