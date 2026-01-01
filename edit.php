<?php
include "db.php";


$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$nameErr = $emailErr = $courseErr = "";

if (isset($_POST['update'])) {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    // Validation
    if (empty($name)) $nameErr = "Name is required";
    if (empty($email)) $emailErr = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid email format";
    if (empty($course)) $courseErr = "Course is required";

    if (empty($nameErr) && empty($emailErr) && empty($courseErr)) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
        if ($stmt->execute([$name, $email, $course, $id])) {
            header("Location: index.php");
            exit;
        } else {
            echo "Error updating record";
        }
    }
}
?>

<h2>Edit Student</h2>
<form method="POST">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>" required>
    <span style="color:red"><?= $nameErr ?></span><br><br>

    Email: <input type="email" name="email" value="<?= $student['email'] ?>" required>
    <span style="color:red"><?= $emailErr ?></span><br><br>

    Course: <input type="text" name="course" value="<?= $student['course'] ?>" required>
    <span style="color:red"><?= $courseErr ?></span><br><br>

    <button type="submit" name="update">Update</button>
</form>
