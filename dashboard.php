
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config/db.php";

$user_id = $_SESSION["user_id"];
$full_name = htmlspecialchars($_SESSION["full_name"]);

$sql = "SELECT
            COUNT(CASE WHEN status = 'Solved' THEN 1 END) AS solved,
            COUNT(CASE WHEN status = 'Attempted' THEN 1 END) AS attempted
        FROM user_progress
        WHERE user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$progress = $result->fetch_assoc();

$solved = $progress["solved"];
$attempted = $progress["attempted"];

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CodeTrack</title>
</head>
<body>

    <h1>Welcome to CodeTrack, <?php echo $full_name; ?>!</h1>

    <p>You're successfully logged in.</p>

    <h2>Your Coding Dashboard</h2>

    <section>
        <h3>Problems Solved</h3>
        <p><?php echo $solved; ?></p>
    </section>

    <section>
        <h3>Problems Attempted</h3>
        <p><?php echo $attempted; ?></p>
    </section>

    <section>
        <h3>Coding Goals</h3>
        <p>Start setting your coding goals!</p>
    </section>

    <p>Keep learning and keep coding!</p>

    <a href="index.php">Back to Home</a>
    <p>
    <a href="problems.php">Practice Problems</a>
    <a href="logout.php">Log out</a>
    <p><a href="tracks.php" class="primary-btn">Explore Learning Tracks</a></p>
</p>

<p><a href="track_projects.php">Project Ideas &amp; Badges</a></p>
<p><a href="rewards.php">Rewards &amp; Certificates</a></p></body>
</html>
