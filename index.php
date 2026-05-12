<?php
// index.php - Landing Page
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passport Seva Portal — Official Application Tracker</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛂</text></svg>">
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <span>🇮🇳</span> Official Government Portal
                </div>
                <h1 class="hero-title">
                    Track Your<br>
                    <span>Passport Application</span><br>
                    in Real Time
                </h1>
                <p class="hero-subtitle">
                    The Government of India's official Passport Seva tracking portal. Apply online, monitor your application status, and get notified at every step of the process.
                </p>
                <div class="hero-btns">
                    <a href="register.php" class="btn-gold">✍️ Apply Now</a>
                    <a href="track.php" class="btn-outline-gold">🔍 Track Application</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="num">2.4M+</div>
                        <div class="lbl">Applications</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num">98%</div>
                        <div class="lbl">Success Rate</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num">15 Days</div>
                        <div class="lbl">Avg Processing</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-passport-card">
                    <div class="passport-preview">
                        <div class="pp-title">Republic of India</div>
                        <div class="pp-main">PASSPORT</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="pp-field">
                                    <label>Applicant</label>
                                    <span>RAHUL SHARMA</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="pp-field">
                                    <label>Application No.</label>
                                    <span>PSP-2025-001234</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="pp-field">
                                    <label>Type</label>
                                    <span>Normal Passport</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="pp-field">
                                    <label>Nationality</label>
                                    <span>Indian</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="pp-field">
                                <label>Current Status</label>
                            </div>
                            <span class="status-pill status-approved">✅ Approved</span>
                        </div>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <a href="login.php" class="btn-gold d-block text-center" style="padding:11px;font-size:13px;">🔐 User Login</a>
                        </div>
                        <div class="col-6">
                            <a href="admin_login.php" class="btn-outline-gold d-block text-center" style="padding:9px;font-size:13px;color:#c8a951 !important;">⚙️ Admin Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATUS STEPS ===== -->
<section style="padding:40px 0;background:#fff;border-bottom:1px solid #e5e9f0;">
    <div class="container">
        <div class="row g-0 text-center">
            <?php
            $steps = [
                ['🖊️','Apply Online','Submit your application form with documents'],
                ['🔍','Verification','Documents checked by officials'],
                ['✅','Approval','Application approved by authority'],
                ['📦','Dispatched','Passport shipped to your address'],
            ];
            foreach ($steps as $i => $s):
            ?>
            <div class="col-6 col-md-3 py-3 px-2 <?= $i < 3 ? 'border-end' : '' ?>" style="border-color:#e5e9f0 !important;">
                <div style="font-size:28px;margin-bottom:8px;"><?= $s[0] ?></div>
                <div style="font-family:'Rajdhani',sans-serif;font-weight:700;color:var(--navy);font-size:16px;margin-bottom:4px;"><?= $s[1] ?></div>
                <div style="font-size:12px;color:var(--text-muted);"><?= $s[2] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== FEATURES SECTION ===== -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge">Our Services</div>
            <h2 class="section-title">Everything You Need for Passport Services</h2>
            <p class="section-subtitle">A complete digital platform for applying, tracking, and managing your passport application from anywhere.</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['🖥️', 'Online Application', 'Apply for your passport entirely online — normal or Tatkal — from the comfort of your home. No physical forms needed.'],
                ['📡', 'Real-time Tracking', 'Track your application\'s exact status at every stage from submission to dispatch, with live updates.'],
                ['🔒', 'Secure & Encrypted', 'Your data is protected with modern encryption, password hashing, and secure session management.'],
                ['📊', 'Personal Dashboard', 'A dedicated dashboard shows all your applications, statuses, and submission history in one place.'],
                ['⚡', 'Tatkal Services', 'Need your passport urgently? Apply under the Tatkal scheme for expedited processing.'],
                ['📱', 'Mobile Friendly', 'Access the portal from any device — smartphone, tablet, or desktop. Fully responsive design.'],
            ];
            foreach ($features as $f):
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><?= $f[0] ?></div>
                    <h5><?= $f[1] ?></h5>
                    <p><?= $f[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section style="background:linear-gradient(135deg,var(--navy),var(--royal));padding:70px 0;">
    <div class="container text-center">
        <h2 style="font-family:'Rajdhani',sans-serif;font-size:38px;font-weight:700;color:#fff;margin-bottom:14px;">
            Ready to Apply for Your Passport?
        </h2>
        <p style="color:rgba(255,255,255,0.7);margin-bottom:32px;font-size:16px;">
            Create your account in minutes and start your passport application today.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="register.php" class="btn-gold">✍️ Register Now — It's Free</a>
            <a href="track.php" class="btn-outline-gold">🔍 Track Existing Application</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
