<?php
include('conn.php');
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$sql = "SELECT * FROM credit where id=1";
$result = mysqli_query($conn, $sql);
$credit = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_keys FROM keys_code";
$result = mysqli_query($conn, $sql);
$keycount = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$sql = "SELECT COUNT(devices) as devices FROM keys_code";
$result = mysqli_query($conn, $sql);
$active = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as devices FROM keys_code where devices IS NULL";
$result = mysqli_query($conn, $sql);
$inactive = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_users FROM users";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_keys FROM keys_code WHERE status = '0'";
$result = mysqli_query($conn, $sql);
$blockCount = mysqli_fetch_assoc($result)['id_keys'] ?? 0;
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_users FROM users WHERE status = '2'";
$result = mysqli_query($conn, $sql);
$banusers = mysqli_fetch_assoc($result)['id_users'] ?? 0;
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_users FROM users WHERE level = '1'";
$result = mysqli_query($conn, $sql);
$ownerusers = mysqli_fetch_assoc($result)['id_users'] ?? 0;
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_users FROM users WHERE level = '2'";
$result = mysqli_query($conn, $sql);
$adminusers = mysqli_fetch_assoc($result)['id_users'] ?? 0;
mysqli_free_result($result);

$sql = "SELECT COUNT(*) as id_users FROM users WHERE level = '3'";
$result = mysqli_query($conn, $sql);
$resellerusers = mysqli_fetch_assoc($result)['id_users'] ?? 0;
mysqli_free_result($result);

$userid = session()->userid;
$sql = "SELECT `expiration_date` FROM `users` WHERE `id_users` = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$period = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$dateTime = strtotime($period['expiration_date']);
$getDateTime = date("F d, Y H:i:s", $dateTime);
$keyUsagePercent = $keycount['id_keys'] > 0 ? round(($active['devices'] / $keycount['id_keys']) * 100) : 0;

/* ---------- Dashboard card data ---------- */

// Duration list (same source the key generator uses: price_config)
$durations = [];
$sql = "SELECT duration, price FROM price_config WHERE is_active = 1 ORDER BY duration ASC";
if ($res = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($res)) {
        $durations[] = ['h' => (int)$row['duration'], 'p' => (float)$row['price']];
    }
    mysqli_free_result($res);
}

// Last 5 generated keys
$recentKeys = [];
$sql = "SELECT id_keys, game, user_key, duration, status, max_devices FROM keys_code ORDER BY id_keys DESC LIMIT 5";
if ($res = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($res)) { $recentKeys[] = $row; }
    mysqli_free_result($res);
}

// Last 5 code-history entries (info = "GAME|KEYPREFIX|DURATION|DEVICES")
$recentHistory = [];
$sql = "SELECT id_history, info, created_at FROM history ORDER BY id_history DESC LIMIT 5";
if ($res = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($res)) { $recentHistory[] = $row; }
    mysqli_free_result($res);
}
$historyTotal = 0;
$sql = "SELECT COUNT(*) as c FROM history";
if ($res = mysqli_query($conn, $sql)) { $historyTotal = (int)mysqli_fetch_assoc($res)['c']; mysqli_free_result($res); }

// Referral codes created by me
$myCodes = 0;
$meName = mysqli_real_escape_string($conn, (string)($user->username ?? ''));
$sql = "SELECT COUNT(*) as c FROM referral_code WHERE created_by = '$meName'";
if ($res = mysqli_query($conn, $sql)) { $myCodes = (int)mysqli_fetch_assoc($res)['c']; mysqli_free_result($res); }

mysqli_close($conn);

// 1 -> "1 Hour", 5 -> "5 Hours", 24 -> "1 Day", 168 -> "1 Week", 720 -> "30 Days"
function dur_label($h) {
    if ($h < 24)  return $h . ' Hour' . ($h > 1 ? 's' : '');
    if ($h % 24 === 0) {
        $d = $h / 24;
        if ($d === 1)  return '1 Day';
        if ($d === 7)  return '1 Week';
        if ($d === 14) return '2 Weeks';
        if ($d % 30 === 0 && $d >= 30) return ($d / 30) . ' Month' . ($d / 30 > 1 ? 's' : '');
        return $d . ' Days';
    }
    return floor($h / 24) . ' Days ' . ($h % 24) . ' Hrs';
}
?>
<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>
<style>
/* ===== NEON PURPLE DASHBOARD ===== */
.nx-row { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 16px; align-items: stretch; }
@media (max-width: 1200px){ .nx-row { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 640px){ .nx-row { grid-template-columns: 1fr; } }

.nx-card {
    position: relative; overflow: hidden;
    background: linear-gradient(165deg, rgba(29,18,53,.95) 0%, rgba(21,12,40,.95) 100%);
    border: 1px solid rgba(168,85,247,.28);
    border-radius: 16px;
    box-shadow: 0 18px 40px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.04);
    display: flex; flex-direction: column;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}
.nx-card:hover {
    transform: translateY(-3px);
    border-color: rgba(224,64,251,.55);
    box-shadow: 0 22px 48px rgba(0,0,0,.55), 0 0 24px rgba(168,85,247,.28);
}
.nx-card::before {
    content:''; position:absolute; top:-60px; left:-40px; width:180px; height:140px;
    background: radial-gradient(circle, rgba(168,85,247,.30), transparent 70%);
    pointer-events:none;
}
.nx-head {
    position: relative; z-index:1;
    display:flex; align-items:center; gap:9px;
    padding: 13px 15px; border-bottom: 1px solid rgba(168,85,247,.22);
    font-family:'Space Mono',monospace; font-size:12.5px; font-weight:700;
    letter-spacing:.6px; color:#fff; text-transform:none;
}
.nx-head .ic {
    width:26px; height:26px; border-radius:8px; flex:0 0 26px;
    display:flex; align-items:center; justify-content:center; font-size:13px; color:#fff;
    background: linear-gradient(135deg, #7c3aed, #e040fb);
    box-shadow: 0 0 12px rgba(168,85,247,.55);
}
.nx-head .sp { margin-left:auto; display:flex; gap:8px; align-items:center; }
.nx-body { position:relative; z-index:1; padding:15px; flex:1; }

.nx-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:8px;
    width:100%; padding:11px 14px; border:none; border-radius:10px; cursor:pointer;
    background: linear-gradient(90deg, #7c3aed 0%, #a855f7 55%, #e040fb 100%);
    color:#fff; font-weight:700; font-size:13px; letter-spacing:.6px;
    font-family:'Space Mono',monospace; text-decoration:none;
    box-shadow: 0 8px 22px rgba(168,85,247,.40), inset 0 1px 0 rgba(255,255,255,.25);
    transition: .2s;
}
.nx-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(224,64,251,.5); filter: brightness(1.06); color:#fff; }
.nx-btn.ghost {
    background: rgba(168,85,247,.12); border:1px solid rgba(168,85,247,.45);
    box-shadow:none; color:#e9d5ff;
}
.nx-btn.ghost:hover { background: rgba(168,85,247,.22); }

.nx-input, .nx-select {
    width:100%; padding:10px 12px; border-radius:9px; font-size:13px;
    background: rgba(10,6,20,.75); border:1px solid rgba(168,85,247,.30);
    color:#fff; outline:none; transition:.2s; font-family:'DM Sans',sans-serif;
}
.nx-input:focus, .nx-select:focus { border-color:#a855f7; box-shadow: 0 0 0 3px rgba(168,85,247,.22); }
.nx-select option { background:#150c28; color:#fff; }
.nx-lbl {
    display:block; font-size:10px; letter-spacing:1.4px; text-transform:uppercase;
    color:#a99cc4; margin-bottom:6px; font-family:'Space Mono',monospace;
}

/* Profile card */
.pf-wrap { text-align:center; }
.pf-ava {
    width:96px; height:96px; margin:4px auto 12px; border-radius:50%;
    background: radial-gradient(circle at 30% 25%, #a855f7, #4c1d95 60%, #1b1035);
    border:3px solid rgba(224,64,251,.75);
    box-shadow: 0 0 26px rgba(168,85,247,.55), inset 0 0 22px rgba(0,0,0,.4);
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    font-family:'Space Mono',monospace; font-weight:700; color:#fff; line-height:1;
}
.pf-ava .cr { font-size:24px; filter: drop-shadow(0 0 6px rgba(255,255,255,.6)); }
.pf-ava .tx { font-size:19px; letter-spacing:1px; margin-top:2px; }
.pf-name { font-size:19px; font-weight:700; color:#fff; font-family:'Space Mono',monospace; }
.pf-sub { font-size:11px; color:#a99cc4; letter-spacing:2px; text-transform:uppercase; margin-top:3px; }
.pf-role {
    display:inline-flex; align-items:center; gap:6px; margin-top:11px;
    padding:5px 14px; border-radius:99px; font-size:11px; font-weight:700;
    background: linear-gradient(90deg, rgba(168,85,247,.30), rgba(224,64,251,.18));
    border:1px solid rgba(224,64,251,.55); color:#f3e8ff;
    font-family:'Space Mono',monospace; letter-spacing:1px; text-transform:uppercase;
    box-shadow: 0 0 14px rgba(168,85,247,.35);
}
.pf-exp {
    margin-top:12px; padding:9px 10px; border-radius:10px;
    background: rgba(10,6,20,.7); border:1px solid rgba(168,85,247,.30);
}
.pf-exp .k { font-size:9.5px; letter-spacing:1.6px; color:#a99cc4; text-transform:uppercase; }
.pf-exp .v { font-family:'Space Mono',monospace; font-size:15px; font-weight:700; color:#32d296; text-shadow:0 0 12px rgba(50,210,150,.55); margin-top:3px; }
.pf-acts { display:grid; grid-template-columns:1fr 1fr; gap:9px; margin-top:13px; }

/* expiry pill (green, like mockup) */
.nx-exp-pill {
    display:flex; align-items:center; gap:10px; padding:11px 13px; border-radius:11px;
    background: linear-gradient(90deg, rgba(16,185,129,.18), rgba(16,185,129,.05));
    border:1px solid rgba(16,185,129,.50);
}
.nx-exp-pill i { font-size:19px; color:#32d296; filter: drop-shadow(0 0 8px rgba(50,210,150,.7)); }
.nx-exp-pill .k { font-size:9.5px; letter-spacing:1.5px; color:#8ee7c4; text-transform:uppercase; }
.nx-exp-pill .v { font-family:'Space Mono',monospace; font-size:14px; font-weight:700; color:#32d296; }

/* stat tiles */
.nx-tiles { display:grid; grid-template-columns:repeat(3,1fr); gap:9px; margin-top:13px; }
@media (max-width:400px){ .nx-tiles { grid-template-columns:repeat(2,1fr); } }
.nx-tile {
    background: rgba(168,85,247,.10); border:1px solid rgba(168,85,247,.30);
    border-radius:11px; padding:11px 8px; text-align:center; transition:.2s;
}
.nx-tile:hover { background: rgba(168,85,247,.18); border-color: rgba(224,64,251,.55); transform: translateY(-2px); }
.nx-tile i { font-size:16px; color:#c4b5fd; }
.nx-tile .n { font-family:'Space Mono',monospace; font-size:22px; font-weight:700; color:#fff; line-height:1.15; }
.nx-tile .l { font-size:9.5px; color:#a99cc4; letter-spacing:.6px; margin-top:2px; }
.nx-tile.warn { background: rgba(255,77,109,.10); border-color: rgba(255,77,109,.35); }
.nx-tile.warn i, .nx-tile.warn .n { color:#ff8fa3; }
.nx-tile.gold { background: rgba(255,209,102,.10); border-color: rgba(255,209,102,.35); }
.nx-tile.gold i, .nx-tile.gold .n { color:#ffd166; }

/* mini tab row */
.nx-tabs { display:flex; gap:7px; margin-top:13px; }
.nx-tabs a {
    flex:1; text-align:center; padding:9px 6px; border-radius:9px; text-decoration:none;
    font-family:'Space Mono',monospace; font-size:10px; letter-spacing:.6px; text-transform:uppercase;
    color:#c4b5fd; background: rgba(168,85,247,.10); border:1px solid rgba(168,85,247,.28); transition:.2s;
}
.nx-tabs a:hover { background: linear-gradient(90deg,#7c3aed,#e040fb); color:#fff; border-color:transparent; box-shadow:0 6px 18px rgba(168,85,247,.4); }

/* keys table */
.nx-search { position:relative; }
.nx-search i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:#a99cc4; font-size:13px; }
.nx-search .nx-input { padding-left:32px; }
.nx-table { width:100%; border-collapse:collapse; margin-top:11px; font-size:12px; }
.nx-table th {
    text-align:left; padding:8px 7px; font-family:'Space Mono',monospace; font-size:9.5px;
    letter-spacing:1.2px; text-transform:uppercase; color:#a99cc4;
    border-bottom:1px solid rgba(168,85,247,.28);
}
.nx-table td { padding:9px 7px; border-bottom:1px solid rgba(255,255,255,.05); color:#e2e8f0; }
.nx-table tr:hover td { background: rgba(168,85,247,.08); }
.nx-key { font-family:'Space Mono',monospace; color:#32d296; font-size:11.5px; word-break:break-all; }
.nx-empty { text-align:center; padding:22px 8px; color:#8b94a8; font-size:12px; }
.nx-empty i { display:block; font-size:26px; color:rgba(168,85,247,.55); margin-bottom:7px; }
.nx-pager { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:12px; flex-wrap:wrap; }
.nx-pager .info { font-size:11px; color:#a99cc4; font-family:'Space Mono',monospace; }
.nx-pager .btns { display:flex; gap:6px; }
.nx-pager .btns span {
    padding:6px 12px; border-radius:8px; font-size:11px; font-family:'Space Mono',monospace;
    background: rgba(168,85,247,.10); border:1px solid rgba(168,85,247,.28); color:#c4b5fd;
}
.nx-pager .btns span.on { background: linear-gradient(90deg,#7c3aed,#e040fb); color:#fff; border-color:transparent; box-shadow:0 0 14px rgba(168,85,247,.5); }

/* stat rows (settings / referral) */
.nx-line {
    display:flex; align-items:center; justify-content:space-between; gap:8px;
    padding:9px 0; border-bottom:1px dashed rgba(255,255,255,.07); font-size:12.5px;
}
.nx-line:last-of-type { border-bottom:none; }
.nx-line .k { color:#a99cc4; display:flex; align-items:center; gap:7px; }
.nx-line .k i { color:#c4b5fd; }
.nx-line .v { font-family:'Space Mono',monospace; color:#fff; background: rgba(168,85,247,.12); border:1px solid rgba(168,85,247,.30); border-radius:7px; padding:3px 9px; font-size:11.5px; }
.nx-line .v.green { color:#32d296; border-color: rgba(16,185,129,.4); background: rgba(16,185,129,.10); }

/* tips */
.nx-tip { font-size:12.5px; color:#cbd5e1; line-height:1.65; }
.nx-tip .hl { display:inline-block; padding:6px 12px; border-radius:8px; margin:6px 0;
    background: linear-gradient(90deg, rgba(168,85,247,.28), rgba(224,64,251,.18));
    border:1px solid rgba(224,64,251,.45); color:#f3e8ff; font-family:'Space Mono',monospace; font-size:11.5px; }
.nx-brand { display:flex; align-items:center; justify-content:center; gap:9px; margin-top:13px; padding-top:12px; border-top:1px solid rgba(168,85,247,.22); }
.nx-brand .b1 { font-family:'Space Mono',monospace; font-weight:700; font-size:15px; color:#fff; letter-spacing:1px; }
.nx-brand .b1 em { color:#a855f7; font-style:italic; }
.nx-brand .b2 { font-size:9.5px; color:#a99cc4; letter-spacing:1.6px; text-transform:uppercase; }

/* checkbox */
.nx-check { display:flex; align-items:center; gap:9px; margin-top:11px; font-size:12.5px; color:#e2e8f0; cursor:pointer; }
.nx-check input { width:17px; height:17px; accent-color:#a855f7; cursor:pointer; }
.nx-est {
    margin-top:12px; display:flex; align-items:center; gap:9px; padding:11px 13px; border-radius:10px;
    background: rgba(16,185,129,.10); border:1px solid rgba(16,185,129,.40);
}
.nx-est i { color:#32d296; font-size:17px; }
.nx-est .amt { margin-left:auto; font-family:'Space Mono',monospace; font-weight:700; font-size:17px; color:#32d296; text-shadow:0 0 12px rgba(50,210,150,.5); }
.nx-est .lbl { font-size:9.5px; letter-spacing:1.4px; color:#8ee7c4; text-transform:uppercase; }
</style>

<div style="margin-bottom:16px">
    <?= $this->include('Layout/msgStatus') ?>
</div>

<!-- ============ ROW 1 ============ -->
<div class="nx-row">

    <!-- 1. PROFILE -->
    <div class="nx-card">
        <div class="nx-head"><span class="ic"><i class="bi bi-person-fill"></i></span> FxC ANDROID</div>
        <div class="nx-body pf-wrap">
            <div class="pf-ava"><span class="cr">👑</span><span class="tx">FXC</span></div>
            <div class="pf-name"><?= esc($user->username ?? 'User') ?></div>
            <div class="pf-sub">Secure Panel Access</div>
            <div class="pf-role"><i class="bi bi-shield-fill-check"></i> <?= getLevel($user->level) ?></div>

            <div class="pf-exp">
                <div class="k">Account Expires On :</div>
                <div class="v"><?= date('Y-m-d H:i:s', $dateTime) ?></div>
            </div>

            <div class="pf-acts">
                <a class="nx-btn ghost" href="<?= site_url('settings') ?>"><i class="bi bi-gear-fill"></i> Settings</a>
                <a class="nx-btn ghost" href="<?= site_url('logout') ?>"><i class="bi bi-power"></i> Logout</a>
            </div>
        </div>
    </div>

    <!-- 2. STATS -->
    <div class="nx-card">
        <div class="nx-head">
            <span class="ic"><i class="bi bi-grid-1x2-fill"></i></span> FxC ANDROID
            <span class="sp"><a href="<?= site_url() ?>" title="Refresh" style="color:#c4b5fd"><i class="bi bi-arrow-clockwise"></i></a></span>
        </div>
        <div class="nx-body">
            <div class="nx-exp-pill">
                <i class="bi bi-patch-check-fill"></i>
                <div>
                    <div class="k">Account Expires On :</div>
                    <div class="v"><?= date('Y-m-d H:i:s', $dateTime) ?></div>
                </div>
            </div>

            <div class="nx-tiles">
                <div class="nx-tile"><i class="bi bi-key-fill"></i><div class="n"><?= $keycount['id_keys'] ?></div><div class="l">Total Keys</div></div>
                <div class="nx-tile"><i class="bi bi-unlock-fill"></i><div class="n"><?= $active['devices'] ?></div><div class="l">Used Keys</div></div>
                <div class="nx-tile gold"><i class="bi bi-lock-fill"></i><div class="n"><?= $inactive['devices'] ?></div><div class="l">Unused Keys</div></div>
                <div class="nx-tile"><i class="bi bi-people-fill"></i><div class="n"><?= $users['id_users'] ?></div><div class="l">Total Users</div></div>
                <div class="nx-tile warn"><i class="bi bi-slash-circle-fill"></i><div class="n"><?= $blockCount ?></div><div class="l">Blocked Keys</div></div>
                <div class="nx-tile warn"><i class="bi bi-person-x-fill"></i><div class="n"><?= $banusers ?></div><div class="l">Banned Users</div></div>
            </div>

            <div class="nx-tiles" style="grid-template-columns:repeat(3,1fr)">
                <div class="nx-tile"><i class="bi bi-person-badge-fill"></i><div class="n"><?= $ownerusers ?></div><div class="l">Owners</div></div>
                <div class="nx-tile"><i class="bi bi-person-check-fill"></i><div class="n"><?= $adminusers ?></div><div class="l">Admins</div></div>
                <div class="nx-tile"><i class="bi bi-person-vcard-fill"></i><div class="n"><?= $resellerusers ?></div><div class="l">Resellers</div></div>
            </div>

            <div class="nx-tabs">
                <a href="<?= site_url() ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="<?= site_url('keys') ?>"><i class="bi bi-key-fill"></i> License Keys</a>
                <a href="<?= site_url('keys/generate-random') ?>"><i class="bi bi-shuffle"></i> Generate</a>
            </div>
        </div>
    </div>

    <!-- 3. CREATE LICENSE -->
    <div class="nx-card">
        <div class="nx-head">
            <span class="ic"><i class="bi bi-plus-circle-fill"></i></span> Create License
            <span class="sp"><a class="nx-btn ghost" style="width:auto;padding:6px 11px;font-size:10px" href="<?= site_url('keys') ?>"><i class="bi bi-people"></i> View Keys</a></span>
        </div>
        <div class="nx-body">
            <form method="post" action="<?= site_url('keys/generate') ?>">
                <?= csrf_field() ?>

                <label class="nx-lbl" for="nxGame">Game</label>
                <select class="nx-select" name="game" id="nxGame">
                    <option value="PUBG">PUBG Mobile</option>
                </select>

                <label class="nx-lbl" for="nxDev" style="margin-top:11px">Max Devices</label>
                <select class="nx-select" name="max_devices" id="nxDev">
                    <option value="1">1</option><option value="2">2</option><option value="3">3</option>
                    <option value="5">5</option><option value="10">10</option><option value="20">20</option>
                </select>

                <label class="nx-lbl" for="nxDur" style="margin-top:11px">Duration</label>
                <select class="nx-select" name="duration" id="nxDur">
                    <?php foreach ($durations as $d): ?>
                        <option value="<?= $d['h'] ?>" data-price="<?= $d['p'] ?>">
                            <?= dur_label($d['h']) ?> – ₹<?= rtrim(rtrim(number_format($d['p'], 2), '0'), '.') ?>/Device
                        </option>
                    <?php endforeach; ?>
                    <?php if (!$durations): ?>
                        <option value="1" data-price="0">1 Hour</option>
                    <?php endif; ?>
                </select>

                <label class="nx-check">
                    <input type="checkbox" id="nxCustom" onchange="nxToggleCustom(this)"> Custom Key
                </label>
                <input type="text" name="cuslicense" id="nxCustomVal" class="nx-input" style="display:none;margin-top:9px"
                       minlength="4" maxlength="16" placeholder="Enter custom license string">
                <input type="hidden" name="custominput" id="nxCustomFlag" value="">

                <div class="nx-est">
                    <i class="bi bi-cash-coin"></i>
                    <div>
                        <div class="lbl">Estimation</div>
                        <div class="amt" id="nxEst">₹0.00</div>
                    </div>
                </div>

                <button type="submit" class="nx-btn" style="margin-top:13px"><i class="bi bi-lightning-fill"></i> Generate License</button>
            </form>
        </div>
    </div>

    <!-- 4. KEYS MANAGEMENT -->
    <div class="nx-card">
        <div class="nx-head"><span class="ic"><i class="bi bi-shield-lock-fill"></i></span> Keys Management</div>
        <div class="nx-body">
            <div class="nx-search">
                <i class="bi bi-search"></i>
                <input type="text" id="nxKeySearch" class="nx-input" placeholder="Search keys..." oninput="nxFilterKeys(this.value)">
            </div>

            <table class="nx-table" id="nxKeys">
                <thead>
                    <tr><th>#</th><th>Game</th><th>User Key</th><th>Stat</th></tr>
                </thead>
                <tbody>
                    <?php if ($recentKeys): ?>
                        <?php foreach ($recentKeys as $k): ?>
                        <tr>
                            <td><?= (int)$k['id_keys'] ?></td>
                            <td><?= esc($k['game']) ?></td>
                            <td class="nx-key"><?= esc(strlen($k['user_key']) > 20 ? substr($k['user_key'], 0, 20) . '…' : $k['user_key']) ?></td>
                            <td>
                                <?php if ((int)$k['status'] === 1): ?>
                                    <span style="padding:3px 9px;border-radius:6px;font-size:10px;font-weight:700;background:rgba(16,185,129,.16);border:1px solid rgba(16,185,129,.5);color:#32d296;font-family:'Space Mono',monospace">ACT</span>
                                <?php else: ?>
                                    <span style="padding:3px 9px;border-radius:6px;font-size:10px;font-weight:700;background:rgba(255,77,109,.16);border:1px solid rgba(255,77,109,.5);color:#ff8fa3;font-family:'Space Mono',monospace">BLOCK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4"><div class="nx-empty"><i class="bi bi-key"></i>No keys yet — generate your first license.</div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="nx-pager">
                <span class="info">Showing 1 to <?= count($recentKeys) ?> of <?= (int)$keycount['id_keys'] ?></span>
                <span class="btns"><span>Previous</span><span class="on">1</span><span>Next</span></span>
            </div>

            <a class="nx-btn ghost" style="margin-top:12px" href="<?= site_url('keys') ?>"><i class="bi bi-list-ul"></i> Open Keys List</a>
        </div>
    </div>
</div>

<!-- ============ ROW 2 ============ -->
<div class="nx-row" style="margin-top:16px">

    <!-- 5. REFERRAL -->
    <div class="nx-card">
        <div class="nx-head"><span class="ic"><i class="bi bi-diagram-3-fill"></i></span> FxC ANDROID – Referral</div>
        <div class="nx-body">
            <a class="nx-btn" href="<?= site_url('admin/create-referral') ?>"><i class="bi bi-megaphone-fill"></i> Generate Referral Code</a>

            <div style="margin-top:13px">
                <div class="nx-line"><span class="k"><i class="bi bi-coin"></i> Codes Created</span><span class="v"><?= $myCodes ?></span></div>
                <div class="nx-line"><span class="k"><i class="bi bi-person-plus"></i> New Users</span><span class="v"><?= (int)$users['id_users'] ?></span></div>
                <div class="nx-line"><span class="k"><i class="bi bi-clock-history"></i> Signup Expiry</span><span class="v green">9999-12-31</span></div>
            </div>

            <div class="nx-tip" style="margin-top:11px;font-size:11.5px;color:#a99cc4">
                Referral codes decide the level, balance, expiry and device count of new accounts.
                One code can be used on as many devices as set (Lifetime = never expires).
            </div>
        </div>
    </div>

    <!-- 6. CODE HISTORY -->
    <div class="nx-card">
        <div class="nx-head">
            <span class="ic"><i class="bi bi-clock-history"></i></span> Code History
            <span class="sp" style="font-size:11px;color:#a99cc4">(Total: <?= $historyTotal ?>)</span>
        </div>
        <div class="nx-body">
            <div class="nx-search">
                <i class="bi bi-search"></i>
                <input type="text" class="nx-input" placeholder="Search game, key, duration..." oninput="nxFilterHistory(this.value)">
            </div>

            <table class="nx-table" id="nxHist">
                <thead><tr><th>#</th><th>Type</th><th>Key</th><th>Devices</th></tr></thead>
                <tbody>
                    <?php if ($recentHistory): ?>
                        <?php foreach ($recentHistory as $h):
                            $p = array_pad(explode('|', (string)$h['info']), 4, '');
                        ?>
                        <tr>
                            <td><?= (int)$h['id_history'] ?></td>
                            <td style="color:#c4b5fd;font-family:'Space Mono',monospace"><?= esc($p[0]) ?></td>
                            <td class="nx-key"><?= esc($p[1]) ?></td>
                            <td><?= esc($p[3]) ?> × <?= esc($p[2]) ?>H</td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4"><div class="nx-empty"><i class="bi bi-clock-history"></i>No history yet.</div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="nx-pager">
                <span class="info">Showing <?= count($recentHistory) ?> of <?= $historyTotal ?></span>
                <span class="btns"><span>Previous</span><span class="on">1</span><span>Next</span></span>
            </div>
        </div>
    </div>

    <!-- 7. TIPS & INFO -->
    <div class="nx-card">
        <div class="nx-head"><span class="ic"><i class="bi bi-info-circle-fill"></i></span> Tips &amp; Info</div>
        <div class="nx-body">
            <div class="nx-tip">
                Price is calculated automatically based on:
                <span class="hl"><i class="bi bi-phone"></i> Device × Unit Price (Duration)</span>
                <br><br>
                After generation, a popup will open with your newly generated key. You can copy it to your clipboard
                or download it as a text file.
                <br><br>
                Keys stay <b style="color:#32d296">NOT ACTIVATED</b> until first use, and accounts never expire
                (<b style="color:#a855f7">9999-12-31</b>).
            </div>
            <div class="nx-brand">
                <i class="bi bi-shield-fill-check" style="font-size:22px;color:#a855f7"></i>
                <div style="text-align:left">
                    <div class="b1">FxC <em>ANDROID</em></div>
                    <div class="b2">Play Safe • Stay Secure</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 8. SETTINGS -->
    <div class="nx-card">
        <div class="nx-head"><span class="ic"><i class="bi bi-gear-fill"></i></span> Settings</div>
        <div class="nx-body">
            <div class="nx-line">
                <span class="k"><i class="bi bi-person-badge"></i> Account Level</span>
                <span class="v" style="color:#ffd166;border-color:rgba(255,209,102,.45);background:rgba(255,209,102,.10)">
                    <i class="bi bi-crown-fill"></i> <?= getLevel($user->level) ?>
                </span>
            </div>
            <div class="nx-line">
                <span class="k"><i class="bi bi-calendar-event"></i> Account Expiry</span>
                <span class="v green"><?= date('d M Y', $dateTime) ?></span>
            </div>
            <div class="nx-line">
                <span class="k"><i class="bi bi-wallet2"></i> Balance</span>
                <span class="v">₹<?= esc($user->saldo ?? 0) ?></span>
            </div>
            <div class="nx-line">
                <span class="k"><i class="bi bi-key"></i> Keys</span>
                <span class="v"><?= (int)$keycount['id_keys'] ?></span>
            </div>

            <a class="nx-btn" style="margin-top:13px" href="<?= site_url('keys/generate-random') ?>">
                <i class="bi bi-lightning-fill"></i> Generate Key
            </a>
            <a class="nx-btn ghost" style="margin-top:9px" href="<?= site_url('settings') ?>">
                <i class="bi bi-sliders"></i> Open Settings
            </a>
        </div>
    </div>
</div>

<script>
// ---- expiry timer ----
var target = new Date("<?= $getDateTime ?>").getTime();
function nxTick(){
    var diff = target - Date.now();
    if(diff <= 0){
        document.querySelectorAll('.nx-exp-pill .v, .pf-exp .v').forEach(function(el){
            el.textContent = 'EXPIRED'; el.style.color = '#ff4d6d';
        });
        return;
    }
    var d = Math.floor(diff/86400000), h = Math.floor((diff%86400000)/3600000),
        m = Math.floor((diff%3600000)/60000), s = Math.floor((diff%60000)/1000);
    var txt = String(d).padStart(2,'0')+':'+String(h).padStart(2,'0')+':'+String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');
    document.querySelectorAll('.nx-exp-pill .v, .pf-exp .v').forEach(function(el){ el.textContent = txt; });
}
nxTick(); setInterval(nxTick, 1000);

// ---- estimation ----
function nxEstimate(){
    var sel = document.getElementById('nxDur');
    var opt = sel.options[sel.selectedIndex];
    var price = parseFloat(opt.getAttribute('data-price') || '0');
    var dev = parseInt(document.getElementById('nxDev').value || '1', 10);
    document.getElementById('nxEst').textContent = '₹' + (price * dev).toFixed(2);
}
document.getElementById('nxDur').addEventListener('change', nxEstimate);
document.getElementById('nxDev').addEventListener('change', nxEstimate);
nxEstimate();

// ---- custom key toggle ----
function nxToggleCustom(cb){
    var txt = document.getElementById('nxCustomVal');
    var flag = document.getElementById('nxCustomFlag');
    txt.style.display = cb.checked ? 'block' : 'none';
    flag.value = cb.checked ? 'custom' : '';
    if (cb.checked) txt.focus();
}

// ---- client-side filters ----
function nxFilterKeys(q){
    q = (q||'').toLowerCase();
    document.querySelectorAll('#nxKeys tbody tr').forEach(function(tr){
        tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
    });
}
function nxFilterHistory(q){
    q = (q||'').toLowerCase();
    document.querySelectorAll('#nxHist tbody tr').forEach(function(tr){
        tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
    });
}
</script>
<?= $this->endSection() ?>
