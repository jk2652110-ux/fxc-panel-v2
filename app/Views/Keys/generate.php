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
    max-width: 1200px;
    margin: 16px auto 20px;
}

.layout-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 16px;
}
@media (max-width: 992px) {
    .layout-grid { grid-template-columns: 1fr; }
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
    transition: all 0.2s; box-sizing: border-box;
}
.form-control-custom:focus {
    outline: none; border-color: var(--accent); background: rgba(0, 229, 160, 0.03);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); }
.form-control-custom:disabled, .form-control-custom[readonly] {
    background: rgba(255,255,255,.03); color: var(--accent); cursor: not-allowed; border-color: var(--border); font-family: 'Space Mono', monospace;
}
select.form-control-custom option { background: var(--card); color: #fff; }

/* Custom Checkbox Matching Theme */
.form-check-input {
    background-color: rgba(255,255,255,0.05);
    border: 1px solid var(--border);
    cursor: pointer;
}
.form-check-input:checked {
    background-color: var(--accent);
    border-color: var(--accent);
    box-shadow: 0 0 8px rgba(0, 229, 160, 0.4);
}
.form-check-input:focus {
    box-shadow: 0 0 0 3px rgba(0, 229, 160, 0.25);
}
.form-check-label {
    color: var(--text);
    font-size: 13px;
    cursor: pointer;
}

/* Control Buttons Elements */
.btn-icon {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    color: var(--muted); padding: 8px 14px; border-radius: 6px; font-size: 12px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-icon:hover { color: var(--accent); border-color: var(--accent); background: rgba(0,229,160,0.1); }

.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 14px; border-radius: 8px;
    font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

/* Tips Area Typography */
.info-text {
    color: var(--muted); font-size: 13px; line-height: 1.6;
}
.info-text em { color: var(--accent); font-style: normal; font-family: 'Space Mono', monospace; }

/* ===== THEMED POPUP MODAL ===== */
.modal-backdrop-custom {
    position: fixed; inset: 0; background: rgba(15,15,22,.85); display: none;
    align-items: center; justify-content: center; z-index: 1050; backdrop-filter: blur(4px);
}
.modal-card {
    width: min(94vw, 560px); background: var(--card); border: 1px solid var(--border);
    border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,.5);
    transform: translateY(20px); opacity: 0; transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    overflow: hidden;
}
.modal-card.show { transform: translateY(0); opacity: 1; }

.modal-top {
    padding: 16px 20px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(255,255,255,0.01);
}
.modal-title-custom {
    font-weight: 600; font-size: 15px; font-family: 'Space Mono', monospace;
    display: flex; align-items: center; gap: 10px; color: var(--text);
}
.success-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 8px var(--accent); }
.modal-close-btn { background: transparent; border: none; color: var(--muted); font-size: 24px; cursor: pointer; line-height: 1; transition: 0.2s; }
.modal-close-btn:hover { color: var(--danger); }

.modal-body-custom { padding: 20px; }
.kv-grid { display: grid; grid-template-columns: 140px 1fr; gap: 10px; font-size: 13px; color: var(--muted); font-family: 'Space Mono', monospace; }
.kv-grid strong { color: var(--text); font-weight: normal; }

.modal-hr { height: 1px; background: var(--border); margin: 16px 0; }
.keys-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; font-family: 'Space Mono', monospace; font-size: 12px; color: var(--muted); }
.keys-box {
    background: #0d0d14; color: var(--accent); border: 1px solid var(--border);
    border-radius: 8px; padding: 14px; font-family: 'Space Mono', monospace;
    min-height: 60px; max-height: 120px; overflow: auto; white-space: pre-wrap; font-size: 14px;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
}

.modal-actions-custom {
    padding: 16px 20px; border-top: 1px solid var(--border);
    display: flex; gap: 10px; align-items: center; justify-content: space-between;
    background: rgba(255,255,255,0.01);
}
.btn-action {
    background: transparent; color: var(--muted); border: 1px solid var(--border);
    border-radius: 6px; padding: 8px 16px; font-size: 12px; font-weight: 600; cursor: pointer;
    font-family: 'Space Mono', monospace; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px;
}
.btn-action:hover { border-color: var(--accent); color: var(--accent); }
.btn-action-close {
    background: rgba(255,77,109,.1); border-color: rgba(255,77,109,.3); color: var(--danger);
}
.btn-action-close:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

.copy-tag { color: var(--accent); font-size: 11px; margin-left: 8px; display: none; }
.show-flex { display: flex !important; }
</style>

<div class="page-container">
    <?= $this->include('Layout/msgStatus') ?>

    <div class="layout-grid">
        <div class="panel-card">
            <div class="panel-head">
                <div class="title"><i class="bi bi-key-fill"></i> CREATE LICENSE</div>
                <a class="btn-icon" href="<?= site_url('keys') ?>"><i class="bi bi-people-fill"></i> View Keys</a>
            </div>
            
            <div class="panel-body">
                <?= form_open() ?>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <label for="game" class="form-label">Game</label>
                        <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'game', 'id' => 'game'], $game, old('game') ?: '') ?>
                        <?php if ($validation->hasError('game')) : ?>
                            <small class="text-danger" style="font-family:'Space Mono', monospace; font-size: 11px;"><?= $validation->getError('game') ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <label for="max_devices" class="form-label">Max Devices</label>
                        <input type="number" name="max_devices" id="max_devices" class="form-control-custom" placeholder="1" value="<?= old('max_devices') ?: 1 ?>">
                        <?php if ($validation->hasError('max_devices')) : ?>
                            <small class="text-danger" style="font-family:'Space Mono', monospace; font-size: 11px;"><?= $validation->getError('max_devices') ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="duration" class="form-label">Duration</label>
                    <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'duration', 'id' => 'duration'], $duration, old('duration') ?: '') ?>
                    <?php if ($validation->hasError('duration')) : ?>
                        <small class="text-danger" style="font-family:'Space Mono', monospace; font-size: 11px;"><?= $validation->getError('duration') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" value="" name="check" onchange="fupi(this)" id="check">
                    <label class="form-check-label" for="check">Custom Key</label>
                </div>

                <div class="mb-4" id="customInputWrapper">
                    <label for="custom" id="cuslabel" class="form-label">Input Your Key</label>
                    <input type="text" minlength="4" maxlength="16" name="cuslicense" class="form-control-custom" id="custom" placeholder="Enter custom license string">
                </div>

                <input type="text" id="textinput" name="custominput" hidden>

                <div class="mb-4">
                    <label for="estimation" class="form-label">Estimation</label>
                    <input type="text" id="estimation" class="form-control-custom" placeholder="Your order will total" readonly>
                </div>

                <button type="submit" class="btn-custom">
                    <i class="bi bi-cpu-fill"></i> Generate License
                </button>
                <?= form_close() ?>
            </div>
        </div>

        <div class="panel-card" style="height: fit-content;">
            <div class="panel-head">
                <div class="title"><i class="bi bi-info-square-fill"></i> TIPS & INFO</div>
            </div>
            <div class="panel-body info-text">
                <p class="mb-3">Price is calculated automatically based on:</p>
                <div class="mb-3" style="padding: 10px; border: 1px dashed var(--border); border-radius: 6px; background: rgba(255,255,255,0.02); text-align: center;">
                    <em>Devices × Unit Price (Duration)</em>
                </div>
                <p class="mb-0">After generation, a terminal popup will open with your newly generated key. You can copy it to your clipboard or download it as a text file.</p>
            </div>
        </div>
    </div>
</div>

<div id="licenseModalBackdrop" class="modal-backdrop-custom">
    <div class="modal-card" id="licenseModal">
        <div class="modal-top">
            <div class="modal-title-custom"><span class="success-dot"></span> KEY GENERATED</div>
            <button class="modal-close-btn" onclick="closeModal()">×</button>
        </div>

        <div class="modal-body-custom">
            <div class="kv-grid">
                <div><i class="bi bi-controller"></i> <strong>GAME:</strong></div>         <div id="mGame">-</div>
                <div><i class="bi bi-clock-history"></i> <strong>DURATION:</strong></div>   <div id="mDuration">-</div>
                <div><i class="bi bi-phone"></i> <strong>DEVICES:</strong></div>            <div id="mDevices">-</div>
                <div><i class="bi bi-wallet2"></i> <strong>COST:</strong></div>             <div id="mCost">-</div>
            </div>

            <div class="modal-hr"></div>

            <div class="keys-header">
                <div><i class="bi bi-key-fill"></i> GENERATED KEY</div>
                <div id="mCount" style="color:var(--text);">1 KEY</div>
            </div>
            <div id="keysBox" class="keys-box"></div>
        </div>

        <div class="modal-actions-custom">
            <div>
                <button class="btn-action" onclick="copyAll()">
                    <i class="bi bi-clipboard"></i> COPY KEY 
                    <span id="copiedTag" class="copy-tag">COPIED!</span>
                </button>
                <button class="btn-action" onclick="downloadKeys()">
                    <i class="bi bi-download"></i> DOWNLOAD
                </button>
            </div>
            <button class="btn-action btn-action-close" onclick="closeModal()">
                <i class="bi bi-x-circle-fill"></i> CLOSE
            </button>
        </div>
    </div>
</div>

<script>
    // ===== Live Price Estimation =====
    $(document).ready(function() {
        var price = JSON.parse('<?= $price ?>');

        updatePrice();
        $("#max_devices, #duration, #game").on("change keyup", updatePrice);

        function updatePrice(){
            var device = parseInt($("#max_devices").val() || 1, 10);
            var durate = $("#duration").val();
            var unit   = Number(price[durate]);

            if (isNaN(device) || device < 1) device = 1;

            if(!isNaN(unit)){
                var total = device * unit; // always single key
                $("#estimation").val("$ " + total.toFixed(2));
            } else {
                $("#estimation").val('Estimation error');
            }
        }

        // init custom key visibility
        $("#custom, #cuslabel").hide();
    });

    // Custom Key Toggle Logic
    function fupi(obj) {
        if($(obj).is(":checked")){
            $("#custom, #cuslabel").show();
            $("#textinput").val("custom");
            $("#custom").removeAttr('required');
        } else {
            $("#custom, #cuslabel").hide();
            $("#textinput").val("auto");
        }
    }

    // ===== Modal Open on Flashdata =====
    <?php
        $fk     = session()->getFlashdata('user_key');        // string
        $f_game = session()->getFlashdata('game');
        $f_dur  = session()->getFlashdata('duration');
        $f_dev  = session()->getFlashdata('max_devices');
        $f_cost = session()->getFlashdata('total_cost');      // optional
    ?>
    const flashKey  = <?= json_encode($fk ?? null) ?>;
    const flashGame = <?= json_encode($f_game ?? null) ?>;
    const flashDur  = <?= json_encode($f_dur ?? null) ?>;
    const flashDev  = <?= json_encode($f_dev ?? null) ?>;
    const flashTotal= <?= json_encode($f_cost ?? null) ?>;

    document.addEventListener('DOMContentLoaded', function(){
        if(flashKey){
            let keyText = String(flashKey).trim();
            try {
                const priceMap = JSON.parse('<?= $price ?>');
                const unit = Number(priceMap[flashDur]);
                const computed = (!isNaN(unit) ? Number((Number(flashDev||1) * unit).toFixed(2)) : null);
                const finalCost = (flashTotal && !isNaN(Number(flashTotal))) ? Number(Number(flashTotal).toFixed(2)) : computed;

                openModal({
                    game: flashGame, dur: flashDur, dev: flashDev,
                    cost: finalCost, key: keyText
                });
            } catch(e) {
                openModal({ game: flashGame, dur: flashDur, dev: flashDev, key: keyText });
            }
        }
    });

    // Terminal Popup Controllers
    function openModal(meta){
        document.getElementById('mGame').textContent     = meta.game ?? '-';
        document.getElementById('mDuration').textContent = meta.dur ? (meta.dur + (isNaN(meta.dur) ? '' : 'H')) : '-';
        document.getElementById('mDevices').textContent  = meta.dev ?? '-';
        document.getElementById('mCost').textContent     = (meta.cost != null && !isNaN(meta.cost)) ? ('$ ' + Number(meta.cost).toFixed(2)) : '-';

        const keysBox = document.getElementById('keysBox');
        keysBox.textContent = meta.key ?? '';
        document.getElementById('mCount').textContent = '1 KEY';

        const backdrop = document.getElementById('licenseModalBackdrop');
        const modal = document.getElementById('licenseModal');
        backdrop.classList.add('show-flex');
        setTimeout(() => modal.classList.add('show'), 10);

        copyAll(true);
    }

    function closeModal(){
        const backdrop = document.getElementById('licenseModalBackdrop');
        const modal = document.getElementById('licenseModal');
        modal.classList.remove('show');
        setTimeout(() => backdrop.classList.remove('show-flex'), 300);
    }

    function copyAll(silent=false){
        const box = document.getElementById('keysBox');
        const range = document.createRange();
        range.selectNodeContents(box);
        const sel = window.getSelection();
        sel.removeAllRanges(); sel.addRange(range);
        document.execCommand('copy');
        sel.removeAllRanges();
        
        if(!silent){
            const tag = document.getElementById('copiedTag');
            tag.style.display = 'inline';
            setTimeout(() => tag.style.display = 'none', 1500);
        }
    }

    function downloadKeys(){
        const key = document.getElementById('keysBox').textContent.trim();
        if(!key) return;
        const blob = new Blob([key + '\n'], {type: 'text/plain'});
        const url  = URL.createObjectURL(blob);
        const a = document.createElement('a');
        const ts = new Date().toISOString().slice(0,10);
        a.href = url; a.download = `key-${ts}.txt`;
        document.body.appendChild(a); a.click(); a.remove();
        URL.revokeObjectURL(url);
    }
</script>
<?= $this->endSection() ?>