<?php
require_once 'php/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$current_month = date('m');
$current_year = date('Y');

// Handle Saving Budget
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_budget') {
    $category_id = filter_var($_POST['category_id'], FILTER_VALIDATE_INT);
    $limit_amount = filter_var($_POST['limit_amount'], FILTER_VALIDATE_FLOAT);
    
    if ($category_id && $limit_amount >= 0) {
        $stmt = $pdo->prepare("
            INSERT INTO budgets (user_id, category_id, month, year, limit_amount) 
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE limit_amount = VALUES(limit_amount)
        ");
        $stmt->execute([$user_id, $category_id, $current_month, $current_year, $limit_amount]);
    }
    header("Location: budget.php");
    exit;
}

// Fetch all expense categories
$stmt = $pdo->query("SELECT * FROM categories WHERE type = 'expense' ORDER BY name ASC");
$expense_categories = $stmt->fetchAll();

// Fetch budgets and spent amounts
$budgets = [];
foreach ($expense_categories as $cat) {
    // Get budget limit
    $stmt = $pdo->prepare("SELECT limit_amount FROM budgets WHERE user_id = ? AND category_id = ? AND month = ? AND year = ?");
    $stmt->execute([$user_id, $cat['id'], $current_month, $current_year]);
    $b = $stmt->fetch();
    $limit = $b ? (float)$b['limit_amount'] : 0;
    
    // Get spent amount
    $stmt = $pdo->prepare("SELECT SUM(amount) as spent FROM transactions WHERE user_id = ? AND category_id = ? AND MONTH(date) = ? AND YEAR(date) = ?");
    $stmt->execute([$user_id, $cat['id'], $current_month, $current_year]);
    $spent = (float)($stmt->fetch()['spent'] ?? 0);
    
    $percentage = $limit > 0 ? min(100, ($spent / $limit) * 100) : 0;
    
    $budgets[] = [
        'category' => $cat,
        'limit' => $limit,
        'spent' => $spent,
        'percentage' => $percentage
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Planner - FinTrack</title>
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
            <a href="budget.php" class="nav-item active"><i class="fa-solid fa-bullseye"></i> Budgets</a>
            <a href="reports.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Reports</a>
            <a href="profile.php" class="nav-item"><i class="fa-solid fa-user"></i> Profile</a>
            <a href="logout.php" class="nav-item" style="color: var(--danger-color); margin-top: auto;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div style="font-weight: 500;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
        </div>

        <div class="page-header">
            <div>
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Budget Planner</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Set limits and track category spending for <?php echo date('F Y'); ?>.</p>
            </div>
            <button class="btn btn-success" style="width: auto;" onclick="openBudgetModal()">
                <i class="fa-solid fa-plus"></i> Set Budget
            </button>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            <?php foreach($budgets as $b): ?>
                <?php if($b['limit'] > 0 || $b['spent'] > 0): ?>
                    <div class="card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h3 style="font-size: 1.1rem;"><?php echo htmlspecialchars($b['category']['name']); ?></h3>
                            <button class="action-btn edit" onclick="editBudget(<?php echo $b['category']['id']; ?>, <?php echo $b['limit']; ?>)">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 0.9rem; color: var(--text-muted);">
                            <span>Spent: ₹<?php echo number_format($b['spent'], 2); ?></span>
                            <span>Limit: <?php echo $b['limit'] > 0 ? '₹'.number_format($b['limit'], 2) : 'Not Set'; ?></span>
                        </div>
                        
                        <?php if($b['limit'] > 0): ?>
                            <?php 
                                $pg_color = 'var(--primary-color)';
                                if($b['percentage'] >= 100) $pg_color = 'var(--danger-color)';
                                elseif($b['percentage'] >= 80) $pg_color = '#f59e0b'; // warning color
                            ?>
                            <div class="progress-container">
                                <div class="progress-bar" style="width: <?php echo $b['percentage']; ?>%; background-color: <?php echo $pg_color; ?>;"></div>
                            </div>
                            <?php if($b['percentage'] >= 100): ?>
                                <div style="margin-top: 10px; font-size: 0.85rem; color: var(--danger-color); display: flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-circle-exclamation"></i> Over budget by ₹<?php echo number_format($b['spent'] - $b['limit'], 2); ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="progress-container">
                                <div class="progress-bar" style="width: 0%;"></div>
                            </div>
                            <div style="margin-top: 10px; font-size: 0.85rem; color: var(--text-muted);">
                                No budget limit set.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php 
        $hasAnyData = array_reduce($budgets, function($carry, $item) {
            return $carry || ($item['limit'] > 0 || $item['spent'] > 0);
        }, false);
        if (!$hasAnyData): 
        ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <i class="fa-solid fa-bullseye" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3 style="margin-bottom: 0.5rem;">No budgets set</h3>
                <p style="color: var(--text-muted);">Start planning your finances by setting budget limits for your categories.</p>
            </div>
        <?php endif; ?>

    </div>

    <!-- Set Budget Modal -->
    <div class="modal" id="budgetModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Set Category Budget</h3>
                <button class="close-btn" onclick="closeBudgetModal()">&times;</button>
            </div>
            <form action="budget.php" method="POST">
                <input type="hidden" name="action" value="save_budget">
                
                <div class="form-group">
                    <label for="budget_category">Expense Category</label>
                    <select name="category_id" id="budget_category" required>
                        <?php foreach($expense_categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="limit_amount">Monthly Limit (₹)</label>
                    <input type="number" step="0.01" name="limit_amount" id="limit_amount" required placeholder="0.00">
                </div>

                <button type="submit" class="btn btn-success" style="margin-top: 10px;">Save Budget Limit</button>
            </form>
        </div>
    </div>

    <script src="js/app.js"></script>
    <script src="js/budget.js"></script>
</body>
</html>
