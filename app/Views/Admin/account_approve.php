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
.alert-warning-custom { border-left: 4px solid var(--warning); }
.alert-warning-custom i { color: var(--warning); font-size: 16px; }
.alert-info-custom { border-left: 4px solid var(--info); }
.alert-info-custom i { color: var(--info); font-size: 16px; }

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

/* Badges */
.badge-neon-info {
    background: rgba(0, 148, 255, 0.15); color: #0094ff;
    border: 1px solid rgba(0, 148, 255, 0.3); padding: 4px 10px; border-radius: 6px;
    font-size: 11px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.badge-neon-secondary {
    background: rgba(255, 255, 255, 0.05); color: var(--muted);
    border: 1px solid var(--border); padding: 4px 10px; border-radius: 6px;
    font-size: 11px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.context-badge { margin-left: 8px; }

/* Buttons */
.btn-icon {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    color: var(--text); padding: 6px 12px; border-radius: 6px; font-size: 12px;
    transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-icon:hover { color: var(--accent); border-color: var(--accent); background: rgba(0,229,160,0.1); }

.btn-action-approve {
    background: rgba(0, 229, 160, 0.1); color: var(--accent); border: 1px solid var(--accent);
    padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.2s;
    display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-action-approve:hover { background: var(--accent); color: #000; box-shadow: 0 0 10px rgba(0,229,160,.3); }

.btn-action-decline {
    background: rgba(255, 193, 7, 0.1); color: var(--warning); border: 1px solid var(--warning);
    padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.2s;
    display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: 'Space Mono', monospace;
}
.btn-action-decline:hover { background: var(--warning); color: #000; box-shadow: 0 0 10px rgba(255,193,7,.3); }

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
        <div class="col-lg-12 animate-in">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert-custom alert-success-custom">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('msgDanger')): ?>
                <div class="alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= session()->getFlashdata('msgDanger') ?></div>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('msgWarning')): ?>
                <div class="alert-custom alert-warning-custom">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div><?= session()->getFlashdata('msgWarning') ?></div>
                </div>
            <?php endif; ?>

            <div class="alert-custom alert-info-custom mb-4">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>SYSTEM ALERT:</strong> 
                    <?php if ((int)$user->level === 1): ?>
                        You can manage ALL pending account approvals as Owner.
                    <?php else: ?>
                        You can only manage pending approvals from users you referred.
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-head">
                    <div class="title">
                        <i class="bi bi-person-check-fill"></i> ACCOUNT APPROVALS (PENDING)
                        <?php if ((int)$user->level === 2): ?>
                            <span class="badge-neon-info context-badge">YOUR REFERRALS ONLY</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <a href="<?= current_url() ?>" class="btn-icon">
                            <i class="bi bi-arrow-repeat"></i> REFRESH
                        </a>
                    </div>
                </div>

                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>USERNAME</th>
                                    <th>FULLNAME</th>
                                    <th>REFERRED BY</th>
                                    <th>REGISTERED</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pending_users)): foreach ($pending_users as $u): ?>
                                <tr>
                                    <td style="font-family:'Space Mono', monospace;"><?= esc($u->id_users) ?></td>
                                    <td>
                                        <strong style="color:var(--accent); font-family:'Space Mono', monospace;"><?= esc($u->username) ?></strong>
                                        <?php if ((int)$user->level === 1): ?>
                                            <br><small class="text-muted" style="font-size: 11px;">LEVEL: 
                                                <?php 
                                                    $levelNames = [1 => 'OWNER', 2 => 'ADMIN', 3 => 'RESELLER'];
                                                    echo $levelNames[$u->level] ?? 'UNKNOWN';
                                                ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($u->fullname) ?></td>
                                    <td>
                                        <?php if (!empty($u->uplink)): ?>
                                            <span class="badge-neon-info"><?= esc($u->uplink) ?></span>
                                        <?php else: ?>
                                            <span class="badge-neon-secondary">DIRECT</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-family:'Space Mono', monospace; font-size: 12px; color: var(--muted);">
                                        <?= date('Y-m-d H:i', strtotime($u->created_at)) ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= site_url('user/approve/' . $u->id_users) ?>" class="btn-action-approve me-2 approve-btn">
                                                <i class="bi bi-check2-circle"></i> APPROVE
                                            </a>
                                            <a href="<?= site_url('user/decline/' . $u->id_users) ?>" class="btn-action-decline decline-btn">
                                                <i class="bi bi-x-circle"></i> DECLINE
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="6" class="text-muted py-5">
                                            <i class="bi bi-inbox" style="font-size: 40px; color: var(--border); display: block; margin-bottom: 10px;"></i>
                                            <span style="font-family: 'Space Mono', monospace; font-size: 13px;">
                                                <?php if ((int)$user->level === 1): ?>
                                                    NO PENDING ACCOUNT APPROVALS AT THE MOMENT.
                                                <?php else: ?>
                                                    NO PENDING ACCOUNT APPROVALS FROM YOUR REFERRALS.
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($pending_users)): ?>
                        <div class="mt-4 text-center">
                            <small class="text-muted" style="font-family: 'Space Mono', monospace; font-size: 11px;">
                                <i class="bi bi-info-circle"></i> 
                                SHOWING <?= count($pending_users) ?> PENDING APPROVAL<?= count($pending_users) !== 1 ? 'S' : '' ?>
                                <?php if ((int)$user->level === 2): ?>
                                    (FROM YOUR REFERRALS ONLY)
                                <?php endif; ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('css') ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    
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
    
    <?php if (session()->getFlashdata('msgDanger')): ?>
        Swal.fire({
            icon: 'error',
            title: 'ERROR!',
            text: '<?= session()->getFlashdata('msgDanger') ?>',
            timer: 4000,
            showConfirmButton: true,
            confirmButtonColor: '#ff4d6d',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        });
    <?php endif; ?>

    <?php if (session()->getFlashdata('msgWarning')): ?>
        Swal.fire({
            icon: 'warning',
            title: 'WARNING!',
            text: '<?= session()->getFlashdata('msgWarning') ?>',
            timer: 4000,
            showConfirmButton: true,
            confirmButtonColor: '#ffc107',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        });
    <?php endif; ?>
    
    // Approve confirmation with SweetAlert
    $('.approve-btn').on('click', function(e) {
        e.preventDefault();
        const url = this.href;
        const username = $(this).closest('tr').find('td:eq(1)').find('strong').text().trim();
        
        Swal.fire({
            title: 'CONFIRM APPROVAL',
            html: `Are you sure you want to approve <strong style="color:var(--accent);">${username}</strong>?<br><small class="text-muted" style="font-family:'Space Mono', monospace;">This action cannot be undone.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#00e5a0',
            cancelButtonColor: '#2b2b40',
            confirmButtonText: 'YES, APPROVE!',
            cancelButtonText: 'CANCEL',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
    
    // Decline confirmation with SweetAlert
    $('.decline-btn').on('click', function(e) {
        e.preventDefault();
        const url = this.href;
        const username = $(this).closest('tr').find('td:eq(1)').find('strong').text().trim();
        
        Swal.fire({
            title: 'CONFIRM DECLINE',
            html: `Are you sure you want to decline <strong style="color:var(--warning);">${username}</strong>?<br><small class="text-muted" style="font-family:'Space Mono', monospace;">This will reject their registration.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#2b2b40',
            confirmButtonText: 'YES, DECLINE!',
            cancelButtonText: 'CANCEL',
            background: '#1e1e2d',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.7)'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>
<?= $this->endSection() ?>