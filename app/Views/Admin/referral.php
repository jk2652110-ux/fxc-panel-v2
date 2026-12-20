<?php
include('conn.php');
include('mail.php');

// For Highest id Ref
$sqli = "SELECT * FROM referral_code
ORDER BY id_reff DESC
LIMIT 1;";
$result = mysqli_query($conn, $sqli);
$id_reff = mysqli_fetch_assoc($result);

// For Referral Code
$sql = "SELECT Referral FROM referral_code";
$result = mysqli_query($conn, $sql);
$refcode = mysqli_fetch_assoc($result);
$row = $refcode;
?>

<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<style>
/* ===== DARK & NEON THEME ===== */
:root {
    --card: #1d1235;
    --border: #3a2a5e;
    --accent: #a855f7;
    --text: #ffffff;
    --muted: #a99cc4;
    --danger: #ff4d6d;
    --bg: #0f0820;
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
    grid-template-columns: 1fr 1.4fr;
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
    outline: none; border-color: var(--accent); background: rgba(168, 85, 247, 0.03);
    box-shadow: 0 0 10px rgba(168,85,247,.1);
}
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); font-family: 'Poppins', sans-serif; }
select.form-control-custom option { background: var(--card); color: #fff; }

.invalid-feedback { display: block; color: var(--danger); font-size: 11px; margin-top: 6px; font-family: 'Space Mono', monospace; }

/* Input Group adjustments for Dark Theme */
.input-group .input-group-text {
    background: rgba(255,255,255,.02); color: var(--muted); 
    border: 1px solid var(--border); border-right: none; border-radius: 8px 0 0 8px;
    transition: 0.2s;
}
.input-group .form-control-custom { border-radius: 0 8px 8px 0 !important; }
.input-group:focus-within .input-group-text { border-color: var(--accent); color: var(--accent); }

/* Control Buttons Elements */
.btn-custom {
    background: rgba(168, 85, 247, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 14px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(168,85,247,.3); }

/* Table Overrides */
.table-responsive { width: 100%; }
table.table { color: var(--text) !important; border-color: var(--border) !important; margin-bottom: 0; }
table.table thead th {
    border-bottom: 1px solid var(--border) !important;
    white-space: nowrap; text-transform: uppercase; font-size: 12px; 
    letter-spacing: .5px; font-family: 'Space Mono', monospace; color: var(--muted);
    vertical-align: middle; background: rgba(255,255,255,0.01) !important; border-top: none;
}
table.table tbody td { vertical-align: middle; border-color: var(--border) !important; font-size: 13px; }
table.table tbody tr:hover { background: rgba(168, 85, 247, 0.03) !important; }

/* Custom Code highlighting for Referral Codes */
code {
    font-family: 'Space Mono', monospace;
    color: var(--accent);
    background: rgba(168, 85, 247, 0.1);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid rgba(168, 85, 247, 0.2);
    font-size: 12px;
}

/* Search box */
.search-container {
    position: relative;
    margin-bottom: 20px;
}
.search-container .form-control-custom {
    padding-right: 40px;
    font-family: 'Poppins', sans-serif;
}
.search-container i {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
}
.search-container:focus-within i { color: var(--accent); }

/* No results message */
.no-results {
    display: none;
    text-align: center;
    padding: 40px 20px;
    color: var(--muted);
    border: 1px dashed var(--border);
    border-radius: 8px;
    background: rgba(255,255,255,0.01);
}
.no-results p { font-family: 'Space Mono', monospace; font-size: 13px; margin: 10px 0 0 0; text-transform: uppercase; }
</style>

<div class="page-container">
    <div class="row mb-2">
        <div class="col-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
    </div>

    <div class="layout-grid">
        <!-- LEFT: Generate Referral -->
        <div class="panel-card" style="height: fit-content;">
            <div class="panel-head">
                <div class="title"><i class="bi bi-key-fill"></i> GENERATE REFERRAL CODE</div>
            </div>
            <div class="panel-body">
                <?= form_open() ?>
                    <label class="form-label">DEVICE</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                        <input type="number" class="form-control-custom" name="max_devices" id="max_devices" min="1" max="9999" value="<?= old('max_devices', 1) ?>">
                    </div>
                    <div class="form-text" style="margin-top:-8px; margin-bottom:14px;">Kitne devices (registrations) par ye referral use ho sakta hai.</div>
                    <?php if ($validation->hasError('max_devices')) : ?>
                        <div class="invalid-feedback mb-3" style="margin-top: -10px;"><?= $validation->getError('max_devices') ?></div>
                    <?php endif; ?>

                    <label class="form-label">SET SALDO AMOUNT</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-coin"></i></span>
                        <input type="number" class="form-control-custom" name="set_saldo" id="set_saldo" minlength="1" maxlength="11" value="5">
                    </div>
                    <?php if ($validation->hasError('set_saldo')) : ?>
                        <div class="invalid-feedback mb-3" style="margin-top: -10px;"><?= $validation->getError('set_saldo') ?></div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="accExpire" class="form-label">ACCOUNT EXPIRATION</label>
                        <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'accExpire', 'id' => 'accExpire'], $accExpire, old('accExpire') ?: 9999) ?>
                        <?php if ($validation->hasError('accExpire')) : ?>
                            <div class="invalid-feedback"><?= $validation->getError('accExpire') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="accLevel" class="form-label">ACCOUNT LEVEL</label>
                        <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'accLevel', 'id' => 'accLevel'], $accLevel, old('accLevel') ?: '') ?>
                        <?php if ($validation->hasError('accLevel')) : ?>
                            <div class="invalid-feedback"><?= $validation->getError('accLevel') ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-custom">
                        <i class="bi bi-lightning-charge-fill"></i> GENERATE CODE
                    </button>
                <?= form_close() ?>
            </div>
        </div>

        <!-- RIGHT: History -->
        <div class="panel-card">
            <div class="panel-head">
                <div class="title"><i class="bi bi-clock-history"></i> CODE HISTORY <?= isset($total_code) ? "<span style='color:var(--muted); font-size:12px; margin-left:8px;'>(TOTAL {$total_code})</span>" : "" ?></div>
            </div>
            <div class="panel-body">
                <!-- Search Box -->
                <div class="search-container">
                    <input type="text" class="form-control-custom" id="searchInput" placeholder="Search referrals, saldo, used by...">
                    <i class="bi bi-search"></i>
                </div>
                
                <?php if ($code) : ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center" id="referralTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>REFERRAL</th>
                                    <th>HASHED</th>
                                    <th>SALDO</th>
                                    <th>DEVICE</th>
                                    <th>LEVEL</th>
                                    <th>EXPIRATION</th>
                                    <th>USED BY</th>
                                    <th>CREATED BY</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($code as $c) : ?>
                                    <tr>
                                        <td style="font-family:'Space Mono', monospace;"><?= $c->id_reff ?></td>
                                        <td><code><?= $c->Referral ?></code></td>
                                        <td><code><?= substr($c->code, 1, 15) ?>...</code></td>
                                        <td style="color:var(--accent); font-family:'Space Mono', monospace;">₹<?= $c->set_saldo ?></td>
                                        <td style="font-family:'Space Mono', monospace; color: <?= ((int)($c->used_count ?? 0) >= (int)($c->max_devices ?? 1)) ? 'var(--danger)' : 'var(--info)' ?>;">
                                            <?= (int) ($c->used_count ?? 0) ?>/<?= (int) ($c->max_devices ?? 1) ?> <?= (int) ($c->max_devices ?? 1) === 1 ? 'Device' : 'Devices' ?>
                                        </td>
                                        <td><?= $c->level ?></td>
                                        <td style="font-size: 12px; color: var(--muted); font-family: 'Space Mono', monospace;"><?= $c->acc_expiration ?></td>
                                        <td style="color: <?= $c->used_by ? 'var(--info)' : 'var(--muted)' ?>;"><?= $c->used_by ?: '—' ?></td>
                                        <td><?= $c->created_by ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="no-results" id="noResults">
                            <i class="bi bi-hdd-network" style="font-size: 2.5rem; color: var(--border);"></i>
                            <p>NO MATCHING REFERRALS FOUND</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="no-results" style="display: block;">
                        <i class="bi bi-inbox" style="font-size: 2.5rem; color: var(--border);"></i>
                        <p>NO CODES FOUND</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('referralTable');
    const noResults = document.getElementById('noResults');
    
    if (searchInput && table) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent.toLowerCase();
                    if (cellText.includes(searchText)) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
                if (found) visibleCount++;
            }
            
            // Show/hide no results message
            if (noResults) {
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
                table.style.display = visibleCount === 0 ? 'none' : 'table';
            }
        });
    }
});
</script>

<?= $this->endSection() ?>