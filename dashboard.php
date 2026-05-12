<?php
// dashboard.php - User Dashboard
session_start();
require_once 'db.php';

// Auth guard
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id   = (int)$_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['user_name']);
$initials  = strtoupper(substr($_SESSION['user_name'], 0, 1));

$error   = '';
$success = '';

// ===== HANDLE APPLICATION SUBMISSION =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_application'])) {
    $full_name    = trim(mysqli_real_escape_string($conn, $_POST['full_name'] ?? ''));
    $dob          = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $gender       = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $phone        = trim(mysqli_real_escape_string($conn, $_POST['phone'] ?? ''));
    $email        = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $address      = trim(mysqli_real_escape_string($conn, $_POST['address'] ?? ''));
    $passport_type= mysqli_real_escape_string($conn, $_POST['passport_type'] ?? '');
    $nationality  = trim(mysqli_real_escape_string($conn, $_POST['nationality'] ?? ''));
    $aadhar       = trim(mysqli_real_escape_string($conn, $_POST['aadhar_number'] ?? ''));

    // Basic validation
    if (empty($full_name) || empty($dob) || empty($gender) || empty($phone) ||
        empty($email) || empty($address) || empty($passport_type) || empty($nationality) || empty($aadhar)) {
        $error = 'All fields are required. Please fill in the complete form.';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = 'Phone number must be exactly 10 digits.';
    } elseif (!preg_match('/^[0-9]{12}$/', $aadhar)) {
        $error = 'Aadhar number must be exactly 12 digits.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Generate unique application number: PSP-YYYY-XXXXXX
        $app_num = 'PSP-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

        $insert = mysqli_query($conn,
            "INSERT INTO applications
             (user_id, application_number, full_name, dob, gender, phone, email, address, passport_type, nationality, aadhar_number, status)
             VALUES
             ($user_id, '$app_num', '$full_name', '$dob', '$gender', '$phone', '$email', '$address', '$passport_type', '$nationality', '$aadhar', 'Submitted')"
        );

        if ($insert) {
            $success = "Application submitted successfully! Your Application Number is: <strong>$app_num</strong> — Please save this for tracking.";
        } else {
            $error = 'Submission failed. Please try again.';
        }
    }
}

// ===== FETCH USER'S APPLICATIONS =====
$apps_result = mysqli_query($conn,
    "SELECT * FROM applications WHERE user_id = $user_id ORDER BY submitted_at DESC"
);
$apps = [];
while ($row = mysqli_fetch_assoc($apps_result)) {
    $apps[] = $row;
}

// ===== STATS =====
$total      = count($apps);
$submitted  = count(array_filter($apps, fn($a) => $a['status'] === 'Submitted'));
$approved   = count(array_filter($apps, fn($a) => $a['status'] === 'Approved'));
$dispatched = count(array_filter($apps, fn($a) => $a['status'] === 'Passport Dispatched'));

// Status badge helper
function statusBadge($status) {
    $map = [
        'Submitted'          => 'status-submitted',
        'Under Verification' => 'status-verification',
        'Approved'           => 'status-approved',
        'Passport Dispatched'=> 'status-dispatched',
        'Rejected'           => 'status-rejected',
    ];
    $icon = [
        'Submitted'=>'📋','Under Verification'=>'🔍','Approved'=>'✅',
        'Passport Dispatched'=>'📦','Rejected'=>'❌'
    ];
    $cls = $map[$status] ?? 'status-submitted';
    $ico = $icon[$status] ?? '📋';
    return "<span class='status-pill $cls'>$ico " . htmlspecialchars($status) . "</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard-wrapper">

    <!-- ===== SIDEBAR ===== -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <div style="font-size:24px;margin-bottom:6px;">🛂</div>
            <div class="brand-name">Passport Seva</div>
            <div class="brand-sub">Applicant Portal</div>
        </div>
        <div class="sidebar-nav">
            <div class="sidebar-label">Navigation</div>
            <a href="dashboard.php" class="sidebar-link active">
                <span class="icon">🏠</span> Dashboard
            </a>
            <a href="dashboard.php#apply" class="sidebar-link">
                <span class="icon">✍️</span> New Application
            </a>
            <a href="track.php" class="sidebar-link">
                <span class="icon">🔍</span> Track Application
            </a>

            <div class="sidebar-label" style="margin-top:16px;">Account</div>
            <a href="index.php" class="sidebar-link">
                <span class="icon">🌐</span> Home Page
            </a>
            <a href="logout.php" class="sidebar-link" style="color:rgba(239,68,68,0.8);">
                <span class="icon">🚪</span> Logout
            </a>
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar"><?= $initials ?></div>
                <div>
                    <div style="font-family:'Rajdhani',sans-serif;font-size:13px;color:#fff;font-weight:600;"><?= $user_name ?></div>
                    <div style="font-size:10px;color:rgba(255,255,255,0.4);">Applicant</div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button id="sidebarToggle" class="d-lg-none btn btn-sm" style="background:var(--light-bg);">☰</button>
                <div class="topbar-title">My Dashboard</div>
            </div>
            <div class="topbar-user">
                <div style="text-align:right;display:none;display:block;">
                    <div style="font-size:12px;color:var(--text-muted);">Welcome back,</div>
                    <div style="font-family:'Rajdhani',sans-serif;font-weight:700;color:var(--navy);font-size:15px;"><?= $user_name ?></div>
                </div>
                <div class="user-avatar"><?= $initials ?></div>
                <a href="logout.php" style="color:var(--red);font-size:12px;text-decoration:none;font-weight:600;">Logout</a>
            </div>
        </div>

        <div class="page-content">

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h4>Welcome back, <?= $user_name ?>! 👋</h4>
                <p>You have <?= $total ?> application<?= $total !== 1 ? 's' : '' ?> on record. Track them below or submit a new one.</p>
                <?php if ($total > 0): ?>
                    <span class="app-num">📋 <?= $total ?> Total Application<?= $total !== 1 ? 's' : '' ?></span>
                <?php endif; ?>
            </div>

            <!-- Alerts -->
            <?php if ($success): ?>
                <div class="alert-gov success auto-dismiss">✅ <?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert-gov error auto-dismiss">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon blue">📋</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $total ?>"><?= $total ?></div>
                            <div class="lbl">Total</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon gold">📤</div>
                        <div class="stat-info">
                            <div class="num"><?= $submitted ?></div>
                            <div class="lbl">Submitted</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon green">✅</div>
                        <div class="stat-info">
                            <div class="num"><?= $approved ?></div>
                            <div class="lbl">Approved</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon royal">📦</div>
                        <div class="stat-info">
                            <div class="num"><?= $dispatched ?></div>
                            <div class="lbl">Dispatched</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- APPLICATION FORM -->
            <div class="card-section" id="apply">
                <div class="section-header">
                    <h5>✍️ New Passport Application</h5>
                </div>
                <div class="section-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <input type="hidden" name="submit_application" value="1">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Full Name (as in Aadhar) *</label>
                                <input type="text" name="full_name" class="form-control" required
                                    placeholder="e.g. Rahul Kumar Sharma"
                                    value="<?= htmlspecialchars($_POST['full_name'] ?? $user_name) ?>">
                                <div class="invalid-feedback">Full name is required.</div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Date of Birth *</label>
                                <input type="date" name="dob" class="form-control" required
                                    max="<?= date('Y-m-d', strtotime('-5 years')) ?>"
                                    value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
                                <div class="invalid-feedback">Date of birth is required.</div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Gender *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <option value="Male" <?= ($_POST['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($_POST['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= ($_POST['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                                <div class="invalid-feedback">Please select gender.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" required
                                    pattern="[0-9]{10}" maxlength="10"
                                    placeholder="10-digit mobile number"
                                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                <div class="invalid-feedback">Enter a valid 10-digit phone number.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" required
                                    placeholder="your@email.com"
                                    value="<?= htmlspecialchars($_POST['email'] ?? $_SESSION['user_email'] ?? '') ?>">
                                <div class="invalid-feedback">Enter a valid email address.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Full Address *</label>
                                <textarea name="address" class="form-control" rows="3" required
                                    placeholder="House No., Street, City, State, PIN Code"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                                <div class="invalid-feedback">Address is required.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Passport Type *</label>
                                <select name="passport_type" class="form-select" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="Normal" <?= ($_POST['passport_type'] ?? '') === 'Normal' ? 'selected' : '' ?>>Normal (15–30 days)</option>
                                    <option value="Tatkal" <?= ($_POST['passport_type'] ?? '') === 'Tatkal' ? 'selected' : '' ?>>Tatkal (1–3 days)</option>
                                </select>
                                <div class="invalid-feedback">Please select passport type.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Nationality *</label>
                                <input type="text" name="nationality" class="form-control" required
                                    placeholder="e.g. Indian"
                                    value="<?= htmlspecialchars($_POST['nationality'] ?? 'Indian') ?>">
                                <div class="invalid-feedback">Nationality is required.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Aadhar Number *</label>
                                <input type="text" name="aadhar_number" class="form-control" required
                                    pattern="[0-9]{12}" maxlength="12"
                                    placeholder="12-digit Aadhar number"
                                    value="<?= htmlspecialchars($_POST['aadhar_number'] ?? '') ?>">
                                <div class="invalid-feedback">Enter valid 12-digit Aadhar number.</div>
                            </div>

                            <div class="col-12">
                                <div style="background:#f0f4f8;border:1px solid #d1dbe8;border-radius:8px;padding:14px 18px;font-size:13px;color:var(--text-muted);margin-bottom:8px;">
                                    ℹ️ By submitting this form, you confirm that all information provided is accurate and matches your official documents. Providing false information is a punishable offence.
                                </div>
                                <button type="submit" class="btn-primary-gov" style="max-width:280px;">
                                    📤 Submit Application
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PREVIOUS APPLICATIONS TABLE -->
            <div class="card-section" id="history">
                <div class="section-header">
                    <h5>📋 My Applications</h5>
                </div>
                <?php if (empty($apps)): ?>
                    <div class="section-body">
                        <div style="text-align:center;padding:40px;color:var(--text-muted);">
                            <div style="font-size:48px;margin-bottom:14px;">📭</div>
                            <div style="font-size:16px;font-weight:600;margin-bottom:6px;">No Applications Yet</div>
                            <div style="font-size:13px;">Fill in the form above to submit your first passport application.</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="table table-hover" style="margin:0;font-size:13px;">
                            <thead>
                                <tr style="background:var(--navy);">
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">#</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Application No.</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Name</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Type</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Status</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Submitted</th>
                                    <th style="padding:14px 16px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;">Track</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($apps as $i => $app): ?>
                                <tr style="border-bottom:1px solid var(--border);">
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;color:var(--text-muted);"><?= $i + 1 ?></td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;">
                                        <code style="background:#f0f4f8;padding:3px 8px;border-radius:6px;font-size:12px;color:var(--navy);">
                                            <?= htmlspecialchars($app['application_number']) ?>
                                        </code>
                                    </td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;font-weight:600;"><?= htmlspecialchars($app['full_name']) ?></td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;">
                                        <span style="background:<?= $app['passport_type']==='Tatkal' ? '#fff3cd' : '#f0f4f8' ?>;color:<?= $app['passport_type']==='Tatkal' ? '#856404' : 'var(--navy)' ?>;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                            <?= htmlspecialchars($app['passport_type']) ?>
                                        </span>
                                    </td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;"><?= statusBadge($app['status']) ?></td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;color:var(--text-muted);font-size:12px;"><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                                    <td style="padding:13px 16px;vertical-align:middle;border:none;">
                                        <a href="track.php?app_num=<?= urlencode($app['application_number']) ?>"
                                           style="font-size:12px;color:var(--royal);font-weight:600;text-decoration:none;">🔍 Track</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div><!-- /page-content -->
    </div><!-- /main-content -->
</div><!-- /dashboard-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
