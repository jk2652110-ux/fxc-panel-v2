<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<style>
/* ===== DASHBOARD MATCHING STYLES ===== */
.panel-card {
    background: var(--card, #1e1e2d);
    border: 1px solid var(--border, #2b2b40);
    border-radius: var(--radius, 12px);
    overflow: hidden;
    margin: 16px auto;
    max-width: 700px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}
.panel-head {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border, #2b2b40);
    display: flex; align-items: center; gap: 8px;
    font-size: 14px; font-family: 'Space Mono', monospace;
    color: var(--muted, #a1a5b7); letter-spacing: .5px;
    background: rgba(255,255,255,0.01);
}
.panel-head i { color: var(--accent, #00e5a0); font-size: 16px; }
.panel-body { padding: 24px; }

/* Custom Form Elements */
.form-group { margin-bottom: 20px; }
.form-label { 
    display: block; 
    font-size: 12px; 
    color: var(--muted, #a1a5b7); 
    margin-bottom: 8px; 
    font-family: 'Space Mono', monospace; 
}
.form-control-custom {
    width: 100%;
    background: rgba(255,255,255,.02);
    border: 1px solid var(--border, #2b2b40);
    color: var(--text, #ffffff);
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 13px;
    transition: all 0.2s;
    box-sizing: border-box;
}
.form-control-custom:focus {
    outline: none;
    border-color: var(--accent, #00e5a0);
    background: rgba(0, 229, 160, 0.03);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.form-control-custom:read-only {
    background: rgba(255,255,255,.05);
    color: var(--muted, #a1a5b7);
    cursor: not-allowed;
}
.form-text-custom { 
    font-size: 11px; 
    color: var(--muted, #a1a5b7); 
    margin-top: 6px; 
    display: block;
}

/* Custom Button */
.btn-custom {
    background: rgba(0, 229, 160, 0.1);
    color: var(--accent, #00e5a0);
    border: 1px solid var(--accent, #00e5a0);
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Space Mono', monospace;
}
.btn-custom:hover {
    background: var(--accent, #00e5a0);
    color: #000;
    box-shadow: 0 0 15px rgba(0,229,160,.3);
}
.btn-custom:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    background: transparent;
    color: var(--muted, #a1a5b7);
    border-color: var(--border, #2b2b40);
    box-shadow: none;
}

/* Alerts matching theme */
.alert-custom {
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 20px;
    border: 1px solid transparent;
}
.alert-success-custom {
    background: rgba(0, 229, 160, 0.1);
    border-color: rgba(0, 229, 160, 0.3);
    color: var(--accent, #00e5a0);
}
.alert-danger-custom {
    background: rgba(255, 77, 109, 0.1);
    border-color: rgba(255, 77, 109, 0.3);
    color: #ff4d6d;
}
</style>

<?= $this->include('Layout/msgStatus') ?>

<div class="panel-card">
    <div class="panel-head">
        <i class="bi bi-key-fill"></i> LICENSE CHANGE
    </div>

    <div class="panel-body">
        <?php if(session()->getFlashdata('msgSuccess')): ?>
            <div class="alert-custom alert-success-custom">
                <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('msgSuccess') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('msgDanger')): ?>
            <div class="alert-custom alert-danger-custom">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('msgDanger') ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($user) || (int)$user->level !== 1): ?>
            <div class="alert-custom alert-danger-custom">
                <i class="bi bi-shield-lock-fill me-2"></i> Access Denied! Only Owner can change license.
            </div>
        <?php else: ?>
        <form method="post" action="<?= site_url('license') ?>" id="licenseForm">
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label">CURRENT LICENSE</label>
                <input type="text" class="form-control-custom" value="<?= esc($current ?? '') ?>" readonly>
            </div>

            <div class="form-group">
                <label class="form-label">NEW LICENSE</label>
                <input type="text" name="license" class="form-control-custom" placeholder="Enter new license string" minlength="8" maxlength="128" required>
                <span class="form-text-custom"><i class="bi bi-info-circle"></i> Allowed: letters, numbers, dash, underscore. Will be written into.</span>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
                <button type="submit" class="btn-custom" id="submitBtn">
                    <i class="bi bi-save-fill"></i> Save Changes
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
(function(){
    var f = document.getElementById('licenseForm');
    var b = document.getElementById('submitBtn');
    if(!f || !b) return;
    f.addEventListener('submit', function(){
        b.disabled = true;
        // Updating innerHTML to match the neon theme style
        b.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
    });
})();
</script>

<?= $this->endSection() ?>