<?= $this->section('content') ?>
<?php session()->start() ?>
<?php 
// Handle panel type from URL parameter
if (isset($_GET['panel'])) {
    session_start();
    $_SESSION['panel_type'] = $_GET['panel'];
} elseif (!isset($_SESSION['panel_type'])) {
    session_start();
    $_SESSION['panel_type'] = 'normal';
}
?>
<!-- Panel Type Selector -->
<div style="text-align: center; margin-bottom: 24px;">
    <small style="color: var(--muted); font-family: 'Space Mono', monospace; letter-spacing: 1px;">
        Panel Mode: <span id="panelModeDisplay" style="color: var(--accent); font-weight: 700;"><?= htmlspecialchars($_SESSION['panel_type'] ?? 'Normal Panel') ?></span>
        <a href="?panel=sdk" style="color: var(--accent); margin-left: 12px; text-decoration: underline;">SDK Panel</a>
        <a href="?panel=normal" style="color: var(--muted); margin-left: 12px; text-decoration: underline;">Normal Panel</a>
    </small>
</div>

<div class="auth-wrap">
    <div class="auth-top">
        <div class="auth-logo">
            <svg viewBox="0 0 24 24"><path d="M12 1L3 5V11C3 16.55 7.04 21.74 12 23C16.96 21.74 21 16.55 21 11V5L12 1ZM12 6C13.66 6 15 7.34 15 9C15 10.66 13.66 12 12 12C10.34 12 9 10.66 9 9C9 7.34 10.34 6 12 6ZM12 20C9.33 20 6.41 18.36 6.05 15C6.17 13 10 11.9 12 11.9C14 11.9 17.83 13 17.95 15C17.59 18.36 14.67 20 12 20Z"/></svg>
        </div>
        <div class="auth-title"><?= BASE_NAME ?></div>
        <div class="auth-sub">Secure Panel Access</div>
    </div>

    <div class="auth-body">
        <?= $this->include('Layout/msgStatus') ?>

        <div class="security-badge">
            <i class="bi bi-shield-check"></i>
            <span>Connection Secured · Device Verified</span>
        </div>