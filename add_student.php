<?php
include "db.php";

$idErr = $nameErr = $emailErr = $courseErr = "";

if (isset($_POST['submit'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    // Validation
    if (empty($name)) {
        $nameErr = "Name is required";
    }

    if (empty($email)) {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    if (empty($course)) {
        $courseErr = "Course is required";
    }

    // Insert if no errors
    if (empty($nameErr) && empty($emailErr) && empty($courseErr)) {
        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
        );

        if ($stmt->execute([$name, $email, $course])) {
            header("Location: index.php");
            exit;
        } else {
            echo "Error inserting record";
        }
    }
}
?>

<h2>Add Student</h2>

<form method="POST">
    Name:
    <input type="text" name="name">
    <span style="color:red"><?= $nameErr ?></span>
    <br><br>

    Email:
    <input type="email" name="email">
    <span style="color:red"><?= $emailErr ?></span>
    <br><br>

    Course:
    <input type="text" name="course">
    <span style="color:red"><?= $courseErr ?></span>
    <br><br>

    <button type="submit" name="submit">Add Student</button>
</form>
