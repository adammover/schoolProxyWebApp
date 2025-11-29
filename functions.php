<?php

function deleteProxy() {

    include './db/dbConnect.php'; 
    $proxyID = $_POST['id'];
    
    $updateQuery = "UPDATE proxylist SET proxyStatus   = 'REMOVED' WHERE proxyID = '".$proxyID."'";
    $server->query($updateQuery);
    //SUCCESS RESPONSE
    return;
}
deleteProxy();

?>