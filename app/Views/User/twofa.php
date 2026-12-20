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
    --navbar-h: 64px;
}

body {
    font-family: 'Poppins', sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100dvh;
}

/* Page Container */
.page-container {
    width: 98%;
    max-width: 800px; /* Kept compact for settings page */
    margin: 16px auto 20px;
}

/* Panel Design */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    position: relative;
    transition: transform 0.2s ease;
    margin-bottom: 24px;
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
    text-transform: uppercase;
}
.panel-head .title i { color: var(--accent); font-size: 18px; }
.panel-body { padding: 24px; }

/* Form Fields */
.form-label {
    display: block; font-size: 12px; color: var(--muted);
    margin-bottom: 8px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.form-control-custom {
    width: 100%; background: rgba(255,255,255,.02); border: 1px solid var(--border);
    color: var(--text); border-radius: 8px; padding: 12px 14px; font-size: 13px;
    transition: all 0.2s; box-sizing: border-box;
}
.form-control-custom:focus {
    outline: none; border-color: var(--accent); background: rgba(0, 229, 160, 0.03);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); }

.hint {
    font-size: 11px; font-family: 'Space Mono', monospace;
    color: var(--muted); margin-top: 8px; display: block;
}

/* Custom Neon Toggle Switch */
.compact-toggle-section {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
}
.switch { position: relative; display: inline-block; width: 50px; height: 26px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { 
    position: absolute; cursor: pointer; inset: 0; 
    background: rgba(255,255,255,0.05); border: 1px solid var(--border);
    transition: .3s; border-radius: 99px; 
}
.slider:before { 
    content: ""; position: absolute; height: 18px; width: 18px; 
    left: 3px; bottom: 3px; background: var(--muted); 
    transition: .3s; border-radius: 50%; 
}
.switch input:checked + .slider { background: rgba(0,229,160,0.15); border-color: var(--accent); }
.switch input:checked + .slider:before { 
    transform: translateX(24px); background: var(--accent); 
    box-shadow: 0 0 10px var(--accent); 
}
.switch input:disabled + .slider { opacity: 0.5; cursor: not-allowed; }

/* Action Buttons */
.row-actions { display: flex; gap: 12px; align-items: center; margin-top: 16px; }

.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 20px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover:not(:disabled) { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }
.btn-custom:disabled { opacity: 0.6; cursor: not-allowed; }

.btn-danger-custom {
    background: rgba(255, 77, 109, 0.1); border-color: rgba(255, 77, 109, 0.3); color: var(--danger);
}
.btn-danger-custom:hover {
    background: var(--danger); color: #fff; border-color: var(--danger);
    box-shadow: 0 0 15px rgba(255,77,109,.3);
}

.btn-outline-custom {
    background: transparent; color: var(--muted); border: 1px solid var(--border);
}
.btn-outline-custom:hover { border-color: #0094ff; color: #0094ff; background: rgba(0,148,255,0.1); }

@media (max-width: 768px) {
    .page-container { width: 96%; }
    .row-actions { flex-direction: column; }
    .btn-custom, .btn-danger-custom, .btn-outline-custom { width: 100%; }
    .compact-toggle-section { flex-direction: column; align-items: flex-start; }
}
</style>

<?= $this->include('Layout/msgStatus') ?>

<div class="page-container">

    <div class="panel-card">
        <div class="panel-head">
            <div class="title"><i class="bi bi-shield-lock-fill"></i> TWO-FACTOR AUTHENTICATION</div>
        </div>
        <div class="panel-body">
            <form method="post" action="<?= site_url('user/toggle-twofa') ?>" id="twofa-form">
                <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                
                <div class="compact-toggle-section">
                    <div>
                        <label class="form-label">TWO-STEP VERIFICATION</label>
                        <span class="hint"><?= empty($chatId) ? '<i class="bi bi-exclamation-triangle"></i> You need to set your Chat ID first to enable 2FA.' : 'Toggle to instantly enable or disable 2FA.' ?></span>
                    </div>

                    <label class="switch" title="<?= empty($chatId) ? 'Add Chat ID first' : '' ?>">
                        <input type="checkbox" name="twofa" id="twofa_switch"
                               <?= !empty($twofaOn) ? 'checked' : '' ?> <?= empty($chatId) ? 'disabled' : '' ?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <input type="hidden" name="twofa_form" value="1">
            </form>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div class="title"><i class="bi bi-telegram"></i> TELEGRAM CHAT ID</div>
        </div>
        <div class="panel-body">
            <form method="post" action="<?= site_url('user/update-telegram-chat-id') ?>">
                <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                
                <div style="margin-bottom: 20px;">
                    <label for="telegram_chat_id" class="form-label">TELEGRAM CHAT ID</label>
                    <input type="text" class="form-control-custom" name="new_telegram_chat_id" id="telegram_chat_id"
                           value="<?= esc($chatId ?? '') ?>" placeholder="e.g. 123456789">
                    <span class="hint"><i class="bi bi-info-circle"></i> Make sure to start the bot first. Use @userinfobot to find your Chat ID.</span>
                </div>

                <div class="row-actions">
                    <button class="btn-custom" type="submit" id="btn-chatid-save">
                        <i class="bi bi-save-fill"></i> Update Chat ID
                    </button>
                    <?php if(!empty($chatId)): ?>
                    <button class="btn-custom btn-danger-custom" type="submit" name="new_telegram_chat_id" value="">
                        <i class="bi bi-trash-fill"></i> Remove
                    </button>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 16px;">
                    <a href="https://t.me/Panelauthentication_bot" target="_blank" class="btn-custom btn-outline-custom" style="text-decoration: none;">
                        <i class="bi bi-robot"></i> Open Telegram Bot
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    // Chat ID save spinner
    const btn = document.getElementById('btn-chatid-save');
    if (btn) {
        btn.closest('form').addEventListener('submit', function(){
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
        });
    }

    // Toggle auto-submit
    const tf = document.getElementById('twofa-form');
    const sw = document.getElementById('twofa_switch');
    if (tf && sw) {
        sw.addEventListener('change', function(){
            const i = document.createElement('input');
            i.type = 'hidden';
            i.name = 'twofa';
            i.value = this.checked ? 'on' : 'off';
            tf.appendChild(i);
            tf.submit();
        });
    }

    // Dark Theme Toast (flashdata success/error/info)
    document.addEventListener('DOMContentLoaded', function(){
        const successMsg = <?= json_encode(session('success') ?? '') ?>;
        const errorMsg   = <?= json_encode(session('error') ?? '') ?>;
        const infoMsg    = <?= json_encode(session('info') ?? '') ?>;

        function showToast(msg, type='success') {
            if(!msg) return;
            const el = document.createElement('div');
            el.style.position = 'fixed';
            el.style.right = '20px';
            el.style.bottom = '20px';
            el.style.zIndex = '99999';
            el.style.padding = '14px 18px';
            el.style.borderRadius = '8px';
            el.style.background = '#1e1e2d';
            el.style.color = '#fff';
            el.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
            el.style.maxWidth = '80vw';
            el.style.fontFamily = "'Space Mono', monospace";
            el.style.fontSize = '12px';
            el.style.display = 'flex';
            el.style.alignItems = 'center';
            el.style.gap = '10px';
            
            if (type === 'success') {
                el.style.borderLeft = '4px solid #00e5a0';
                el.innerHTML = `<i class="bi bi-check-circle-fill" style="color:#00e5a0; font-size:16px;"></i> ${msg}`;
            }
            if (type === 'error') {
                el.style.borderLeft = '4px solid #ff4d6d';
                el.innerHTML = `<i class="bi bi-exclamation-triangle-fill" style="color:#ff4d6d; font-size:16px;"></i> ${msg}`;
            }
            if (type === 'info') {
                el.style.borderLeft = '4px solid #0094ff';
                el.innerHTML = `<i class="bi bi-info-circle-fill" style="color:#0094ff; font-size:16px;"></i> ${msg}`;
            }
            
            document.body.appendChild(el);
            setTimeout(()=>{ el.style.transition = 'opacity 0.4s ease, transform 0.4s ease'; el.style.opacity = '0'; el.style.transform = 'translateY(10px)'; }, 2500);
            setTimeout(()=>{ el.remove(); }, 3000);
        }

        if (successMsg) showToast(successMsg, 'success');
        if (errorMsg)   showToast(errorMsg,   'error');
        if (infoMsg)    showToast(infoMsg,    'info');
    });
</script>
<?= $this->endSection() ?>