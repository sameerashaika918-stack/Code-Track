
<?php
session_start();
require_once "config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email === "" || $password === "") {
        $message = "Please enter your email and password.";
    } else {
        $stmt = $conn->prepare(
            "SELECT user_id, full_name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["full_name"] = $user["full_name"];

                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Incorrect email or password.";
            }
        } else {
            $message = "Incorrect email or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3454d1">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="stylesheet" href="css/style.css">
    <title>Login | CodeTrack</title>
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <a class="logo auth-logo" href="index.php">CodeTrack<span>.</span></a>
        <h1>Welcome back</h1>
        <p class="auth-intro">Sign in to continue your learning journey.</p>
        <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>
            <p class="auth-message" role="status">Your account is ready. Sign in to continue.</p>
        <?php endif; ?>
        <?php if ($message !== ''): ?>
            <p class="auth-message" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php" class="auth-form">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" autocomplete="email" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            <button type="submit" class="primary-btn">Login</button>
        </form>
        <p class="auth-switch">New to CodeTrack? <a href="register.php">Create an account</a></p>
    </section>
</main>
</body>
</html>