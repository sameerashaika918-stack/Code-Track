<?php
function ensureProjectCompletionsTable(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS codetrack_project_completions (
        completion_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT NOT NULL,
        track_slug VARCHAR(48) NOT NULL,
        project_key VARCHAR(80) NOT NULL,
        completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (completion_id),
        UNIQUE KEY uq_ct_user_project (user_id, project_key),
        KEY idx_ct_project_track (user_id, track_slug)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    if (!$conn->query($sql)) { throw new RuntimeException('Could not prepare CodeTrack project badge storage.'); }
}
function getCompletedProjectKeys(mysqli $conn, int $userId): array
{
    $stmt = $conn->prepare("SELECT project_key FROM codetrack_project_completions WHERE user_id = ?");
    if (!$stmt) { throw new RuntimeException('Could not read project badges.'); }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $keys = [];
    while ($row = $result->fetch_assoc()) { $keys[] = $row['project_key']; }
    $stmt->close();
    return $keys;
}
function markProjectComplete(mysqli $conn, int $userId, string $trackSlug, string $projectKey): void
{
    $stmt = $conn->prepare("INSERT IGNORE INTO codetrack_project_completions (user_id, track_slug, project_key) VALUES (?, ?, ?)");
    if (!$stmt) { throw new RuntimeException('Could not prepare the project badge save.'); }
    $stmt->bind_param('iss', $userId, $trackSlug, $projectKey);
    if (!$stmt->execute()) { $stmt->close(); throw new RuntimeException('Could not save the project badge.'); }
    $stmt->close();
}