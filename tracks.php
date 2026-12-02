<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$tracks = require __DIR__ . '/includes/track_catalog.php';
$fullName = htmlspecialchars($_SESSION['full_name'] ?? 'learner', ENT_QUOTES, 'UTF-8');
$userId = (int) $_SESSION['user_id'];
$progressByTrack = [];
$progressError = '';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
try {
    ensureQuizAttemptsTable($conn);
    foreach ($tracks as $track) {
        $progressByTrack[$track['slug']] = getPassedQuizLevels($conn, $userId, $track['slug']);
    }
} catch (Throwable $exception) {
    $progressError = 'Session progress is not available right now. Only the first level is open.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3454d1">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="stylesheet" href="css/style.css">
    <title>Learning Tracks | CodeTrack</title>
</head>
<body>
<nav class="navbar">
    <a class="logo" href="dashboard.php">CodeTrack<span>.</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="problems.php">Practice</a>
        <a href="tracks.php" aria-current="page">Learning Tracks</a>
        <a href="rewards.php">Rewards &amp; Certificates</a>
        <a href="logout.php">Log out</a>
    </div>
</nav>
<main class="learning-page">
    <header class="learning-heading">
        <p class="tagline">YOUR NEXT STEP</p>
        <h1>Choose a learning track, <?php echo $fullName; ?></h1>
        <p>Each track has Beginner, Intermediate, and Advanced sessions with topic-based questions and project ideas.</p>
    </header>
    <?php if ($progressError !== ''): ?>
        <p class="auth-message" role="alert"><?php echo htmlspecialchars($progressError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <div class="track-grid">
        <?php foreach ($tracks as $track): ?>
            <?php $passedLevels = $progressByTrack[$track['slug']] ?? []; ?>
            <section class="track-card" id="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="track-card-heading">
                    <span class="track-icon" aria-hidden="true"><?php echo htmlspecialchars($track['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <div>
                        <h2><?php echo htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p><?php echo htmlspecialchars($track['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <div class="level-grid">
                    <?php foreach ($track['levels'] as $levelIndex => $level): ?>
                        <?php
                            $levelNumber = $levelIndex + 1;
                            $isPassed = in_array($levelNumber, $passedLevels, true);
                            $isUnlocked = $levelNumber === 1 || in_array($levelNumber - 1, $passedLevels, true);
                        ?>
                        <article class="level-card">
                            <p class="level-number">LEVEL <?php echo $levelNumber; ?></p>
                            <h3><?php echo htmlspecialchars($level['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="level-focus"><?php echo htmlspecialchars($level['focus'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <ul>
                                <?php foreach ($level['topics'] as $topic): ?>
                                    <li><?php echo htmlspecialchars($topic, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if ($isPassed): ?>
                                <p class="level-status passed-status">Passed</p>
                            <?php elseif ($isUnlocked): ?>
                                <a class="session-link" href="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo $levelNumber; ?>">Start 15-question session</a>
                            <?php else: ?>
                                <p class="level-status locked-status">Pass the previous level to unlock</p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (count($passedLevels) === 3): ?>
                    <p class="track-complete">All three levels passed — track reward earned.</p>
                <?php endif; ?>
                <details class="project-ideas">
                    <summary>See 4 project ideas</summary>
                    <ol>
                        <?php foreach ($track['projects'] as $project): ?>
                            <li><?php echo htmlspecialchars($project, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </details>
                <p class="track-project-link"><a href="track_projects.php#<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">Project ideas and badges</a></p>
            </section>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>