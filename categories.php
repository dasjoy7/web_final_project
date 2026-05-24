<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Handle create category (admin only) with image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['email']) || $_SESSION['email'] !== ADMIN_EMAIL) {
        header('Location: categories.php');
        exit;
    }
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $imagePath = trim($_POST['image_path'] ?? '');

    // File upload handling (optional)
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        $maxBytes = 3 * 1024 * 1024; // 3 MB
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (in_array($mime, $allowed) && $_FILES['image']['size'] <= $maxBytes) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $dir = 'assets/catagory/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $newName = $dir . uniqid('cat_', true) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $newName)) {
                $imagePath = $newName;
            }
        }
    }

    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description, image_path) VALUES (:name, :desc, :img)");
        $stmt->execute([':name' => $name, ':desc' => $desc, ':img' => $imagePath]);
        header('Location: categories.php');
        exit;
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
    $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $cats = [];
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8"><title>Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>All Categories</h2>
        <?php if (!empty($cats)): ?>
            <div class="row g-3">
                <?php foreach ($cats as $c): ?>
                <div class="col-12 col-md-4">
                    <div class="card p-3">
                        <img src="<?php echo !empty($c['image_path'])?htmlspecialchars($c['image_path']):'assets/catagory/1.png'; ?>" class="img-fluid mb-2" alt="<?php echo htmlspecialchars($c['name']); ?>">
                        <h5><?php echo htmlspecialchars($c['name']); ?></h5>
                        <p><?php echo nl2br(htmlspecialchars($c['description'])); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No categories yet.</div>
        <?php endif; ?>

        <?php if (isset($_SESSION['email']) && $_SESSION['email'] === ADMIN_EMAIL): ?>
            <hr>
            <h3>Add Category (Admin)</h3>
            <form method="post" action="categories.php" enctype="multipart/form-data">
                <div class="mb-2">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Upload Image (optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                    <small class="text-muted">Or provide a path below</small>
                </div>
                <div class="mb-2">
                    <label class="form-label">Image path (optional)</label>
                    <input type="text" name="image_path" class="form-control" placeholder="assets/catagory/filename.png">
                </div>
                <button class="btn btn-primary" type="submit">Add Category</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
