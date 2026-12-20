<?php /* PATCH_HIDE_OWNER_FOR_ADMIN_ONLY_RESELLER */ $actingLevel = $_SESSION['level'] ?? (isset($this->auth) ? ($this->auth->user()->level ?? 3) : 3); ?>
<?php
include('mail.php');
?>

<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<style>
/* ===== DARK & NEON THEME ===== */
:root {
    --card: #1e1e2d;
    --border: #2b2b40;
    --accent: #00e5a0;
    --text: #ffffff;
    --muted: #a1a5b7;
    --danger: #ff4d6d;
    --bg: #151521;
}

body {
    font-family: 'Poppins', sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100dvh;
}

.page-container {
    width: 98%;
    max-width: 900px; /* Slightly narrower for form readability */
    margin: 16px auto 20px;
}

/* Panel Card Container */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    position: relative;
    animation: fadeIn 0.4s ease-out forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.panel-head {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: rgba(255,255,255,0.01);
}
.panel-head .title {
    font-size: 15px; font-family: 'Space Mono', monospace;
    color: var(--text); letter-spacing: .5px; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
    text-transform: uppercase; margin: 0;
}
.panel-head .title i { color: var(--accent); font-size: 18px; }
.panel-body { padding: 24px; }

/* Back Button */
.btn-icon {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    color: var(--muted); padding: 6px 12px; border-radius: 6px; font-size: 12px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-icon:hover { color: var(--accent); border-color: var(--accent); background: rgba(0,229,160,0.1); }

/* Custom Form Elements */
.form-label {
    display: block; font-size: 12px; color: var(--muted);
    margin-bottom: 8px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}

.form-control-custom {
    width: 100%; background: rgba(255,255,255,.02); border: 1px solid var(--border);
    color: var(--text); border-radius: 8px; padding: 12px 14px; font-size: 13px;
    transition: all 0.2s; box-sizing: border-box; font-family: 'Space Mono', monospace;
}
.form-control-custom:focus {
    outline: none; border-color: var(--accent); background: rgba(0, 229, 160, 0.03);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); font-family: 'Poppins', sans-serif; }
select.form-control-custom option { background: var(--card); color: #fff; }

/* Validation Error Text */
.text-danger-custom {
    color: var(--danger); font-size: 11px; margin-top: 6px; display: block;
    font-family: 'Space Mono', monospace;
}

/* Submit Button */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 14px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

/* Helper Info text */
.info-muted {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    border-radius: 8px; padding: 12px 16px; color: var(--muted);
    font-size: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;
    font-family: 'Space Mono', monospace;
}
.info-muted i { color: var(--accent); font-size: 14px; }
</style>

<?= $this->include('Layout/msgStatus') ?>

<div class="page-container">
    <div class="panel-card">
        <div class="panel-head">
            <div class="title"><i class="bi bi-person-gear"></i> USER CONTROL</div>
            <a href="<?= site_url('admin/manage-users') ?>" class="btn-icon"><i class="bi bi-arrow-left"></i> BACK</a>
        </div>

        <div class="panel-body">
            <div class="info-muted">
                <i class="bi bi-info-circle-fill"></i> Update user profile details safely.
            </div>

            <?= form_open() ?>
                <input type="hidden" name="user_id" value="<?= $target->id_users ?>">

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="username" class="form-label">USERNAME</label>
                        <input type="text" name="username" id="username" class="form-control-custom" value="<?= old('username') ?: $target->username ?>">
                        <?php if ($validation->hasError('username')) : ?>
                            <span class="text-danger-custom"><?= $validation->getError('username') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="fullname" class="form-label">FULLNAME</label>
                        <input type="text" name="fullname" id="fullname" class="form-control-custom" value="<?= old('fullname') ?: $target->fullname ?>">
                        <?php if ($validation->hasError('fullname')) : ?>
                            <span class="text-danger-custom"><?= $validation->getError('fullname') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="level" class="form-label">ROLE</label>
                        <?php $sel_level = ['' => '-- SELECT ROLE --', '1' => 'OWNER', '2' => 'ADMIN', '3' => 'RESELLER']; ?>
                        <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'level', 'id' => 'level'], $sel_level, $target->level) ?>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">STATUS</label>
                        <?php $sel_status = ['' => '-- SELECT STATUS --', '2' => 'BANNED/BLOCKED', '1' => 'ACTIVE', '3' => 'EXPIRED']; ?>
                        <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'status', 'id' => 'status'], $sel_status, $target->status) ?>
                    </div>

                    <div class="col-md-6">
                        <label for="saldo" class="form-label">BALANCE / SALDO</label>
                        <input type="number" name="saldo" id="saldo" class="form-control-custom" value="<?= old('saldo') ?: $target->saldo ?>">
                        <?php if ($validation->hasError('saldo')) : ?>
                            <span class="text-danger-custom"><?= $validation->getError('saldo') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="uplink" class="form-label">UPLINK (REFERRED BY)</label>
                        <input type="text" name="uplink" id="uplink" class="form-control-custom" value="<?= old('uplink') ?: $target->uplink ?>">
                        <?php if ($validation->hasError('uplink')) : ?>
                            <span class="text-danger-custom"><?= $validation->getError('uplink') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="expiration" class="form-label">EXPIRATION DATE</label>
                        <input type="text" name="expiration" id="expiration" class="form-control-custom" value="<?= old('expiration') ?: $target->expiration_date ?>">
                        <?php if ($validation->hasError('expiration')) : ?>
                            <span class="text-danger-custom"><?= $validation->getError('expiration') ?></span>
                        <?php endif; ?>
                    </div>

                    <?php 
                    // Use the user data passed from controller instead of session
                    $userLevel = $user->level ?? 3;
                    if ((int)$userLevel === 1): ?>
                        <div class="col-md-6">
                            <label for="telegram_chat_id" class="form-label">TELEGRAM CHAT ID</label>
                            <input type="text" name="telegram_chat_id" id="telegram_chat_id" class="form-control-custom" value="<?= old('telegram_chat_id') ?: ($target->telegram_chat_id ?? '') ?>">
                            <?php if ($validation->hasError('telegram_chat_id')) : ?>
                                <span class="text-danger-custom"><?= $validation->getError('telegram_chat_id') ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn-custom">
                            <i class="bi bi-save-fill"></i> UPDATE USER PROFILE
                        </button>
                    </div>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>