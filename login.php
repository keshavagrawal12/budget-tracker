<?php
require_once 'php/auth.php';
redirectIfLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Tracker</title>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            
            <!-- Logo area -->
            <div style="margin-bottom: 2rem; color: var(--success-color); font-size: 3rem;">
                <i class="fa-solid fa-square-poll-vertical"></i>
            </div>
            
            <h2 id="form-title">Welcome Back</h2>
            <p id="form-subtitle">Enter your details to access your account.</p>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form id="auth-form" method="POST" action="login.php">
                <!-- Action Identifier -->
                <input type="hidden" name="action" id="form-action" value="login">
                
                <div class="form-group hidden" id="name-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="E.g. John Doe">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required placeholder="you@example.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn" id="submit-btn" style="margin-top: 5px;">Login to Account</button>
            </form>
            
            <div class="auth-switch">
                <span id="switch-text">Don't have an account?</span> 
                <a onclick="toggleForm()">Register instead</a>
            </div>
        </div>
    </div>

    <!-- Script to toggle Register / Login visually -->
    <script>
        // Check if there was a previous action to keep state after page reload or if directed from landing page
        const INIT_IS_LOGIN = <?php echo (isset($_POST['action']) && $_POST['action'] === 'register') || (isset($_GET['action']) && $_GET['action'] === 'register') ? 'false' : 'true'; ?>;
        const INIT_SUCCESS_MSG = "<?php echo isset($success) ? addslashes($success) : ''; ?>";
    </script>
    <script src="js/login.js?v=1.0"></script>
</body>
</html>
