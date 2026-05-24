<?php
require_once 'config.php';

$msg = ""; $msg_class = ""; $show_form = false;
$token = isset($_GET["token"]) ? trim($_GET["token"]) : "";

if(!empty($token)){
    // Validate token configuration matches and link is not expired
    $sql = "SELECT id FROM users WHERE reset_token = :token AND reset_expiry > NOW()";
    if($stmt = $pdo->prepare($sql)){
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        if($stmt->execute()){
            if($stmt->rowCount() == 1){
                $show_form = true;
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $user_id = $row["id"];
            } else {
                $msg = "❌ The password reset link is invalid or has expired. Please request a new one.";
                $msg_class = "alert-danger";
            }
        }
    }
} else {
    $msg = "❌ Missing secure validation token parameter pathway.";
    $msg_class = "alert-danger";
}

// Handle the modification update submission
if($_SERVER["REQUEST_METHOD"] == "POST" && $show_form){
    $new_password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);
    $user_id = $_POST["user_id"];

    if(strlen($new_password) < 6){
        $msg = "❌ Password must be at least 6 characters long.";
        $msg_class = "alert-danger";
    } elseif($new_password !== $confirm_password){
        $msg = "❌ Passwords do not match.";
        $msg_class = "alert-danger";
    } else {
        // Update password and completely invalidate the consumed token
        $update_sql = "UPDATE users SET password = :password, reset_token = NULL, reset_expiry = NULL WHERE id = :id";
        if($update_stmt = $pdo->prepare($update_sql)){
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt->bindParam(":password", $hashed_password, PDO::PARAM_STR);
            $update_stmt->bindParam(":id", $user_id, PDO::PARAM_INT);
            
            if($update_stmt->execute()){
                $msg = "✅ Password updated successfully! Redirecting you to login...";
                $msg_class = "alert-success";
                $show_form = false; // Close form display block
                header("refresh:3;url=login.php");
            } else {
                $msg = "❌ System execution error. Try again later.";
                $msg_class = "alert-danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .auth-card { max-width: 450px; margin: 100px auto; border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(43,35,97,0.06); }
        .btn-auth { background-color: #ff5b37; border: none; color: white; font-weight: 600; padding: 12px; transition: 0.2s; }
        .btn-auth:hover { background-color: #e04a27; color: white; }
        .text-brand { color: #2b2361; font-weight: 700; }
    </style>
</head>
<body>

<div class="card auth-card p-4">
    <div class="card-body">
        <h2 class="text-center text-brand mb-4">New Password</h2>

        <?php if(!empty($msg)): ?>
            <div class="alert <?php echo $msg_class; ?> small text-center"><?php echo $msg; ?></div>
        <?php endif; ?>

        <?php if($show_form): ?>
            <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-auth w-100 mt-2 text-uppercase">Update Password</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>