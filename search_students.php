<?php
include 'connect.php';
$students = [];
if(isset($_GET['search'])){
    $keyword = $_GET['search'];
    $res = $conn->query("SELECT * FROM students WHERE name LIKE '%$keyword%' OR email LIKE '%$keyword%'");
    while($row = $res->fetch_assoc()) $students[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Students</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="icon-container">
        <i class="fas fa-magnifying-glass"></i>
    </div>

    <div class="form-container">
        <h2>Search Students</h2>
        <form method="get">
            <input type="text" name="search" placeholder="Enter name or email" required>
            <input type="submit" value="Search">
        </form>

        <?php if(!empty($students)){ ?>
            <table>
                <tr><th>ID</th><th>Name</th><th>Email</th></tr>
                <?php foreach($students as $s){ ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= $s['name'] ?></td>
                        <td><?= $s['email'] ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } elseif(isset($_GET['search'])) { ?>
            <p class="error">No students found.</p>
        <?php } ?>
    </div>
</body>
</html>
