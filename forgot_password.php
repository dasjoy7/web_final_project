<?php
require_once 'config.php';

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$msg = ""; $msg_class = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST["email"]);

    if(!empty($email)){
        // Verify user exists
        $sql = "SELECT id, username FROM users WHERE email = :email";
        if($stmt = $pdo->prepare($sql)){
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            if($stmt->execute()){
                if($stmt->rowCount() == 1){
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    $username = $row["username"];
                    
                    // Generate a cryptographically secure token and an expiration timestamp (Valid for 30 minutes)
                    $token = bin2hex(random_bytes(32));
                    $expiry = date("Y-m-d H:i:s", strtotime("+30 minutes"));

                    // Store details in DB
                    $update_sql = "UPDATE users SET reset_token = :token, reset_expiry = :expiry WHERE email = :email";
                    if($update_stmt = $pdo->prepare($update_sql)){
                        $update_stmt->bindParam(":token", $token, PDO::PARAM_STR);
                        $update_stmt->bindParam(":expiry", $expiry, PDO::PARAM_STR);
                        $update_stmt->bindParam(":email", $email, PDO::PARAM_STR);
                        
                        if($update_stmt->execute()){
                            
                            // Send Reset Email via live Gmail SMTP setup
                            $mail = new PHPMailer(true);
                            try {
                                $mail->isSMTP();
                                $mail->Host       = 'smtp.gmail.com';
                                $mail->SMTPAuth   = true;
                                $mail->Username   = 'anamikaroyana810@gmail.com';  // Live credential integration
                                $mail->Password   = 'tccg ntbx snyf orer';         // Live App Password
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                                $mail->Port       = 465;

                                $mail->setFrom('anamikaroyana810@gmail.com', 'Bookstore Security');
                                $mail->addAddress($email, $username);

                                $resetLink = "http://localhost/bookstore/reset_password.php?token=" . $token;

                                $mail->isHTML(true);
                                $mail->Subject = '🔒 Reset Your Bookstore Account Password';
                                $mail->Body    = "<h3>Hello " . htmlspecialchars($username) . ",</h3>
                                                  <p>We received a request to change your account password. Click the button below to complete the action. This link expires in 30 minutes:</p>
                                                  <p><a href='{$resetLink}' style='background-color:#2b2361; color:white; padding:12px 20px; text-decoration:none; border-radius:4px; display:inline-block; font-weight:bold;'>Reset Password</a></p>
                                                  <p>If you did not request this, please ignore this message.</p>";

                                $mail->send();
                                $msg = "✅ A secure reset path has been sent directly to your email inbox.";
                                $msg_class = "alert-success";
                            } catch (Exception $e) {
                                $msg = "❌ Mailer processing system failed to connect. Error: {$mail->ErrorInfo}";
                                $msg_class = "alert-danger";
                            }
                        }
                    }
                } else {
                    // For security compliance, don't confirm directly if an email doesn't exist
                    $msg = "✅ If that account configuration profile matches, a reset message has been fired.";
                    $msg_class = "alert-success";
                }
            }
            unset($stmt);
        }
    }
    unset($pdo);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .auth-card { max-width: 450px; margin: 100px auto; border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(43,35,97,0.06); }
        .btn-auth { background-color: #2b2361; border: none; color: white; font-weight: 600; padding: 12px; transition: 0.2s; }
        .btn-auth:hover { background-color: #1d1842; color: white; }
        .text-brand { color: #ff5b37; font-weight: 700; }
    </style>
</head>
<body>

<div class="card auth-card p-4">
    <div class="card-body">
        <h2 class="text-center text-brand mb-2">Reset Request</h2>
        <p class="text-muted text-center small mb-4">Enter your verified registration email to recover configuration credentials.</p>

        <?php if(!empty($msg)): ?>
            <div class="alert <?php echo $msg_class; ?> small text-center"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-auth w-100 mt-2 text-uppercase">Send Reset Link</button>
            <p class="text-center mt-3 mb-0 small"><a href="login.php" style="color: #ff5b37; text-decoration:none; font-weight:600;">← Back to Login</a></p>
        </form>
    </div>
</div>
</body>
</html>