<?php

require_once __DIR__ . '/../config/db.php';

/**  @var mysqli $conn */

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module 2 - Prepared Statements &amp; Counts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 820px;">

    <h2 class="mb-4">
        Module 2: Prepared Statements, Counts &amp; Latest 3 Rows
    </h2>

    <?php if ($message !== ""): ?>

        <div class="alert alert-<?= htmlspecialchars($alertType, ENT_QUOTES, "UTF-8") ?>">

            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>

        </div>

    <?php endif; ?>

    <!-- Form to submit new student data -->

    <form method="POST" action="" class="card card-body shadow-sm mb-4">
        <div class="mb-3">
            <label for="username" class="form-label">Name</label>
            <input type="text" id="username" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="track" class="form-label">Track</label>
            <select id="track" name="track" class="form-select" required>
                <option value="Web Security">Web Security</option>
                <option value="Backend PHP">Backend PHP</option>
                <option value="DevSecOps">DevSecOps</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" rows="3" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save to DB</button>

    </form>

    <!-- Display total count and specific column count -->

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-body shadow-sm">
                <div class="text-muted small">Total Data Count</div>
                <div class="fs-3 fw-bold"><?= $totalCount ?></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-body shadow-sm">
                <div class="text-muted small">Specific Column Count (track)</div>
                <div class="fs-3 fw-bold"><?= $trackCount ?></div>
            </div>
        </div>
    </div>

    <!-- Display latest 3 rows with selected columns only -->

    <div class="card card-body shadow-sm">
        <h4 class="mb-3">Latest 3 Rows (Specific Columns: id, username, track)</h4>
        <div class="table-responsive">

            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Track</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($latestRows)): ?>
                        <tr>
                            <td colspan="3" class="text-center">No records yet.</td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($latestRows as $row): ?>
                            <tr>
                                <td><?= (int) $row["id"] ?></td>
                                <td><?= htmlspecialchars($row["username"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($row["track"], ENT_QUOTES, "UTF-8") ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>

</body>
</html>



