<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__ . '/config/db.php';
$userId = (int) $_SESSION['user_id'];
$fullName = htmlspecialchars($_SESSION['full_name'] ?? 'learner', ENT_QUOTES, 'UTF-8');

$progressStmt = $conn->prepare(
    "SELECT
        COUNT(CASE WHEN status = 'Solved' THEN 1 END) AS solved,
        COUNT(CASE WHEN status = 'Attempted' THEN 1 END) AS attempted
     FROM user_progress
     WHERE user_id = ?"
);
$progressStmt->bind_param('i', $userId);
$progressStmt->execute();
$problemStats = $progressStmt->get_result()->fetch_assoc() ?: ['solved' => 0, 'attempted' => 0];
$progressStmt->close();
$solved = (int) $problemStats['solved'];
$attempted = (int) $problemStats['attempted'];

$passedSessions = 0;
$completedTracks = 0;
$projectBadges = 0;
$totalPoints = 0;
$learningError = '';
require_once __DIR__ . '/includes/quiz_progress.php';
require_once __DIR__ . '/includes/project_progress.php';
try {
    ensureQuizAttemptsTable($conn);
    ensureProjectCompletionsTable($conn);
    $stmt = $conn->prepare(
        "SELECT track_slug, level_number
         FROM codetrack_quiz_attempts
         WHERE user_id = ? AND passed = 1
         GROUP BY track_slug, level_number"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $passedByTrack = [];
    while ($row = $result->fetch_assoc()) {
        $passedSessions++;
        $passedByTrack[$row['track_slug']][] = (int) $row['level_number'];
    }
    $stmt->close();
    foreach ($passedByTrack as $levels) {
        if (count(array_unique($levels)) === 3) { $completedTracks++; }
    }
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM codetrack_project_completions WHERE user_id = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $projectBadges = (int) $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    $totalPoints = $passedSessions * 100 + $completedTracks * 300 + $projectBadges * 25;
} catch (Throwable $exception) {
    $learningError = 'Learning progress is temporarily unavailable.';
}
$progressPercent = min(100, (int) round(($passedSessions / 24) * 100));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3454d1">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="stylesheet" href="css/style.css">
    <title>Dashboard | CodeTrack</title>
</head>
<body>
<nav class="navbar">
    <a class="logo" href="index.php">CodeTrack<span>.</span></a>
    <div class="nav-links">
        <a href="tracks.php">Learning Tracks</a>
        <a href="problems.php">Practice</a>
        <a href="track_projects.php">Projects</a>
        <a href="rewards.php">Rewards</a>
        <a href="logout.php">Log out</a>
    </div>
</nav>
<main class="dashboard-page">
    <header class="dashboard-heading">
        <p class="tagline">YOUR LEARNING SPACE</p>
        <h1>Welcome, <?php echo $fullName; ?>!</h1>
        <p>Keep practicing, complete a level, and build your next project.</p>
    </header>
    <?php if ($learningError !== ''): ?><p class="auth-message" role="alert"><?php echo htmlspecialchars($learningError, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
    <section class="dashboard-stats" aria-label="Your progress">
        <article class="dashboard-stat"><span>Problems solved</span><strong><?php echo $solved; ?></strong></article>
        <article class="dashboard-stat"><span>Problems attempted</span><strong><?php echo $attempted; ?></strong></article>
        <article class="dashboard-stat"><span>Learning levels passed</span><strong><?php echo $passedSessions; ?><small>/24</small></strong></article>
        <article class="dashboard-stat"><span>Points</span><strong><?php echo $totalPoints; ?></strong></article>
    </section>
    <section class="dashboard-progress">
        <div class="dashboard-progress-heading"><h2>Learning progress</h2><span><?php echo $progressPercent; ?>%</span></div>
        <div class="progress-track" role="progressbar" aria-label="Learning levels passed" aria-valuemin="0" aria-valuemax="24" aria-valuenow="<?php echo $passedSessions; ?>"><span style="width: <?php echo $progressPercent; ?>%"></span></div>
        <p><?php echo $completedTracks; ?> track<?php echo $completedTracks === 1 ? '' : 's'; ?> completed · <?php echo $projectBadges; ?> project badge<?php echo $projectBadges === 1 ? '' : 's'; ?></p>
    </section>
    <section class="dashboard-actions" aria-label="Continue learning">
        <a class="dashboard-action-card" href="tracks.php"><span aria-hidden="true">🧭</span><strong>Learning tracks</strong><small>Choose from eight subjects and continue your next level.</small></a>
        <a class="dashboard-action-card" href="problems.php"><span aria-hidden="true">💻</span><strong>Practice problems</strong><small>Keep working through coding challenges.</small></a>
        <a class="dashboard-action-card" href="track_projects.php"><span aria-hidden="true">🛠️</span><strong>Project ideas</strong><small>Build something and earn project badges.</small></a>
        <a class="dashboard-action-card" href="rewards.php"><span aria-hidden="true">🏆</span><strong>Rewards</strong><small>See points, badges, and certificates.</small></a>
    </section>
</main>
</body>
</html>