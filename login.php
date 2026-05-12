<?php
// login.php - User Login
session_start();
require_once 'db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Fetch user by email
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email']= $user['email'];

                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid password. Please try again.';
            }
        } else {
            $error = 'No account found with that email address.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">🛂</div>
        <div class="auth-title">Applicant Login</div>
        <div class="auth-subtitle">Sign in to access your passport dashboard</div>

        <?php if ($error): ?>
            <div class="alert-gov error auto-dismiss">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Demo hint box -->
        <div style="background:#f0f4f8;border:1px solid #d1dbe8;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:12px;color:var(--text-muted);">
            💡 <strong>New here?</strong> <a href="register.php" style="color:var(--royal);">Register first</a> to create your account.
        </div>

        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                    placeholder="your@email.com" required
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <div class="invalid-feedback">Please enter your email address.</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Your password" required>
                <div class="invalid-feedback">Please enter your password.</div>
            </div>

            <button type="submit" class="btn-primary-gov">🔐 Sign In</button>
        </form>

        <div style="text-align:center;margin-top:20px;font-size:13px;color:var(--text-muted);">
            Don't have an account? <a href="register.php" style="color:var(--royal);font-weight:600;">Register now</a>
        </div>
        <div style="text-align:center;margin-top:8px;">
            <a href="admin_login.php" style="font-size:12px;color:var(--text-muted);">⚙️ Admin Login</a>
            &nbsp;|&nbsp;
            <a href="index.php" style="font-size:12px;color:var(--text-muted);">← Back to Home</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
