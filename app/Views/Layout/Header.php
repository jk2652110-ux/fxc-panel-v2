<style>
:root {
    --nav-h: 64px;
    --bottom-nav-h: 70px;
    --accent: #a855f7;
    --accent-glow: rgba(168, 85, 247, 0.4);
    --cyber-purple: #e040fb;
    --danger: #ff4d6d;
    --panel-bg: #150c28; /* Deeper dark for premium feel */
    --bg: #0f0820;
    --text: #ffffff;
    --muted: #a99cc4;
    --border: #3a2a5e;
}

/* ===== PREMIUM NAVBAR ===== */
.top-nav {
    position: fixed; top: 0; left: 0; right: 0; height: var(--nav-h);
    background: rgba(15, 8, 32, 0.88);
    border-bottom: 1px solid rgba(168, 85, 247, 0.35);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    z-index: 3000;
    display: flex; align-items: center;
    gap: 14px;
    padding: 0 24px;
    justify-content: space-between;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35), inset 0 -1px 0 rgba(168, 85, 247, 0.45),
                0 0 22px rgba(168, 85, 247, 0.18);
}

/* Animated Brand */
.nav-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Space Mono', monospace;
    font-size: 16px; font-weight: 700;
    color: var(--text) !important;
    text-decoration: none;
    letter-spacing: 1.5px;
    transition: 0.3s;
}
.nav-brand:hover { text-shadow: 0 0 10px var(--accent-glow); }
.brand-icon { 
    width: 28px; height: 28px; 
    fill: var(--accent); 
    filter: drop-shadow(0 0 8px var(--accent-glow));
    animation: corePulse 3s infinite ease-in-out;
}
@keyframes corePulse {
    0%, 100% { filter: drop-shadow(0 0 5px rgba(168, 85, 247, 0.5)); transform: scale(1); }
    50% { filter: drop-shadow(0 0 15px rgba(168, 85, 247, 0.9)); transform: scale(1.05); }
}
.nav-brand span b { color: var(--accent); }

/* Advanced Hamburger Button */
.ham-btn {
    width: 40px; height: 40px;
    background: linear-gradient(145deg, rgba(255,255,255,0.05), rgba(255,255,255,0.01));
    border: 1px solid rgba(255,255,255,0.05);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02), 0 4px 10px rgba(0,0,0,0.2);
    border-radius: 10px;
    display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 5px;
    cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.ham-btn:hover { 
    background: rgba(168, 85, 247, 0.05); 
    border-color: var(--accent);
    box-shadow: inset 0 0 15px rgba(168, 85, 247, 0.2), 0 0 15px rgba(168, 85, 247, 0.3);
}
.ham-btn .bar { 
    width: 20px; height: 2px; 
    background: var(--muted); 
    border-radius: 2px; 
    transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
    box-shadow: 0 0 5px rgba(0,0,0,0.5);
}
.ham-btn:hover .bar { background: var(--accent); box-shadow: 0 0 5px var(--accent); }
.ham-btn.active { 
    border-color: var(--accent); 
    background: rgba(168, 85, 247, 0.1); 
    box-shadow: 0 0 20px rgba(168, 85, 247, 0.2);
}
.ham-btn.active .bar { background: var(--accent); box-shadow: 0 0 8px var(--accent); }
.ham-btn.active .bar:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
.ham-btn.active .bar:nth-child(2) { opacity: 0; transform: scaleX(0); }
.ham-btn.active .bar:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }
.ham-btn.disabled { opacity: 0.3; cursor: not-allowed; filter: grayscale(1); }

/* spacer & overlay */
.nav-spacer { height: var(--nav-h); }
.menu-overlay {
    position: fixed; inset: 0; top: var(--nav-h);
    background: rgba(5, 7, 12, 0.8);
    z-index: 2000; display: none;
    backdrop-filter: blur(5px);
    transition: opacity 0.3s;
}
.menu-overlay.show { display: block; animation: fadeInOverlay 0.3s forwards; }
@keyframes fadeInOverlay { from {opacity: 0;} to {opacity: 1;} }

/* ===== PREMIUM SIDEBAR ===== */
.slide-menu {
    position: fixed; top: var(--nav-h); right: 0;
    width: 0; height: calc(100% - var(--nav-h));
    background: var(--panel-bg);
    background-image: 
        linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
    background-size: 20px 20px;
    border-left: 1px solid rgba(255, 255, 255, 0.05);
    overflow: hidden; 
    transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 2500;
    display: flex; flex-direction: column;
    box-shadow: -10px 0 40px rgba(0,0,0,0.6), inset 1px 0 0 rgba(168, 85, 247, 0.1);
}
.slide-menu.open { width: 300px; }

/* Header Area */
.menu-head {
    padding: 28px 24px 24px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    background: linear-gradient(180deg, rgba(168, 85, 247, 0.05) 0%, transparent 100%);
    position: relative;
}
.menu-head::after {
    content: ''; position: absolute; bottom: -1px; left: 0; width: 50%; height: 1px;
    background: linear-gradient(90deg, var(--accent), transparent);
}
.menu-head .who {
    font-size: 10px; color: var(--muted);
    font-family: 'Space Mono', monospace;
    text-transform: uppercase; letter-spacing: 2px;
}
.menu-head .name {
    font-size: 18px; font-weight: 700;
    color: var(--text); margin-top: 4px;
    font-family: 'Space Mono', monospace;
    text-shadow: 0 0 10px rgba(255,255,255,0.2);
}
.menu-head .badge-role {
    display: inline-flex; align-items: center; margin-top: 10px;
    padding: 4px 12px; border-radius: 4px;
    background: linear-gradient(90deg, rgba(224, 64, 251, 0.15), transparent);
    border-left: 2px solid var(--cyber-purple);
    font-size: 11px; color: #e9b3ff;
    font-family: 'Space Mono', monospace; letter-spacing: 1px; text-transform: uppercase;
    box-shadow: 0 0 10px rgba(224, 64, 251, 0.1);
}

/* Links Area */
.menu-links { flex: 1; overflow-y: auto; padding: 16px 0; }
.menu-links::-webkit-scrollbar { width: 3px; }
.menu-links::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; box-shadow: 0 0 5px var(--accent); }

.menu-section {
    padding: 20px 24px 8px;
    font-size: 10px; font-family: 'Space Mono', monospace;
    color: rgba(255,255,255,0.3); letter-spacing: 2px; text-transform: uppercase;
}

/* Advanced Hover Links */
.menu-links a {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 24px;
    color: var(--muted);
    text-decoration: none; font-size: 13px; font-weight: 500;
    border-left: 3px solid transparent;
    position: relative; z-index: 1;
    opacity: 0; transform: translateX(20px);
}
.slide-menu.open .menu-links a {
    opacity: 1; transform: translateX(0);
    transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.slide-menu.open .menu-links a:nth-child(1) { transition-delay: 0.05s; }
.slide-menu.open .menu-links a:nth-child(2) { transition-delay: 0.1s; }
.slide-menu.open .menu-links a:nth-child(3) { transition-delay: 0.15s; }
.slide-menu.open .menu-links a:nth-child(4) { transition-delay: 0.2s; }
.slide-menu.open .menu-links a:nth-child(5) { transition-delay: 0.25s; }

.menu-links a::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 0;
    background: linear-gradient(90deg, rgba(168,85,247,0.1), transparent);
    z-index: -1; transition: width 0.3s ease;
}
.menu-links a:hover::before { width: 100%; }
.menu-links a:hover {
    color: #fff; border-left-color: var(--accent);
    text-shadow: 0 0 8px rgba(255,255,255,0.5);
}
.menu-links a i { font-size: 16px; color: var(--muted); transition: all 0.3s ease; }
.menu-links a:hover i { 
    color: var(--accent); transform: scale(1.2); 
    filter: drop-shadow(0 0 8px var(--accent-glow));
}

.menu-divider { height: 1px; background: rgba(255,255,255,0.03); margin: 12px 24px; }
.logout-link:hover::before { background: linear-gradient(90deg, rgba(255,77,109,0.1), transparent); }
.logout-link:hover { color: #fff !important; border-left-color: var(--danger) !important; text-shadow: 0 0 8px rgba(255,77,109,0.5) !important; }
.logout-link:hover i { color: var(--danger) !important; filter: drop-shadow(0 0 8px rgba(255,77,109,0.5)); }

/* Footer Chips */
.menu-foot {
    padding: 20px 24px; border-top: 1px solid rgba(255,255,255,0.05);
    display: flex; gap: 12px; background: rgba(0,0,0,0.2);
}
.m-chip {
    padding: 6px 14px; border-radius: 6px; background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.05); border-bottom: 2px solid rgba(255,255,255,0.1);
    font-size: 10px; color: var(--muted); font-family: 'Space Mono', monospace;
    display: flex; align-items: center; gap: 6px; box-shadow: inset 0 2px 4px rgba(255,255,255,0.02);
}
.m-chip.secure { border-bottom-color: var(--accent); color: #fff; }
.m-chip i { font-size: 12px; }

/* ===== NEW: PREMIUM BOTTOM NAVIGATION (DOCK) ===== */
.bottom-nav {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    height: var(--bottom-nav-h);
    background: linear-gradient(180deg, rgba(17, 21, 32, 0.85) 0%, rgba(11, 15, 22, 1) 100%);
    border-top: 1px solid rgba(168, 85, 247, 0.15);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    z-index: 3100; /* Stays above footer */
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 8%;
    box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.6);
}

.b-nav-item {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-decoration: none;
    color: var(--muted);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
    flex: 1;
}

/* Aligns items exactly to Left Corner, Middle, and Right Corner */
.b-nav-item:nth-child(1) { align-items: flex-start; }
.b-nav-item:nth-child(2) { align-items: center; }
.b-nav-item:nth-child(3) { align-items: flex-end; }

.b-nav-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.b-nav-item i {
    font-size: 20px;
    margin-bottom: 4px;
    transition: all 0.3s ease;
}

.b-nav-item:hover {
    color: var(--text);
    text-shadow: 0 0 10px rgba(255,255,255,0.3);
}

.b-nav-item:hover i {
    transform: translateY(-4px);
    color: var(--accent);
    filter: drop-shadow(0 0 10px var(--accent-glow));
}

/* ===== EXPIRY BADGE (top bar) ===== */
.nav-exp {
    display: flex; align-items: center; gap: 10px;
    padding: 7px 15px; border-radius: 11px;
    background: rgba(10, 6, 20, 0.72);
    border: 1px solid rgba(168, 85, 247, 0.42);
    box-shadow: 0 0 18px rgba(168, 85, 247, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.05);
    flex-shrink: 0;
}
.nav-exp > i {
    font-size: 20px; color: var(--accent);
    filter: drop-shadow(0 0 8px rgba(168, 85, 247, 0.85));
    animation: expPulse 2.6s infinite ease-in-out;
}
@keyframes expPulse {
    0%, 100% { transform: scale(1); filter: drop-shadow(0 0 6px rgba(168,85,247,.6)); }
    50% { transform: scale(1.08); filter: drop-shadow(0 0 14px rgba(224,64,251,.95)); }
}
.nav-exp .k {
    font-size: 9px; letter-spacing: 1.7px; color: var(--muted);
    text-transform: uppercase; font-family: 'Space Mono', monospace;
}
.nav-exp .v {
    font-family: 'Space Mono', monospace; font-size: 14px; font-weight: 700;
    color: #32d296; line-height: 1.2; text-shadow: 0 0 12px rgba(50, 210, 150, 0.5);
}

/* ===== TOP BAR LINKS (Home / Keys / Referral / Settings) ===== */
.nav-links { display: flex; align-items: center; gap: 6px; }
.nav-links a {
    display: flex; flex-direction: column; align-items: center; gap: 3px;
    padding: 7px 13px; border-radius: 10px; text-decoration: none;
    color: #c4b5fd; font-family: 'Space Mono', monospace; font-size: 9.5px;
    letter-spacing: 1px; text-transform: uppercase;
    background: rgba(168, 85, 247, 0.10);
    border: 1px solid rgba(168, 85, 247, 0.30);
    transition: 0.25s;
}
.nav-links a i { font-size: 15px; }
.nav-links a:hover, .nav-links a.on {
    background: linear-gradient(90deg, #7c3aed, #e040fb);
    color: #fff; border-color: transparent;
    box-shadow: 0 6px 18px rgba(168, 85, 247, 0.45);
    transform: translateY(-2px);
}
@media (max-width: 1180px) { .nav-links { display: none; } }
@media (max-width: 620px) {
    .nav-exp .k { display: none; }
    .nav-exp { padding: 6px 10px; }
    .nav-exp .v { font-size: 12px; }
}
.brand-sub {
    display: block; font-size: 8.5px; letter-spacing: 2.4px;
    color: var(--muted); text-transform: uppercase; font-family: 'Space Mono', monospace;
    margin-top: 1px;
}
@media (max-width: 620px) { .brand-sub { display: none; } }

/* Logged-in pages show the bottom dock instead of the fixed footer (mockup look) */
body:has(.bottom-nav) footer { display: none; }
</style>

<nav class="top-nav">
    <a href="<?= site_url() ?>" class="nav-brand">
        <svg class="brand-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 1L3 5V11C3 16.55 7.04 21.74 12 23C16.96 21.74 21 16.55 21 11V5L12 1ZM12 6C13.66 6 15 7.34 15 9C15 10.66 13.66 12 12 12C10.34 12 9 10.66 9 9C9 7.34 10.34 6 12 6ZM12 20C9.33 20 6.41 18.36 6.05 15C6.17 13 10 11.9 12 11.9C14 11.9 17.83 13 17.95 15C17.59 18.36 14.67 20 12 20Z"/>
        </svg>
        <span>
            <b><?= BASE_NAME ?></b>
    </a>

    <?php if (isset($user) && !empty($user->expiration_date)): ?>
    <div class="nav-exp" title="Account expiry">
        <i class="bi bi-shield-fill-check"></i>
        <div>
            <div class="k">Account Expires On :</div>
            <div class="v"><?= date('Y-m-d H:i:s', strtotime($user->expiration_date)) ?></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="nav-links">
        <a href="<?= site_url() ?>"><i class="bi bi-house-door-fill"></i> Home</a>
        <a href="<?= site_url('keys') ?>"><i class="bi bi-key-fill"></i> Keys</a>
        <?php if (isset($user) && in_array((int)$user->level, [1, 2], true)): ?>
            <a href="<?= site_url('admin/create-referral') ?>"><i class="bi bi-diagram-3-fill"></i> Referral</a>
        <?php endif; ?>
        <a href="<?= site_url('settings') ?>"><i class="bi bi-gear-fill"></i> Settings</a>
    </div>

    <button class="ham-btn <?= isset($user) ? '' : 'disabled' ?>"
        onclick="<?= isset($user) ? 'toggleMenu(this)' : '' ?>"
        <?= isset($user) ? '' : 'disabled' ?>
        aria-label="Menu" id="hamBtn">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
</nav>
<div class="nav-spacer"></div>

<div id="menuOverlay" class="menu-overlay" onclick="closeMenu()"></div>

<aside id="slideMenu" class="slide-menu" aria-hidden="true">
    <?php if (isset($user)): ?>
    <div class="menu-head">
        <div class="who">SIGNED IN AS</div>
        <div class="name"><?= esc($user->username ?? 'User') ?></div>
        <span class="badge-role"><i class="bi bi-person-badge me-2"></i><?= getLevel($user->level) ?></span>
    </div>
    <!-- Panel Type Selector for admins -->
    <div class="menu-section" style="padding: 10px 20px 4px;">
        <small style="color: var(--muted); font-family: 'Space Mono', monospace; letter-spacing: 1px; text-transform: uppercase;">Panel Type:</small>
        <select id="adminPanelType" style="width: 100%; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: 6px; padding: 6px; color: var(--text); font-family: 'Space Mono', monospace; font-size: 9px;">
            <option value="normal" <?= session('panel_type') != 'sdk' ? 'selected' : '' ?>>Normal</option>
            <option value="sdk" <?= session('panel_type') == 'sdk' ? 'selected' : '' ?>>SDK</option>
        </select>
    </div>
    <?php endif; ?>

    <nav class="menu-links">
        <div class="menu-section">Key Generation</div>
        <a href="<?= site_url('keys/generate') ?>"><i class="bi bi-plus-circle-fill"></i> Custom Key</a>

        <div class="menu-section">Account Center</div>
        <a href="<?= site_url('settings') ?>"><i class="bi bi-gear-fill"></i> Profile Settings</a>
        <a href="<?= site_url('twofa') ?>"><i class="bi bi-shield-lock-fill"></i> 2FA Security</a>

        <?php if (isset($user)): ?>
            <?php if ($user->level == 1 || $user->level == 2): ?>
                <div class="menu-section">Admin Ops</div>
                <a href="<?= site_url('Server') ?>"><i class="bi bi-hdd-network-fill"></i> Online System</a>
                <a href="<?= site_url('lib') ?>"><i class="bi bi-cloud-arrow-down-fill"></i> Cloud LIB</a>
                <a href="<?= site_url('account_approve') ?>"><i class="bi bi-person-check-fill"></i> Approvals</a>
                <a href="<?= site_url('admin/manage-users') ?>"><i class="bi bi-people-fill"></i> Manage Users</a>
                <a href="<?= site_url('admin/create-referral') ?>"><i class="bi bi-diagram-3-fill"></i> Referrals</a>
            <?php endif; ?>
            <?php if ($user->level == 1): ?>
                <div class="menu-section">Owner Core</div>
                <a href="<?= site_url('ExtendDuration') ?>"><i class="bi bi-clock-history"></i> Extend Engine</a>
                <a href="<?= site_url('balance') ?>"><i class="bi bi-cash-coin"></i> Add Balance</a>
                <a href="<?= site_url('price') ?>"><i class="bi bi-currency-exchange"></i> Pricing Model</a>
                <a href="<?= site_url('settingsx') ?>"><i class="bi bi-terminal-fill"></i> Panel Core</a>
                <a href="<?= site_url('license') ?>"><i class="bi bi-award-fill"></i> License Config</a>
            <?php endif; ?>
        <?php endif; ?>

        <div class="menu-divider"></div>
        <a href="<?= site_url('logout') ?>" class="logout-link"><i class="bi bi-power"></i> Terminate Session</a>
    </nav>

    <div class="menu-foot">
        <span class="m-chip">v<?= defined('APP_VERSION') ? APP_VERSION : '2.0' ?></span>
        <span class="m-chip secure"><i class="bi bi-shield-check" style="color:var(--accent)"></i> ENCRYPTED</span>
    </div>
</aside>

<?php if (isset($user)): ?>
<div class="bottom-nav">
    <a href="<?= site_url() ?>" class="b-nav-item">
        <div class="b-nav-box">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </div>
    </a>
    <a href="<?= site_url('keys') ?>" class="b-nav-item">
        <div class="b-nav-box">
            <i class="bi bi-key-fill"></i>
            <span>License Keys</span>
        </div>
    </a>
    <a href="<?= site_url('keys/generate-random') ?>" class="b-nav-item">
        <div class="b-nav-box">
            <i class="bi bi-shuffle"></i>
            <span>Generate Key</span>
        </div>
    </a>
</div>
<?php endif; ?>

<script>
(function(){
    const menu = document.getElementById('slideMenu');
    const overlay = document.getElementById('menuOverlay');
    const btn = document.getElementById('hamBtn');

    window.toggleMenu = function(b){
        const isOpen = menu.classList.contains('open');
        menu.classList.toggle('open', !isOpen);
        overlay.classList.toggle('show', !isOpen);
        b.classList.toggle('active', !isOpen);
        menu.setAttribute('aria-hidden', isOpen);
    };
    window.closeMenu = function(){
        menu.classList.remove('open');
        overlay.classList.remove('show');
        btn?.classList.remove('active');
        menu.setAttribute('aria-hidden', 'true');
    };
    document.addEventListener('keydown', e => { if(e.key === 'Escape') closeMenu(); });
})();
</script>