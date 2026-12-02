
<?php
$pageTitle = "CodeTrack";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="theme-color" content="#3454d1">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" href="assets/codetrack-icon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar">
    <div class="logo">CodeTrack<span>.</span></div>

    <div class="nav-links">
    <a href="#home">Home</a>
    <a href="#features">Features</a>
    <a href="#about">About</a>
</div>

    <div class="nav-buttons">
        <button class="install-btn" id="installAppButton" type="button" hidden>Install App</button>
        <a href="login.php" class="login-btn">Login</a>
        <a href="register.php" class="register-btn">Register</a>
    </div>
</nav>

    <section class="hero" id="home">
    <div class="hero-content">
        <p class="tagline">YOUR CODING JOURNEY STARTS HERE</p>

        <h1>
            Practice Coding.<br>
            Track Progress.<br>
            <span>Achieve More.</span>
        </h1>

        <p class="hero-description">
            Improve your programming skills, solve coding problems,
            and track your learning progress — all in one place.
        </p>

        <div class="hero-buttons">
            <a href="#get-started" class="primary-btn">Get Started</a>
            <a href="#features" class="secondary-btn">Explore Features</a>
        </div>
    </div>
    <div class="hero-visual">
    <div class="code-card">
        <div class="code-header">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <p>CodeTrack Workspace</p>
        <div class="progress-info">
    <span>Daily Progress</span>
    <strong>75%</strong>
</div>
<div class="progress-bar">
    <div class="progress-fill"></div>
</div>
<div class="coding-stats">
    <div class="stat-item">
        <strong>24</strong>
        <span>Solved</span>
    </div>

    <div class="stat-item">
        <strong>7</strong>
        <span>Day Streak</span>
    </div>

    <div class="stat-item">
        <strong>450</strong>
        <span>Points</span>
    </div>
</div>
        <div class="code-line purple"></div>
        <div class="code-line blue"></div>
        <div class="code-line yellow"></div>
        <div class="code-line purple short"></div>
        <div class="code-line blue"></div>
        <div class="code-line yellow short"></div>
        <h2>&lt;/&gt;</h2>
    </div>
</div>
</section>
    <section class="features" id="features">
    <div class="features-heading">
        <p>WHAT CODETRACK OFFERS</p>
        <h2>Everything You Need to Grow</h2>
    </div>
    <div class="features-container">

    <div class="feature-card">
        <div class="feature-icon">💻</div>
        <h3>Practice Coding</h3>
        <p>
            Solve programming problems and improve your coding skills
            through regular practice.
        </p>
    </div>
    <div class="feature-card">
    <div class="feature-icon">📊</div>
    <h3>Track Progress</h3>
    <p>
        Monitor your coding activity, track solved problems,
        and understand your learning progress.
    </p>
</div>
<div class="feature-card">
    <div class="feature-icon">🎯</div>
    <h3>Set Coding Goals</h3>
    <p>
        Set daily coding targets, build consistent habits,
        and stay motivated on your learning journey.
    </p>
</div>
</div>
</section>

<!-- Get Started Section -->
<section class="get-started" id="get-started">
    <h2>Ready to Start Your Coding Journey?</h2>
    <p>Take the next step, practice consistently, and track your progress with CodeTrack.</p>
    <a href="register.php" class="primary-btn">Get Started</a>
</section>
<!-- About CodeTrack Section -->
<section class="about" id="about">
    <div class="about-content">
        <p class="about-tagline">ABOUT CODETRACK</p>

        <h2>Your Journey to Becoming a Better Programmer</h2>

        <p>
            CodeTrack is a coding practice and progress tracking
            platform designed to help students improve their
            programming skills through consistent practice.
        </p>

        <p>
            Track your achievements, set learning goals,
            and stay motivated every day.
        </p>
    </div>
</section>
<!-- Footer Section -->
<footer class="footer">
    <div class="footer-content">
        <h2>CodeTrack<span>.</span></h2>
        <p>Practice consistently. Track your progress. Achieve more.</p>
        <p class="copyright">
            &copy; 2026 CodeTrack. All Rights Reserved.
        </p>
    </div>
</footer>
<script>
(() => {
    if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
            navigator.serviceWorker.register("./sw.js").catch((error) => {
                console.error("CodeTrack offline support could not start.", error);
            });
        });
    }

    let installPrompt = null;
    const installButton = document.getElementById("installAppButton");
    if (!installButton) return;

    window.addEventListener("beforeinstallprompt", (event) => {
        event.preventDefault();
        installPrompt = event;
        installButton.hidden = false;
    });

    installButton.addEventListener("click", async () => {
        if (!installPrompt) return;
        installButton.disabled = true;
        installPrompt.prompt();
        await installPrompt.userChoice;
        installPrompt = null;
        installButton.disabled = false;
        installButton.hidden = true;
    });

    window.addEventListener("appinstalled", () => {
        installButton.hidden = true;
    });
})();
</script>
</body>
</html>
