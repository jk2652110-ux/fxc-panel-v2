<?= $this->extend('Layout/Starter') ?>

<?= $this->section('css') ?>
<style>
body {
    display: flex; align-items: center; justify-content: center;
    min-height: 100dvh; padding: 20px;
}
body::after {
    content: '';
    position: fixed; inset: 0;
    background: radial-gradient(ellipse 700px 500px at 80% 20%, rgba(224,64,251,.06), transparent),
                radial-gradient(ellipse 600px 400px at 20% 80%, rgba(168,85,247,.05), transparent);
    pointer-events: none;
}
.auth-wrap { width: 100%; max-width: 480px; position: relative; z-index: 1; }
.auth-card {
    background: var(--card); border: 1px solid rgba(168,85,247,.15);
    border-radius: 20px; overflow: hidden;
    box-shadow: 0 24px 48px rgba(0,0,0,.5);
}
.auth-top { padding: 24px 28px 18px; border-bottom: 1px solid rgba(255,255,255,.06); text-align: center; }
.auth-logo {
    width: 48px; height: 48px; background: rgba(168,85,247,.1);
    border: 1px solid rgba(168,85,247,.25); border-radius: 13px;
    display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;
}
.auth-logo svg { width: 24px; height: 24px; fill: var(--accent); }
.auth-title { font-family: 'Space Mono', monospace; font-size: 15px; font-weight: 700; color: var(--text); }
.auth-sub { font-size: 12px; color: var(--muted); margin-top: 3px; }
.auth-body { padding: 22px 28px; }
.form-label {
    display: block; font-size: 11px; font-family: 'Space Mono', monospace;
    color: var(--muted); letter-spacing: .8px; text-transform: uppercase; margin-bottom: 6px;
}
.input-field {
    width: 100%; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08);
    border-radius: 10px; color: var(--text); padding: 11px 14px; font-size: 14px; transition: .2s;
}
.input-field::placeholder { color: var(--muted); }
.input-field:focus { outline: none; background: rgba(168,85,247,.05); border-color: rgba(168,85,247,.35); box-shadow: 0 0 0 3px rgba(168,85,247,.08); }
.mb-field { margin-bottom: 14px; }
.err-msg { font-size: 11px; color: var(--danger); margin-top: 5px; }
.btn-primary-full {
    width: 100%; padding: 13px; background: linear-gradient(135deg,#7c3aed,#a855f7);
    border: none; border-radius: 10px; color: #0b0416; font-weight: 700;
    font-size: 13px; font-family: 'Space Mono', monospace; letter-spacing: .5px;
    cursor: pointer; transition: .2s; box-shadow: 0 8px 20px rgba(168,85,247,.2);
}
.btn-primary-full:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(168,85,247,.3); }
.auth-foot { padding: 14px 28px; border-top: 1px solid rgba(255,255,255,.05); text-align: center; }
.auth-foot a { color: var(--accent); font-weight: 600; text-decoration: none; }
.auth-foot p { font-size: 12px; color: var(--muted); margin: 4px 0; }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 480px) { .form-grid { grid-template-columns: 1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-top">
            <div class="auth-logo">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5V11C3 16.55 7.04 21.74 12 23C16.96 21.74 21 16.55 21 11V5L12 1Z"/></svg>
            </div>
            <div class="auth-title">Create Account</div>
            <div class="auth-sub"><?= defined('BASE_NAME') ? BASE_NAME : 'Panel' ?> · Secure Registration</div>
        </div>
        <div class="auth-body">
            <?= $this->include('Layout/msgStatus') ?>

            <?= form_open() ?>
                <div class="form-grid">
                    <div class="mb-field">
                        <label class="form-label">Username</label>
                        <input type="text" class="input-field" name="username" value="<?= old('username') ?>" placeholder="Username" required minlength="4">
                        <?php if ($validation->hasError('username')): ?><div class="err-msg"><?= $validation->getError('username') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-field">
                        <label class="form-label">Email</label>
                        <input type="email" class="input-field" name="email" value="<?= old('email') ?>" placeholder="Email address" required>
                        <?php if ($validation->hasError('email')): ?><div class="err-msg"><?= $validation->getError('email') ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="mb-field">
                        <label class="form-label">Password</label>
                        <input type="password" class="input-field" name="password" placeholder="Create password" required minlength="6">
                        <?php if ($validation->hasError('password')): ?><div class="err-msg"><?= $validation->getError('password') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-field">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="input-field" name="password2" placeholder="Confirm password" required minlength="6">
                        <?php if ($validation->hasError('password2')): ?><div class="err-msg"><?= $validation->getError('password2') ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="mb-field">
                        <label class="form-label">Full Name <span style="opacity: .5">(Optional)</span></label>
                        <input type="text" class="input-field" name="fullname" value="<?= old('fullname') ?>" placeholder="Your real name">
                        <?php if ($validation->hasError('fullname')): ?><div class="err-msg"><?= $validation->getError('fullname') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-field">
                        <label class="form-label">Telegram ID <span style="opacity: .5">(Optional)</span></label>
                        <input type="text" class="input-field" name="telegram_chat_id" value="<?= old('telegram_chat_id') ?>" placeholder="Numeric ID">
                        <?php if ($validation->hasError('telegram_chat_id')): ?><div class="err-msg"><?= $validation->getError('telegram_chat_id') ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="mb-field">
                    <label class="form-label">Referral Code</label>
                    <input type="text" class="input-field" name="referral" value="<?= old('referral') ?>" placeholder="Enter referral code" required>
                    <?php if ($validation->hasError('referral')): ?><div class="err-msg"><?= $validation->getError('referral') ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn-primary-full">CREATE ACCOUNT →</button>
            <?= form_close() ?>
        </div>
        <div class="auth-foot">
            <p>Already have an account? <a href="<?= site_url('login') ?>">Login here</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
