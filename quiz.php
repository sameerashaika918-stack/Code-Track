<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$trackSlug = $_GET['track'] ?? $_POST['track'] ?? '';
$levelNumber = filter_var($_GET['level'] ?? $_POST['level'] ?? '1', FILTER_VALIDATE_INT);
$catalog = require __DIR__ . '/includes/track_catalog.php';
$track = null;
foreach ($catalog as $item) {
    if ($item['slug'] === $trackSlug) {
        $track = $item;
        break;
    }
}

if (!$track || $levelNumber === false || $levelNumber < 1 || $levelNumber > 3) {
    http_response_code(404);
    exit('Learning session not found.');
}

$examplesByTrack = require __DIR__ . '/includes/quiz_examples.php';
$examples = $examplesByTrack[$trackSlug][$levelNumber] ?? [];
if (count($examples) !== 5) {
    http_response_code(404);
    exit('Learning session content is not available.');
}

$randomizeOptions = static function (array $choices, int $correctIndex): array {
    $order = range(0, count($choices) - 1);
    shuffle($order);
    $options = [];
    $answer = 0;
    foreach ($order as $position => $choiceIndex) {
        $options[] = $choices[$choiceIndex];
        if ($choiceIndex === $correctIndex) {
            $answer = $position;
        }
    }
    return [$options, $answer];
};

$questions = [];
$topics = array_column($examples, 0);
$outputs = array_column($examples, 2);
$fixes = array_column($examples, 4);
foreach ($examples as $index => $example) {
    [$topicOptions, $topicAnswer] = $randomizeOptions($topics, $index);
    [$outputOptions, $outputAnswer] = $randomizeOptions($outputs, $index);
    [$fixOptions, $fixAnswer] = $randomizeOptions($fixes, $index);
    $questions[] = [
        'id' => 'concept-' . $index,
        'type' => 'Multiple choice',
        'prompt' => 'Which topic is demonstrated by this example?',
        'snippet' => $example[1],
        'options' => $topicOptions,
        'answer' => $topicAnswer,
        'explanation' => $example[5],
    ];
    $questions[] = [
        'id' => 'predict-' . $index,
        'type' => 'Predict the result',
        'prompt' => 'What result does this example produce?',
        'snippet' => $example[1],
        'options' => $outputOptions,
        'answer' => $outputAnswer,
        'explanation' => 'Expected result: ' . $example[2] . '. ' . $example[5],
    ];
    $questions[] = [
        'id' => 'fix-' . $index,
        'type' => 'Find the error',
        'prompt' => 'Which change fixes the issue in this example?',
        'snippet' => $example[3],
        'options' => $fixOptions,
        'answer' => $fixAnswer,
        'explanation' => $example[4] . ' ' . $example[5],
    ];
}

$sessionTopics = $track['levels'][$levelNumber - 1]['topics'];
$sessionTitle = $track['levels'][$levelNumber - 1]['focus'];
$sessionLesson = $track['levels'][$levelNumber - 1]['lesson'];
$userId = (int) $_SESSION['user_id'];
$progressError = '';
$passedLevels = [];
$completedLessonTopics = [];
$dbReady = false;
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/quiz_progress.php';
require_once __DIR__ . '/includes/lesson_progress.php';
try {
    ensureQuizAttemptsTable($conn);
    ensureLessonProgressTable($conn);
    $passedLevels = getPassedQuizLevels($conn, $userId, $trackSlug);
    $completedLessonTopics = getCompletedLessonTopics($conn, $userId);
    $dbReady = true;
} catch (Throwable $exception) {
    $progressError = 'Progress storage is not available right now. The quiz stays closed until progress can be checked.';
}

$unlocked = true;
for ($requiredLevel = 1; $requiredLevel < $levelNumber; $requiredLevel++) {
    if (!in_array($requiredLevel, $passedLevels, true)) {
        $unlocked = false;
        break;
    }
}
if (!$unlocked) {
    http_response_code(403);
    header('Location: tracks.php');
    exit();
}

$requiredTopics = $track['levels'][$levelNumber - 1]['topics'];
$completedTopics = $completedLessonTopics[$trackSlug][$levelNumber] ?? [];
$allTopicsComplete = count($requiredTopics) > 0
    && count(array_unique(array_intersect($requiredTopics, $completedTopics))) === count($requiredTopics);
if ($dbReady && !$allTopicsComplete) {
    $_SESSION['lesson_notice'] = 'Open each topic, study its explanation and example, then mark it complete before starting this quiz.';
    header('Location: tracks.php?track=' . rawurlencode($trackSlug) . '&level=' . $levelNumber . '#'
        . rawurlencode($trackSlug . '-level-' . $levelNumber));
    exit();
}

if (empty($_SESSION['quiz_csrf'])) {
    $_SESSION['quiz_csrf'] = bin2hex(random_bytes(32));
}
$feedback = null;
$formError = '';
$submittedAnswers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dbReady) {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['quiz_csrf'], $token)) {
        $formError = 'This quiz form expired. Reload the page and try again.';
    } else {
        $submittedAnswers = $_POST['answers'] ?? [];
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        $score = 0;
        $resultRows = [];
        $validSubmission = true;
        foreach ($questions as $question) {
            $rawAnswer = $submittedAnswers[$question['id']] ?? null;
            if (!is_string($rawAnswer) || !ctype_digit($rawAnswer)) {
                $validSubmission = false;
                break;
            }
            $selected = (int) $rawAnswer;
            if (!array_key_exists($selected, $question['options'])) {
                $validSubmission = false;
                break;
            }
            $correct = $selected === $question['answer'];
            if ($correct) {
                $score++;
            }
            $resultRows[] = [
                'question' => $question,
                'selected' => $selected,
                'correct' => $correct,
            ];
        }

        if (!$validSubmission || count($resultRows) !== 15) {
            $formError = 'Please answer all 15 questions before submitting.';
        } else {
            $passed = $score >= 12;
            try {
                saveQuizAttempt($conn, $userId, $trackSlug, $levelNumber, $score, $passed);
                if ($passed && !in_array($levelNumber, $passedLevels, true)) {
                    $passedLevels[] = $levelNumber;
                }
                $feedback = ['score' => $score, 'passed' => $passed, 'rows' => $resultRows];
            } catch (Throwable $exception) {
                $progressError = 'Your score was calculated, but progress could not be saved. Please try again later.';
                $feedback = ['score' => $score, 'passed' => $passed, 'rows' => $resultRows];
            }
        }
    }
}

$trackName = htmlspecialchars($track['name'], ENT_QUOTES, 'UTF-8');
$levelName = htmlspecialchars($track['levels'][$levelNumber - 1]['name'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3454d1">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="stylesheet" href="css/style.css">
    <title><?php echo $levelName; ?> Quiz | CodeTrack</title>
</head>
<body>
<nav class="navbar">
    <a class="logo" href="dashboard.php">CodeTrack<span>.</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="tracks.php">Learning Tracks</a>
        <a href="logout.php">Log out</a>
    </div>
</nav>
<main class="quiz-page">
    <p class="tagline"><?php echo $trackName; ?> · LEVEL <?php echo (int) $levelNumber; ?></p>
    <h1><?php echo $levelName; ?> session: <?php echo htmlspecialchars($sessionTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
    <p class="quiz-intro">15 questions · 5 multiple choice · 5 predict the result · 5 find the error</p>
    <section class="lesson-note"><h2>Quick study note</h2><p><?php echo htmlspecialchars($sessionLesson, ENT_QUOTES, 'UTF-8'); ?></p></section>
    <p class="quiz-topics"><strong>Topics:</strong> <?php echo htmlspecialchars(implode(' · ', $sessionTopics), ENT_QUOTES, 'UTF-8'); ?></p>
    <p class="pass-rule">Score at least 12 out of 15 to pass. You can retry as many times as you need.</p>

    <?php if ($progressError !== ''): ?>
        <p class="auth-message" role="alert"><?php echo htmlspecialchars($progressError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if ($formError !== ''): ?>
        <p class="auth-message" role="alert"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($feedback !== null): ?>
        <section class="quiz-result <?php echo $feedback['passed'] ? 'is-passed' : 'needs-retry'; ?>" aria-live="polite">
            <h2><?php echo $feedback['passed'] ? 'Session passed!' : 'Keep practicing'; ?></h2>
            <p>Your score: <strong><?php echo (int) $feedback['score']; ?>/15</strong><?php echo $feedback['passed'] ? ' · Next level unlocked.' : ' · You need 12/15 to pass.'; ?></p>
        </section>
        <div class="quiz-feedback-list">
            <?php foreach ($feedback['rows'] as $row): ?>
                <article class="feedback-card <?php echo $row['correct'] ? 'answer-correct' : 'answer-incorrect'; ?>">
                    <h3><?php echo htmlspecialchars($row['question']['type'], ENT_QUOTES, 'UTF-8'); ?> — <?php echo $row['correct'] ? 'Correct' : 'Review'; ?></h3>
                    <p><?php echo htmlspecialchars($row['question']['prompt'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Answer:</strong> <?php echo htmlspecialchars($row['question']['options'][$row['question']['answer']], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><?php echo htmlspecialchars($row['question']['explanation'], ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="quiz-actions">
            <a class="primary-btn" href="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo (int) $levelNumber; ?>">Retry session</a>
            <a class="secondary-btn" href="tracks.php">Back to tracks</a>
            <?php if ($feedback['passed'] && $levelNumber < 3): ?>
                <a class="primary-btn" href="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo (int) ($levelNumber + 1); ?>">Continue to next level</a>
            <?php elseif ($feedback['passed'] && $levelNumber === 3): ?>
                <a class="primary-btn" href="rewards.php?track=<?php echo rawurlencode($track['slug']); ?>">View track rewards</a>
            <?php endif; ?>
        </div>
    <?php elseif ($dbReady): ?>
        <form method="post" action="quiz.php?track=<?php echo rawurlencode($track['slug']); ?>&amp;level=<?php echo (int) $levelNumber; ?>" class="quiz-form">
            <input type="hidden" name="track" value="<?php echo htmlspecialchars($track['slug'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="level" value="<?php echo (int) $levelNumber; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['quiz_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php foreach ($questions as $questionIndex => $question): ?>
                <fieldset class="quiz-question">
                    <legend><span>Question <?php echo $questionIndex + 1; ?></span><strong><?php echo htmlspecialchars($question['type'], ENT_QUOTES, 'UTF-8'); ?></strong></legend>
                    <p><?php echo htmlspecialchars($question['prompt'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <pre><code><?php echo htmlspecialchars($question['snippet'], ENT_QUOTES, 'UTF-8'); ?></code></pre>
                    <div class="quiz-options">
                        <?php foreach ($question['options'] as $optionIndex => $option): ?>
                            <label class="quiz-option">
                                <input type="radio" name="answers[<?php echo htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8'); ?>]" value="<?php echo (int) $optionIndex; ?>" required>
                                <span><?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endforeach; ?>
            <button class="primary-btn quiz-submit" type="submit">Submit session</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
