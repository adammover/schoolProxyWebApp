<?php
//DATABASE CONNECTION 
include './db/dbConnect.php'; 
//END OF DATABASE CONNECTION 
//==========================

// Insert data into the database on button click with php SQLi
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $date = $_POST['inputDate3'];
        $time = $_POST['inputTime3'];
        $class = $_POST['inputClass3'];
        $section = $_POST['inputSection3'];
        $subject = $_POST['inputSubject3'];
        $teacher = $_POST['inputTeacher3'];

        // Get current time in hh:mm (24-hour) format if not provided by the form
        if (empty($time)) {
            // Optionally set a timezone if the server default is incorrect:
            // date_default_timezone_set('UTC'); // e.g. 'America/New_York'
            $time = date('H:i');
        }

        // Check connection
        if ($server->connect_error) {
            die("Connection failed: " . $server->connect_error);
        }

        // Insert query
        $sql = "INSERT INTO proxylist (proxyDate, proxyTime, proxyClass, proxySection, proxySubject, proxyTeacher, proxyAddedBy, proxyStatus) VALUES ('$date', '$time', '$class', '$section', '$subject', '$teacher' , 'KAYYUMZP', 'UPCOMING')";

        if ($server->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $server->error;
        }

        $server->close();
    }

?>