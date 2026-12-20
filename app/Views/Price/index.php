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
    width: 96%;
    max-width: 1200px;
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
    text-transform: uppercase; margin: 0;
}
.panel-head .title i { color: var(--accent); font-size: 18px; }
.panel-body { padding: 24px; }

/* Stats Cards */
.stat-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: 12px; text-align: center; padding: 20px 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100%;
}
.stat-card:hover {
    transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    border-color: rgba(0, 229, 160, 0.3);
}
.stat-icon { font-size: 24px; margin-bottom: 12px; color: var(--accent); }
.stat-value {
    font-size: 28px; font-weight: 700; margin-bottom: 4px;
    font-family: 'Space Mono', monospace; color: var(--text);
    text-shadow: 0 0 10px rgba(0, 229, 160, 0.2);
}
.stat-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; font-family: 'Space Mono', monospace; }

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

.hint-text {
    display: block; color: var(--muted); font-size: 11px;
    margin-top: 8px; font-family: 'Space Mono', monospace;
}

/* Custom Alerts */
.alert-custom {
    padding: 14px 18px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;
    display: flex; align-items: center; gap: 12px; font-family: 'Space Mono', monospace;
    background: rgba(255,255,255,0.02); border: 1px solid var(--border); color: var(--text);
}
.alert-success-custom { border-left: 4px solid var(--accent); }
.alert-success-custom i { color: var(--accent); font-size: 16px; }
.alert-danger-custom { border-left: 4px solid var(--danger); }
.alert-danger-custom i { color: var(--danger); font-size: 16px; }

/* Buttons */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 20px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

.btn-icon {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    color: var(--muted); padding: 6px 12px; border-radius: 6px; font-size: 12px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-icon:hover { color: var(--accent); border-color: var(--accent); background: rgba(0,229,160,0.1); }

.btn-action-delete {
    background: rgba(255, 77, 109, 0.1); color: var(--danger); border: 1px solid rgba(255, 77, 109, 0.3);
    padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-flex;
    align-items: center; gap: 6px; font-family: 'Space Mono', monospace; transition: 0.2s; cursor: pointer;
}
.btn-action-delete:hover { background: var(--danger); color: #fff; border-color: var(--danger); box-shadow: 0 0 10px rgba(255,77,109,0.3); }

/* List Group */
.list-group-custom { list-style: none; padding: 0; margin: 0; }
.list-group-item-custom {
    background: rgba(255,255,255,0.01); border: 1px solid var(--border);
    margin-bottom: 8px; border-radius: 8px; padding: 12px 16px;
    display: flex; justify-content: space-between; align-items: center;
    transition: background 0.2s, border-color 0.2s;
}
.list-group-item-custom:hover { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.1); }

.badge-neon {
    background: rgba(0, 148, 255, 0.15); color: #0094ff;
    border: 1px solid rgba(0, 148, 255, 0.3); padding: 4px 10px; border-radius: 6px;
    font-size: 11px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}

/* Animation */
.animate-in { animation: fadeInUp 0.5s ease forwards; opacity: 0; }
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Typography Headers inside Panels */
.section-subtitle {
    font-family: 'Space Mono', monospace; font-size: 13px; color: var(--text);
    margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;
    display: flex; align-items: center; gap: 8px;
}
.section-subtitle i { color: var(--accent); }
</style>

<?= $this->include('Layout/msgStatus') ?>
<div class="page-container">

    <!-- Alerts -->
    <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert-custom alert-success-custom animate-in" style="animation-delay: 0.1s;">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= esc(session()->getFlashdata('msg')) ?></div>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('err')): ?>
        <div class="alert-custom alert-danger-custom animate-in" style="animation-delay: 0.1s;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= esc(session()->getFlashdata('err')) ?></div>
        </div>
    <?php endif; ?>

    <!-- Stats Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3 mb-md-0 animate-in" style="animation-delay: 0.2s">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                <div class="stat-value"><?= count($overrides ?? []) ?></div>
                <div class="stat-label">Active Durations</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3 mb-md-0 animate-in" style="animation-delay: 0.3s">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-currency-rupee"></i></div>
                <div class="stat-value">
                    <?php 
                        if (!empty($overrides)) {
                            $total = array_sum($overrides);
                            echo "₹" . $total;
                        } else {
                            echo "₹0";
                        }
                    ?>
                </div>
                <div class="stat-label">Total Price Value</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3 mb-md-0 animate-in" style="animation-delay: 0.4s">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
                <div class="stat-value">
                    <?php 
                        if (!empty($overrides)) {
                            $avg = array_sum($overrides) / count($overrides);
                            echo "₹" . round($avg, 2);
                        } else {
                            echo "₹0";
                        }
                    ?>
                </div>
                <div class="stat-label">Average Price</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 animate-in" style="animation-delay: 0.5s">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-list-check"></i></div>
                <div class="stat-value"><?= !empty($durations) ? count($durations) : '0' ?></div>
                <div class="stat-label">Available Options</div>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="panel-card animate-in" style="animation-delay: 0.6s">
        <div class="panel-head">
            <div class="title"><i class="bi bi-currency-exchange"></i> PRICE & DURATION CONTROLS</div>
            <a href="<?= site_url('keys/generate') ?>" class="btn-icon"><i class="bi bi-key-fill"></i> GO TO GENERATE</a>
        </div>
        <div class="panel-body">
            <div class="row">
                <!-- ADD DURATION -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="section-subtitle"><i class="bi bi-plus-circle"></i> ADD / ACTIVATE DURATION</div>
                    <form method="post" action="<?= site_url('price/add') ?>" class="row g-3">
                        <?= csrf_field() ?>
                        <div class="col-md-6">
                            <label for="new_duration" class="form-label">NEW DURATION (HOURS)</label>
                            <input type="number" id="new_duration" name="duration" min="1" class="form-control-custom" placeholder="e.g. 24" required>
                            <span class="hint-text">Example: 24 (1 day), 72 (3 days), 720 (1 month)</span>
                        </div>
                        <div class="col-md-6">
                            <label for="new_price" class="form-label">PRICE (₹/DEVICE)</label>
                            <input type="number" id="new_price" name="price" min="1" class="form-control-custom" placeholder="e.g. 150" required>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-custom">
                                <i class="bi bi-save-fill"></i> ADD / ACTIVATE
                            </button>
                        </div>
                    </form>
                </div>

                <!-- UPDATE PRICE -->
                <div class="col-lg-6">
                    <div class="section-subtitle"><i class="bi bi-pencil-square"></i> UPDATE PRICE (ACTIVE DURATIONS)</div>
                    <?php if (!empty($durations)): ?>
                        <form method="post" action="<?= site_url('price/update') ?>" class="row g-3" id="updateForm">
                            <?= csrf_field() ?>
                            <div class="col-md-6">
                                <label for="duration" class="form-label">SELECT DURATION</label>
                                <select id="duration" name="duration" class="form-control-custom" required>
                                    <?php foreach ($durations as $d): ?>
                                        <option value="<?= $d ?>">
                                            <?php
                                                $label = $d < 24
                                                    ? "{$d} Hours"
                                                    : ($d % 720 === 0
                                                        ? ($d/720) . " Months"
                                                        : ($d % 24 === 0 ? ($d/24) . " Days" : "{$d} Hours"));
                                                if ($d === 1) $label = "1 Hours Trail";
                                                if ($d === 2) $label = "2 Hours Trail";
                                                echo strtoupper($label);
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="hint-text" id="currentPriceHelp">CURRENT: —</span>
                            </div>
                            <div class="col-md-6">
                                <label for="price" class="form-label">NEW PRICE (₹/DEVICE)</label>
                                <input type="number" id="price" name="price" min="1" class="form-control-custom" placeholder="e.g. 1200" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-custom">
                                    <i class="bi bi-arrow-repeat"></i> UPDATE PRICE
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert-custom" style="background: rgba(255,193,7,0.1); border-color: rgba(255,193,7,0.3); color: var(--warning);">
                            <i class="bi bi-exclamation-circle-fill"></i> No active durations found. Please add a duration first.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- CURRENT DURATIONS (ACTIVE) -->
    <?php if (!empty($overrides)): ?>
        <div class="panel-card animate-in" style="animation-delay: 0.7s">
            <div class="panel-head">
                <div class="title"><i class="bi bi-list-ul"></i> ACTIVE DURATIONS & PRICES</div>
                <span class="hint-text mt-0" style="color:var(--muted); margin:0;">Only active durations are shown</span>
            </div>
            <div class="panel-body">
                <ul class="list-group-custom">
                    <?php foreach ($overrides as $d => $p): ?>
                        <li class="list-group-item-custom">
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge-neon">
                                    <?php
                                        $label = $d < 24
                                            ? "{$d} Hours"
                                            : ($d % 720 === 0
                                                ? ($d/720) . " Months"
                                                : ($d % 24 === 0 ? ($d/24) . " Days" : "{$d} Hours"));
                                        if ($d === 1) $label = "1 Hours Trail";
                                        if ($d === 2) $label = "2 Hours Trail";
                                        echo $label;
                                    ?>
                                </span>
                                <strong style="font-family: 'Space Mono', monospace; font-size: 14px; color: var(--accent);">₹ <?= esc($p) ?></strong>
                            </div>
                            <form method="post" action="<?= site_url('price/delete/'.$d) ?>" class="m-0" onsubmit="return confirm('Remove this duration? It will be hidden from selection.');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-action-delete">
                                    <i class="bi bi-trash-fill"></i> REMOVE
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Auto-show current price and prefill input on duration change
    (function(){
        const priceMap = <?= json_encode($overrides ?? []) ?>; // {duration: price}
        const sel = document.getElementById('duration');
        const priceInput = document.getElementById('price');
        const help = document.getElementById('currentPriceHelp');

        function updateHelp(){
            if (!sel || !priceInput || !help) return;
            const d = sel.value;
            if (priceMap[d] !== undefined) {
                help.textContent = 'CURRENT: ₹ ' + priceMap[d];
                priceInput.placeholder = priceMap[d];
            } else {
                help.textContent = 'CURRENT: —';
            }
        }
        if (sel) {
            sel.addEventListener('change', updateHelp);
            updateHelp();
        }
    })();
    
    // Ensure animations run on load
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.animate-in');
        animatedElements.forEach(element => {
            element.style.animationPlayState = 'running';
        });
    });
</script>

<?= $this->endSection() ?>