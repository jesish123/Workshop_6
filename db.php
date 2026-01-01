<?php
$servername = "localhost";
$database = "school_db";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$database;charset=utf8",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected sucessfully. Database Connected!.";
    // connection successful (no echo in production)
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
