<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$trackSlug = $_POST['track'] ?? '';
$levelNumber = filter_var($_POST['level'] ?? null, FILTER_VALIDATE_INT);
$topicName = $_POST['topic'] ?? '';
$catalog = require __DIR__ . '/includes/track_catalog.php';
$track = null;
foreach ($catalog as $item) {
    if ($item['slug'] === $trackSlug) {
        $track = $item;
        break;
    }
}

if (!$track || $levelNumber === false || $levelNumber < 1 || $levelNumber > 3 || !is_string($topicName)) {
    http_response_code(400);
    exit('Lesson topic not found.');
}

$level = $track['levels'][$levelNumber - 1];
$lessonContent = require __DIR__ . '/includes/lesson_content.php';
if (!in_array($topicName, $level['topics'], true) || !isset($lessonContent[$trackSlug][$levelNumber][$topicName])) {
    http_response_code(400);
    exit('Lesson topic not found.');
}

$anchor = rawurlencode($trackSlug . '-level-' . $levelNumber);
$redirect = 'Location: tracks.php?track=' . rawurlencode($trackSlug)
    . '&level=' . $levelNumber . '&topic=' . rawurlencode($topicName) . '#' . $anchor;
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['lesson_csrf']) || !hash_equals($_SESSION['lesson_csrf'], $token)) {
    $_SESSION['lesson_notice'] = 'That lesson form expired. Please try again.';
    header($redirect);
    exit();
}

$userId = (int) $_SESSION['user_id'];
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
require_once __DIR__ . '/includes/lesson_progress.php';

try {
    ensureQuizAttemptsTable($conn);
    $passedLevels = getPassedQuizLevels($conn, $userId, $trackSlug);
    for ($requiredLevel = 1; $requiredLevel < $levelNumber; $requiredLevel++) {
        if (!in_array($requiredLevel, $passedLevels, true)) {
            $_SESSION['lesson_notice'] = 'Pass the previous level before opening these lessons.';
            header($redirect);
            exit();
        }
    }

    ensureLessonProgressTable($conn);
    markLessonTopicComplete($conn, $userId, $trackSlug, $levelNumber, $topicName);
    $_SESSION['lesson_notice'] = 'Topic marked complete. Keep going through the level topics.';
} catch (Throwable $exception) {
    $_SESSION['lesson_notice'] = 'Topic progress could not be saved right now. Please try again.';
}

header($redirect);
exit();
