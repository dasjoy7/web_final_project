<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$isAdmin = (isset($_SESSION['email']) && $_SESSION['email'] === ADMIN_EMAIL);

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <div class="container">
        <h2>Account</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></p>

        <?php if ($isAdmin): ?>
            <hr>
            <h4>Admin Panel</h4>
            <div class="list-group mb-4">
                <a href="categories.php" class="list-group-item list-group-item-action">Manage Categories</a>
                <a href="add_book.php" class="list-group-item list-group-item-action">Manage Books</a>
                <a href="books.php" class="list-group-item list-group-item-action">View All Products</a>
            </div>
        <?php else: ?>
            <hr>
            <h4>Purchase History</h4>
            <?php
            // Fetch orders
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC");
            $stmt->execute([':uid' => (int)$_SESSION['id']]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (empty($orders)) {
                echo '<div class="alert alert-info">No orders yet.</div>';
            } else {
                foreach ($orders as $o) {
                    echo '<div class="card mb-3 p-3">';
                    echo '<div class="d-flex justify-content-between"><div>Order #' . (int)$o['id'] . '</div><div>$ ' . number_format($o['total_amount'],2) . '</div></div>';
                    $stmt2 = $pdo->prepare("SELECT oi.*, b.title FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = :oid");
                    $stmt2->execute([':oid' => (int)$o['id']]);
                    $items = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                    echo '<ul class="mt-2">';
                    foreach ($items as $it) {
                        echo '<li>' . htmlspecialchars($it['title']) . ' x ' . (int)$it['quantity'] . ' — $' . number_format($it['price'],2) . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                }
            }
            ?>
        <?php endif; ?>
    </div>
</body>
</html>
