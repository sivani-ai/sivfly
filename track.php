<?php
// track.php - Public Application Tracking Page
session_start();
require_once 'db.php';

$result_data = null;
$not_found   = false;
$searched    = false;

// Pre-fill from URL param (e.g. from dashboard link)
$prefill = htmlspecialchars($_GET['app_num'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['app_num'])) {
    $searched = true;
    $app_num = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $app_num = trim(mysqli_real_escape_string($conn, $_POST['app_num'] ?? ''));
    } else {
        $app_num = trim(mysqli_real_escape_string($conn, $_GET['app_num'] ?? ''));
    }

    if (!empty($app_num)) {
        $res = mysqli_query($conn, "SELECT * FROM applications WHERE application_number = '$app_num'");
        if ($res && mysqli_num_rows($res) === 1) {
            $result_data = mysqli_fetch_assoc($res);
        } else {
            $not_found = true;
        }
    }
}

// Status to step index mapping
function getStepIndex($status) {
    $steps = ['Submitted','Under Verification','Approved','Passport Dispatched'];
    $idx   = array_search($status, $steps);
    return ($idx === false) ? 0 : $idx;
}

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
    <title>Track Application — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="track-wrapper">
    <div class="track-card">

        <!-- Header -->
        <div class="text-center mb-4">
            <div style="font-size:48px;margin-bottom:12px;">🛂</div>
            <h2 style="font-family:'Rajdhani',sans-serif;font-size:30px;font-weight:700;color:var(--navy);margin-bottom:6px;">
                Track Your Application
            </h2>
            <p style="color:var(--text-muted);font-size:14px;margin:0;">
                Enter your application number to check the current status
            </p>
        </div>

        <!-- Search Form -->
        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="d-flex gap-2">
                <input type="text" name="app_num" class="form-control form-control-lg"
                    placeholder="e.g. PSP-2025-ABC123"
                    value="<?= !empty($_POST['app_num']) ? htmlspecialchars($_POST['app_num']) : $prefill ?>"
                    required style="font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:600;letter-spacing:1px;">
                <button type="submit" class="btn-primary-gov" style="width:auto;padding:0 28px;white-space:nowrap;">
                    🔍 Track
                </button>
            </div>
            <div class="invalid-feedback d-block" style="font-size:12px;margin-top:6px;"></div>
        </form>

        <!-- Not Found Alert -->
        <?php if ($not_found): ?>
            <div class="alert-gov error" style="margin-top:24px;">
                ❌ <strong>Application not found.</strong> Please double-check the application number and try again. Application numbers are case-sensitive (e.g. PSP-2025-ABC123).
            </div>
        <?php endif; ?>

        <!-- RESULT CARD -->
        <?php if ($result_data): ?>
            <?php
            $status    = $result_data['status'];
            $isRejected= ($status === 'Rejected');
            $stepIdx   = $isRejected ? -1 : getStepIndex($status);
            $steps     = ['Submitted','Under Verification','Approved','Passport Dispatched'];
            ?>
            <div class="result-card">
                <?php if ($isRejected): ?>
                    <div style="text-align:center;margin-bottom:20px;">
                        <div style="font-size:40px;">❌</div>
                        <div style="font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#fff;margin-top:8px;">Application Rejected</div>
                        <div style="font-size:13px;color:rgba(255,255,255,0.6);margin-top:4px;">Contact your nearest Passport Seva Kendra for more information.</div>
                    </div>
                <?php endif; ?>

                <!-- Details -->
                <div class="row g-0 mb-4">
                    <div class="col-md-6">
                        <div class="result-row">
                            <div class="label">Applicant Name</div>
                            <div class="value"><?= htmlspecialchars($result_data['full_name']) ?></div>
                        </div>
                        <div class="result-row">
                            <div class="label">Application No.</div>
                            <div class="value" style="font-size:14px;letter-spacing:1px;"><?= htmlspecialchars($result_data['application_number']) ?></div>
                        </div>
                        <div class="result-row">
                            <div class="label">Passport Type</div>
                            <div class="value"><?= htmlspecialchars($result_data['passport_type']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="result-row">
                            <div class="label">Nationality</div>
                            <div class="value"><?= htmlspecialchars($result_data['nationality']) ?></div>
                        </div>
                        <div class="result-row">
                            <div class="label">Submitted On</div>
                            <div class="value"><?= date('d M Y', strtotime($result_data['submitted_at'])) ?></div>
                        </div>
                        <div class="result-row">
                            <div class="label">Current Status</div>
                            <div class="value"><?= statusBadge($status) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Progress Steps (only if not rejected) -->
                <?php if (!$isRejected): ?>
                <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;">
                    <div style="font-size:11px;color:rgba(200,169,81,0.7);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;">Application Progress</div>
                    <div class="progress-steps">
                        <?php foreach ($steps as $i => $step): ?>
                            <?php
                            $cls = 'step';
                            if ($i < $stepIdx) $cls .= ' done';
                            elseif ($i === $stepIdx) $cls .= ' current';
                            $icons = ['📋','🔍','✅','📦'];
                            ?>
                            <div class="<?= $cls ?>">
                                <div class="step-dot"><?= ($i < $stepIdx) ? '✓' : $icons[$i] ?></div>
                                <div class="step-lbl"><?= $step ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Copy application number -->
            <div style="text-align:center;margin-top:20px;">
                <button id="copy-app-num" class="btn-outline-gold"
                    data-num="<?= htmlspecialchars($result_data['application_number']) ?>"
                    style="font-size:13px;padding:8px 20px;">
                    📋 Copy Application Number
                </button>
            </div>
        <?php endif; ?>

        <!-- Back links -->
        <div style="text-align:center;margin-top:28px;font-size:13px;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" style="color:var(--royal);font-weight:600;text-decoration:none;">← My Dashboard</a>
                &nbsp;|&nbsp;
            <?php endif; ?>
            <a href="index.php" style="color:var(--text-muted);text-decoration:none;">← Back to Home</a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                &nbsp;|&nbsp;
                <a href="login.php" style="color:var(--royal);font-weight:600;text-decoration:none;">Login to Apply →</a>
            <?php endif; ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
