<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config/db.php";

$sql = "SELECT problem_id, title, description, difficulty, topic
        FROM problems
        ORDER BY problem_id ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coding Problems | CodeTrack</title>
</head>
<body>

    <h1>Coding Practice Problems</h1>

    <p>Choose a problem and start practising!</p>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($problem = $result->fetch_assoc()): ?>

            <section>
                <h2>
                    <?php echo htmlspecialchars($problem["title"]); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($problem["description"]); ?>
                </p>

                <p>
                    Difficulty:
                    <?php echo htmlspecialchars($problem["difficulty"]); ?>
                </p>

                <p>
                    Topic:
                    <?php echo htmlspecialchars($problem["topic"]); ?>
                </p>
            </section>

            <p><a class="solve-button" href="problem_workspace.php?id=<?php echo (int) $problem["problem_id"]; ?>">Solve this problem</a></p>

            <hr>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No coding problems available yet.</p>

    <?php endif; ?>

    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>