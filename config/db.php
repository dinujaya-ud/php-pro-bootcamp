<?php
function connectDB(
    string $dbName,
    string $host = "localhost",
    string $user = "root",
    string $pass = "",

): mysqli {
    // Enable exceptions for mysqli errors
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli($host, $user, $pass, $dbName);
    $conn->set_charset("utf8mb4");

    return $conn;
}

// Primary database connection
$conn = connectDB("bootcamp_db");

// Multiple DB example

// $secondConn = connectDB("test2_db");  // uncomment if want



