<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$blog = null;
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8"><title>Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <?php if ($blog): ?>
            <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
            <?php if (!empty($blog['image_path'])): ?>
                <img src="<?php echo htmlspecialchars($blog['image_path']); ?>" class="img-fluid mb-3">
            <?php endif; ?>
            <p><?php echo nl2br(htmlspecialchars($blog['content'])); ?></p>
            <a href="index.php#blogs" class="btn btn-secondary">Back to Blogs</a>
        <?php else: ?>
            <div class="alert alert-warning">Blog post not found.</div>
        <?php endif; ?>
    </div>
</body>
</html>
