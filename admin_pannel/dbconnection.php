<?php

$servername = "localhost";
$username = "root";
$password = "";  
$dbname = "ifstaging_employees";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connection successful!";
}
