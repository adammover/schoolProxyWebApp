<!-- ================================================ --> 
<!-- PHP CODE --> 
<!-- ================================================ --> 
<?php

//DATABASE CONNECTION 
  //Declared Variables for mysql Connection string
  $servername = "localhost";
  $username = "viseank2_kem";
  $password = "Satellitel300";
  $db = "viseank2_proxy";

  $message = "Welcome to the Proxy App";

  //Create Connection
  $server = new mysqli($servername, $username, $password, $db); 

  //Test Connection 
  if (!$server) {
    die("Connection Fail:" .$server->connect_error);
  }
  //echo "DEBUGGING - Database Connected"; 
  //END OF DATABASE CONNECTION 
  //==========================
?>
<!-- ================================================ --> 
<!-- END OF PHP CODE --> 
<!-- ================================================ --> 