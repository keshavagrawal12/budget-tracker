<?php
require_once 'php/auth.php';
requireLogin();
require_once 'php/transactions.php';

$user_id = $_SESSION['user_id'];
$type_filter = $_GET['type'] ?? '';
$category_filter = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT);

// Build dynamic query based on filters
$query = "SELECT t.*, c.name as category_name FROM transactions t JOIN categories c ON t.category_id = c.id WHERE t.user_id = ?";
$params = [$user_id];

if ($type_filter && in_array($type_filter, ['income', 'expense'])) {
    $query .= " AND t.type = ?";
    $params[] = $type_filter;
}
if ($category_filter) {
    $query .= " AND t.category_id = ?";
    $params[] = $category_filter;
}
$query .= " ORDER BY t.date DESC, t.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

$categories = getCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - FinTrack</title>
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
            <a href="transactions.php" class="nav-item active"><i class="fa-solid fa-money-bill-transfer"></i> Transactions</a>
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
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Transactions</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">View and manage your transaction history.</p>
            </div>
            <button class="btn btn-success" style="width: auto;" onclick="openAddTransactionModal()">
                <i class="fa-solid fa-plus"></i> Add Transaction
            </button>
        </div>

        <!-- Filters -->
        <div class="card" style="margin-bottom: 2rem;">
            <form action="transactions.php" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 1;">
                    <label for="type_filter">Type</label>
                    <select name="type" id="type_filter">
                        <option value="">All Types</option>
                        <option value="income" <?php echo $type_filter == 'income' ? 'selected' : ''; ?>>Income</option>
                        <option value="expense" <?php echo $type_filter == 'expense' ? 'selected' : ''; ?>>Expense</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 1;">
                    <label for="category_filter">Category</label>
                    <select name="category_id" id="category_filter">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo $category_filter == $c['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn" style="width: auto; padding: 0.75rem 1.5rem;">Filter</button>
                <?php if($type_filter || $category_filter): ?>
                    <a href="transactions.php" class="btn" style="width: auto; padding: 0.75rem 1.5rem; background-color: var(--border-color); color: var(--text-main);">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Transactions List -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Note</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transactions) > 0): ?>
                        <?php foreach ($transactions as $tx): ?>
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
                            <td class="action-btns">
                                <button type="button" class="action-btn delete" onclick="confirmDelete(<?php echo $tx['id']; ?>)">
                                    <i class="fa-solid fa-trash" style="pointer-events: none;"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No transactions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Add Transaction Modal (Shared UI Pattern) -->
    <div class="modal" id="txModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Transaction</h3>
                <button class="close-btn" onclick="closeAddTransactionModal()">&times;</button>
            </div>
            <form action="php/transactions.php" method="POST">
                <input type="hidden" name="action" value="add_transaction">
                <input type="hidden" name="redirect" value="../transactions.php">
                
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
                    <label for="modal_category">Category</label>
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
    <script src="js/app.js?v=1.1"></script>
</body>
</html>
