<?php
// php/transactions.php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getCategories($pdo, $type = null) {
    if ($type) {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE type = ?");
        $stmt->execute([$type]);
    } else {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    }
    return $stmt->fetchAll();
}

function getDashboardStats($pdo, $user_id, $month, $year) {
    // Total Income
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'income' AND MONTH(date) = ? AND YEAR(date) = ?");
    $stmt->execute([$user_id, $month, $year]);
    $income = $stmt->fetch()['total'] ?? 0;

    // Total Expense
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' AND MONTH(date) = ? AND YEAR(date) = ?");
    $stmt->execute([$user_id, $month, $year]);
    $expense = $stmt->fetch()['total'] ?? 0;

    return [
        'income' => (float)$income,
        'expense' => (float)$expense,
        'balance' => (float)($income - $expense)
    ];
}

function getRecentTransactions($pdo, $user_id, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as category_name
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.date DESC, t.id DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Handler for adding transaction via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_transaction') {
    if (!isset($_SESSION['user_id'])) {
        die("Unauthorized");
    }
    
    $user_id = $_SESSION['user_id'];
    $type = $_POST['type'] ?? '';
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $category_id = filter_var($_POST['category_id'], FILTER_VALIDATE_INT);
    $date = $_POST['date'] ?? date('Y-m-d');
    $note = htmlspecialchars($_POST['note'] ?? '');
    
    $redirect = $_POST['redirect'] ?? '../dashboard.php';
    
    if ($amount && $category_id && in_array($type, ['income', 'expense'])) {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, category_id, amount, type, date, note) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $category_id, $amount, $type, $date, $note]);
    }
    header("Location: $redirect");
    exit;
}

// Handler for deleting transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_transaction') {
    if (!isset($_SESSION['user_id'])) {
        die("Unauthorized");
    }
    $user_id = $_SESSION['user_id'];
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $redirect = $_POST['redirect'] ?? '../transactions.php';
    
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
    }
    header("Location: $redirect");
    exit;
}
?>
