<?php
// Step 1: Database connection
$servername = "localhost";  // your server (always localhost in XAMPP)
$username = "root";         // default username
$password = "";             // default password (blank in XAMPP)
$database = "student_db";   // the database you created

// Step 2: Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Step 3: Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "✅ Connected successfully to MySQL database!";
?>
