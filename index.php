<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome for student icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <!-- Student Icon -->
    <div class="icon-container">
        <i class="fas fa-user-graduate"></i>
    </div>

    <!-- Registration Card -->
    <div class="form-container">
        <h2>Student Registration</h2>
        <form action="save.php" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>

            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
