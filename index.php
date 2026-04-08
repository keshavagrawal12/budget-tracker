<?php
session_start();
if (isset($_SESSION['user_id'])) {
    // If already logged in, jump to dashboard
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Manage Your Money</title>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Core Style (CSS Variables) -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/landing.css">
</head>
<body>

    <!-- Top Navigation -->
    <nav class="top-nav">
        <a href="index.php" class="nav-brand">
            <i class="fa-solid fa-square-poll-vertical"></i> FinTrack
        </a>
        <div class="nav-links">
            <a href="login.php" class="btn-outline">Login</a>
            <a href="login.php?action=register" class="btn-filled">Register</a>
        </div>
    </nav>

    <!-- Hero Content -->
    <main class="hero-section">
        <h1 class="hero-title">Manage Your Money.</h1>
        <p class="hero-subtitle">
            Take absolute control of your personal finances with real-time tracking, intelligent budget alerts, and beautiful spending analytics powered by our intuitive dark-mode interface.
        </p>
        <a href="login.php" class="cta-button">
            Start Tracking Free <i class="fa-solid fa-arrow-right"></i>
        </a>
    </main>

</body>
</html>
