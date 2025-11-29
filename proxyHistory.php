<?php 
  include './db/dbConnect.php'; 
  session_start();
  ob_start();
  
  $flag = "";
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 


    <!-- bootstrap style css file link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="./_css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <title>History-Proxy (End User) - Vision</title>
</head>
<body>

  <!-- HEADER SECTION-->  
  <?php
      include './header.php';  
  ?>
<!-- END OF HEADER SECTION--> 

    <!--MIDDLE CONTAINER-->
    <section>
        <div class="container-fluid" style="margin-top: 50px;">
        <br>
        <div class="row mb-3" style="max-width:500px; margin-left:auto; margin-right:auto;">
          <label for="inputDate3" class="col-sm-4 col-form-label">Select Date of Proxy</label>
          <div class="col-sm-6" style="inline";>
              <input type="date" class="form-control" name="inputHistoryDate3" placeholder="Select Date of Proxy">
          </div> 
        </div>


        <!-- PROXY DISPLAY TABLE LIST --> 
         <table class="table table-striped-columns"> 
                <tr>
                    <th class="tableProxyID text-center">ID</th>
                    <th class="text-center">STATUS</th>
                    <th class="text-center">CLASS</th>
                    <th class="text-center">SECTION</th>
                    <th class="text-center">PROXY SUBJECT</th>
                    <th class="text-center">TEACHER</th>
                    <th class="text-center">DATE</th>
                    <th class="text-center">TIME</th>
                    <th class="text-center">ADDED BY</th>
                </tr>

<!-- ================================================ --> 
<!-- PHP CODE --> 
<!-- ================================================ --> 
            <?php 
              // Get the selected date from the input field
              

              //$sqlQuery = "SELECT * FROM proxylist WHERE proxyDate = '$date' ORDER BY proxyTime ASC"; 
              $sqlQuery = "SELECT * FROM proxylist ORDER BY proxyDate DESC, proxyTime DESC"; 
              $result = $server->query($sqlQuery);

              if  ($result->num_rows > 0) {
                //echo "result found";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>"; 

                      echo "<td class='tableProxyID text-center'>".$row['proxyID']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyStatus']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyClass']."</td>"; 
                      echo "<td class='text-center'>".$row['proxySection']."</td>"; 
                      echo "<td class='text-center'>".$row['proxySubject']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyTeacher']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyDate']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyTime']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyAddedBy']."<span class='proxyAddTime'> @ ".$row['proxyAddedTime']."</span></td>";  
                }
              } 
              else {
                echo "<h1><center>No Data Found for Today</center></h1>"; 
              }
            ?>
<!-- ================================================ --> 
<!-- END OF PHP CODE --> 
<!-- ================================================ --> 

         </table>
        </div>
    </section>
    <!-- END OF MIDDLE CONTAINER --> 

<!-- FOOTER SECTION-->  
<?php
    include './footer.php';  
?>
<!-- END OF FOOTER SECTION--> 

</body>
</html> 