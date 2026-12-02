<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$tracks = require __DIR__ . '/includes/track_catalog.php';
$fullName = htmlspecialchars($_SESSION['full_name'] ?? 'learner', ENT_QUOTES, 'UTF-8');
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
    </div>
</nav>
<main class="learning-page">
    <header class="learning-heading">
        <p class="tagline">YOUR NEXT STEP</p>
        <h1>Choose a learning track, <?php echo $fullName; ?></h1>
        <p>Each track is organized into Beginner, Intermediate, and Advanced levels, with topics to study and project ideas to try.</p>
    </header>
    <div class="track-grid">
        <?php foreach ($tracks as $track): ?>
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
                        <article class="level-card">
                            <p class="level-number">LEVEL <?php echo $levelIndex + 1; ?></p>
                            <h3><?php echo htmlspecialchars($level['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="level-focus"><?php echo htmlspecialchars($level['focus'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <ul>
                                <?php foreach ($level['topics'] as $topic): ?>
                                    <li><?php echo htmlspecialchars($topic, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
                <details class="project-ideas">
                    <summary>See 4 project ideas</summary>
                    <ol>
                        <?php foreach ($track['projects'] as $project): ?>
                            <li><?php echo htmlspecialchars($project, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </details>
            </section>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>