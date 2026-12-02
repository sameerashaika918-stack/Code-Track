<?php

function ensureQuizAttemptsTable(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS codetrack_quiz_attempts (
        attempt_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT NOT NULL,
        track_slug VARCHAR(48) NOT NULL,
        level_number TINYINT UNSIGNED NOT NULL,
        score TINYINT UNSIGNED NOT NULL,
        passed TINYINT(1) NOT NULL DEFAULT 0,
        attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (attempt_id),
        KEY idx_ct_user_track_level (user_id, track_slug, level_number, passed)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!$conn->query($sql)) {
        throw new RuntimeException('Could not prepare CodeTrack progress storage.');
    }
}

function getPassedQuizLevels(mysqli $conn, int $userId, string $trackSlug): array
{
    $stmt = $conn->prepare(
        "SELECT DISTINCT level_number
         FROM codetrack_quiz_attempts
         WHERE user_id = ? AND track_slug = ? AND passed = 1"
    );
    if (!$stmt) {
        throw new RuntimeException('Could not read CodeTrack progress.');
    }

    $stmt->bind_param('is', $userId, $trackSlug);
    $stmt->execute();
    $result = $stmt->get_result();
    $levels = [];
    while ($row = $result->fetch_assoc()) {
        $levels[] = (int) $row['level_number'];
    }
    $stmt->close();

    return $levels;
}

function saveQuizAttempt(mysqli $conn, int $userId, string $trackSlug, int $levelNumber, int $score, bool $passed): void
{
    $stmt = $conn->prepare(
        "INSERT INTO codetrack_quiz_attempts (user_id, track_slug, level_number, score, passed)
         VALUES (?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        throw new RuntimeException('Could not prepare the progress save.');
    }

    $passedValue = $passed ? 1 : 0;
    $stmt->bind_param('isiii', $userId, $trackSlug, $levelNumber, $score, $passedValue);
    if (!$stmt->execute()) {
        $stmt->close();
        throw new RuntimeException('Could not save the quiz attempt.');
    }
    $stmt->close();
}