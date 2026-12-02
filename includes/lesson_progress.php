<?php

function ensureLessonProgressTable(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS codetrack_lesson_progress (
        lesson_progress_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT NOT NULL,
        track_slug VARCHAR(48) NOT NULL,
        level_number TINYINT UNSIGNED NOT NULL,
        topic_name VARCHAR(180) NOT NULL,
        completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (lesson_progress_id),
        UNIQUE KEY uq_ct_lesson_progress (user_id, track_slug, level_number, topic_name),
        KEY idx_ct_lesson_user (user_id, track_slug, level_number)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if (!$conn->query($sql)) {
        throw new RuntimeException('Could not prepare CodeTrack lesson progress storage.');
    }
}

function getCompletedLessonTopics(mysqli $conn, int $userId): array
{
    $stmt = $conn->prepare(
        "SELECT track_slug, level_number, topic_name
         FROM codetrack_lesson_progress
         WHERE user_id = ?"
    );
    if (!$stmt) {
        throw new RuntimeException('Could not read CodeTrack lesson progress.');
    }

    $stmt->bind_param('i', $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        throw new RuntimeException('Could not read CodeTrack lesson progress.');
    }

    $result = $stmt->get_result();
    $completed = [];
    while ($row = $result->fetch_assoc()) {
        $slug = (string) $row['track_slug'];
        $level = (int) $row['level_number'];
        $completed[$slug][$level][] = (string) $row['topic_name'];
    }
    $stmt->close();
    return $completed;
}

function markLessonTopicComplete(mysqli $conn, int $userId, string $trackSlug, int $levelNumber, string $topicName): void
{
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO codetrack_lesson_progress (user_id, track_slug, level_number, topic_name)
         VALUES (?, ?, ?, ?)"
    );
    if (!$stmt) {
        throw new RuntimeException('Could not prepare the lesson progress save.');
    }

    $stmt->bind_param('isis', $userId, $trackSlug, $levelNumber, $topicName);
    if (!$stmt->execute()) {
        $stmt->close();
        throw new RuntimeException('Could not save the lesson progress.');
    }
    $stmt->close();
}
