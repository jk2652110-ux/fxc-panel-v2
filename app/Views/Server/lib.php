<?php
include('conn.php');

$sql21 ="SELECT * FROM lib WHERE id='1'";
$result21 = mysqli_query($conn, $sql21);
$userDetails21 = mysqli_fetch_assoc($result21);

function generateRandomString($length = 7) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}
$token = md5(generateRandomString()).rand(10,999);
mysqli_query($conn, "UPDATE lib SET token='$token' WHERE id=1");

$timestamp = $userDetails21['last_modified'] ?? time();
$date = new DateTime();
$date->setTimestamp($timestamp);
$last = $date->format('Y-m-d h:i:s a');

date_default_timezone_set("Asia/Kolkata");
$current = date('Y-m-d h:i:s a');

$path = $userDetails21['path'] ?? '';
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
    --bg: #151521;
}

body {
    font-family: 'Poppins', sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100dvh;
}

/* Page Container & Grid */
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

/* Panel Card Design */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    position: relative;
    transition: transform 0.2s ease;
    height: fit-content;
}
.panel-head {
    display: flex; align-items: center; justify-content: center; gap: 10px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: rgba(255,255,255,0.01);
}
.panel-head .title {
    font-size: 15px; font-family: 'Space Mono', monospace;
    color: var(--text); letter-spacing: .5px; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
    text-transform: uppercase;
}
.panel-head .title i { color: var(--accent); font-size: 18px; }
.panel-body { padding: 24px; }

/* Info Rows for Lib Status */
.info-row {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 12px 0; border-bottom: 1px solid var(--border);
}
.info-row:last-child { border-bottom: none; }
.info-label {
    color: var(--muted); font-size: 12px;
    font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.info-text {
    font-weight: 600; font-size: 13px; color: var(--accent);
    font-family: 'Space Mono', monospace; text-align: right;
    word-break: break-all;
}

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
/* File input specific styling */
input[type=file].form-control-custom::file-selector-button {
    background: rgba(255,255,255,0.05);
    border: 1px solid var(--border);
    color: var(--muted);
    padding: 6px 12px;
    border-radius: 6px;
    margin-right: 12px;
    cursor: pointer;
    font-family: 'Space Mono', monospace;
    transition: 0.2s;
}
input[type=file].form-control-custom::file-selector-button:hover {
    background: rgba(0,229,160,0.1);
    border-color: var(--accent);
    color: var(--accent);
}

/* Buttons */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px 24px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

/* Utilities */
.mt-4 { margin-top: 1.5rem; }
.mb-4 { margin-bottom: 1.5rem; }
</style>

<script>
    function openlink(){
        window.location = "<?= site_url($path) ?>";
    }
</script>

<div class="page-container">
    <div class="layout-grid">
        <!-- LEFT: ONLINE LIB STATUS -->
        <div class="panel-card">
            <div class="panel-head">
                <div class="title"><i class="bi bi-hdd-network-fill"></i> ONLINE LIB STATUS</div>
            </div>
            <div class="panel-body">
                <div class="info-row">
                    <span class="info-label">Current LIB</span>
                    <span class="info-text"><?= htmlspecialchars($userDetails21['name'] ?? '-', ENT_QUOTES) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">LIB Size</span>
                    <span class="info-text" style="color: var(--text);"><?= htmlspecialchars($userDetails21['size'] ?? '-', ENT_QUOTES) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">LIB Path</span>
                    <span class="info-text" style="color: var(--text);"><?= htmlspecialchars($userDetails21['path'] ?? '-', ENT_QUOTES) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Last Modified</span>
                    <span class="info-text" style="color: var(--text);"><?= htmlspecialchars($last, ENT_QUOTES) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Current Time</span>
                    <span class="info-text" style="color: var(--muted);"><?= htmlspecialchars($current, ENT_QUOTES) ?></span>
                </div>

                <div class="mt-4">
                    <button class="btn-custom" onclick="openlink()">
                        <i class="bi bi-cloud-arrow-down-fill"></i> Download Lib
                    </button>
                </div>
            </div>
        </div>

        <!-- RIGHT: UPLOAD LIB -->
        <div class="panel-card">
            <div class="panel-head">
                <div class="title"><i class="bi bi-cloud-arrow-up-fill"></i> UPLOAD LIB</div>
            </div>
            <div class="panel-body">
                <form action="<?= site_url('file_upload.php'); ?>" method="post">
                    <div class="mb-4">
                        <label for="liblink" class="form-label">Lib Download Link</label>
                        <input type="url" name="liblink" id="liblink" class="form-control-custom" placeholder="https://github.com/user/repo/raw/main/libs/lib.so">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
                    </div>

                    <button type="submit" class="btn-custom">
                        <i class="bi bi-link"></i> Update Link
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>