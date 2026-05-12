<?php
// register.php - User Registration
session_start();
require_once 'db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $full_name = trim(mysqli_real_escape_string($conn, $_POST['full_name'] ?? ''));
    $email     = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // Validate
    if (empty($full_name)) $errors[] = 'Full name is required.';
    if (strlen($full_name) < 3) $errors[] = 'Full name must be at least 3 characters.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check email uniqueness
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $errors[] = 'This email address is already registered. Please login.';
        } else {
            // Hash password and insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed')");

            if ($insert) {
                $success = 'Registration successful! You can now <a href="login.php">login here</a>.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">🛂</div>
        <div class="auth-title">Create Account</div>
        <div class="auth-subtitle">Register to apply for your passport online</div>

        <!-- Alerts -->
        <?php if ($success): ?>
            <div class="alert-gov success auto-dismiss">✅ <?= $success ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert-gov error">
                <div><strong>⚠️ Please fix the following:</strong>
                    <ul class="mb-0 mt-1" style="padding-left:18px;">
                        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control"
                    placeholder="Enter your full name" required minlength="3"
                    value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                <div class="invalid-feedback">Please enter your full name (at least 3 characters).</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                    placeholder="your@email.com" required
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Minimum 8 characters" required minlength="8">
                <div class="invalid-feedback">Password must be at least 8 characters.</div>
                <!-- Strength bar -->
                <div style="margin-top:8px;">
                    <div style="height:4px;background:#e5e9f0;border-radius:4px;overflow:hidden;">
                        <div id="strength-bar" style="height:100%;width:0;border-radius:4px;transition:all 0.3s;"></div>
                    </div>
                    <small id="strength-text" style="font-size:11px;font-weight:600;"></small>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                    placeholder="Re-enter your password" required>
                <div class="invalid-feedback">Passwords do not match.</div>
            </div>

            <button type="submit" class="btn-primary-gov">✍️ Create My Account</button>
        </form>

        <div style="text-align:center;margin-top:20px;font-size:13px;color:var(--text-muted);">
            Already have an account? <a href="login.php" style="color:var(--royal);font-weight:600;">Login here</a>
        </div>
        <div style="text-align:center;margin-top:8px;">
            <a href="index.php" style="font-size:12px;color:var(--text-muted);">← Back to Home</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
