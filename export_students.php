<?php
include 'connect.php';

// Set headers to force download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="students.csv"');

// Open the output stream
$output = fopen('php://output', 'w');

// Add CSV column headers
fputcsv($output, array('ID', 'Name', 'Email'));

// Fetch data from database
$result = $conn->query("SELECT * FROM students");

while($row = $result->fetch_assoc()){
    fputcsv($output, $row);
}

fclose($output);
$conn->close();
exit; // stop further output
?>
