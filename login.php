<?php
require_once 'config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: index.php");
    exit;
}

$login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if(!empty($email) && !empty($password)){
        // Check if is_verified column exists; adjust query accordingly
        try {
            $colCheck = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='users' AND COLUMN_NAME='is_verified'");
            $colCheck->execute();
            $hasIsVerified = (bool)$colCheck->fetchColumn();
        } catch (Exception $e) {
            $hasIsVerified = false;
        }

        if ($hasIsVerified) {
            $sql = "SELECT id, username, email, password, is_verified FROM users WHERE email = :email";
        } else {
            $sql = "SELECT id, username, email, password FROM users WHERE email = :email";
        }
        
        if($stmt = $pdo->prepare($sql)){
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            
            if($stmt->execute()){
                if($stmt->rowCount() == 1){
                    if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        $id = $row["id"];
                        $username = $row["username"];
                        $hashed_password = $row["password"];
                        // If is_verified column present, use that value; otherwise default to verified (1)
                        $is_verified = isset($row["is_verified"]) ? $row["is_verified"] : 1;

                        if (password_verify($password, $hashed_password)){
                            if ($is_verified == 0) {
                                $login_err = "Your email address has not been verified yet. Please check your inbox for the activation link.";
                            } else {
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["username"] = $username;
                                $_SESSION["email"] = $email;

                                header("location: index.php");
                                exit;
                            }
                        } else {
                            $login_err = "Invalid password. Please try again.";
                        }
                    }
                } else{
                    $login_err = "No account found matching that email configuration.";
                }
            } else{
                echo "An internal system fault occurred. Please check configuration setup layout pipelines.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Access System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; padding: 12px 0; }
        .auth-card { border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(43,35,97,0.06); }
        .btn-auth { background-color: #2b2361; border: none; color: white; font-weight: 600; padding: 12px; transition: 0.2s; }
        .btn-auth:hover { background-color: #1d1842; color: white; }
        .text-brand { color: #ff5b37; font-weight: 700; }
        @media (min-width: 992px) {
            .auth-card { max-width: 450px; margin: 100px auto; }
        }
        @media (max-width: 991px) {
            .auth-card { margin: 20px auto; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-4">
            <div class="card auth-card p-3 p-md-4">
                <div class="card-body">
        <h2 class="text-center text-brand mb-4">Login</h2>

        <?php if(!empty($login_err)): ?>
            <div class="alert alert-danger"><?php echo $login_err; ?></div>
        <?php endif; ?>

        <form id="loginForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" required>
                <div class="invalid-feedback">Please input a valid email address.</div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Password</label>
                    <a href="forgot_password.php" class="small text-decoration-none" style="color: #ff5b37; font-weight: 500;">Forgot Password?</a>
                </div>
                <input type="password" name="password" id="password" class="form-control" required>
                <div class="invalid-feedback">Password field cannot remain empty.</div>
            </div>
            <button type="submit" class="btn btn-auth w-100 mt-2 text-uppercase">Sign In</button>
            <p class="text-center mt-3 mb-0 small">Don't have an account? <a href="register.php" style="color: #2b2361; font-weight:600;">Register here</a></p>
        </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function(e) {
    let isValid = true;
    const email = document.getElementById("email");
    const password = document.getElementById("password");

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email.value.trim())) {
        email.className = "form-control is-invalid";
        isValid = false;
    } else {
        email.className = "form-control is-valid";
    }

    if(password.value.trim() === "") {
        password.className = "form-control is-invalid";
        isValid = false;
    } else {
        password.className = "form-control is-valid";
    }

    if(!isValid) {
        e.preventDefault();
    }
});
</script>
</body>
</html>