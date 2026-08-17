
<?php
// Include database connection or dbconnection.php file if necessary
include('dbconnection.php');

// Query to fetch data year-wise from employeedetails table
$sql = "SELECT YEAR(date_of_joining) AS year, COUNT(*) AS count
        FROM employeedetails
        GROUP BY YEAR(date_of_joining)
        ORDER BY YEAR(date_of_joining)";

$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[$row['year']] = $row['count'];
}

// Close connection
$conn->close();

// Output data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>
