<?php 
include './db/dbConnect.php'; 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <!-- REFRESH PAGE EVERY GIVEN TIME -->
    <meta http-equiv="refresh" content="30"> 

    <!-- bootstrap style css file link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="./_css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <title>Home-Proxy (End User) - Vision</title>
</head>
<body>
 <!-- ================================================ --> 
    <!-- HEADER CONTAINER -->

<?php
    include './header.php'; 
?>
    <!-- END OF HEADER SECTION--> 


    <!--MIDDLE CONTAINER-->
    <section>
        <div class="container-fluid table-responsive" style="margin-top: 50px;">
        <!-- PROXY DISPLAY TABLE LIST --> 
        <div class="row">
        <div class="col">
         <table class="table table-striped-columns table-hover table-condensed" id="responsive-table">
             <thead>
                <tr>
                    <th class="tableProxyID textCenter" scope="col">ID</th>
                    <th class='textCenter' scope="col">STATUS</th>
                    <th class='textCenter' scope="col">CLASS</th>
                    <th class='textCenter' scope="col">SECTION</th>
                    <th class='textCenter' scope="col">PROXY SUBJECT</th>
                    <th class='textCenter' scope="col">TEACHER</th>
                    <th class='textCenter' scope="col">TIME</th>
                    <th class='textCenter' scope="col">ADDED BY</th>
                </tr>
            </thead>
             <tbody>
<!-- ================================================ --> 
<!-- PHP CODE --> 
<!-- ================================================ --> 
            <?php 
              $sqlQuery = "SELECT * FROM proxylist WHERE proxyStatus = 'UPCOMING' AND (proxyDate = CURDATE() OR proxyDate = CURDATE() + INTERVAL 1 DAY) ORDER BY proxyTime ASC"; 
              $result = $server->query($sqlQuery);

              if  ($result->num_rows > 0) {
                echo "<h1><center><?php echo $message; ?></center></h1>";
                while($row = $result->fetch_assoc()) {

                  //add condition for proxyStatus is greater then current time
                  if ($row['proxyDate'] >= date('Y-m-d')) {
                    
                    echo "<tr>";

                      echo "<th class='tableProxyID textCenter' scope='row'>".$row['proxyID']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyStatus']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyClass']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxySection']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxySubject']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyTeacher']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyTime']."</td>"; 
                      echo "<td class='text-center'>".$row['proxyAddedBy']."<span class='proxyAddTime'> @ ".$row['proxyAddedTime']."</span></td>";  

                    echo "</tr>";
                    
                    //$message =  "<h3 class='textCenter' id='proxyAlertMessage'><center>".$row['proxyDate'].date('H:i').$row['proxyTime']."</center></h3>";
                    //echo "$message"; 
                  }
//$row['proxyDate'] <= date('Y-m-d') && $row['proxyTime'] < date('H:i'
                  if ($row['proxyDate'] <= date('Y-m-d') && strtotime($row['proxyTime']) <= strtotime(date('H:i'))) {
                  //$message =  "<h3 class='textCenter' id='proxyAlertMessage'><center>Proxy Expired</center></h3>";
                  //echo "$message"; 
                    //UPDATE THE STATUS OF PROXY WHERE proxyID = '".$row['proxyID']."'
                    $updateQuery = "UPDATE proxylist SET proxyStatus   = 'EXPIRED' WHERE proxyID = '".$row['proxyID']."'";
                    $server->query($updateQuery);
                    echo "EXPIRED PROXIES";
                  }
                }
              } 
              else {
                $message =  "<h3 class='textCenter' id='proxyAlertMessage'><center>No Data Found for Today</center></h3>";
                echo "$message"; 
              }
            ?> 
<!-- ================================================ --> 
<!-- END OF PHP CODE --> 
<!-- ================================================ --> 
                    </tbody>
                  </table>
                </div>
            </div>
        </div>
    </section>



<!-- JQUERY --> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        setTimeout(function() {
            $("#proxyAlertMessage").fadeOut("slow");
        }, 3000);
    });
</script>
<!-- END JQUERY -->

    <!-- END OF MIDDLE CONTAINER --> 

<!-- FOOTER SECTION-->  
<?php
    include './footer.php';  
?>
<!-- END OF FOOTER SECTION--> 

</body>
</html> 