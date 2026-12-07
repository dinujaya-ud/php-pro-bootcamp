<?php

require_once __DIR__ . "/db.php";

$name = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["username"] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Module 1 - POST &amp; XSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>



</html>