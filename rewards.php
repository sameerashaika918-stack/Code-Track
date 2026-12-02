<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$tracks = require __DIR__ . '/includes/track_catalog.php';
$userId = (int) $_SESSION['user_id']; $passedByTrack = []; $completedKeys = []; $message = '';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
require_once __DIR__ . '/includes/project_progress.php';
try { ensureQuizAttemptsTable($conn); ensureProjectCompletionsTable($conn); foreach ($tracks as $track) { $passedByTrack[$track['slug']] = getPassedQuizLevels($conn, $userId, $track['slug']); } $completedKeys = getCompletedProjectKeys($conn, $userId); }
catch (Throwable $exception) { $message = 'Rewards are temporarily unavailable because progress could not be loaded.'; }
$totalPoints = 0; $totalBadges = count($completedKeys);
foreach ($tracks as $track) { $levels = $passedByTrack[$track['slug']] ?? []; $complete = count($levels) === 3; $projectCount = 0; foreach ($completedKeys as $key) { if (strpos($key, $track['slug'] . '-project-') === 0) { $projectCount++; } } $totalPoints += count($levels) * 100 + ($complete ? 300 : 0) + $projectCount * 25; if ($complete) { $totalBadges++; } }
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#3454d1"><link rel="manifest" href="manifest.webmanifest"><link rel="stylesheet" href="css/style.css"><title>Rewards | CodeTrack</title></head>
<body>
<nav class="navbar"><a class="logo" href="dashboard.php">CodeTrack<span>.</span></a><div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="tracks.php">Learning Tracks</a><a href="track_projects.php">Project Ideas</a><a href="logout.php">Log out</a></div></nav>
<main class="learning-page">
<header class="learning-heading"><p class="tagline">YOUR PROGRESS, RECOGNIZED</p><h1>Rewards and certificates</h1><p>Earn points as you pass sessions, collect project badges, and complete all three levels to unlock a track badge and certificate.</p></header>
<?php if ($message !== ''): ?><p class="auth-message" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
<div class="reward-summary"><div class="reward-stat"><strong><?php echo $totalPoints; ?></strong><span>Points</span></div><div class="reward-stat"><strong><?php echo $totalBadges; ?></strong><span>Badges</span></div></div>
<div class="track-grid">
<?php foreach ($tracks as $trackIndex => $track): $levels = $passedByTrack[$track['slug']] ?? []; $complete = count($levels) === 3; $projectCount = 0; foreach ($completedKeys as $key) { if (strpos($key, $track['slug'] . '-project-') === 0) { $projectCount++; } } $nextTrack = $tracks[$trackIndex + 1] ?? null; $trackPoints = count($levels) * 100 + ($complete ? 300 : 0) + $projectCount * 25; ?>
<section class="track-card reward-card"><div class="track-card-heading"><span class="track-icon" aria-hidden="true"><?php echo $complete ? '🏆' : htmlspecialchars($track['icon'], ENT_QUOTES, 'UTF-8'); ?></span><div><h2><?php echo htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8'); ?></h2><p><?php echo count($levels); ?>/3 levels passed · <?php echo $trackPoints; ?> points</p></div></div>
<p class="reward-badge <?php echo $complete ? 'badge-earned' : 'badge-locked'; ?>"><?php echo $complete ? 'Track completion badge earned' : 'Track badge unlocks after all 3 levels'; ?></p>
<p class="reward-badge <?php echo $projectCount > 0 ? 'badge-earned' : 'badge-locked'; ?>"><?php echo $projectCount; ?> project badge<?php echo $projectCount === 1 ? '' : 's'; ?> earned</p>
<?php if ($complete && $nextTrack !== null): ?>
<p class="next-track-prompt">Your next track: <a href="tracks.php#<?php echo htmlspecialchars($nextTrack['slug'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($nextTrack['name'], ENT_QUOTES, 'UTF-8'); ?></a></p>
<?php elseif ($complete): ?>
<p class="next-track-prompt">You have completed every learning track. Choose a project to keep building.</p>
<?php endif; ?>
<div class="quiz-actions"><?php if ($complete): ?><a class="primary-btn" href="certificate.php?track=<?php echo rawurlencode($track['slug']); ?>">View certificate</a><?php endif; ?><a class="secondary-btn" href="track_projects.php#<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">Project ideas</a><a class="secondary-btn" href="tracks.php#<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">Continue learning</a></div>
</section>
<?php endforeach; ?>
</div>
</main>
</body>
</html>