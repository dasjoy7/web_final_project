<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['id'];

// Fetch cart items
$items = [];
$total = 0.00;
try {
    $sql = "SELECT c.id AS cart_id, c.quantity, b.* FROM carts c JOIN books b ON c.book_id = b.id WHERE c.user_id = :uid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $user_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($items as $it) {
        $total += $it['quantity'] * $it['price'];
    }
} catch (Exception $e) {
    $items = [];
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8"><title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>Your Cart</h2>
        <?php if (empty($items)): ?>
            <div class="alert alert-info">Your cart is empty.</div>
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr><th>Book</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($it['title']); ?></td>
                        <td>$ <?php echo number_format($it['price'],2); ?></td>
                        <td><?php echo (int)$it['quantity']; ?></td>
                        <td>$ <?php echo number_format($it['quantity'] * $it['price'],2); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="d-flex justify-content-between align-items-center">
                <div><strong>Total:</strong> $ <?php echo number_format($total,2); ?></div>
                <div>
                    <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                    <form action="checkout.php" method="post" style="display:inline-block;">
                        <input type="hidden" name="amount" value="<?php echo htmlspecialchars($total); ?>">
                        <button type="submit" class="btn btn-success">Checkout</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
