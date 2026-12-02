<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$tracks = require __DIR__ . '/includes/track_catalog.php';
$lessonContent = require __DIR__ . '/includes/lesson_content.php';
$fullName = htmlspecialchars($_SESSION['full_name'] ?? 'learner', ENT_QUOTES, 'UTF-8');
$userId = (int) $_SESSION['user_id'];
$progressByTrack = [];
$lessonProgress = [];
$progressError = '';
$progressReady = false;
if (empty($_SESSION['lesson_csrf'])) {
    $_SESSION['lesson_csrf'] = bin2hex(random_bytes(32));
}
$lessonNotice = $_SESSION['lesson_notice'] ?? '';
unset($_SESSION['lesson_notice']);
$requestedTrack = is_string($_GET['track'] ?? null) ? $_GET['track'] : '';
$requestedLevel = filter_var($_GET['level'] ?? null, FILTER_VALIDATE_INT);
$requestedTopic = is_string($_GET['topic'] ?? null) ? $_GET['topic'] : '';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
require_once __DIR__ . '/includes/lesson_progress.php';
try {
    ensureQuizAttemptsTable($conn);
    ensureLessonProgressTable($conn);
    foreach ($tracks as $track) {
        $progressByTrack[$track['slug']] = getPassedQuizLevels($conn, $userId, $track['slug']);
    }
    $lessonProgress = getCompletedLessonTopics($conn, $userId);
    $progressReady = true;
} catch (Throwable $exception) {
    $progressError = 'Lesson or quiz progress is not available right now, so quiz access stays locked until progress can be saved.';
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
    <?php if ($lessonNotice !== ''): ?>
        <p class="auth-message" role="status"><?php echo htmlspecialchars($lessonNotice, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <div class="track-grid">
        <?php foreach ($tracks as $track): ?>
            <?php $passedLevels = $progressByTrack[$track['slug']] ?? []; ?>
            <details class="track-card" id="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $requestedTrack === $track['slug'] ? 'open' : ''; ?>>
                <summary class="track-card-summary">
                    <span class="track-icon" aria-hidden="true"><?php echo htmlspecialchars($track['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <h2><?php echo htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <span class="track-toggle-label">Open track</span>
                </summary>
                <div class="track-card-content">
                    <p class="track-description"><?php echo htmlspecialchars($track['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="level-grid">
                    <?php foreach ($track['levels'] as $levelIndex => $level): ?>
                        <?php
                            $levelNumber = $levelIndex + 1;
                            $isPassed = in_array($levelNumber, $passedLevels, true);
                            $isUnlocked = $levelNumber === 1 || in_array($levelNumber - 1, $passedLevels, true);
                            $completedTopics = $lessonProgress[$track['slug']][$levelNumber] ?? [];
                            $completedCount = count(array_unique(array_intersect($level['topics'], $completedTopics)));
                            $allTopicsComplete = count($level['topics']) > 0 && $completedCount === count($level['topics']);
                        ?>
                        <article class="level-card" id="<?php echo htmlspecialchars($track['slug'] . '-level-' . $levelNumber, ENT_QUOTES, 'UTF-8'); ?>">
                            <p class="level-number">LEVEL <?php echo $levelNumber; ?></p>
                            <h3><?php echo htmlspecialchars($level['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="level-focus"><?php echo htmlspecialchars($level['focus'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php if (!$isUnlocked): ?>
                                <p class="level-status locked-status">Pass the previous level to unlock these lessons.</p>
                            <?php else: ?>
                                <p class="topic-progress"><?php echo $completedCount; ?> of <?php echo count($level['topics']); ?> topics completed</p>
                                <div class="topic-list">
                                <?php foreach ($level['topics'] as $topic): ?>
                                    <?php
                                        $topicData = $lessonContent[$track['slug']][$levelNumber][$topic] ?? null;
                                        $topicComplete = in_array($topic, $completedTopics, true);
                                    ?>
                                    <details class="topic-lesson" <?php echo $requestedTrack === $track['slug'] && $requestedLevel === $levelNumber && $requestedTopic === $topic ? 'open' : ''; ?>>
                                        <summary>
                                            <span><?php echo htmlspecialchars($topic, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <span class="topic-check <?php echo $topicComplete ? 'is-complete' : ''; ?>"><?php echo $topicComplete ? 'Completed' : 'Open lesson'; ?></span>
                                        </summary>
                                        <div class="topic-lesson-content">
                                            <?php if ($topicData !== null): ?>
                                                <p><?php echo htmlspecialchars($topicData[0], ENT_QUOTES, 'UTF-8'); ?></p>
                                                <pre><code><?php echo htmlspecialchars($topicData[1], ENT_QUOTES, 'UTF-8'); ?></code></pre>
                                            <?php else: ?>
                                                <p>Lesson notes for this topic are being prepared.</p>
                                            <?php endif; ?>
                                            <?php if ($topicComplete): ?>
                                                <p class="topic-complete-note">You have completed this topic.</p>
                                            <?php elseif ($progressReady && $topicData !== null): ?>
                                                <form method="post" action="lesson_complete.php" class="topic-complete-form">
                                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['lesson_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="track" value="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="level" value="<?php echo $levelNumber; ?>">
                                                    <input type="hidden" name="topic" value="<?php echo htmlspecialchars($topic, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button class="secondary-btn" type="submit">I understand this topic</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </details>
                                <?php endforeach; ?>
                                </div>
                                <?php if ($isPassed): ?>
                                    <p class="level-status passed-status">Level passed. You may retry this quiz whenever you want.</p>
                                    <?php if ($progressReady && $allTopicsComplete): ?>
                                        <a class="session-link" href="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo $levelNumber; ?>">Review 15-question session</a>
                                    <?php endif; ?>
                                <?php elseif ($allTopicsComplete && $progressReady): ?>
                                    <a class="session-link" href="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo $levelNumber; ?>">Start 15-question session</a>
                                <?php elseif (!$progressReady): ?>
                                    <p class="level-status locked-status">Progress storage is unavailable, so the quiz cannot open yet.</p>
                                <?php else: ?>
                                    <p class="level-status locked-status">Complete all topics above to unlock the 15-question session.</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (count(array_intersect([1, 2, 3], $passedLevels)) === 3): ?>
                    <p class="track-complete">All three levels passed — track reward earned.</p>
                    <details class="project-ideas">
                        <summary>See 4 project ideas</summary>
                        <ol>
                            <?php foreach ($track['projects'] as $project): ?>
                                <li><?php echo htmlspecialchars($project, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </details>
                    <p class="track-project-link"><a href="track_projects.php#<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">Project ideas and badges</a></p>
                <?php else: ?>
                    <p class="level-status locked-status">Complete all three levels to unlock this track’s projects.</p>
                <?php endif; ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</main>
<script>
document.querySelectorAll('.track-grid > details.track-card').forEach((track) => {
    track.addEventListener('toggle', () => {
        if (!track.open) return;
        document.querySelectorAll('.track-grid > details.track-card[open]').forEach((otherTrack) => {
            if (otherTrack !== track) otherTrack.open = false;
        });
    });
});
</script>
</body>
</html>
