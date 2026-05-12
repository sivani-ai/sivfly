<?php
// navbar.php - Global Navigation Bar
// Include at top of public-facing pages
?>
<nav class="gov-navbar navbar navbar-expand-lg">
    <div class="top-bar w-100">
        <div class="container d-flex justify-content-between">
            <span>🇮🇳 Government of India — Ministry of External Affairs</span>
            <span>Passport Seva Program</span>
        </div>
    </div>
    <div class="container py-1">
        <a class="navbar-brand" href="index.php">
            <div class="brand-icon">🛂</div>
            <div class="brand-text">
                <div class="title">PASSPORT SEVA</div>
                <div class="subtitle">Application Tracker Portal</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            style="color:rgba(255,255,255,0.7);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="track.php">Track Application</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn-nav-register" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
