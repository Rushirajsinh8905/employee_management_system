<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "invi";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all usernames and passwords
$sql = "SELECT admin_id, password FROM admindetails";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $id = $row['admin_id'];
        $plain_password = $row['password'];

        // Hash the password using SHA-256
        $hashed_password = hash('sha256', $plain_password);

        // Update the row with hashed password
        $update_sql = "UPDATE admindetails SET password = '$hashed_password' WHERE admin_id = $id";
        if ($conn->query($update_sql) === TRUE) {
            echo "Record updated successfully<br>";
        } else {
            echo "Error updating record: " . $conn->error . "<br>";
        }
    }
} else {
    echo "No records found";
}

$conn->close();
?>
