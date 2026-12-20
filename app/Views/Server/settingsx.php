<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<style>
/* ===== DARK & NEON THEME (Premium Cyberpunk) ===== */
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
    overflow-x: hidden;
}

.page-container {
    width: 98%;
    max-width: 1200px;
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
    transition: transform 0.2s ease;
    animation: fadeIn 0.4s ease-out forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.panel-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    border-color: rgba(255,255,255,0.1);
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
.panel-head .title i { color: var(--accent); font-size: 18px; filter: drop-shadow(0 0 5px rgba(0,229,160,0.4)); }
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

/* Validation Error Text */
.text-danger-custom {
    color: var(--danger); font-size: 11px; margin-top: 6px; display: block;
    font-family: 'Space Mono', monospace;
}

/* Control Buttons Elements */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 14px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { 
    background: var(--accent); color: #000; 
    box-shadow: 0 0 15px rgba(0,229,160,.3); 
}

/* Info text */
.status-text { color: var(--muted); font-size: .9rem; }
</style>

<div class="page-container">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>

        <?php if($user->level == 1) : ?>
        <div class="col-lg-6 mx-auto mt-2">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-terminal"></i> PANEL NAME CONFIGURATION</div>
                </div>
                <div class="panel-body">
                    <?= form_open('settings/updateSiteName') ?>
                        <div class="mb-4">
                            <label for="base_name" class="form-label">WEBSITE NAME</label>
                            <input
                                type="text"
                                name="base_name"
                                id="base_name"
                                class="form-control-custom"
                                value="<?= esc(defined('BASE_NAME') ? BASE_NAME : 'My Site') ?>"
                                placeholder="Enter your site name"
                            >
                            <?php if ($validation->hasError('base_name')) : ?>
                                <span class="text-danger-custom"><?= $validation->getError('base_name') ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn-custom">
                                <i class="bi bi-save-fill"></i> UPDATE SITE NAME
                            </button>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>