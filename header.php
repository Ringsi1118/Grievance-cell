<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$hide_sidebar_pages = ['student_signin.php', 'student_signup.php', 'admin_login.php', 'admin_signup.php'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grievance Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
/* ── Root Variables ── */
:root {
    --bg:        #080c14;
    --bg2:       #0d1120;
    --surface:   #111827;
    --surface2:  #1a2235;
    --border:    rgba(255,255,255,0.07);
    --accent:    #4f7cff;
    --accent2:   #7c4fff;
    --pending:   #f59e0b;
    --progress:  #38bdf8;
    --resolved:  #22c55e;
    --text:      #e8ecf5;
    --muted:     #6b7a99;
    --sidebar-w: 240px;
}

/* ── Base ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body {
    height: 100%;
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    line-height: 1.6;
}

h1,h2,h3,h4,h5,h6 {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    color: var(--text);
}

a { color: var(--accent); text-decoration: none; }
a:hover { color: #7ca0ff; }

/* ── Layout ── */
.portal-wrapper {
    display: flex;
    min-height: 100vh;
}

/* ── Sidebar ── */
.sidebar {
    width: var(--sidebar-w);
    min-height: 100vh;
    background: var(--bg2);
    border-right: 3px solid var(--border);
    display: flex;
    flex-direction: column;
    padding: 0;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}

.sidebar-brand {
    padding: 24px 20px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar-brand .brand-icon {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 30px;
    flex-shrink: 0;
}

.sidebar-brand span {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 30px;
    line-height: 1.2;
    color: var(--text);
}

.sidebar-nav {
    padding: 16px 12px;
    flex: 1;
}

.sidebar-nav .nav-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--muted);
    padding: 8px 10px 6px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    color: #8a9bbf;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 2px;
    transition: all 0.18s ease;
}

.sidebar-nav a i { font-size: 16px; }

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: rgba(79,124,255,0.12);
    color: #c5d4ff;
}

.sidebar-nav a.logout-link:hover {
    background: rgba(239,68,68,0.1);
    color: #fca5a5;
}

/* ── Main Content ── */
.main-content {
    flex: 1;
    padding: 32px 36px;
    min-height: 100vh;
    background: var(--bg);
    overflow-x: hidden;
}

/* ── Auth pages (no sidebar) ── */
.auth-page {
    min-height: 100vh;
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    position: relative;
}

.auth-page::before {
    content: '';
    position: fixed;
    top: -200px; left: -200px;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(79,124,255,0.08) 0%, transparent 70%);
    pointer-events: none;
}

.auth-page::after {
    content: '';
    position: fixed;
    bottom: -200px; right: -200px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(124,79,255,0.07) 0%, transparent 70%);
    pointer-events: none;
}

/* ── Glass Card ── */
.glass-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 40px;
    width: 100%;
    max-width: 420px;
    position: relative;
    z-index: 1;
}

.glass-card .card-logo {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    margin: 0 auto 20px;
}

.glass-card h3 {
    font-size: 22px;
    font-weight: 800;
    text-align: center;
    margin-bottom: 6px;
}

.glass-card .subtitle {
    text-align: center;
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 28px;
}

/* ── Form Controls ── */
.form-label {
    font-size: 13px;
    font-weight: 500;
    color: #9aaac8;
    margin-bottom: 6px;
}

.form-control, .form-select {
    background: var(--bg2) !important;
    border: 1px solid var(--border) !important;
    color: var(--text) !important;
    border-radius: 10px !important;
    padding: 10px 14px !important;
    font-size: 14px;
    transition: border-color 0.18s;
}

.form-control::placeholder { color: var(--muted) !important; }

.form-control:focus, .form-select:focus {
    border-color: rgba(79,124,255,0.5) !important;
    box-shadow: 0 0 0 3px rgba(79,124,255,0.1) !important;
    outline: none !important;
}

.form-select option { background: var(--surface); color: var(--text); }

/* ── Buttons ── */
.btn {
    border-radius: 10px !important;
    font-weight: 500 !important;
    font-size: 14px !important;
    padding: 10px 20px !important;
    transition: all 0.18s ease !important;
    border: none !important;
}

.btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent2)) !important;
    color: #fff !important;
}
.btn-primary:hover {
    opacity: 0.88 !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(79,124,255,0.3) !important;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    color: #fff !important;
}
.btn-danger:hover {
    opacity: 0.88 !important;
    transform: translateY(-1px);
}

.btn-outline-light {
    background: transparent !important;
    border: 1px solid var(--border) !important;
    color: var(--text) !important;
}
.btn-outline-light:hover {
    background: var(--surface2) !important;
    border-color: rgba(255,255,255,0.15) !important;
}

.btn-outline-warning {
    background: transparent !important;
    border: 1px solid rgba(245,158,11,0.4) !important;
    color: var(--pending) !important;
}
.btn-outline-warning:hover {
    background: rgba(245,158,11,0.1) !important;
}

.btn-sm { padding: 6px 12px !important; font-size: 12px !important; }

/* ── Dashboard Cards ── */
.dashboard-card {
    height:160px;
    border-radius: 16px;
    padding: 20px 22px;
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.dashboard-card::after {
    content: '';
    position: absolute;
    top: -20px; right: -20px;
    width: 90px; height: 90px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    pointer-events: none;
}

.dashboard-card .card-icon {
    font-size: 28px;
    flex-shrink: 0;
    opacity: 0.85;
    line-height: 1;
}

.dashboard-card .card-body-text {
    display: flex;
    flex-direction: column;
    gap: 0px;
}

.dashboard-card h6 {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 1px;
    min-height:40px;
    text-transform: uppercase;
    opacity: 0.75;
    font-family: 'DM Sans', sans-serif;
    margin: 0;
    white-space: normal;
}

.dashboard-card .counter {
    font-family: 'Syne', sans-serif;
    font-size: 32px;
    font-weight: 800;
    line-height: 1.1;
     text-align: center;
}

.gradient-total    { background: linear-gradient(135deg, #4f7cff, #7c4fff); }
.gradient-pending  { background: linear-gradient(135deg, #f59e0b, #d97706); }
.gradient-progress { background: linear-gradient(135deg, #38bdf8, #0ea5e9); }
.gradient-resolved { background: linear-gradient(135deg, #22c55e, #16a34a); }

/* ── Status Pills ── */
.status-pill, .badge {
    padding: 8px 12px !important;
    border-radius: 20px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    display: inline-block;
    height:30px;
}

.status-pill.pending,  .badge.bg-warning  { background: rgba(245,158,11,0.15) !important; color: #fbbf24 !important; border: 1px solid rgba(245,158,11,0.3) !important; }
.status-pill.progress, .badge.bg-info     { background: rgba(56,189,248,0.15) !important; color: #7dd3fc !important; border: 1px solid rgba(56,189,248,0.3) !important; }
.status-pill.resolved, .badge.bg-success  { background: rgba(34,197,94,0.15)  !important; color: #86efac  !important; border: 1px solid rgba(34,197,94,0.3)  !important; }

/* ── Table ── */
.table-dark {
    --bs-table-bg: transparent !important;
    --bs-table-striped-bg: rgba(255,255,255,0.02) !important;
    --bs-table-hover-bg: rgba(79,124,255,0.06) !important;
    --bs-table-color: var(--text) !important;
    --bs-table-border-color: var(--border) !important;
}

.table thead th {
    font-family: 'Syne', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--muted) !important;
    padding: 14px 16px !important;
    border-bottom: 1px solid var(--border) !important;
}

.table tbody td {
    padding: 14px 16px !important;
    font-size: 13.5px;
    vertical-align: middle;
    border-bottom: 1px solid var(--border) !important;
    color: var(--text) !important;
}

.table tbody tr:last-child td { border-bottom: none !important; }

/* ── Card / Panel ── */
.card {
    background: var(--surface) !important;
    border: 1px solid var(--border) !important;
    border-radius: 16px !important;
    color: var(--text) !important;
}

.card-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.section-title {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 700;
}

/* ── Ticket Cards (My Grievances) ── */
.ticket-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px;
    height: 100%;
    transition: border-color 0.2s, transform 0.2s;
}

.ticket-card:hover {
    border-color: rgba(79,124,255,0.3);
    transform: translateY(-2px);
}

.ticket-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
    color: var(--text);
}

.ticket-category {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--muted);
    background: var(--surface2);
    padding: 3px 10px;
    border-radius: 20px;
    display: inline-block;
}

.ticket-description {
    word-break: break-word;
    font-size: 13.5px;
    color: #8a9bbf;
    margin-top: 14px;
    line-height: 1.65;
}

.ticket-footer {
    border-top: 1px solid var(--border);
    padding-top: 12px;
    font-size: 12px;
    color: var(--muted);
}

/* ── Reply Box ── */
.reply-section { border-top: 1px solid var(--border); padding-top: 14px; }
.reply-section > strong { font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px; color: var(--progress); }

.reply-box {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 13.5px;
}

.reply-box small { color: var(--muted); font-size: 11.5px; }

/* ── Alert ── */
.alert-danger {
    background: rgba(239,68,68,0.1) !important;
    border: 1px solid rgba(239,68,68,0.25) !important;
    color: #fca5a5 !important;
    border-radius: 10px !important;
    font-size: 13.5px;
}

.alert-success {
    background: rgba(34,197,94,0.1) !important;
    border: 1px solid rgba(34,197,94,0.25) !important;
    color: #86efac !important;
    border-radius: 10px !important;
    font-size: 13.5px;
}

/* ── Page Header ── */
.page-header {
    margin-bottom: 90px;
    text-align: center;
}
.page-header h4 {
    font-size: 60px;
    font-weight: 700;
    margin: 0;
}
.page-header p {
    color: var(--muted);
    font-size: 22.5px;
    margin: 4px 0 0;
}

/* ── Divider ── */
hr { border-color: var(--border) !important; opacity: 1 !important; }

/* ── Scrollbar ── */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: var(--bg2); }
::-webkit-scrollbar-thumb { background: #2a3550; border-radius: 3px; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .sidebar { width: 100%; height: auto; min-height: unset; position: static; }
    .portal-wrapper { flex-direction: column; }
    .main-content { padding: 20px 16px; }
}
/* Toggle Fix */
.sidebar.collapsed {
    margin-left: -240px;
    transition: 0.3s ease;
}
</style>
</head>
<body>

<?php if (!in_array($current_page, $hide_sidebar_pages)) { ?>

<div class="portal-wrapper">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">⚖</div>
            <span>Grievance<br>Portal</span>
        </div>

        <nav class="sidebar-nav">
            <?php if (isset($_SESSION['admin_id']) && !isset($_SESSION['student_id'])) { ?>
                <div class="nav-label">Admin</div>
                <a href="admin_dashboard.php" class="<?= $current_page == 'admin_dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="logout.php" class="logout-link">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            <?php } elseif (isset($_SESSION['student_id']) && !isset($_SESSION['admin_id'])) { ?>
                <div class="nav-label">Student</div>
                <a href="student_dashboard.php" class="<?= $current_page == 'student_dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-house"></i> Dashboard
                </a>
                <a href="submit_grievance.php" class="<?= $current_page == 'submit_grievance.php' ? 'active' : '' ?>">
                    <i class="bi bi-plus-circle"></i> Submit Grievance
                </a>
                <a href="my_grievances.php" class="<?= $current_page == 'my_grievances.php' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-check"></i> My Grievances
                </a>
                <a href="logout.php" class="logout-link">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            <?php } ?>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div style="margin-bottom:15px;">
    <button onclick="toggleSidebar()" 
        style="background:#111827;border:none;color:#fff;padding:8px 12px;border-radius:8px;">
        ☰
    </button>
</div>

<?php } else { ?>
<div class="auth-page">
<?php } ?>