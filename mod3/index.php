<?php

require_once __DIR__ . "/../config/db.php";

/** @var mysqli $conn */

$message = "";
$alertType = "info";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // Insert a new row into pet_items
    if ($action === "add") {
        $ownerName = trim($_POST["ownerName"] ?? "");
        $petType = trim($_POST["petType"] ?? "cat") === "dog" ? "dog" : "cat";

        if ($ownerName !=="") {
            $stmt = $conn->prepare("INSERT INTO pet_items (owner_name, pet_type, status) VALUES (?, ?, \"pending\")");
            $stmt->bind_param("ss", $ownerName, $petType);
            $stmt->execute();
            $stmt->close();

            $message = "New item added to database";
            $alertType = "success";
        }
    }



}

