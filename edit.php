<?php
require "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$student = $stmt->fetch();

if (!$student) die("Student not found");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name   = trim($_POST['name']);
    $email  = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $course = trim($_POST['course']);

    if ($name && $email && $course) {
        $sql = "UPDATE students
                SET name=:name, email=:email, course=:course
                WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':course' => $course,
            ':id' => $id
        ]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Student</h2>

<form method="post">
    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
    <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
    <button type="submit">Update</button>
</form>

<a href="index.php">Back</a>

</body>
</html>
