<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['email']) || $_SESSION['email'] !== ADMIN_EMAIL) {
    header('Location: index.php');
    exit;
}

// handle POST create with optional image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = (int)($_POST['category_id'] ?? 0);
    $imagePath = trim($_POST['image_path'] ?? '');

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        $maxBytes = 3 * 1024 * 1024; // 3 MB
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (in_array($mime, $allowed) && $_FILES['image']['size'] <= $maxBytes) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $dir = 'assets/books/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $newName = $dir . uniqid('book_', true) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $newName)) {
                $imagePath = $newName;
            }
        }
    }

    if ($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO books (category_id, title, author, price, image_path) VALUES (:cat, :title, :author, :price, :img)");
        $stmt->execute([':cat'=>$category, ':title'=>$title, ':author'=>$author, ':price'=>$price, ':img'=>$imagePath]);
        header('Location: add_book.php');
        exit;
    }
}

$cats = $pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$books = $pdo->query("SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <div class="container">
        <h2>Manage Books (Admin)</h2>
        <form method="post" action="add_book.php" class="mb-4" enctype="multipart/form-data">
            <div class="row g-2">
                <div class="col-md-4"><input name="title" placeholder="Title" class="form-control" required></div>
                <div class="col-md-3"><input name="author" placeholder="Author" class="form-control"></div>
                <div class="col-md-2"><input name="price" placeholder="Price" class="form-control" type="number" step="0.01"></div>
                <div class="col-md-3">
                    <select name="category_id" class="form-control">
                        <option value="0">Uncategorized</option>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 mt-2">
                    <input type="file" name="image" accept="image/*" class="form-control">
                    <small class="text-muted">Or provide a path below</small>
                </div>
                <div class="col-12 mt-2"><input name="image_path" placeholder="Image path (optional)" class="form-control"></div>
                <div class="col-12 text-end mt-2"><button class="btn btn-primary">Add Book</button></div>
            </div>
        </form>

        <h4>Existing Books</h4>
        <table class="table">
            <thead><tr><th>Title</th><th>Category</th><th>Price</th></tr></thead>
            <tbody>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td><?php echo htmlspecialchars($b['title']); ?></td>
                    <td><?php echo htmlspecialchars($b['category_name']); ?></td>
                    <td>$ <?php echo number_format($b['price'],2); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
