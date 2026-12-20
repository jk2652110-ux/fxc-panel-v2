<?= $this->extend('Layout/Starter') ?>

<?= $this->section('css') ?>
<style>
/* ===== DARK & NEON THEME (Dashboard Match) ===== */
.panel-card {
    background: var(--card, #1e1e2d);
    border: 1px solid var(--border, #2b2b40);
    border-radius: var(--radius, 12px);
    overflow: hidden;
    margin: 16px auto;
    max-width: 900px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.panel-head {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border, #2b2b40);
    display: flex; align-items: center; justify-content: space-between;
    font-size: 14px; font-family: 'Space Mono', monospace;
    color: var(--muted, #a1a5b7); letter-spacing: .5px;
    background: rgba(255,255,255,0.01);
}
.panel-head .title { display: flex; align-items: center; gap: 8px; color: var(--text, #ffffff); font-weight: 600; }
.panel-head i.title-icon { color: var(--accent, #00e5a0); font-size: 16px; }

.panel-body { padding: 24px; }

/* Buttons */
.btn-icon {
    background: rgba(255,255,255,0.05); border: 1px solid var(--border, #2b2b40);
    color: var(--muted, #a1a5b7); padding: 6px 12px; border-radius: 6px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center;
}
.btn-icon:hover { color: var(--accent, #00e5a0); border-color: var(--accent, #00e5a0); background: rgba(0,229,160,0.1); }

.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent, #00e5a0);
    border: 1px solid var(--accent, #00e5a0); padding: 12px 24px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover:not(:disabled) { background: var(--accent, #00e5a0); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }
.btn-custom:disabled { opacity: 0.5; cursor: not-allowed; border-color: var(--border, #2b2b40); color: var(--muted, #a1a5b7); background: transparent; }

/* Forms */
.form-label {
    display: block; font-size: 12px; color: var(--muted, #a1a5b7);
    margin-bottom: 8px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.form-control-custom {
    width: 100%; background: rgba(255,255,255,.02); border: 1px solid var(--border, #2b2b40);
    color: var(--text, #ffffff); border-radius: 8px; padding: 12px 14px; font-size: 13px;
    transition: all 0.2s; box-sizing: border-box;
}
.form-control-custom:focus { outline: none; border-color: var(--accent, #00e5a0); background: rgba(0, 229, 160, 0.03); box-shadow: 0 0 10px rgba(0,229,160,.1); }
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); }
.form-control-custom:disabled, .form-control-custom[readonly] { background: rgba(255,255,255,.03); color: #6b7a96; cursor: not-allowed; border-color: rgba(255,255,255,.05); }

select.form-control-custom option { background: #1e1e2d; color: #fff; }

.badge-neon {
    background: rgba(0,229,160,0.1); color: var(--accent, #00e5a0);
    border: 1px solid rgba(0,229,160,0.3); padding: 2px 8px; border-radius: 99px;
    font-size: 11px; font-family: 'Space Mono', monospace; display: inline-block;
}
.text-danger-custom { color: #ff4d6d; font-size: 11px; margin-top: 6px; display: block; font-family: 'Space Mono', monospace; }
.text-muted-custom { color: #6b7a96; font-size: 11px; text-transform: none; font-family: 'Poppins', sans-serif; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= $this->include('Layout/msgStatus') ?>

<div class="panel-card">
    <div class="panel-head">
        <div class="title">
            <i class="bi bi-key-fill title-icon"></i> KEY INFORMATION
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('keys/generate') ?>" class="btn-icon" title="Generate New Key">
                <i class="bi bi-person-plus-fill"></i>
            </a>
            <a href="<?= site_url('keys') ?>" class="btn-icon" title="All Keys">
                <i class="bi bi-people-fill"></i>
            </a>
        </div>
    </div>

    <div class="panel-body">
        <?= form_open('keys/edit') ?>
        <input type="hidden" name="id_keys" value="<?= $key->id_keys ?>">

        <div class="row">
            <?php if (($user->level == 1) || ($user->level == 2)) : ?>
                <div class="col-md-6 mb-4">
                    <label for="game" class="form-label">Game</label>
                    <input type="text" name="game" id="game" class="form-control-custom"
                           value="<?= old('game') ?: $key->game ?>" placeholder="Game name">
                    <?php if ($validation->hasError('game')) : ?>
                        <small class="text-danger-custom"><?= $validation->getError('game') ?></small>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="user_key" class="form-label">License Key</label>
                    <input type="text" name="user_key" id="user_key" class="form-control-custom"
                           value="<?= old('user_key') ?: $key->user_key ?>" placeholder="RandomKey">
                    <?php if ($validation->hasError('user_key')) : ?>
                        <small class="text-danger-custom"><?= $validation->getError('user_key') ?></small>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="duration" class="form-label">Duration <span class="text-muted-custom">(hours)</span></label>
                    <input type="number" name="duration" id="duration" class="form-control-custom"
                           value="<?= old('duration') ?: $key->duration ?>" placeholder="3">
                    <?php if ($validation->hasError('duration')) : ?>
                        <small class="text-danger-custom"><?= $validation->getError('duration') ?></small>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="max_devices" class="form-label">Max Devices</label>
                    <input type="number" name="max_devices" id="max_devices" class="form-control-custom"
                           value="<?= old('max_devices') ?: $key->max_devices ?>" placeholder="3">
                    <?php if ($validation->hasError('max_devices')) : ?>
                        <small class="text-danger-custom"><?= $validation->getError('max_devices') ?></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="col-md-6 mb-4">
                <label for="status" class="form-label">Status</label>
                <?php $sel_status = ['' => '— Select Status —', '0' => 'Banned/Block', '1' => 'Active']; ?>
                <?= form_dropdown(['class' => 'form-select form-control-custom', 'name' => 'status', 'id' => 'status'], $sel_status, $key->status) ?>
                <?php if ($validation->hasError('status')) : ?>
                    <small class="text-danger-custom"><?= $validation->getError('status') ?></small>
                <?php endif; ?>
            </div>

            <div class="col-md-6 mb-4">
                <label for="registrator" class="form-label">Registrator</label>
                <input type="text" name="registrator" id="registrator" class="form-control-custom"
                       value="<?= old('registrator') ?: $key->registrator ?>" placeholder="nata">
                <?php if ($validation->hasError('registrator')) : ?>
                    <small class="text-danger-custom"><?= $validation->getError('registrator') ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12 mb-4">
                <label for="expired_date" class="form-label">
                    Expiration <?= !$key->expired_date ? '<span class="text-muted-custom">(Not started yet)</span>' : '' ?>
                </label>
                <input type="text" name="expired_date" id="expired_date" class="form-control-custom"
                       value="<?= old('expired_date') ?: $key->expired_date ?>" placeholder="<?= $time::now() ?>">
                <?php if ($validation->hasError('expired_date')) : ?>
                    <small class="text-danger-custom"><?= $validation->getError('expired_date') ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12 mb-4">
                <label for="devices" class="form-label d-flex align-items-center gap-2">
                    Devices
                    <span class="badge-neon" id="devBadge"><?= $key_info->total ?>/<?= $key->max_devices ?></span>
                    <span class="text-muted-custom">(Separate with new lines)</span>
                </label>
                <textarea class="form-control-custom" name="devices" id="devices"
                          rows="<?= ($key_info->total > $key->max_devices) ? 3 : max($key_info->total, 3) ?>"
                          style="min-height:100px; resize: vertical;"><?= old('devices') ?: ($key_info->total ? $key_info->devices : '') ?></textarea>
                <?php if ($validation->hasError('devices')) : ?>
                    <small class="text-danger-custom"><?= $validation->getError('devices') ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12 mt-2">
                <button type="submit" class="btn-custom" id="updateBtn" disabled>
                    <i class="bi bi-save-fill me-1"></i> Update Key
                </button>
            </div>
        </div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
$(document).ready(function () {
    // Lock fields based on user level
    var level = "<?= $user->level ?>";
    if (level != 1) {
        $("#registrator, #expired_date, #devices").attr('disabled', true);
    }

    // Enable update button on any change
    $("input, select, textarea").on("input change", function () {
        $("#updateBtn").prop('disabled', false);
    });

    // Update device badge and textarea rows when max_devices changes
    var total = "<?= $key_info->total ?>";
    $("#max_devices").on("input change", function () {
        var maxVal = Number($(this).val() || 0);
        $("#devBadge").text(total + "/" + (maxVal || 0));
        if (maxVal > 0) {
            $("#devices").attr('rows', Math.max(total, 3));
        }
    });
});
</script>
<?= $this->endSection() ?>