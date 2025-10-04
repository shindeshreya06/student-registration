<?php
include 'connect.php';
$success = false;
if(isset($_POST['name']) && isset($_POST['email'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sql = "INSERT INTO students (name, email) VALUES ('$name', '$email')";
    $success = $conn->query($sql);
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submission Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="form-container">
        

        <?php if($success): ?>
            <div class="success">✅ Record added successfully!</div>
        <?php else: ?>
            <div class="error">❌ Error adding record. Please try again.</div>
        <?php endif; ?>
        <a href="index.php">← Back to Registration</a>
        <a href="view_students.php">→ View Students</a>
    </div>
</body>
</html>
