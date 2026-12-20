<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<style>
/* ===== DARK & NEON THEME (Dashboard Match) ===== */
:root {
    --card: #1e1e2d;
    --border: #2b2b40;
    --accent: #00e5a0;
    --text: #ffffff;
    --muted: #a1a5b7;
    
    /* Fixed element spacing for toasts */
    --fixed-header-h: 64px;
    --fixed-footer-h: 0px;
    --toast-shift: 70px;
}

body {
    background: #151521; /* Solid dark background matching the theme */
    color: var(--text);
    font-family: 'Poppins', sans-serif;
    min-height: 100dvh;
}

.page-container { 
    width: 98%; 
    max-width: 1150px; 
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
    transition: transform 0.2s ease, margin-top 0.2s ease;
}
.page-container.toast-shift > .panel-card:first-of-type { 
    margin-top: var(--toast-shift); 
}

.panel-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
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

.head-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

/* Buttons matching theme */
.btn-icon {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    color: var(--muted); padding: 6px 12px; border-radius: 6px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center;
}
.btn-icon:hover { color: var(--accent); border-color: var(--accent); background: rgba(0,229,160,0.1); }

.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 6px 14px; border-radius: 6px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    font-family: 'Space Mono', monospace;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 10px rgba(0,229,160,.3); }

/* Dropdown */
.dropdown-menu {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    box-shadow: 0 12px 34px rgba(0,0,0,.45);
}
.dropdown-item { color: var(--text) !important; font-size: 13px; }
.dropdown-item:hover { background: rgba(255,255,255,.05) !important; }
.dropdown-header { color: var(--muted) !important; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
.dropdown-divider { border-top-color: var(--border) !important; }

/* Toolbar & Search */
.panel-body { padding: 20px; }
.toolbar { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-bottom: 16px; }

.searchbox {
    display: flex; align-items: center; gap: 8px; 
    border: 1px solid var(--border);
    background: rgba(255,255,255,.02); 
    padding: 8px 14px; 
    border-radius: 8px; 
    min-width: 260px;
    transition: all 0.2s;
}
.searchbox:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.searchbox i { color: var(--muted); }
.searchbox input { 
    background: transparent; border: none; color: var(--text); 
    width: 100%; outline: none; font-size: 13px;
}
.searchbox input::placeholder { color: rgba(255,255,255,0.2); }

/* DataTables Overrides */
.table-responsive { width: 100%; }
table.dataTable { color: var(--text) !important; border-color: var(--border) !important; }
table.dataTable thead th {
    border-bottom: 1px solid var(--border) !important;
    white-space: nowrap; text-transform: uppercase; font-size: 12px; 
    letter-spacing: .5px; font-family: 'Space Mono', monospace; color: var(--muted);
    vertical-align: middle; background: rgba(255,255,255,0.01);
}
table.dataTable tbody td { vertical-align: middle; border-color: var(--border) !important; font-size: 13px; }
table.dataTable tbody tr:hover { background: rgba(0, 229, 160, 0.03) !important; }
.table-bordered > :not(caption) > * { border-width: 0px 0; }
.table-bordered > :not(caption) > * > * { border-color: var(--border) !important; }

/* Pagination & Info for Dark Theme */
.dataTables_wrapper .dataTables_info { color: var(--muted) !important; font-size: 12px; }
.dataTables_wrapper .dataTables_paginate .paginate_button { color: var(--muted) !important; border: 1px solid transparent !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: rgba(255,255,255,0.05) !important; border-color: var(--border) !important; color: #fff !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current, 
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: rgba(0,229,160,0.1) !important; color: var(--accent) !important; border-color: var(--accent) !important;
}

/* Utilities */
.key-cell { 
    max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; 
    display: inline-block; vertical-align: middle; cursor: pointer; transition: all 0.2s ease;
    font-family: 'Space Mono', monospace;
}
.key-cell:hover { opacity: 0.8; color: var(--accent) !important; }
.key-sensi { filter: blur(4px); transition: filter .25s; }

/* Action Buttons inside table */
.btn-group .btn { border-radius: 6px; margin: 0 2px; padding: 4px 8px; font-size: 12px; }

/* Status badges */
.status-badge {
    padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;
    display: inline-flex; align-items: center; gap: 6px; line-height: 1;
    font-family: 'Space Mono', monospace; text-transform: uppercase;
}
table.dataTable .status-active { background-color: rgba(50, 210, 150, 0.15); color: #32d296 !important; border: 1px solid rgba(50, 210, 150, 0.3); }
table.dataTable .status-unused { background-color: rgba(13, 202, 240, 0.15); color: #0dcaf0 !important; border: 1px solid rgba(13, 202, 240, 0.3); }
table.dataTable .status-block { background-color: rgba(255, 107, 107, 0.15); color: #ff6b6b !important; border: 1px solid rgba(255, 107, 107, 0.3); }
table.dataTable .status-expired { background-color: rgba(255, 193, 7, 0.15); color: #ffc107 !important; border: 1px solid rgba(255, 193, 7, 0.3); }

/* SweetAlert Positioning */
.swal2-container {
    z-index: 100000 !important;
    padding-top: calc(var(--fixed-header-h) + env(safe-area-inset-top) + 8px) !important;
    padding-bottom: calc(var(--fixed-footer-h) + env(safe-area-inset-bottom) + 8px) !important;
}
.swal2-popup { margin-top: 0 !important; border: 1px solid var(--border); }
</style>

<div class="page-container">
    <?= $this->include('Layout/msgStatus') ?>

    <div class="panel-card">
        <div class="panel-head">
            <div class="title"><i class="bi bi-key-fill"></i> KEYS MANAGEMENT</div>

            <div class="head-actions">
                <button class="btn-icon" id="blur-out" title="Toggle Key Visibility">
                    <i class="bi bi-eye-slash"></i>
                </button>

                <div class="dropdown">
                    <button class="btn-custom dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear-fill me-1"></i> Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown">
                        <li>
                            <a class="dropdown-item" href="<?= site_url('keys/generate') ?>">
                                <i class="bi bi-plus-circle me-2" style="color: var(--accent);"></i>Generate Key
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= site_url('keys/deleteUnused') ?>">
                                <i class="bi bi-trash me-2"></i>Delete Unused Keys
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-warning" href="<?= site_url('keys/deleteExp') ?>">
                                <i class="bi bi-hourglass-bottom me-2"></i>Del-Expired Keys
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= site_url('keys/resetAl') ?>">
                                <i class="bi bi-bootstrap-reboot me-2"></i>Reset All Keys
                            </a>
                        </li>

                        <?php if (isset($user) && (int)$user->level === 1): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Owner Actions</h6></li>
                            <li>
                                <a class="dropdown-item text-warning" href="<?= site_url('keys/DelblockKeys') ?>">
                                    <i class="bi bi-slash-circle me-2"></i>Del-Banned/Blocked Keys
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= site_url('keys/delete/all') ?>">
                                    <i class="bi bi-exclamation-octagon-fill me-2"></i>Delete All Keys
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="panel-body">
            <div class="toolbar">
                <div class="searchbox">
                    <i class="bi bi-search"></i>
                    <input id="tableSearch" type="text" placeholder="Search keys, game, duration...">
                </div>
            </div>

            <?php if ($keylist) : ?>
                <div class="table-responsive">
                    <table id="datatable" class="table table-bordered text-center w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>GAME</th>
                                <th id="th-userkey" title="Click to reset ALL keys" style="cursor:pointer; color:var(--accent);">USER KEY</th>
                                <th>STATUS</th>
                                <th>DEVICES</th>
                                <th>DURATION</th>
                                <th>EXPIRATION</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            <?php else : ?>
                <p class="text-center" style="color:var(--muted); margin:20px 0; font-family:'Space Mono', monospace;">No keys found in database</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>

<script>
// Toast config: header ke niche + content shift
window.Toast = Swal.mixin({
    toast: true,
    position: 'top-center',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    background: '#1e1e2d',
    color: '#fff',
    willOpen: () => {
        const page = document.querySelector('.page-container');
        if (page) page.classList.add('toast-shift');
    },
    didClose: () => {
        const page = document.querySelector('.page-container');
        if (page) page.classList.remove('toast-shift');
    },
    didDestroy: () => {
        const page = document.querySelector('.page-container');
        if (page) page.classList.remove('toast-shift');
    },
    didOpen: (t) => { t.onmouseenter = Swal.stopTimer; t.onmouseleave = Swal.resumeTimer; }
});

// CSRF (CI4) — filled if enabled
const CSRF_NAME = '<?= function_exists("csrf_token") ? csrf_token() : "" ?>';
const CSRF_HASH = '<?= function_exists("csrf_hash") ? csrf_hash() : "" ?>';

let table;

<?php $__UL = isset($user) ? (int)$user->level : (int)(session('user_level') ?? 0); ?>
const USER_LEVEL = <?= $__UL ?>;

$(document).ready(function () {
    table = $('#datatable').DataTable({
        serverSide: true,
        order: [[0, "desc"]],
        ajax: "<?= site_url('keys/api') ?>",
        dom: '<"top">rt<"bottom"ip><"clear">', // Hides default search, uses our custom one
        columns: [
            { data: 'id', name: 'id_keys' },
            { data: 'game' },
            {
                data: 'user_key',
                render: function(data, type, row){
                    const safe = row.user_key ? row.user_key : '&mdash;';
                    const colorClass = (row.status && row.status.toString().toLowerCase() === 'active') ? 'style="color: var(--accent) !important;"' : '';
                    return `<span class="keyBlur key-sensi key-cell" title="${row.user_key ?? ''}" data-key="${row.user_key}" ${colorClass}>${safe}</span>`;
                }
            },
            {
                data: 'status',
                render: function(_, __, row) {
                    const raw = (row.status || '').toString().trim().toLowerCase();
                    let statusClass = 'status-block';
                    let statusText  = 'Blocked';

                    if (raw === 'active') {
                        statusClass = 'status-active';
                        statusText  = 'Active';
                    } else if (raw === 'un-used' || raw === 'unused' || raw === 'un used') {
                        statusClass = 'status-unused';
                        statusText  = 'Un-used';
                    } else if (raw === 'blocked' || raw === 'block' || raw === 'banned' || raw === 'ban') {
                        statusClass = 'status-block';
                        statusText  = 'Blocked';
                    } else if (raw === 'expired' || raw === 'expire' || raw === 'exp') {
                        statusClass = 'status-expired';
                        statusText  = 'Expired';
                    }

                    return `<span class="status-badge ${statusClass}">${statusText}</span>`;
                }
            },
            {
                data: 'devices',
                render: function(data, type, row){
                    const totalDevice = (row.devices ?? 0);
                    return `<span id="devMax-${row.user_key}" style="font-family:'Space Mono', monospace;">${totalDevice}/${row.max_devices}</span>`;
                }
            },
            { data: 'duration' },
            {
                data: 'expired', name: 'expired_date',
                render: function(data, type, row){
                    return row.expired
                        ? `<span class="badge" style="background:rgba(255,255,255,0.05); border:1px solid var(--border); color:var(--text);">${row.expired}</span>`
                        : `<span class="badge" style="background:rgba(255,255,255,.05); color:var(--muted);">NOT ACTIVATED</span>`;
                }
            },
            {
                data: null,
                render: function(data, type, row){
                    const btnExtend = `<button class="btn btn-success btn-sm btn-extend" style="background:rgba(50,210,150,.15); border-color:rgba(50,210,150,.3); color:#32d296;" data-key="${row.user_key}" title="Extend Key"><i class="bi bi-plus-circle"></i></button>`;
                    const _allowExtend = (USER_LEVEL === 1 || USER_LEVEL === 2);
                    const _btnExtendSafe = _allowExtend ? btnExtend : '';
                    const btnEdit   = `<a href="<?= site_url('keys') ?>/${row.id}" class="btn btn-info btn-sm" style="background:rgba(13,202,240,.15); border-color:rgba(13,202,240,.3); color:#0dcaf0;" title="Edit Key"><i class="bi bi-pencil-square"></i></a>`;
                    const btnReset  = `<button class="btn btn-primary btn-sm" style="background:rgba(0,148,255,.15); border-color:rgba(0,148,255,.3); color:#0094ff;" onclick="resetUserKey('${row.user_key}')" title="Reset Device Count"><i class="bi bi-bootstrap-reboot"></i></button>`;
                    const btnDelete = `<button class="btn btn-danger btn-sm" style="background:rgba(255,107,107,.15); border-color:rgba(255,107,107,.3); color:#ff6b6b;" onclick="deleteUserKey('${row.user_key}')" title="Delete Key"><i class="bi bi-trash-fill"></i></button>`;
                    return `<div class="btn-group">${_btnExtendSafe} ${btnEdit} ${btnReset} ${btnDelete}</div>`;
                }
            }
        ]
    });

    // global search (right top)
    $('#tableSearch').on('keyup change', function(){
        table.search(this.value).draw();
    });

    // blur toggle
    $('#blur-out').on('click', function(){
        $('.keyBlur').toggleClass('key-sensi');
        $(this).html($('.keyBlur').hasClass('key-sensi') ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
    });
});

// === Copy key on click ===
$(document).on('click', '.key-cell', function() {
    const keyText = $(this).data('key');
    if (keyText && keyText !== '&mdash;') {
        const textarea = document.createElement('textarea');
        textarea.value = keyText;
        document.body.appendChild(textarea);
        textarea.select();
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                const originalText = $(this).text();
                $(this).text('Copied!');
                setTimeout(() => { $(this).text(originalText); }, 1000);
            }
        } catch (err) {
            console.error('Failed to copy text: ', err);
        }
        document.body.removeChild(textarea);
    }
});

// === Delete key ===
function deleteUserKey(keys) {
    Swal.fire({
        title: 'CONFIRM DELETE',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff4d6d',
        cancelButtonColor: '#2b2b40',
        confirmButtonText: 'CONFIRM',
        background: '#1e1e2d',
        color: '#fff',
        backdrop: 'rgba(0,0,0,.75)'
    }).then((res) => {
        if (res.isConfirmed) {
            Toast.fire({ icon: 'info', title: 'Processing...' });
            $.getJSON("<?= site_url('keys/resetAll') ?>", { userkey: keys, reset: 1 }, function(data) {
                if (data?.registered && data?.reset) {
                    $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                    Swal.fire({title: 'Success!', text: 'Key has been deleted.', icon: 'success', background: '#1e1e2d', color: '#fff'});
                    table.ajax.reload(null, false);
                } else {
                    Swal.fire({title: 'Failed!', text: data.devices_total ? 'Access denied.' : 'Key already deleted.', icon: data.devices_total ? 'error' : 'warning', background: '#1e1e2d', color: '#fff'});
                }
            }).fail(function() {
                Swal.fire({title: 'Success', text: 'Key has been deleted.', icon: 'success', background: '#1e1e2d', color: '#fff'})
                    .then(() => { setTimeout(() => { location.reload(); }, 1000); });
            });
        }
    });
}

// === Reset device count (single) ===
function resetUserKey(keys){
    Swal.fire({
        title: 'CONFIRM RESET',
        text: 'This will reset the device count!',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#0094ff', cancelButtonColor: '#2b2b40',
        confirmButtonText: 'CONFIRM',
        background: '#1e1e2d', color: '#fff',
        backdrop: 'rgba(0,0,0,.75)'
    }).then((res)=>{
        if(res.isConfirmed){
            Toast.fire({ icon: 'info', title: 'Processing...' });
            $.getJSON("<?= site_url('keys/reset') ?>", { userkey: keys, reset: 1 }, function(data){
                if (data?.registered && data?.reset) {
                    $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                    Swal.fire({title: 'Success!', text: 'Device count has been reset.', icon: 'success', background: '#1e1e2d', color: '#fff'});
                    table.ajax.reload(null, false);
                } else {
                    Swal.fire({title: 'Failed!', text: data.devices_total ? 'Access denied.' : 'Device count already reset.', icon: data.devices_total ? 'error' : 'warning', background: '#1e1e2d', color: '#fff'});
                }
            }).fail(function(){
                Swal.fire({title: 'Error', text: 'Server not reachable.', icon: 'error', background: '#1e1e2d', color: '#fff'});
            });
        }
    });
}

// === Reset ALL device counts ===
function resetAllKeys(){
    Swal.fire({
        title: 'RESET ALL KEYS?',
        text: 'This will reset device count for ALL keys. Continue?',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#ff4d6d', cancelButtonColor: '#2b2b40',
        confirmButtonText: 'YES, RESET ALL',
        background: '#1e1e2d', color: '#fff',
        backdrop: 'rgba(0,0,0,.75)'
    }).then((res)=>{
        if(res.isConfirmed){
            Toast.fire({ icon: 'info', title: 'Processing...' });
            $.getJSON("<?= site_url('keys/resetAll') ?>", { all: 1, reset: 1 }, function(data){
                const ok = data?.ok || data?.reset || data?.status === 'ok' || data?.success === true;
                if (ok){
                    Swal.fire({title: 'Success!', text: (data?.message || `All keys reset${data?.total_reset ? ` (${data.total_reset})` : ''}.`), icon: 'success', background: '#1e1e2d', color: '#fff'});
                    table.ajax.reload(null, false);
                } else {
                    Swal.fire({title: 'Failed!', text: (data?.message || 'Unable to reset all keys.'), icon: 'error', background: '#1e1e2d', color: '#fff'});
                }
            }).fail(function(){
                Swal.fire({title: 'Error', text: 'Server not reachable.', icon: 'error', background: '#1e1e2d', color: '#fff'});
            });
        }
    });
}

// === Single-key Extend (popup) ===
function handleExtendKey(userKey){
    Swal.fire({
        title: 'Extend Key',
        input: 'text',
        inputLabel: 'Duration (e.g., 30D or 12H)',
        inputPlaceholder: '30D or 12H',
        showCancelButton: true,
        confirmButtonColor: '#32d296',
        cancelButtonColor: '#2b2b40',
        confirmButtonText: 'Extend',
        background: '#1e1e2d', color: '#fff',
        backdrop: 'rgba(0,0,0,.75)',
        preConfirm: (value) => {
            const v = (value || '').trim().toUpperCase();
            if(!/^\d+[DH]$/.test(v)){
                Swal.showValidationMessage('Please enter duration like 30D or 12H');
                return false;
            }
            return v;
        }
    }).then((res)=>{
        if(!res.isConfirmed) return;

        const v = res.value;
        const payload = { extend_single_form: 1, user_key: userKey, duration: v };

        if (CSRF_NAME && CSRF_HASH) { payload[CSRF_NAME] = CSRF_HASH; }

        Toast.fire({ icon: 'info', title: 'Extending...' });

        $.post("<?= site_url('ExtendDuration') ?>", payload)
            .done(function(){
                Toast.fire({ icon: 'success', title: `Extended ${userKey} by ${v}` });
                if (typeof table !== 'undefined') { table.ajax.reload(null, false); }
            })
            .fail(function(){
                Toast.fire({ icon: 'error', title: 'Extend failed' });
            });
    });
}

// Bindings
$(document).on('click', '#resetAllKeysBtn', function(){ resetAllKeys(); });
$(document).on('click', '#th-userkey', function(){ resetAllKeys(); });
$(document).on('click', '.btn-extend', function(){
    if (typeof USER_LEVEL !== 'undefined' && USER_LEVEL >= 3) {
        Toast.fire({ icon: 'warning', title: 'Not allowed for your level' });
        return;
    }
    const ukey = $(this).data('key');
    if(ukey) handleExtendKey(ukey);
});
</script>
<?= $this->endSection() ?>