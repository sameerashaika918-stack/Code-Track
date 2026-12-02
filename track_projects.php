<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$tracks = require __DIR__ . '/includes/track_catalog.php';
$tracksBySlug = [];
foreach ($tracks as $track) { $tracksBySlug[$track['slug']] = $track; }
$userId = (int) $_SESSION['user_id'];
$dbReady = false; $message = ''; $notice = ''; $completedKeys = []; $completedTracks = [];
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/project_progress.php';
require_once __DIR__ . '/includes/quiz_progress.php';
try {
    ensureProjectCompletionsTable($conn);
    ensureQuizAttemptsTable($conn);
    $completedKeys = getCompletedProjectKeys($conn, $userId);
    foreach ($tracks as $track) {
        $passedLevels = getPassedQuizLevels($conn, $userId, $track['slug']);
        if (count(array_intersect([1, 2, 3], $passedLevels)) === 3) {
            $completedTracks[] = $track['slug'];
        }
    }
    $dbReady = true;
}
catch (Throwable $exception) { $message = 'Project badge storage is not available right now.'; }
if (empty($_SESSION['project_csrf'])) { $_SESSION['project_csrf'] = bin2hex(random_bytes(32)); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dbReady) {
    $token = $_POST['csrf_token'] ?? ''; $slug = $_POST['track'] ?? '';
    $projectIndex = filter_var($_POST['project_index'] ?? null, FILTER_VALIDATE_INT);
    if (!is_string($token) || !hash_equals($_SESSION['project_csrf'], $token)) { $message = 'This form expired. Reload the page and try again.'; }
    elseif (!is_string($slug) || !isset($tracksBySlug[$slug]) || $projectIndex === false || $projectIndex < 0 || $projectIndex >= count($tracksBySlug[$slug]['projects'])) { http_response_code(400); $message = 'That project could not be found.'; }
    elseif (!in_array($slug, $completedTracks, true)) { $message = 'Pass all three levels in this track to unlock its projects.'; }
    else {
        $projectKey = $slug . '-project-' . ($projectIndex + 1);
        try { markProjectComplete($conn, $userId, $slug, $projectKey); $completedKeys = getCompletedProjectKeys($conn, $userId); $notice = 'Project marked complete. Your project badge is now in your rewards.'; }
        catch (Throwable $exception) { $message = 'The project badge could not be saved. Please try again later.'; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#3454d1"><link rel="manifest" href="manifest.webmanifest"><link rel="stylesheet" href="css/style.css"><title>Project Ideas | CodeTrack</title>
</head>
<body>
<nav class="navbar"><a class="logo" href="dashboard.php">CodeTrack<span>.</span></a><div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="tracks.php">Learning Tracks</a><a href="rewards.php">Rewards</a><a href="logout.php">Log out</a></div></nav>
<main class="learning-page">
<header class="learning-heading"><p class="tagline">BUILD WHAT YOU LEARN</p><h1>Project ideas</h1><p>Choose a project, work through it at your own pace, then mark it complete to earn its badge.</p></header>
<?php if ($notice !== ''): ?><p class="auth-message" role="status"><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
<?php if ($message !== ''): ?><p class="auth-message" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
<?php if ($dbReady && count($completedTracks) === 0): ?><p class="auth-message" role="status">Finish all three levels in a track to unlock its project ideas.</p><?php endif; ?>
<div class="track-grid">
<?php foreach ($tracks as $track): ?>
<?php if (!in_array($track['slug'], $completedTracks, true)) { continue; } ?>
<section class="track-card" id="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">
<div class="track-card-heading"><span class="track-icon" aria-hidden="true"><?php echo htmlspecialchars($track['icon'], ENT_QUOTES, 'UTF-8'); ?></span><div><h2><?php echo htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8'); ?></h2><p><?php echo htmlspecialchars($track['description'], ENT_QUOTES, 'UTF-8'); ?></p></div></div>
<ol class="project-list">
<?php foreach ($track['projects'] as $projectIndex => $project): $projectKey = $track['slug'] . '-project-' . ($projectIndex + 1); $isComplete = in_array($projectKey, $completedKeys, true); ?>
<li class="project-item"><div><strong><?php echo htmlspecialchars($project, ENT_QUOTES, 'UTF-8'); ?></strong><?php if ($isComplete): ?> <span class="project-badge">✓ Badge earned</span><?php endif; ?></div>
<?php if ($dbReady && !$isComplete): ?><form method="post" action="track_projects.php#<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="project-complete-form"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['project_csrf'], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="track" value="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="project_index" value="<?php echo (int) $projectIndex; ?>"><button class="secondary-btn" type="submit">I completed this</button></form><?php endif; ?></li>
<?php endforeach; ?>
</ol>
</section>
<?php endforeach; ?>
</div>
</main>
</body>
</html>
