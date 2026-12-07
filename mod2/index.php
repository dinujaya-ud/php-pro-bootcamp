<?php

require_once __DIR__ . '/../config/db.php';

$message = "";
$alertType = "info";

// Insert submitted form data into the database using prepared statement

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $track = trim($_POST["track"] ?? "");
    $notes = trim($_POST["notes"] ?? "");

    if ($username !== "" && $track !== "") {
        $stmt = $conn->prepare("INSERT INTO students (username, track, notes) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $track, $notes);
        $stmt->execute();
        $stmt->close();

        $message = "Record inserted successfully";
        $alertType = "success";

    } else {
        $message = "Name and track are required";
        $alertType = "warning";
    }
}

