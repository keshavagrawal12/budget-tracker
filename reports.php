<?php
require_once 'php/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$current_month = date('m');
$current_year = date('Y');

// 1. Spending breakdown by category for current month
$stmt = $pdo->prepare("
    SELECT c.name, SUM(t.amount) as total
    FROM transactions t
    JOIN categories c ON t.category_id = c.id
    WHERE t.user_id = ? AND t.type = 'expense' AND MONTH(t.date) = ? AND YEAR(t.date) = ?
    GROUP BY t.category_id
");
$stmt->execute([$user_id, $current_month, $current_year]);
$expense_breakdown = $stmt->fetchAll();

// 2. Bar chart data for last 6 months
$monthly_stats = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('m', strtotime("-$i months"));
    $y = date('Y', strtotime("-$i months"));
    $month_label = date('M Y', strtotime("-$i months"));
    
    // Income
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'income' AND MONTH(date) = ? AND YEAR(date) = ?");
    $stmt->execute([$user_id, $m, $y]);
    $inc = $stmt->fetch()['total'] ?? 0;
    
    // Expense
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' AND MONTH(date) = ? AND YEAR(date) = ?");
    $stmt->execute([$user_id, $m, $y]);
    $exp = $stmt->fetch()['total'] ?? 0;
    
    $monthly_stats[] = [
        'label' => $month_label,
        'income' => (float)$inc,
        'expense' => (float)$exp
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - FinTrack</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <a href="reports.php" class="nav-item active"><i class="fa-solid fa-chart-line"></i> Reports</a>
            <a href="profile.php" class="nav-item"><i class="fa-solid fa-user"></i> Profile</a>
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
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Financial Reports</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Visual insights into your finances over time.</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem;">
            
            <!-- Pie Chart -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                    Spending Breakdown — <?php echo date('F Y'); ?>
                </h3>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                    Income vs Expenses (Last 6 Months)
                </h3>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

        </div>

    </div>

    <script>
        const expenseBreakdownData = <?php echo json_encode($expense_breakdown); ?>;
        const monthlyStatsData = <?php echo json_encode($monthly_stats); ?>;
    </script>
    <script src="js/app.js"></script>
    <script src="js/charts.js"></script>
</body>
</html>
