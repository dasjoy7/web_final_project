<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['id'];
$book_id = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;

if ($book_id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    // If item exists in cart, increment quantity
    $sql = "SELECT id, quantity FROM carts WHERE user_id = :uid AND book_id = :bid LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $user_id, ':bid' => $book_id]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $newQty = (int)$row['quantity'] + 1;
        $update = $pdo->prepare("UPDATE carts SET quantity = :q WHERE id = :id");
        $update->execute([':q' => $newQty, ':id' => $row['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO carts (user_id, book_id, quantity) VALUES (:uid, :bid, 1)");
        $insert->execute([':uid' => $user_id, ':bid' => $book_id]);
    }
} catch (Exception $e) {
    // ignore errors for now
}

header('Location: cart.php');
exit;

?>
