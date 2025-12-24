<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name   = trim($_POST['name']);
    $email  = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $course = trim($_POST['course']);

    if ($name && $email && $course) {
        $sql = "INSERT INTO students (name, email, course)
                VALUES (:name, :email, :course)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':course' => $course
        ]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="course" placeholder="Course" required>
    <button type="submit">Add</button>
</form>

<a href="index.php">Back</a>

</body>
</html>
