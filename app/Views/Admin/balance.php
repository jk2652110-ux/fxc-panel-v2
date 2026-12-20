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
    background: var(--bg);
    color: var(--text);
    font-family: 'Poppins', sans-serif;
    min-height: 100dvh;
}

.page-container {
    width: 94%;
    max-width: 700px; /* Kept narrow for simple form */
    margin: 16px auto 20px;
}

/* Panel Card Container Structure */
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

/* Custom Dark Inputs & Selectors */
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

/* Control Buttons Elements */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 24px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover:not(:disabled) { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }
.btn-custom:disabled { opacity: 0.6; cursor: not-allowed; border-color: var(--border); color: var(--muted); background: transparent; }

/* Custom Alerts */
.alert-custom {
    padding: 14px 18px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;
    display: flex; align-items: center; gap: 12px; font-family: 'Space Mono', monospace;
    background: rgba(255,255,255,0.02); border: 1px solid var(--border); color: var(--text);
}
.alert-success-custom { border-left: 4px solid var(--accent); }
.alert-success-custom i { color: var(--accent); font-size: 16px; }
.alert-danger-custom { border-left: 4px solid var(--danger); }
.alert-danger-custom i { color: var(--danger); font-size: 16px; }
</style>

<?= $this->include('Layout/msgStatus') ?>

<div class="page-container">
    <div class="panel-card">
        <div class="panel-head">
            <div class="title"><i class="bi bi-cash-coin"></i> ADD BALANCE</div>
        </div>

        <div class="panel-body">
            <?php if(session()->getFlashdata('msgSuccess')): ?>
                <div class="alert-custom alert-success-custom">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= session()->getFlashdata('msgSuccess') ?></div>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('msgDanger')): ?>
                <div class="alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= session()->getFlashdata('msgDanger') ?></div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('balance') ?>" id="balanceForm">
                <?= csrf_field() ?>

                <div class="row g-4">
                    <!-- USER SELECT -->
                    <div class="col-12">
                        <label class="form-label">SELECT USER</label>
                        <select name="user_id" class="form-select form-control-custom" required>
                            <option value="" disabled selected>CHOOSE USER…</option>
                            <?php foreach($users as $u): ?>
                                <option value="<?= esc($u->id_users) ?>">
                                    <?= esc($u->username) ?> — BALANCE: <?= esc($u->saldo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- AMOUNT -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">AMOUNT TO ADD</label>
                        <input type="number" name="amount" class="form-control-custom" placeholder="100" min="1" step="1" required>
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-4">
                        <button type="submit" class="btn-custom" id="submitBtn">
                            <i class="bi bi-plus-circle-fill"></i> ADD BALANCE
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// One-time click: disable on submit to prevent double post
(function() { 
    var form = document.getElementById('balanceForm');
    var btn  = document.getElementById('submitBtn');
    if (!form || !btn) return;
    form.addEventListener('submit', function(){
        btn.disabled = true;
        // Updating innerHTML to match the neon theme style
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> PROCESSING...';
    });
})();
</script>

<?= $this->endSection() ?>