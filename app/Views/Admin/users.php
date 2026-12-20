<?php
function color($value) {
    if($value == 1) {
        return "#0000FF";
    } else {
        return "#FF0000";
    }
}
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
    --warning: #ffc107;
    --info: #0094ff;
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
    padding: 0;
}

/* Panel Card Container */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    position: relative;
    margin-bottom: 20px;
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
.alert-info-custom { border-left: 4px solid var(--info); }
.alert-info-custom i { color: var(--info); font-size: 16px; }

/* Form Controls (Search) */
.search-form-container {
    background: rgba(255,255,255,0.02);
    border: 1px dashed var(--border);
    border-radius: 8px;
    padding: 16px;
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

.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 24px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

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
table.table tbody tr:hover { background: rgba(0, 229, 160, 0.03) !important; }
.table-bordered > :not(caption) > * { border-width: 0px 0; }
.table-bordered > :not(caption) > * > * { border-color: var(--border) !important; }

/* DataTables Global Search & Pagination */
.dataTables_wrapper .dataTables_filter input {
    background: rgba(255,255,255,.02); border: 1px solid var(--border);
    color: var(--text); border-radius: 6px; padding: 6px 12px; font-size: 12px;
    margin-left: 8px; outline: none; font-family: 'Space Mono', monospace;
}
.dataTables_wrapper .dataTables_filter input:focus { border-color: var(--accent); }
.dataTables_wrapper .dataTables_info { color: var(--muted) !important; font-size: 12px; }
.dataTables_wrapper .dataTables_paginate .paginate_button { color: var(--muted) !important; border: 1px solid transparent !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: rgba(255,255,255,0.05) !important; border-color: var(--border) !important; color: #fff !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current, 
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: rgba(0,229,160,0.1) !important; color: var(--accent) !important; border-color: var(--accent) !important;
}

/* Neon Badges */
.badge-neon {
    padding: 4px 10px; border-radius: 6px; font-size: 11px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; border: 1px solid transparent;
}
.badge-owner { background: rgba(0, 229, 160, 0.15); color: #00e5a0; border-color: rgba(0,229,160,0.3); }
.badge-admin { background: rgba(0, 148, 255, 0.15); color: #0094ff; border-color: rgba(0,148,255,0.3); }
.badge-reseller { background: rgba(255, 255, 255, 0.05); color: var(--muted); border-color: var(--border); }

.badge-active { background: rgba(50, 210, 150, 0.15); color: #32d296; border-color: rgba(50,210,150,0.3); }
.badge-banned { background: rgba(255, 77, 109, 0.15); color: #ff4d6d; border-color: rgba(255,77,109,0.3); }
.badge-expired { background: rgba(255, 193, 7, 0.15); color: #ffc107; border-color: rgba(255,193,7,0.3); }

/* Table Action Buttons */
.btn-action-edit {
    background: rgba(0, 148, 255, 0.1); color: #0094ff; border: 1px solid #0094ff;
    padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px; font-family: 'Space Mono', monospace; transition: 0.2s;
}
.btn-action-edit:hover { background: #0094ff; color: #fff; box-shadow: 0 0 10px rgba(0,148,255,0.3); }

.btn-action-delete {
    background: rgba(255, 77, 109, 0.1); color: #ff4d6d; border: 1px solid #ff4d6d;
    padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-flex;
    align-items: center; gap: 6px; font-family: 'Space Mono', monospace; transition: 0.2s; cursor: pointer; margin-left: 4px;
}
.btn-action-delete:hover { background: #ff4d6d; color: #fff; box-shadow: 0 0 10px rgba(255,77,109,0.3); }

/* Animation */
.animate-in { animation: fadeIn .5s ease-out forwards; opacity: 0; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

/* SweetAlert Overrides for Dark Theme */
.swal2-popup {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 12px !important;
    color: var(--text) !important;
}
.swal2-title {
    color: var(--text) !important;
    font-family: 'Space Mono', monospace;
    font-size: 18px !important;
}
.swal2-html-container { color: var(--muted) !important; font-size: 14px !important; }
</style>

<div class="page-container">
    <div class="row">
        <div class="col-lg-12 animate-in" style="animation-delay:.1s">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-custom alert-success-custom">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <div class="alert-custom alert-info-custom mb-4">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>SYSTEM ALERT:</strong> Search users by username, fullname, balance or uplink.
                </div>
            </div>

            <div class="panel-card mb-4">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-search"></i> SEARCH USER</div>
                </div>
                <div class="panel-body">
                    <form method="get" action="" class="search-form-container">
                        <div class="row">
                            <div class="col-md-8 mb-2 mb-md-0">
                                <input type="text" name="search" class="form-control-custom" placeholder="Enter username, fullname, balance or uplink..." value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn-custom">
                                    <i class="bi bi-search"></i> SEARCH
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-people-fill"></i> USER MANAGEMENT SYSTEM</div>
                </div>

                <div class="panel-body">
                    <?php if ($user_list) : ?>
                    <div class="table-responsive">
                        <table id="usersTable" class="table table-bordered text-center" style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="row">ID</th>
                                    <th>USERNAME</th>
                                    <th>FULLNAME</th>
                                    <th>ACCESS LEVEL</th>
                                    <th>BALANCE</th>
                                    <th>STATUS</th>
                                    <th>UPLINK</th>
                                    <th>REGISTERED DATE</th>
                                    <th>EXPIRATION</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_list as $u) : ?>
                                <tr>
                                    <td style="font-family:'Space Mono', monospace;"><?= $u->id_users ?></td>
                                    <td><strong style="color:var(--accent); font-family:'Space Mono', monospace;"><?= $u->username ?></strong></td>
                                    <td><?= $u->fullname ?></td>
                                    <td>
                                        <?php if($u->level == 1) : ?>
                                            <span class="badge-neon badge-owner">OWNER</span>
                                        <?php elseif($u->level == 2) : ?>
                                            <span class="badge-neon badge-admin">ADMIN</span>
                                        <?php else : ?>
                                            <span class="badge-neon badge-reseller">RESELLER</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-family:'Space Mono', monospace;">
                                        <?php if($u->level == 1) : ?>
                                            <span style="color:#0094ff; font-size:16px;">&infin;</span>
                                        <?php else : ?>
                                            <span style="color:#32d296;"><?= $u->saldo ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($u->status == 1) : ?>
                                            <span class="badge-neon badge-active">ACTIVE</span>
                                        <?php elseif($u->status == 2) : ?>
                                            <span class="badge-neon badge-banned">BANNED</span>
                                        <?php else : ?>
                                            <span class="badge-neon badge-expired">EXPIRED</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($u->uplink)): ?>
                                            <span class="badge-neon badge-admin"><?= $u->uplink ?></span>
                                        <?php else: ?>
                                            <span class="badge-neon badge-reseller">DIRECT</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-family:'Space Mono', monospace; font-size: 12px; color: var(--muted);"><?= date('Y-m-d H:i', strtotime($u->created_at)) ?></td>
                                    <td style="font-family:'Space Mono', monospace; font-size: 12px; color: var(--muted);"><?= $u->expiration_date ?></td>
                                    <td>
                                        <a href="<?= site_url('user/' . $u->id_users) ?>" class="btn-action-edit">
                                            <i class="bi bi-pencil-square"></i> EDIT
                                        </a>
                                        <?php if ((int) $u->level === 1) : ?>
                                            <span class="btn-action-edit" style="opacity:.55;cursor:not-allowed;" title="Owner accounts cannot be deleted">
                                                <i class="bi bi-shield-lock"></i> PROTECTED
                                            </span>
                                        <?php else : ?>
                                        <form action="<?= site_url('user/delete/' . $u->id_users) ?>" method="post" class="d-inline delete-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn-action-delete">
                                                <i class="bi bi-trash"></i> DELETE
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 40px; color: var(--border); display: block; margin-bottom: 10px;"></i>
                            <span style="font-family: 'Space Mono', monospace; font-size: 13px; color: var(--muted);">NO USERS FOUND.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    // Get search parameter from URL
    const urlParams = new URLSearchParams(window.location.search);
    const searchValue = urlParams.get('search');
    
    // Initialize DataTable with search if parameter exists
    const table = $('#usersTable').DataTable({
        order: [[0, "desc"]],
        language: {
            search: "<i class='bi bi-search' style='color:var(--muted);'></i>",
            searchPlaceholder: "Search within table..."
        }
    });
    
    // If search parameter exists, apply it to the table
    if (searchValue) {
        table.search(searchValue).draw();
    }
    
    // Check for success/error messages and show SweetAlert
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'SUCCESS!',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 3000,
            showConfirmButton: false,
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        });
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'ERROR!',
            text: '<?= session()->getFlashdata('error') ?>',
            timer: 4000,
            showConfirmButton: true,
            confirmButtonColor: '#ff4d6d',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        });
    <?php endif; ?>
    
    // Delete confirmation with SweetAlert
    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        const username = $(this).closest('tr').find('td:eq(1)').find('strong').text();
        
        Swal.fire({
            title: 'CONFIRM DELETE',
            html: `Are you sure you want to delete <strong style="color:var(--danger);">${username}</strong>?<br><small style="font-family:'Space Mono', monospace; color:var(--muted);">This action cannot be undone.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff4d6d',
            cancelButtonColor: '#2b2b40',
            confirmButtonText: 'YES, DELETE!',
            cancelButtonText: 'CANCEL',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>