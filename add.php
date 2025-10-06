<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Enter name" class="form-control mb-2" required>
        <input type="email" name="email" placeholder="Enter email" class="form-control mb-2" required>
        <input type="text" name="course" placeholder="Enter course" class="form-control mb-2" required>
        <button type="submit" name="save" class="btn btn-success">Save</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
    <?php
    if(isset($_POST['save'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];
        $conn->query("INSERT INTO students(name,email,course) VALUES('$name','$email','$course')");
        echo "<div class='alert alert-success mt-3'>Student Added!</div>";
    }
    ?>
</body>
</html>