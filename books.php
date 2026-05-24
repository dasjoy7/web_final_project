<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

try {
    $stmt = $pdo->query("SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.created_at DESC");
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $books = [];
}

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>All Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <div class="container">
        <h2>All Books</h2>
        <div class="row g-3">
            <?php if (empty($books)): ?>
                <div class="col-12"><div class="alert alert-info">No books available.</div></div>
            <?php else: foreach ($books as $b): ?>
                <div class="col-12 col-md-3">
                    <div class="card p-2">
                        <img src="<?php echo !empty($b['image_path'])?htmlspecialchars($b['image_path']):'assets/books/1.png'; ?>" class="img-fluid mb-2" alt="<?php echo htmlspecialchars($b['title']); ?>">
                        <h5><?php echo htmlspecialchars($b['title']); ?></h5>
                        <p class="mb-1 small text-muted"><?php echo htmlspecialchars($b['author']); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>$ <?php echo number_format($b['price'],2); ?></strong>
                            <form method="post" action="add_to_cart.php">
                                <input type="hidden" name="book_id" value="<?php echo (int)$b['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</body>
</html>
