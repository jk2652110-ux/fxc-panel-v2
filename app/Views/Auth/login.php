<?= $this->extend('Layout/Starter') ?>

<?= $this->section('css') ?>
<style>
body {
    background: var(--bg);
    display: flex; align-items: center; justify-content: center;
    min-height: 100dvh; padding: 16px;
}
body::after {
    content: '';
    position: fixed; inset: 0;
    background: radial-gradient(ellipse 800px 600px at 20% 30%, rgba(224,64,251,.06), transparent),
                radial-gradient(ellipse 600px 500px at 80% 70%, rgba(168,85,247,.05), transparent);
    pointer-events: none;
}
.auth-wrap { width: 100%; max-width: 420px; position: relative; z-index: 1; }

.auth-card {
    background: var(--card);
    border: 1px solid rgba(168,85,247,.15);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 24px 48px rgba(0,0,0,.5), 0 0 0 1px rgba(168,85,247,.05);
}

.auth-top {
    padding: 28px 28px 20px;
    border-bottom: 1px solid rgba(255,255,255,.06);
    text-align: center;
}
.auth-logo {
    width: 52px; height: 52px;
    background: rgba(168,85,247,.1);
    border: 1px solid rgba(168,85,247,.25);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 14px;
}
.auth-logo svg { width: 26px; height: 26px; fill: var(--accent); }
.auth-title {
    font-family: 'Space Mono', monospace;
    font-size: 16px; font-weight: 700;
    color: var(--text); letter-spacing: .5px;
}
.auth-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }

.auth-body { padding: 24px 28px; }

.form-label {
    display: block; font-size: 11px;
    font-family: 'Space Mono', monospace;
    color: var(--muted); letter-spacing: .8px;
    text-transform: uppercase; margin-bottom: 7px;
}
.input-field {
    width: 100%; background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 10px;
    color: var(--text); padding: 11px 14px;
    font-size: 14px; transition: .2s;
    font-family: 'DM Sans', sans-serif;
}
.input-field::placeholder { color: var(--muted); }
.input-field:focus {
    outline: none;
    background: rgba(168,85,247,.05);
    border-color: rgba(168,85,247,.35);
    box-shadow: 0 0 0 3px rgba(168,85,247,.08);
}
.mb-field { margin-bottom: 16px; }
.err-msg { font-size: 11px; color: var(--danger); margin-top: 5px; }

.row-opts {
    display: flex; align-items: center;
    justify-content: space-between; margin: 4px 0 20px;
}
.toggle-wrap { display: flex; align-items: center; gap: 9px; }
.tog { position: relative; width: 38px; height: 20px; }
.tog input { opacity: 0; width: 0; height: 0; }
.tog-slider {
    position: absolute; inset: 0; cursor: pointer;
    background: rgba(255,255,255,.1); border-radius: 99px;
    transition: .3s;
}
.tog-slider::before {
    content: ''; position: absolute;
    width: 14px; height: 14px; left: 3px; top: 3px;
    background: rgba(255,255,255,.5); border-radius: 50%; transition: .3s;
}
.tog input:checked + .tog-slider { background: var(--accent); }
.tog input:checked + .tog-slider::before { transform: translateX(18px); background: #fff; }
.tog-label { font-size: 11px; color: var(--muted); font-family: 'Space Mono', monospace; }

.forgot-link {
    font-size: 11px; color: var(--muted); text-decoration: none;
    font-family: 'Space Mono', monospace;
    padding: 5px 10px; border-radius: 7px;
    border: 1px solid rgba(255,255,255,.07);
    transition: .2s;
}
.forgot-link:hover { color: var(--accent); border-color: rgba(168,85,247,.25); }

.btn-primary-full {
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    border: none; border-radius: 10px;
    color: #0b0416; font-weight: 700;
    font-size: 13px; font-family: 'Space Mono', monospace;
    letter-spacing: .5px; cursor: pointer;
    transition: .2s; box-shadow: 0 8px 20px rgba(168,85,247,.2);
}
.btn-primary-full:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(168,85,247,.3); }
.btn-primary-full:active { transform: translateY(0); }

.auth-foot { padding: 14px 28px; border-top: 1px solid rgba(255,255,255,.05); text-align: center; }
.auth-foot a { color: var(--accent); font-weight: 600; text-decoration: none; }
.auth-foot p { font-size: 12px; color: var(--muted); margin: 5px 0 0; }

.security-badge {
    display: flex; align-items: center; gap: 8px;
    background: rgba(168,85,247,.05); border: 1px solid rgba(168,85,247,.1);
    border-radius: 8px; padding: 8px 12px; margin-bottom: 18px;
    font-size: 11px; color: var(--muted);
}
.security-badge i { color: var(--accent); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="auth-card">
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

            <?= form_open() ?>
                <input type="hidden" name="device_id" id="device_id">
                <input type="hidden" name="ip" value="<?= htmlspecialchars($_SERVER['HTTP_USER_AGENT']) ?>">

                <div class="mb-field">
                    <label class="form-label">Username</label>
                    <input type="text" class="input-field" name="username" id="username"
                           placeholder="Enter username" required minlength="4" autocomplete="username">
                    <?php if ($validation->hasError('username')): ?>
                        <div class="err-msg"><?= $validation->getError('username') ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-field">
                    <label class="form-label">Password</label>
                    <input type="password" class="input-field" name="password" id="password"
                           placeholder="Enter password" required minlength="6" autocomplete="current-password">
                    <?php if ($validation->hasError('password')): ?>
                        <div class="err-msg"><?= $validation->getError('password') ?></div>
                    <?php endif; ?>
                </div>

                <div class="row-opts">
                    <div class="toggle-wrap">
                        <label class="tog">
                            <input type="checkbox" id="stay_log" name="stay_log" value="yes">
                            <span class="tog-slider"></span>
                        </label>
                        <span class="tog-label">Stay Logged In</span>
                    </div>
                    <a href="<?= site_url('forgot-password') ?>" class="forgot-link">Forgot?</a>
                </div>

                <button type="submit" class="btn-primary-full">ACCESS SYSTEM →</button>
            <?= form_close() ?>
        </div>

        <div class="auth-foot">
            <p>No account? <a href="<?= site_url('register') ?>">Register here</a></p>
            <p>Device locked? <a href="<?= site_url('device-reset') ?>">Reset device</a></p>
        </div>
    </div>
</div>

<script>
(function(){
    var key = "device_id";
    var id = localStorage.getItem(key);
    if(!id){ id = "web-" + Math.random().toString(36).substr(2,16); localStorage.setItem(key, id); }
    document.getElementById("device_id").value = id;
})();
</script>
<?= $this->endSection() ?>
