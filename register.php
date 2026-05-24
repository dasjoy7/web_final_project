<?php
require_once 'config.php';

// Start session if not already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// No email verification: remove PHPMailer usage

// Redirect user to dashboard if they are already logged in
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: index.php");
    exit;
}

$username_err = $email_err = "";
$success_msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // 1. Validate Username uniqueness via Prepared Queries
    if(!empty($username)){
        $sql = "SELECT id FROM users WHERE username = :username";
        if($stmt = $pdo->prepare($sql)){
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            if($stmt->execute()){
                if($stmt->rowCount() == 1){
                    $username_err = "This username is already taken.";
                }
            }
            unset($stmt);
        }
    }

    // 2. Validate Email uniqueness via Prepared Queries
    if(!empty($email)){
        $sql = "SELECT id FROM users WHERE email = :email";
        if($stmt = $pdo->prepare($sql)){
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            if($stmt->execute()){
                if($stmt->rowCount() == 1){
                    $email_err = "This email is already registered.";
                }
            }
            unset($stmt);
        }
    }

    // Check errors clear before processing insert logic tracking
    if (empty($username_err) && empty($email_err)) {
        // Secure Password Hashing via native bcrypt algorithms
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Detect whether `is_verified` column exists; if so, set to 1 on insert
        try {
            $colCheck = $pdo->prepare("SELECT COUNT(*) AS c FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'is_verified'");
            $colCheck->execute();
            $hasIsVerified = (bool)$colCheck->fetchColumn();
        } catch (Exception $e) {
            $hasIsVerified = false;
        }

        if ($hasIsVerified) {
            $sql = "INSERT INTO users (username, email, password, is_verified) VALUES (:username, :email, :password, 1)";
        } else {
            $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        }

        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":password", $hashed_password, PDO::PARAM_STR);

            if ($stmt->execute()) {
                $success_msg = "Registration successful! You can now log in.";
            } else {
                echo "Something went wrong. Please try again later.";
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
    <title>Join Us - Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; padding: 12px 0; }
        .auth-card { border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(43,35,97,0.06); }
        .btn-auth { background-color: #ff5b37; border: none; color: white; font-weight: 600; padding: 12px; transition: 0.2s; }
        .btn-auth:hover { background-color: #e04a27; color: white; }
        .text-brand { color: #2b2361; font-weight: 700; }
        @media (min-width: 992px) {
            .auth-card { max-width: 450px; margin: 80px auto; }
        }
        @media (max-width: 991px) {
            .auth-card { margin: 20px auto; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card auth-card p-3 p-md-4">
                <div class="card-body">
        <h2 class="text-center text-brand mb-4">Create Account</h2>
        
        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Username</label>
                <input type="text" name="username" id="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                <div class="invalid-feedback" id="usernameFeedback"><?php echo $username_err; ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                <div class="invalid-feedback" id="emailFeedback"><?php echo $email_err; ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
                <div class="invalid-feedback" id="passwordFeedback">Password must be at least 6 characters long.</div>
            </div>
            <button type="submit" class="btn btn-auth w-100 mt-2 text-uppercase">Register</button>
            <p class="text-center mt-3 mb-0 small">Already have an account? <a href="login.php" style="color: #ff5b37;">Login here</a></p>
        </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("registerForm").addEventListener("submit", function(e) {
    let isValid = true;
    const username = document.getElementById("username");
    const email = document.getElementById("email");
    const password = document.getElementById("password");

    // Client-side Username Validation
    if(username.value.trim().length < 3) {
        username.classList.add("is-invalid");
        document.getElementById("usernameFeedback").innerText = "Username must be at least 3 characters long.";
        isValid = false;
    } else {
        username.classList.remove("is-invalid");
    }

    // Client-side Email validation tracking
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email.value.trim())) {
        email.classList.add("is-invalid");
        document.getElementById("emailFeedback").innerText = "Please enter a valid email address.";
        isValid = false;
    } else {
        email.classList.remove("is-invalid");
    }

    // Client-side Password checks
    if(password.value.length < 6) {
        password.classList.add("is-invalid");
        isValid = false;
    } else {
        password.classList.remove("is-invalid");
    }

    if(!isValid) {
        e.preventDefault();
    }
});
</script>
</body>
</html>