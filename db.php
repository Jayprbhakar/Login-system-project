<?php

// db.php file code => only for connecting PHP to the correct MySQL database (schema)


// $conn is object it is variable which search database name with credential of localhost given to reach and connection established
$conn = new mysqli("localhost", "root", "", "loginusercredentials");

if ($conn->connect_error) {

// die is function in php stop program if failed 
    die("Connection failed: " . $conn->connect_error);
}
?>