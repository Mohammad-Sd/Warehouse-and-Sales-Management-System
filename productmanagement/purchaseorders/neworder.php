<?php
session_start();
if($_SESSION['pmanagerlogged']==true){
require_once 'connection.php';
}
else {
  header('location:../../login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>New Order</title>
    <link rel="stylesheet" type="text/css" href="admin.css">
    <link href="css/bootstrap5.0.1.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/datatables-1.10.25.min.css" />
  <style scoped>.highlight {
    background-color: skyblue; /* Your desired highlight color */}</style>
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
          <h2 class="text-center">New Order</h2>
            <div class="row">
              <div class="container">
                <div class="btnAdd">
                </div>
                    <div class="row">
                    <form id="addUser">                      
                      <div class="col-md-8">
                        <table id="example" class="table">
                          <thead>
                            <th>Product#</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>CostPrice</th>
                            <th>RetailPrice</th>
                            <th>Volume</th>
                            <th>Height</th>
                            <th>Barcode</th>
                            <th>Quantity</th>
                            <th>Select</th>
                          </thead>
                          <tbody>
                          </tbody>

                        </table>                
                      </div>
                      
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to submit this form?');">Submit</button>
                      </div>
                      </form>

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
      var table = $('#example').DataTable({
        "fnCreatedRow": function(nRow, aData, iDataIndex) {
          $(nRow).attr('id', aData[0]);
        },
        'serverSide': 'true',
        'processing': 'true',
        'paging': 'true',
        'order': [],
        'ajax': {
          'url': 'fetch_products.php',
          'type': 'post',
        },
        "aoColumnDefs": [{
            "bSortable": false,
            "aTargets": [9,10]
          },

        ]
      });
      $('#example tbody').on('change', 'input[type="checkbox"]', function() {
        if (this.checked) {
            $(this).closest('tr').addClass('highlight');
        } else {
            $(this).closest('tr').removeClass('highlight');
        }
    });
    });
    $(document).on('submit', '#addUser', function(e) {
      e.preventDefault();
     
      var cb = $('input[name="cb[]"]:checked').map(function() {
  return this.value;
}).get();

var quantities = {};
$('input[name="cb[]"]:checked').each(function() {
  var productId = this.value;
  var quantity = $('input[name="q[' + productId + ']"]').val();
  quantities[productId] = quantity;
});
var keys = Object.keys(quantities); // This will give you an array of keys
var values = Object.values(quantities); // This will give you an array of values


  if (cb.length > 0 && values !='') {
    $.ajax({
      url: "submitorder.php",
      type: "post",
      data: {
        'cb[]': keys,
        'q[]': values
      },
    });
    console.log(cb);      // Outputs the array of values from checked checkboxes
    console.log(quantities);  // Outputs the array of values from all quantity inputs
    console.log(keys);  // Outputs the array of values from all quantity inputs
    console.log(values);  // Outputs the array of values from all quantity inputs

    $('input[name="cb[]"]').prop('checked', false);
    $('input[name="q[]"]').val('');
    window.location.href = 'http://localhost/w&s management system/productmanagement/home.php#purchaseOrders';
  } else {
        alert('Fill all the required fields');
      }
      $('input[name="cb[]"]').prop('checked', false);
          $('input[name="q[]"]').val('');
    });
  </script>
  
</div>

</body>
</html>




