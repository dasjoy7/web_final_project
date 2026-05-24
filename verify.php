<?php
require_once 'config.php';

// Start session if not already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if (isset($_GET['token']) && !empty(trim($_GET['token']))) {
    $token = trim($_GET['token']);

    // Search for a user matching this token string execution model
    $sql = "SELECT id, is_verified FROM users WHERE verification_token = :token LIMIT 1";
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        if ($stmt->execute()) {
            if ($stmt->rowCount() == 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($row['is_verified'] == 0) {
                    // Token matches context sequence and account state is raw unverified -> execute activation
                    $update_sql = "UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = :id";
                    if ($update_stmt = $pdo->prepare($update_sql)) {
                        $update_stmt->bindParam(":id", $row['id'], PDO::PARAM_INT);
                        if ($update_stmt->execute()) {
                            $message = "<div class='alert alert-success py-3 fs-6'>✅ Your email has been verified successfully! Redirecting you to login...</div>";
                            // Graceful direct script transition routing handle
                            header("refresh:3;url=login.php");
                        } else {
                            $message = "<div class='alert alert-danger py-3 fs-6'>❌ Internal pipeline mutation update error.</div>";
                        }
                        unset($update_stmt);
                    }
                } else {
                    $message = "<div class='alert alert-info py-3 fs-6'>ℹ️ This account has already been verified. Proceed to <a href='login.php' class='alert-link'>Login</a>.</div>";
                }
            } else {
                $message = "<div class='alert alert-danger py-3 fs-6'>❌ Invalid validation token or account does not exist.</div>";
            }
        }
        unset($stmt);
    }
    unset($pdo);
} else {
    $message = "<div class='alert alert-warning py-3 fs-6'>⚠️ No token parameters provided inside secure routing scope.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Activation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .auth-card { max-width: 450px; margin: 120px auto; border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(43,35,97,0.06); }
        .text-brand { color: #2b2361; font-weight: 700; }
        .btn-auth { background-color: #2b2361; border: none; color: white; font-weight: 600; padding: 10px 20px; transition: 0.2s; text-decoration: none; border-radius: 6px; display: inline-block; }
        .btn-auth:hover { background-color: #1d1842; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card auth-card p-4 text-center">
            <div class="card-body">
                <h3 class="mb-4 text-brand">Email Verification</h3>
                
                <div class="mb-4">
                    <?php echo $message; ?>
                </div>
                
                <a href="login.php" class="btn-auth text-uppercase">Go To Login</a>
            </div>
        </div>
    </div>
</body>
</html>