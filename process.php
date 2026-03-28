<?php

// show all errors on screen and helps developer to debugg
error_reporting(E_ALL);
ini_set('display_errors', 1);

// import db connection so everything will avail in save.php file also
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // below code is just for show as you will get the data after form submit. Don't echo the real application credential like here.
    // :: this is for understanding purpose only ::
    echo "<p>this is my username:" . " $username</p>";
    echo "<br>";
    echo "this is my password:" . " $password";

    // now need sql a prepared sql query to insert in the database table or column i have created in mysql
    // :: i have used query with two column name and also placeholder 
    $stmt = $conn->prepare("INSERT INTO register (username, password) values(?, ?)");

    // It binds to placeholders in query or column with type of data it need string so use s > string | i > integer | d > double

    $stmt->bind_param("ss",$username,$password);


    // executed my database query
    if ($stmt->execute()) {
        echo "✅ Data saved successfully!";
    } else {
        echo "❌ Error saving data!";
    }

    $stmt->close();
    $conn->close();

}

?>
