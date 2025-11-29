<?php 
  ob_start();
  include './db/dbConnect.php'; 
  session_start();
  if (!isset($_SESSION['userID'])) {
      
      header("Location: proxyLogin.php");
      exit();
  }
  $activeUser = $_SESSION['userName'];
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


    <title>Add-Proxy (Restricted User) - Vision</title> 
</head>

<body>

<?php
$user = "KAYYUMZP";
$message = "Hello, ".$user."<br>Add proxies here";
//==========================
?>


    <!-- HEADER CONTAINER -->
<?php
    include './header.php';  
?>
    <!-- END OF HEADER SECTION--> 




  <!--MIDDLE FORM CONTAINER-->
  <section>
    <div class="container" style="max-width: 800px;">
    <br>
      <h3><?php echo $message; ?></h3>
    <br>
    <form action="" method="POST"  enctype="multipart/form-data">
        <div class="row mb-3">
          <label for="inputDate3" class="col-sm-4 col-form-label">Select Date</label>
          <div class="col-sm-6" style="inline";>

            <input type="date" class="form-control" name="inputDate3" id="inputDate3" required>
          </div> 
        </div>
        <div class="row mb-3">
          <label for="inputTime3" class="col-sm-4 col-form-label">Select Time</label>
          <div class="col-sm-6" style="inline";>
            <input type="time" class="form-control" name="inputTime3" id="inputTime3" required>
          </div> 
        </div>
        <div class="row mb-3">
          <label for="inputClass3" class="col-sm-4 col-form-label">Class</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" name="inputClass3" id="inputClass3" placeholder="Select Class" required>
          </div> 
        </div>
        <div class="row mb-3">
          <label for="inputSection3" class="col-sm-4 col-form-label">Section</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" name="inputSection3" id="inputSection3" placeholder="Select Section" required>
          </div> 
        </div>
        <div class="row mb-3">
          <label for="inputSubject3" class="col-sm-4 col-form-label">Subject</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" name="inputSubject3" id="inputSubject3" placeholder="Select or Type Proxy Subject" required>
          </div> 
        </div>
        <div class="row mb-3">
          <label for="inputTeacher3" class="col-sm-4 col-form-label">Teacher</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" name="inputTeacher3" id="inputTeacher3" placeholder="Select or Type Proxy Teacher Name" required>
          </div> 
        </div>
        <input type="hidden" name="proxyID" id="proxyID">
        <input type="hidden" name="editFlag" id="editFlag" value="0">
        <button type="submit" id="btnSaveProxy" class="btn btn-primary">Save Proxy</button>
      </form>

    </div>
  </section>

<?php
// Insert data into the database on button click with php SQLi
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $date = $_POST['inputDate3'];
        $time = $_POST['inputTime3'];
        $class = $_POST['inputClass3'];
        $section = $_POST['inputSection3'];
        $subject = $_POST['inputSubject3'];
        $teacher = $_POST['inputTeacher3'];
        //following two variables are only used while edit function called
        $proxyID = $_POST['proxyID'];
        $editFlag = $_POST['editFlag'];

        // Check connection
        if ($server->connect_error) {
            die("Connection failed: " . $server->connect_error);
        }

        if ($editFlag == "0") {
        //GET THE MAX (HIGHEST) PROXY ID FROM DATABASE 
        $sqlQuery = "SELECT MAX(proxyID) FROM proxylist"; 
        $result = $server->query($sqlQuery);
        // Generate a unique ID for the proxy
        $row = $result->fetch_row();
        $maxProxyID = $row[0] + 1;


          //Get current time in HH:MM format for proxyAddedTime column
          date_default_timezone_set('Asia/Karachi'); // Set your desired timezone
          $currentTime = date('H:i');
          




        // Insert query
        $sql = "INSERT INTO proxylist (proxyDate, proxyTime, proxyClass, proxySection, proxySubject, proxyTeacher, proxyAddedBy, proxyStatus, proxyID, proxyAddedTime) VALUES ('$date', '$time', '$class', '$section', '$subject', '$teacher' , '$activeUser', 'UPCOMING', '$maxProxyID', '$currentTime')"; 
        //clear last insert values browser refresh

        if ($server->query($sql) === TRUE) {
            echo "<h3 class='proxyAlertMessage'><center>New Proxy added successfully</center></h3>";
        } else {
            echo "Error: " . $sql . "<br>" . $server->error; 
        }
      }
      if ($editFlag == 1) {
        // Update query
        $sql = "UPDATE proxylist SET proxyDate='$date', proxyTime='$time', proxyClass='$class', proxySection='$section', proxySubject='$subject', proxyTeacher='$teacher' WHERE proxyID='$proxyID'";

        if ($server->query($sql) === TRUE) {
            echo "<h3 class='proxyAlertMessage'><center>Proxy updated successfully</center></h3>";
            $editFlag = 0;
        } else {
            echo "Error: " . $sql . "<br>" . $server->error;
        }
      }
    }
?>


<!-- JQUERY --> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        setTimeout(function() {
            $(".proxyAlertMessage").fadeOut("slow");
        }, 3000);
    });
</script>
<!-- END JQUERY -->

  <!-- END OF MIDDLE FORM CONTAINER --> 



    <!--MIDDLE CONTAINER-->
    <section>
        <div class="container-fluid" style="margin-top: 50px;">

        <!-- PROXY DISPLAY TABLE LIST --> 
         <table class="table table-striped-columns table-hover table-condensed"> 
                <tr>
                    <th class="tableProxyID textCenter" scope="col">ID</th>
                    <th class='textCenter' scope='col'>STATUS</th>
                    <th class='textCenter' scope='col'>CLASS</th>
                    <th class='textCenter' scope='col'>SECTION</th>
                    <th class='textCenter' scope='col'>PROXY SUBJECT</th>
                    <th class='textCenter' scope='col'>TEACHER</th>
                    <th class='textCenter' scope='col'>DATE</th>
                    <th class='textCenter' scope='col'>TIME</th>
                    <th class='textCenter' scope='col'>ADDED BY</th>
                    <th class='textCenter' scope='col'>UPDATE</th>
                    <th class='textCenter' scope='col'>DELETE</th>
                </tr>

<!-- ================================================ --> 
<!-- PHP CODE --> 
<!-- ================================================ --> 
            <?php 
              // Get the selected date from the input field
              

              //$sqlQuery = "SELECT * FROM proxylist WHERE proxyDate = '$date' ORDER BY proxyTime ASC"; 
              $sqlQuery = "SELECT * FROM proxylist WHERE proxyStatus = 'UPCOMING' AND proxyAddedBy='$activeUser' ORDER BY proxyDate DESC, proxyTime DESC"; 
              $result = $server->query($sqlQuery); 

              if  ($result->num_rows > 0) {
                //echo "result found";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>"; 

                      echo "<td class='tableProxyID textCenter' scope='row'>".$row['proxyID']."</td>"; 
                      echo "<td class='textCenter '>".$row['proxyStatus']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyClass']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxySection']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxySubject']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyTeacher']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyDate']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyTime']."</td>"; 
                      echo "<td class='textCenter'>".$row['proxyAddedBy']."</td>"; 
                      

                      //Create a form tag of html with php
                      echo "<td><center><button name='btnEdit' type='button' class='btn btn-warning btn-sm text-center' onclick='editProxy(".$row['proxyID'].",\"".$row['proxyDate']."\",\"".$row['proxyClass']."\",\"".$row['proxySection']."\",\"".$row['proxySubject']."\",\"".$row['proxyTeacher']."\",\"".$row['proxyTime']."\")'>Edit</button></center></td>";



                      //DELETE PROXY LOGIC BUTTON AND FUNCTION
                      echo "<td><center><button type='button' name='btnDelete' class='btn btn-danger btn-sm text-center' onclick='deleteProxy(".$row['proxyID'].")'>X</button></center></td>";
                }     
              } 
              else {
                echo "<h4 class='proxyAlertMessage'><center>No Data Found! You can add proxies.</center></h4>"; 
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
     <script src="./_js/otherJavaScript.js"></script>
     
     <!-- THE FOLLOWING CODE OF JS WILL PREVENT BROWSER POPUP TO RESUBMIT THE PREVIOUS STORED FORM VALUES--> 
     <script>
      if ( window.history.replaceState ) {
            window.history.replaceState( null, null, window.location.href );
          }
      </script>
</body>
</html> 