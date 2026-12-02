<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$slug = $_GET['track'] ?? '';
$catalog = require __DIR__ . '/includes/track_catalog.php'; $track = null;
foreach ($catalog as $item) { if ($item['slug'] === $slug) { $track = $item; break; } }
if (!$track) { http_response_code(404); exit('Certificate not found.'); }
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
$complete = false;
try { ensureQuizAttemptsTable($conn); $levels = getPassedQuizLevels($conn, (int) $_SESSION['user_id'], $slug); $complete = count($levels) === 3; }
catch (Throwable $exception) { $complete = false; }
if (!$complete) { http_response_code(403); exit('Complete all three levels to unlock this certificate.'); }
$studentName = htmlspecialchars($_SESSION['full_name'] ?? 'CodeTrack Learner', ENT_QUOTES, 'UTF-8');
$trackName = htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8');
date_default_timezone_set('Asia/Kolkata'); $completionDate = date('F j, Y');
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="stylesheet" href="css/style.css"><title>Certificate | CodeTrack</title></head>
<body class="certificate-page">
<nav class="navbar certificate-nav"><a class="logo" href="rewards.php">CodeTrack<span>.</span></a><button class="primary-btn" type="button" onclick="window.print()">Print / Save as PDF</button></nav>
<main class="certificate-sheet"><p class="tagline">CODETRACK CERTIFICATE OF COMPLETION</p><h1>Certificate</h1><p class="certificate-subtitle">This certificate is presented to</p><p class="certificate-name"><?php echo $studentName; ?></p><p class="certificate-subtitle">for completing all three levels in</p><p class="certificate-track"><?php echo $trackName; ?></p><p class="certificate-date">Completed on <?php echo htmlspecialchars($completionDate, ENT_QUOTES, 'UTF-8'); ?></p><div class="certificate-footer"><span>CodeTrack</span><span>Practice · Progress · Achievement</span></div></main>
</body></html>