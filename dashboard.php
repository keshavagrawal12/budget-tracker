<?php
require_once 'php/auth.php';
requireLogin();
require_once 'php/transactions.php';

$user_id = $_SESSION['user_id'];
$current_month = date('m');
$current_year = date('Y');

$stats = getDashboardStats($pdo, $user_id, $current_month, $current_year);
$recent_tx = getRecentTransactions($pdo, $user_id, 5);
$categories = getCategories($pdo);

// Check if overspent (Total expense > Total budget)
$stmt = $pdo->prepare("SELECT SUM(limit_amount) as total_budget FROM budgets WHERE user_id = ? AND month = ? AND year = ?");
$stmt->execute([$user_id, $current_month, $current_year]);
$total_budget = $stmt->fetch()['total_budget'] ?? 0;

$is_overspent = ($total_budget > 0 && $stats['expense'] > $total_budget);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FinTrack</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fa-solid fa-wallet"></i> FinTrack</h2>
        </div>
        <div class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="transactions.php" class="nav-item"><i class="fa-solid fa-money-bill-transfer"></i> Transactions</a>
            <a href="budget.php" class="nav-item"><i class="fa-solid fa-bullseye"></i> Budgets</a>
            <a href="reports.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Reports</a>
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
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Dashboard</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Overview of your finances for <?php echo date('F Y'); ?></p>
            </div>
            <button class="btn btn-success" style="width: auto;" onclick="openAddTransactionModal()">
                <i class="fa-solid fa-plus"></i> Add Transaction
            </button>
        </div>

        <?php if ($is_overspent): ?>
        <div class="overspending-alert">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Overspending Alert!</strong><br>
                You have exceeded your total monthly budget of ₹<?php echo number_format($total_budget, 2); ?>.
            </div>
        </div>
        <?php endif; ?>

        <div class="summary-cards">
            <div class="card">
                <div class="card-title">TOTAL INCOME</div>
                <div class="card-amount text-success">₹<?php echo number_format($stats['income'], 2); ?></div>
            </div>
            <div class="card">
                <div class="card-title">TOTAL EXPENSES</div>
                <div class="card-amount text-danger">₹<?php echo number_format($stats['expense'], 2); ?></div>
            </div>
            <div class="card">
                <div class="card-title">REMAINING BALANCE</div>
                <div class="card-amount <?php echo $stats['balance'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                    ₹<?php echo number_format($stats['balance'], 2); ?>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 2rem;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.1rem; margin: 0;">Recent Transactions</h3>
                <a href="transactions.php" style="font-size: 0.9rem;">View All</a>
            </div>
            <div class="table-container" style="border: none; border-radius: 0;">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Note</th>
                            <th>Type</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_tx) > 0): ?>
                            <?php foreach ($recent_tx as $tx): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($tx['date'])); ?></td>
                                <td><?php echo htmlspecialchars($tx['category_name']); ?></td>
                                <td style="color: var(--text-muted);"><?php echo htmlspecialchars($tx['note'] ?? ''); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $tx['type']; ?>">
                                        <?php echo ucfirst($tx['type']); ?>
                                    </span>
                                </td>
                                <td class="<?php echo $tx['type'] == 'income' ? 'text-success' : 'text-danger'; ?>" style="font-weight: 600;">
                                    <?php echo $tx['type'] == 'income' ? '+' : '-'; ?>₹<?php echo number_format($tx['amount'], 2); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No recent transactions. Add one to get started!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Add Transaction Modal -->
    <div class="modal" id="txModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Transaction</h3>
                <button class="close-btn" onclick="closeAddTransactionModal()">&times;</button>
            </div>
            <form action="php/transactions.php" method="POST">
                <input type="hidden" name="action" value="add_transaction">
                <input type="hidden" name="redirect" value="../dashboard.php">
                
                <div class="form-group">
                    <label>Transaction Type</label>
                    <div style="display: flex; gap: 10px;">
                        <label style="flex: 1; display:flex; align-items:center; background: var(--bg-dark); padding: 10px; border-radius:8px; border:1px solid var(--border-color); cursor:pointer;">
                            <input type="radio" name="type" value="expense" checked style="width:auto; margin-right:8px;" onchange="updateCategories()"> Expense
                        </label>
                        <label style="flex: 1; display:flex; align-items:center; background: var(--bg-dark); padding: 10px; border-radius:8px; border:1px solid var(--border-color); cursor:pointer;">
                            <input type="radio" name="type" value="income" style="width:auto; margin-right:8px;" onchange="updateCategories()"> Income
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="amount">Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" id="amount" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category_id" id="category" required>
                        <!-- Populated via JS -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="note">Note (Optional)</label>
                    <input type="text" name="note" id="note" placeholder="What was this for?">
                </div>

                <button type="submit" class="btn btn-success" style="margin-top: 10px;">Save Transaction</button>
            </form>
        </div>
    </div>

    <!-- Pass categories to client-side JS -->
    <script>
        const categories = <?php echo json_encode($categories); ?>;
    </script>
    <script src="js/app.js"></script>
</body>
</html>
