<?php

require_once __DIR__ . "/db.php";

$name = "";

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
<body class="bg-light">

    <div class="container py-5" style="max-width: 650px;">
        <h2 class="mb-4">
            Module 1: POST Form &amp; XSS Protection
        </h2>

        <form method="POST" action="" class="card card-body shadow-sm mb-4">
            <div class="mb-3">
                <label for="username" class="form-label">Enter Name</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

            <div class="alert alert-info">
                <strong>Submitted Name:</strong>
                <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>  <!-- shot term of php echo -->
            </div>

        <?php endif; ?>

    </div>

</body>
</html>