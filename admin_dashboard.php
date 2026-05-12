<?php
// admin_dashboard.php - Admin Dashboard
session_start();
require_once 'db.php';

// Auth guard - admin only
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$admin_username = htmlspecialchars($_SESSION['admin_username']);
$message = '';
$msg_type = '';

// ===== HANDLE STATUS UPDATE =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $app_id     = (int)($_POST['app_id'] ?? 0);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status'] ?? '');
    $valid_statuses = ['Submitted','Under Verification','Approved','Passport Dispatched','Rejected'];

    if ($app_id > 0 && in_array($new_status, $valid_statuses)) {
        $update = mysqli_query($conn, "UPDATE applications SET status = '$new_status' WHERE id = $app_id");
        if ($update) {
            $message  = 'Application status updated successfully.';
            $msg_type = 'success';
        } else {
            $message  = 'Failed to update status.';
            $msg_type = 'error';
        }
    }
}

// ===== HANDLE DELETE =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_app'])) {
    $app_id = (int)($_POST['app_id'] ?? 0);
    if ($app_id > 0) {
        $del = mysqli_query($conn, "DELETE FROM applications WHERE id = $app_id");
        if ($del) {
            $message  = 'Application deleted successfully.';
            $msg_type = 'success';
        } else {
            $message  = 'Failed to delete application.';
            $msg_type = 'error';
        }
    }
}

// ===== STATISTICS =====
$total_apps    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications"))['c'];
$total_users   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$cnt_submitted = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Submitted'"))['c'];
$cnt_verify    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Under Verification'"))['c'];
$cnt_approved  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Approved'"))['c'];
$cnt_dispatch  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Passport Dispatched'"))['c'];
$cnt_rejected  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Rejected'"))['c'];

// ===== FILTER / SEARCH PARAMS =====
$search_term   = trim(mysqli_real_escape_string($conn, $_GET['search'] ?? ''));
$filter_status = mysqli_real_escape_string($conn, $_GET['status'] ?? '');
$page          = max(1, (int)($_GET['page'] ?? 1));
$per_page      = 10;
$offset        = ($page - 1) * $per_page;

// ===== BUILD QUERY =====
$where_parts = [];
if (!empty($search_term)) {
    $where_parts[] = "(a.application_number LIKE '%$search_term%' OR a.full_name LIKE '%$search_term%' OR a.email LIKE '%$search_term%' OR a.phone LIKE '%$search_term%')";
}
if (!empty($filter_status)) {
    $where_parts[] = "a.status = '$filter_status'";
}
$where_clause = empty($where_parts) ? '' : 'WHERE ' . implode(' AND ', $where_parts);

$count_q   = mysqli_query($conn, "SELECT COUNT(*) as c FROM applications a $where_clause");
$total_filtered = mysqli_fetch_assoc($count_q)['c'];
$total_pages = ceil($total_filtered / $per_page);

$apps_result = mysqli_query($conn,
    "SELECT a.*, u.email as user_email
     FROM applications a
     LEFT JOIN users u ON a.user_id = u.id
     $where_clause
     ORDER BY a.submitted_at DESC
     LIMIT $per_page OFFSET $offset"
);
$apps = [];
while ($row = mysqli_fetch_assoc($apps_result)) {
    $apps[] = $row;
}

// ===== ALL USERS =====
$active_tab = $_GET['tab'] ?? 'applications';

// Status badge helper
function statusBadge($status) {
    $map = [
        'Submitted'          => 'status-submitted',
        'Under Verification' => 'status-verification',
        'Approved'           => 'status-approved',
        'Passport Dispatched'=> 'status-dispatched',
        'Rejected'           => 'status-rejected',
    ];
    $icon = ['Submitted'=>'📋','Under Verification'=>'🔍','Approved'=>'✅','Passport Dispatched'=>'📦','Rejected'=>'❌'];
    $cls  = $map[$status] ?? 'status-submitted';
    $ico  = $icon[$status] ?? '📋';
    return "<span class='status-pill $cls' style='font-size:11px;'>$ico " . htmlspecialchars($status) . "</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Passport Seva Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .sidebar { background: #1a1a2e; }
        .topbar-title { color: #1a1a2e; }
        .admin-badge {
            background: linear-gradient(135deg,#c8a951,#ff8c00);
            color: #1a1a2e;
            font-size: 9px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-left: 6px;
        }
        .modal-backdrop.show { opacity: 0.5; }
    </style>
</head>
<body>
<div class="dashboard-wrapper">

    <!-- ===== SIDEBAR ===== -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <div style="font-size:24px;margin-bottom:6px;">⚙️</div>
            <div class="brand-name">Admin Console</div>
            <div class="brand-sub">Passport Seva Portal</div>
        </div>
        <div class="sidebar-nav">
            <div class="sidebar-label">Management</div>
            <a href="?tab=applications" class="sidebar-link <?= $active_tab==='applications'?'active':'' ?>">
                <span class="icon">📋</span> All Applications
            </a>
            <a href="?tab=users" class="sidebar-link <?= $active_tab==='users'?'active':'' ?>">
                <span class="icon">👥</span> All Users
            </a>
            <div class="sidebar-label" style="margin-top:16px;">Tools</div>
            <a href="track.php" class="sidebar-link" target="_blank">
                <span class="icon">🔍</span> Track Application
            </a>
            <a href="index.php" class="sidebar-link" target="_blank">
                <span class="icon">🌐</span> Public Portal
            </a>
            <div class="sidebar-label" style="margin-top:16px;">Account</div>
            <a href="admin_logout.php" class="sidebar-link" style="color:rgba(239,68,68,0.8);">
                <span class="icon">🚪</span> Logout
            </a>
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar" style="background:linear-gradient(135deg,#c8a951,#ff8c00);">A</div>
                <div>
                    <div style="font-family:'Rajdhani',sans-serif;font-size:13px;color:#fff;font-weight:600;"><?= $admin_username ?></div>
                    <div style="font-size:10px;color:rgba(200,169,81,0.7);">System Administrator</div>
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
                <div>
                    <div class="topbar-title">
                        <?= $active_tab === 'users' ? 'User Management' : 'Application Management' ?>
                        <span class="admin-badge">Admin</span>
                    </div>
                </div>
            </div>
            <div class="topbar-user">
                <div class="user-avatar" style="background:linear-gradient(135deg,#c8a951,#ff8c00);color:#1a1a2e;">A</div>
                <div style="font-family:'Rajdhani',sans-serif;font-weight:700;color:var(--navy);font-size:14px;"><?= $admin_username ?></div>
                <a href="admin_logout.php" style="color:var(--red);font-size:12px;text-decoration:none;font-weight:600;">Logout</a>
            </div>
        </div>

        <div class="page-content">

            <!-- Alerts -->
            <?php if ($message): ?>
                <div class="alert-gov <?= $msg_type ?> auto-dismiss">
                    <?= $msg_type === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <!-- ===== STATS CARDS ===== -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon blue">📋</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $total_apps ?>"><?= $total_apps ?></div>
                            <div class="lbl">Total Apps</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon gold">📤</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $cnt_submitted ?>"><?= $cnt_submitted ?></div>
                            <div class="lbl">Submitted</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon orange">🔍</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $cnt_verify ?>"><?= $cnt_verify ?></div>
                            <div class="lbl">Verification</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon green">✅</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $cnt_approved ?>"><?= $cnt_approved ?></div>
                            <div class="lbl">Approved</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon royal">📦</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $cnt_dispatch ?>"><?= $cnt_dispatch ?></div>
                            <div class="lbl">Dispatched</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon red">❌</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $cnt_rejected ?>"><?= $cnt_rejected ?></div>
                            <div class="lbl">Rejected</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional stat: Total Users -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon blue">👥</div>
                        <div class="stat-info">
                            <div class="num stat-num-anim" data-target="<?= $total_users ?>"><?= $total_users ?></div>
                            <div class="lbl">Registered Users</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <!-- Quick progress bar summary -->
                    <div style="background:#fff;border-radius:var(--radius-lg);padding:20px 24px;box-shadow:var(--shadow);border:1px solid var(--border);height:100%;">
                        <div style="font-family:'Rajdhani',sans-serif;font-weight:700;color:var(--navy);margin-bottom:14px;font-size:15px;">Application Status Distribution</div>
                        <?php
                        $dist = [
                            ['Submitted', $cnt_submitted, '#3b82f6'],
                            ['Verification', $cnt_verify, '#f59e0b'],
                            ['Approved', $cnt_approved, '#22c55e'],
                            ['Dispatched', $cnt_dispatch, '#6366f1'],
                            ['Rejected', $cnt_rejected, '#ef4444'],
                        ];
                        foreach ($dist as [$label, $count, $color]):
                            $pct = $total_apps > 0 ? round(($count / $total_apps) * 100) : 0;
                        ?>
                        <div style="margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:3px;">
                                <span style="color:var(--text-muted);"><?= $label ?></span>
                                <span style="font-weight:600;color:var(--navy);"><?= $count ?> (<?= $pct ?>%)</span>
                            </div>
                            <div style="height:6px;background:#f0f4f8;border-radius:6px;overflow:hidden;">
                                <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:6px;transition:width 1s ease;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ===== TAB: APPLICATIONS ===== -->
            <?php if ($active_tab === 'applications' || $active_tab === ''): ?>
            <div class="card-section">
                <div class="section-header">
                    <h5>📋 All Applications
                        <span style="font-size:13px;font-weight:500;color:var(--text-muted);margin-left:8px;">(<?= $total_filtered ?> found)</span>
                    </h5>
                </div>

                <!-- Toolbar: Search + Filter -->
                <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                    <form method="GET" action="" style="display:flex;gap:10px;flex-wrap:wrap;flex:1;">
                        <input type="hidden" name="tab" value="applications">
                        <input type="text" name="search" id="searchInput" class="form-control"
                            placeholder="🔍 Search name, email, app number..."
                            value="<?= htmlspecialchars($search_term) ?>"
                            style="max-width:280px;font-size:13px;">
                        <select name="status" id="statusFilter" class="form-select" style="max-width:200px;font-size:13px;">
                            <option value="">All Statuses</option>
                            <option value="Submitted" <?= $filter_status==='Submitted'?'selected':'' ?>>📋 Submitted</option>
                            <option value="Under Verification" <?= $filter_status==='Under Verification'?'selected':'' ?>>🔍 Under Verification</option>
                            <option value="Approved" <?= $filter_status==='Approved'?'selected':'' ?>>✅ Approved</option>
                            <option value="Passport Dispatched" <?= $filter_status==='Passport Dispatched'?'selected':'' ?>>📦 Passport Dispatched</option>
                            <option value="Rejected" <?= $filter_status==='Rejected'?'selected':'' ?>>❌ Rejected</option>
                        </select>
                        <button type="submit" class="btn-primary-gov" style="width:auto;padding:8px 20px;font-size:13px;">Filter</button>
                        <?php if ($search_term || $filter_status): ?>
                            <a href="?tab=applications" style="align-self:center;font-size:12px;color:var(--text-muted);">✕ Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Applications Table -->
                <?php if (empty($apps)): ?>
                    <div style="text-align:center;padding:60px;color:var(--text-muted);">
                        <div style="font-size:48px;margin-bottom:14px;">📭</div>
                        <div style="font-size:16px;font-weight:600;">No applications found</div>
                    </div>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="table table-hover" style="margin:0;font-size:13px;">
                        <thead>
                            <tr style="background:var(--navy);">
                                <?php foreach (['#','App Number','Applicant','Type','Phone','Status','Submitted','Actions'] as $th): ?>
                                    <th style="padding:13px 14px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;white-space:nowrap;"><?= $th ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apps as $i => $app): ?>
                            <tr class="app-row" style="border-bottom:1px solid var(--border);">
                                <td style="padding:12px 14px;vertical-align:middle;border:none;color:var(--text-muted);"><?= $offset + $i + 1 ?></td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;">
                                    <code style="background:#f0f4f8;padding:3px 8px;border-radius:6px;font-size:11px;color:var(--navy);"><?= htmlspecialchars($app['application_number']) ?></code>
                                </td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;">
                                    <div style="font-weight:600;color:var(--navy);"><?= htmlspecialchars($app['full_name']) ?></div>
                                    <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($app['email']) ?></div>
                                </td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;">
                                    <span style="background:<?= $app['passport_type']==='Tatkal'?'#fff3cd':'#f0f4f8' ?>;color:<?= $app['passport_type']==='Tatkal'?'#856404':'var(--navy)' ?>;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:600;"><?= $app['passport_type'] ?></span>
                                </td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;font-size:12px;"><?= htmlspecialchars($app['phone']) ?></td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;" class="status-cell"><?= statusBadge($app['status']) ?></td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;font-size:11px;color:var(--text-muted);white-space:nowrap;"><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                                <td style="padding:12px 14px;vertical-align:middle;border:none;">
                                    <div style="display:flex;gap:6px;align-items:center;">
                                        <!-- Update Status Button -->
                                        <button class="btn btn-sm" style="background:#f0f4f8;font-size:11px;padding:4px 10px;border:1px solid #d1dbe8;"
                                            data-bs-toggle="modal" data-bs-target="#updateModal<?= $app['id'] ?>">
                                            ✏️ Update
                                        </button>
                                        <!-- View Details Button -->
                                        <button class="btn btn-sm" style="background:#dbeafe;color:#1e3a8a;font-size:11px;padding:4px 10px;border:none;"
                                            data-bs-toggle="modal" data-bs-target="#viewModal<?= $app['id'] ?>">
                                            👁️ View
                                        </button>
                                        <!-- Delete Button -->
                                        <form method="POST" style="display:inline;"
                                            onsubmit="return confirm('Delete application <?= htmlspecialchars($app['application_number']) ?>? This cannot be undone.');">
                                            <input type="hidden" name="delete_app" value="1">
                                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                            <button type="submit" class="btn btn-sm" style="background:#fde8e8;color:#c0392b;font-size:11px;padding:4px 10px;border:none;">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- ===== UPDATE STATUS MODAL ===== -->
                            <div class="modal fade" id="updateModal<?= $app['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;">
                                        <div class="modal-header" style="background:var(--navy);color:#fff;border:none;">
                                            <h6 class="modal-title" style="font-family:'Rajdhani',sans-serif;font-weight:700;font-size:18px;">
                                                ✏️ Update Application Status
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="padding:24px;">
                                            <div style="margin-bottom:16px;">
                                                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Application</div>
                                                <code style="background:#f0f4f8;padding:4px 10px;border-radius:6px;"><?= htmlspecialchars($app['application_number']) ?></code>
                                            </div>
                                            <div style="margin-bottom:16px;">
                                                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Applicant</div>
                                                <strong><?= htmlspecialchars($app['full_name']) ?></strong>
                                            </div>
                                            <div style="margin-bottom:16px;">
                                                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Current Status</div>
                                                <?= statusBadge($app['status']) ?>
                                            </div>
                                            <form method="POST" action="">
                                                <input type="hidden" name="update_status" value="1">
                                                <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                                <label class="form-label">New Status</label>
                                                <select name="new_status" class="form-select" style="margin-bottom:16px;">
                                                    <?php
                                                    $statuses = ['Submitted','Under Verification','Approved','Passport Dispatched','Rejected'];
                                                    foreach ($statuses as $st):
                                                    ?>
                                                    <option value="<?= $st ?>" <?= $app['status']===$st?'selected':'' ?>><?= $st ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn-primary-gov" style="padding:10px;">💾 Save Status</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== VIEW DETAILS MODAL ===== -->
                            <div class="modal fade" id="viewModal<?= $app['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;">
                                        <div class="modal-header" style="background:var(--navy);color:#fff;border:none;">
                                            <h6 class="modal-title" style="font-family:'Rajdhani',sans-serif;font-weight:700;font-size:18px;">
                                                👁️ Application Details
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body" style="padding:28px;">
                                            <div class="row g-3" style="font-size:13px;">
                                                <?php
                                                $fields = [
                                                    'Application Number' => $app['application_number'],
                                                    'Full Name'          => $app['full_name'],
                                                    'Date of Birth'      => date('d M Y', strtotime($app['dob'])),
                                                    'Gender'             => $app['gender'],
                                                    'Phone'              => $app['phone'],
                                                    'Email'              => $app['email'],
                                                    'Passport Type'      => $app['passport_type'],
                                                    'Nationality'        => $app['nationality'],
                                                    'Aadhar Number'      => substr($app['aadhar_number'],0,4).'xxxx'.substr($app['aadhar_number'],-4),
                                                    'Submitted On'       => date('d M Y H:i', strtotime($app['submitted_at'])),
                                                ];
                                                foreach ($fields as $label => $value):
                                                ?>
                                                <div class="col-md-6">
                                                    <div style="font-size:11px;color:var(--text-muted);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:3px;"><?= $label ?></div>
                                                    <div style="font-weight:600;color:var(--navy);"><?= htmlspecialchars($value) ?></div>
                                                </div>
                                                <?php endforeach; ?>
                                                <div class="col-md-6">
                                                    <div style="font-size:11px;color:var(--text-muted);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:3px;">Current Status</div>
                                                    <?= statusBadge($app['status']) ?>
                                                </div>
                                                <div class="col-12">
                                                    <div style="font-size:11px;color:var(--text-muted);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:3px;">Address</div>
                                                    <div style="color:var(--navy);"><?= htmlspecialchars($app['address']) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                    <div style="font-size:12px;color:var(--text-muted);">
                        Showing <?= $offset+1 ?>–<?= min($offset+$per_page,$total_filtered) ?> of <?= $total_filtered ?>
                    </div>
                    <div style="display:flex;gap:6px;">
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <a href="?tab=applications&page=<?= $p ?>&search=<?= urlencode($search_term) ?>&status=<?= urlencode($filter_status) ?>"
                               style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;
                               background:<?= $p===$page?'var(--navy)':'#f0f4f8' ?>;
                               color:<?= $p===$page?'#fff':'var(--navy)' ?>;
                               border:1px solid <?= $p===$page?'var(--navy)':'#d1dbe8' ?>;">
                                <?= $p ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php endif; // end if apps not empty ?>
            </div>

            <!-- ===== TAB: USERS ===== -->
            <?php elseif ($active_tab === 'users'): ?>
            <div class="card-section">
                <div class="section-header">
                    <h5>👥 Registered Users</h5>
                </div>
                <?php
                $users_result = mysqli_query($conn,
                    "SELECT u.*, (SELECT COUNT(*) FROM applications a WHERE a.user_id=u.id) as app_count
                     FROM users u ORDER BY u.created_at DESC"
                );
                $users = [];
                while ($r = mysqli_fetch_assoc($users_result)) $users[] = $r;
                ?>
                <?php if (empty($users)): ?>
                    <div style="text-align:center;padding:60px;color:var(--text-muted);">
                        <div style="font-size:48px;margin-bottom:14px;">👤</div>
                        <div>No registered users yet.</div>
                    </div>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="table table-hover" style="margin:0;font-size:13px;">
                        <thead>
                            <tr style="background:var(--navy);">
                                <?php foreach (['#','Name','Email','Applications','Registered On'] as $th): ?>
                                    <th style="padding:13px 14px;color:var(--accent);font-family:'Rajdhani',sans-serif;font-size:11px;letter-spacing:1px;text-transform:uppercase;border:none;"><?= $th ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $i => $u): ?>
                            <tr style="border-bottom:1px solid var(--border);">
                                <td style="padding:13px 14px;vertical-align:middle;border:none;color:var(--text-muted);"><?= $i+1 ?></td>
                                <td style="padding:13px 14px;vertical-align:middle;border:none;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div class="user-avatar" style="width:32px;height:32px;font-size:13px;">
                                            <?= strtoupper(substr($u['full_name'],0,1)) ?>
                                        </div>
                                        <div style="font-weight:600;color:var(--navy);"><?= htmlspecialchars($u['full_name']) ?></div>
                                    </div>
                                </td>
                                <td style="padding:13px 14px;vertical-align:middle;border:none;color:var(--text-muted);"><?= htmlspecialchars($u['email']) ?></td>
                                <td style="padding:13px 14px;vertical-align:middle;border:none;">
                                    <span style="background:#f0f4f8;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;color:var(--navy);">
                                        <?= $u['app_count'] ?> app<?= $u['app_count']!=1?'s':'' ?>
                                    </span>
                                </td>
                                <td style="padding:13px 14px;vertical-align:middle;border:none;font-size:12px;color:var(--text-muted);">
                                    <?= date('d M Y', strtotime($u['created_at'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div><!-- /page-content -->
    </div><!-- /main-content -->
</div><!-- /dashboard-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
