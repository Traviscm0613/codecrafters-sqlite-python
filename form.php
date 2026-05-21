<?php
if (isset($_POST['submit'])) {
   $fname = $_POST['fname'];
   $lname = $_POST['lname'];
   $email = $_POST['email'];
   // Database credentials
   $host = "localhost";
   $username = "root";
   $password = "";
   $dbname = "sampledb";
   // Create connection
   $conn = new mysqli($host, $username, $password, $dbname);
   // Check connection
   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }
   // Insert data
   $sql = "INSERT INTO contactform_entries (fname, lname, email) VALUES ('$fname', '$lname', '$email')";
   if ($conn->query($sql) === TRUE) {
       echo "Data inserted successfully!";
   } else {
       echo "Error: " . $conn->error;
   }
   $conn->close();
}
?>