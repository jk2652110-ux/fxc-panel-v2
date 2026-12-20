<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>
<style>
.settings-wrap { max-width: 600px; margin: 0 auto; }
.settings-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; margin-bottom: 16px; }
.settings-head { padding: 14px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 9px; font-size: 12px; font-family: 'Space Mono', monospace; color: var(--muted); letter-spacing: .5px; }
.settings-head i { color: var(--accent); font-size: 14px; }
.settings-body { padding: 20px; }
.form-label { display: block; font-size: 11px; font-family: 'Space Mono', monospace; color: var(--muted); letter-spacing: .8px; text-transform: uppercase; margin-bottom: 6px; }
.input-field { width: 100%; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: 10px; color: var(--text); padding: 11px 14px; font-size: 14px; transition: .2s; margin-bottom: 14px; }
.input-field:focus { outline: none; background: rgba(168,85,247,.05); border-color: rgba(168,85,247,.35); box-shadow: 0 0 0 3px rgba(168,85,247,.08); }
.btn-save { padding: 11px 24px; background: linear-gradient(135deg,#7c3aed,#a855f7); border: none; border-radius: 10px; color: #0b0416; font-weight: 700; font-size: 12px; font-family: 'Space Mono', monospace; cursor: pointer; transition: .2s; }
.btn-save:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(168,85,247,.2); }
.btn-danger { padding: 11px 24px; background: rgba(255,77,109,.1); border: 1px solid rgba(255,77,109,.25); border-radius: 10px; color: var(--danger); font-weight: 700; font-size: 12px; font-family: 'Space Mono', monospace; cursor: pointer; transition: .2s; }
.btn-danger:hover { background: rgba(255,77,109,.18); }
.page-title { font-family: 'Space Mono', monospace; font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 18px; display: flex; align-items: center; gap: 9px; }
.page-title i { color: var(--accent); }
</style>

<div class="settings-wrap">
    <div class="page-title"><i class="bi bi-gear-fill"></i> Settings</div>
    <?= $this->include('Layout/msgStatus') ?>

    <div class="settings-card">
        <div class="settings-head"><i class="bi bi-person-fill"></i> PROFILE SETTINGS</div>
        <div class="settings-body">
            <?= form_open() ?>
            <input type="hidden" name="profile_form" value="1">

            <label class="form-label">Full Name</label>
            <input type="text" class="input-field" name="fullname" value="<?= esc($user->fullname ?? '') ?>" placeholder="Your full name" required>

            <label class="form-label">Email Address</label>
            <input type="email" class="input-field" name="email" value="<?= esc($user->email ?? '') ?>" placeholder="Your email" autocomplete="email" required>

            <label class="form-label">Telegram Chat ID (Numeric)</label>
            <input type="text" class="input-field" name="telegram_chat_id" value="<?= esc($user->telegram_chat_id ?? '') ?>" placeholder="Numeric ID (e.g. 12345678)">
            <small style="color:var(--muted);display:block;margin-top:-10px;margin-bottom:14px;font-size:10px;">Use @userinfobot on Telegram to find your ID.</small>

            <button type="submit" class="btn-save">SAVE CHANGES</button>
            <?= form_close() ?>
        </div>
    </div>

    <div class="settings-card">
        <div class="settings-head"><i class="bi bi-lock-fill"></i> CHANGE PASSWORD</div>
        <div class="settings-body">
            <?= form_open() ?>
            <input type="hidden" name="password_form" value="1">
            <label class="form-label">Current Password</label>
            <input type="password" class="input-field" name="old_password" placeholder="Current password" autocomplete="current-password">
            <label class="form-label">New Password</label>
            <input type="password" class="input-field" name="new_password" placeholder="New password (min 8 chars)" minlength="8" autocomplete="new-password">
            <label class="form-label">Confirm New Password</label>
            <input type="password" class="input-field" name="confirm_password" placeholder="Confirm new password" autocomplete="new-password">
            <button type="submit" class="btn-save">UPDATE PASSWORD</button>
            <?= form_close() ?>
        </div>
    </div>

    <div class="settings-card">
        <div class="settings-head" style="color:var(--danger)"><i class="bi bi-exclamation-triangle-fill" style="color:var(--danger)"></i> DANGER ZONE</div>
        <div class="settings-body">
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px">Reset your device lock. This will allow login from a new device.</p>
            <a href="<?= site_url('device-reset') ?>" class="btn-danger" style="text-decoration:none;display:inline-block">RESET DEVICE LOCK</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
