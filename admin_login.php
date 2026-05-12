<?php
// admin_login.php - Admin Login
session_start();
require_once 'db.php';

// Redirect if admin already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // Fetch admin by username
        $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");

        if ($result && mysqli_num_rows($result) === 1) {
            $admin = mysqli_fetch_assoc($result);

            // Verify password
            if ($password === $admin['password']) {
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                header('Location: admin_dashboard.php');
                exit();
            } else {
                $error = 'Invalid password.';
            }
        } else {
            $error = 'Admin account not found.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper" style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);">
    <div class="auth-card">
        <div class="auth-logo" style="background:linear-gradient(135deg,#c8a951,#ff8c00);">⚙️</div>
        <div class="auth-title">Admin Portal</div>
        <div class="auth-subtitle">Restricted access — Authorized personnel only</div>

        <?php if ($error): ?>
            <div class="alert-gov error auto-dismiss">🔐 <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Demo credentials hint -->
        <div style="background:#fff8e6;border:1px solid #e6c96a;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:12px;color:#856404;">
            🔑 <strong>Demo Credentials:</strong> Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code>
        </div>

        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required
                    placeholder="Admin username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                <div class="invalid-feedback">Username is required.</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required
                    placeholder="Admin password">
                <div class="invalid-feedback">Password is required.</div>
            </div>

            <button type="submit" class="btn-primary-gov" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);">
                🔐 Admin Sign In
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;">
            <a href="index.php" style="font-size:12px;color:var(--text-muted);">← Back to Public Portal</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
