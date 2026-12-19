<?php
 $Server = "localhost";
 $port = 3307;
 $database = "salarysystemdb";
 $username = "root";
 $password = "";

 $conn = mysqli_connect($Server, $username, $password, $database, $port);

 if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
 }
?>