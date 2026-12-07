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

// Get total row count from students table

$totalResult = $conn->query("SELECT COUNT(*) AS total_count FROM students");
$totalCount = (int) ($totalResult->fetch_assoc()["total_count"] ?? 0);


// Get non-empty count for a specific column (track)

$trackCountResult = $conn->query("SELECT COUNT(track) AS track_count FROM students WHERE track <> ''");
$trackCount = (int) ($trackCountResult->fetch_assoc()["track_count"] ?? 0);

// Fetch latest 3 rows selecting only specific columns (id, username, track)

$latestStmt = $conn->prepare("SELECT id, username, track FROM students ORDER BY id DESC LIMIT 3");
$latestStmt->execute();
$latestRows = $latestStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$latestStmt->close();
?>

<!DOCTYPE html>


