
<?php
require_once "config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($full_name === "" || $email === "" || $password === "") {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $full_name, $email, $hashed_password);

        if ($stmt->execute()) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $message = $stmt->errno === 1062
                ? "This email is already registered."
                : "Registration failed. Please try again.";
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
    <title>Register | CodeTrack</title>
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <a class="logo auth-logo" href="index.php">CodeTrack<span>.</span></a>
        <h1>Create your account</h1>
        <p class="auth-intro">Start practicing and tracking your progress.</p>
        <?php if ($message !== ''): ?>
            <p class="auth-message" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form method="POST" action="register.php" class="auth-form">
            <label for="full_name">Full name</label>
            <input id="full_name" type="text" name="full_name" autocomplete="name" required>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" autocomplete="email" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
            <button type="submit" class="primary-btn">Create account</button>
        </form>
        <p class="auth-switch">Already registered? <a href="login.php">Sign in</a></p>
    </section>
</main>
</body>
</html>