<?php
require_once 'php/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($name) || empty($email)) {
        $error_msg = "Name and Email are required.";
    } else {
        // Validate Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = "Invalid email format.";
        } else {
            // Check if another user has this email
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error_msg = "Email is already in use by another account.";
            } else {
                // Update Logic
                if (!empty($password)) {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                    $res = $stmt->execute([$name, $email, $password, $user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                    $res = $stmt->execute([$name, $email, $user_id]);
                }
                
                if ($res) {
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $success_msg = "Profile updated successfully.";
                } else {
                    $error_msg = "Failed to update profile.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Details - FinTrack</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fa-solid fa-wallet"></i> FinTrack</h2>
        </div>
        <div class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="transactions.php" class="nav-item"><i class="fa-solid fa-money-bill-transfer"></i> Transactions</a>
            <a href="budget.php" class="nav-item"><i class="fa-solid fa-bullseye"></i> Budgets</a>
            <a href="reports.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Reports</a>
            <a href="profile.php" class="nav-item active"><i class="fa-solid fa-user"></i> Profile</a>
            <a href="logout.php" class="nav-item" style="color: var(--danger-color); margin-top: auto;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div style="font-weight: 500;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
        </div>

        <div class="page-header">
            <div>
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Profile Settings</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Manage your account details and security.</p>
            </div>
        </div>

        <div class="card" style="max-width: 600px;">
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger"><?php echo $error_msg; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <form action="profile.php" method="POST">
                <input type="hidden" name="action" value="update_profile">
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>">
                </div>

                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">
                
                <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">Change Password</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Leave blank if you do not want to change your password.</p>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••">
                </div>

                <button type="submit" class="btn btn-success" style="margin-top: 10px; width: auto; padding: 0.85rem 2rem;">Save Changes</button>
            </form>
        </div>

    </div>

    <script src="js/app.js"></script>
</body>
</html>
