<?php
/**
 * IMPROVED: msgStatus.php
 * Handles multiple flash message keys (msgSuccess, msgDanger, etc.)
 * as well as the structured msgStatus array.
 */
?>
<style>
/* ===== PREMIUM CYBERPUNK ALERTS ===== */
.cyber-system-alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'Space Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    animation: alertSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    opacity: 0;
    transform: translateY(-10px);
}

@keyframes alertSlideIn {
    to { opacity: 1; transform: translateY(0); }
}

.cyber-alert-success {
    background: rgba(0, 229, 160, 0.1);
    border-left: 4px solid #00e5a0;
    border-top: 1px solid rgba(0, 229, 160, 0.2);
    border-right: 1px solid rgba(0, 229, 160, 0.2);
    border-bottom: 1px solid rgba(0, 229, 160, 0.2);
    color: #00e5a0;
    box-shadow: 0 4px 15px rgba(0, 229, 160, 0.05);
}

.cyber-alert-danger {
    background: rgba(255, 77, 109, 0.1);
    border-left: 4px solid #ff4d6d;
    border-top: 1px solid rgba(255, 77, 109, 0.2);
    border-right: 1px solid rgba(255, 77, 109, 0.2);
    border-bottom: 1px solid rgba(255, 77, 109, 0.2);
    color: #ff4d6d;
    box-shadow: 0 4px 15px rgba(255, 77, 109, 0.05);
}

.cyber-alert-warning {
    background: rgba(255, 209, 102, 0.1);
    border-left: 4px solid #ffd166;
    border-top: 1px solid rgba(255, 209, 102, 0.2);
    border-right: 1px solid rgba(255, 209, 102, 0.2);
    border-bottom: 1px solid rgba(255, 209, 102, 0.2);
    color: #ffd166;
    box-shadow: 0 4px 15px rgba(255, 209, 102, 0.05);
}

.cyber-alert-info {
    background: rgba(0, 148, 255, 0.1);
    border-left: 4px solid #0094ff;
    border-top: 1px solid rgba(0, 148, 255, 0.2);
    border-right: 1px solid rgba(0, 148, 255, 0.2);
    border-bottom: 1px solid rgba(0, 148, 255, 0.2);
    color: #0094ff;
    box-shadow: 0 4px 15px rgba(0, 148, 255, 0.05);
}

.cyber-system-alert i {
    font-size: 18px;
    filter: drop-shadow(0 0 5px currentColor);
}
</style>

<?php
$mapping = [
    'msgSuccess' => ['type' => 'success', 'icon' => 'check-circle-fill'],
    'msgDanger'  => ['type' => 'danger',  'icon' => 'exclamation-triangle-fill'],
    'msgWarning' => ['type' => 'warning', 'icon' => 'exclamation-circle-fill'],
    'msgInfo'    => ['type' => 'info',    'icon' => 'info-circle-fill'],
    'message'    => ['type' => 'success', 'icon' => 'check-circle-fill'],
    'error'      => ['type' => 'danger',  'icon' => 'exclamation-triangle-fill'],
];

foreach ($mapping as $sessionKey => $cfg):
    if (session()->has($sessionKey)):
?>
    <div class="cyber-system-alert cyber-alert-<?= $cfg['type'] ?>">
        <i class="bi bi-<?= $cfg['icon'] ?>"></i>
        <span><?= session($sessionKey) ?></span>
    </div>
<?php
    endif;
endforeach;

// Legacy msgStatus array support
if (session()->has('msgStatus')):
    $msg = session('msgStatus');
    $type = esc($msg['type'] ?? 'info');
    $icon = ($type == 'success' ? 'check-circle-fill' : ($type == 'danger' ? 'exclamation-triangle-fill' : 'info-circle-fill'));
?>
    <div class="cyber-system-alert cyber-alert-<?= $type ?>">
        <i class="bi bi-<?= $icon ?>"></i>
        <span><?= esc($msg['message'] ?? '') ?></span>
    </div>
<?php endif; ?>
