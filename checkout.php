<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['id'];

// Amount comes from cart page; validate
$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0.00;
if ($amount <= 0) {
    header('Location: cart.php');
    exit;
}

// Create an order and move cart items into order_items (simulated payment)
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (:uid, :amt, 'paid')");
    $stmt->execute([':uid' => $user_id, ':amt' => $amount]);
    $order_id = $pdo->lastInsertId();

    $cartStmt = $pdo->prepare("SELECT c.quantity, b.id AS book_id, b.price FROM carts c JOIN books b ON c.book_id = b.id WHERE c.user_id = :uid");
    $cartStmt->execute([':uid' => $user_id]);
    $cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);

    $insertItem = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (:oid, :bid, :qty, :price)");
    foreach ($cartItems as $ci) {
        $insertItem->execute([':oid' => $order_id, ':bid' => $ci['book_id'], ':qty' => $ci['quantity'], ':price' => $ci['price']]);
    }

    // Clear user's cart
    $del = $pdo->prepare("DELETE FROM carts WHERE user_id = :uid");
    $del->execute([':uid' => $user_id]);

    $pdo->commit();
    // Redirect to a dummy payment success page with order id
    header('Location: payment_success.php?order_id=' . (int)$order_id);
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    header('Location: cart.php');
    exit;
}

?>
