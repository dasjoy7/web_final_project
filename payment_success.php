<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = null;
if ($order_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id AND user_id = :uid LIMIT 1");
    $stmt->execute([':id' => $order_id, ':uid' => (int)$_SESSION['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8"><title>Payment Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <?php if ($order): ?>
            <div class="card p-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:72px;height:72px;border-radius:12px;background:#e9f7ef;display:flex;align-items:center;justify-content:center;color:#198754;font-size:28px;">✓</div>
                    <div>
                        <h3 class="mb-0">Payment Successful</h3>
                        <small class="text-muted">Order #<?php echo (int)$order['id']; ?> — Amount: $ <?php echo number_format($order['total_amount'],2); ?></small>
                    </div>
                </div>
                <hr>
                <p>Your purchase was successful. A confirmation has been recorded.</p>
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                <a href="account.php" class="btn btn-outline-secondary">View Orders</a>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Order not found.</div>
        <?php endif; ?>
    </div>
</body>
</html>
