<?php
include 'connect.php';
$total = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="icon-container">
        <i class="fas fa-chart-line"></i>
    </div>

    <div class="form-container">
        <h2>Dashboard</h2>
        <p>Total Registered Students: <strong><?= $total ?></strong></p>
        <p><a href="export_students.php">Export all students as CSV</a></p>
    </div>
</body>
</html>
