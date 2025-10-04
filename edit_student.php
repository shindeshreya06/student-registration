<?php
include 'connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $update_sql = "UPDATE students SET name='$name', email='$email' WHERE id=$id";
    if($conn->query($update_sql) === TRUE){
        header("Location: view_students.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="form-container">
        <h2>Edit Student</h2>
        <form method="post">
            <input type="text" name="name" value="<?php echo $student['name']; ?>" required>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required>
            <input type="submit" name="update" value="Update">
        </form>
        <a href="view_students.php">← Back</a>
    </div>
</body>
</html>
