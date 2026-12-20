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
mysqli_close($conn);

$dateTime = strtotime($period['expiration_date']);
$getDateTime = date("F d, Y H:i:s", $dateTime);
$keyUsagePercent = $keycount['id_keys'] > 0 ? round(($active['devices'] / $keycount['id_keys']) * 100) : 0;
?>
<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>
<style>
/* ===== DASHBOARD STYLES ===== */
.dash-grid { display: grid; gap: 16px; }

/* KPI grid */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}
@media(max-width:768px){ .kpi-grid { grid-template-columns: repeat(2,1fr); } }
@media(max-width:400px){ .kpi-grid { grid-template-columns: 1fr 1fr; } }

.kpi-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
    position: relative; overflow: hidden;
    transition: .2s;
}
.kpi-card:hover { border-color: rgba(0,229,160,.2); transform: translateY(-2px); }
.kpi-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 2px;
    background: var(--kpi-color, var(--accent));
}
.kpi-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(var(--kpi-rgb, 0,229,160),.1);
    font-size: 16px; color: var(--kpi-color, var(--accent));
    margin-bottom: 12px;
}
.kpi-val {
    font-size: 26px; font-weight: 700;
    font-family: 'Space Mono', monospace;
    color: var(--text); line-height: 1;
}
.kpi-lbl { font-size: 11px; color: var(--muted); margin-top: 4px; }

/* panel-card */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}
.panel-head {
    padding: 13px 18px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; font-family: 'Space Mono', monospace;
    color: var(--muted); letter-spacing: .5px;
}
.panel-head i { color: var(--accent); font-size: 14px; }
.panel-body { padding: 18px; }

/* timer */
#exp-display {
    font-family: 'Space Mono', monospace;
    font-size: 28px; font-weight: 700;
    color: var(--accent);
    text-align: center;
    letter-spacing: 2px;
    text-shadow: 0 0 20px rgba(0,229,160,.3);
}
.exp-label { text-align: center; font-size: 11px; color: var(--muted); margin-top: 6px; }

/* info rows */
.info-row {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,.04);
}
.info-row:last-child { border-bottom: none; }
.info-row .lbl { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 7px; }
.info-row .lbl i { color: var(--accent); }
.info-val {
    font-size: 12px; font-family: 'Space Mono', monospace;
    background: rgba(255,255,255,.05); border: 1px solid var(--border);
    border-radius: 6px; padding: 3px 10px; color: var(--text);
}

/* progress bar */
.prog-wrap { margin-top: 10px; }
.prog-bar-bg { background: rgba(255,255,255,.06); border-radius: 99px; height: 6px; overflow: hidden; }
.prog-bar-fill { height: 6px; border-radius: 99px; background: linear-gradient(90deg, var(--accent2), var(--accent)); transition: width 1s ease; }
.prog-lbl { display: flex; justify-content: space-between; font-size: 10px; color: var(--muted); margin-top: 5px; }

/* bottom grid */
.bot-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
@media(max-width:768px){ .bot-grid { grid-template-columns: 1fr; } }
</style>

<div class="dash-grid">
    <?= $this->include('Layout/msgStatus') ?>

    <!-- KPI Row 1 -->
    <div class="kpi-grid">
        <div class="kpi-card" style="--kpi-color:#00e5a0;--kpi-rgb:0,229,160">
            <div class="kpi-icon"><i class="bi bi-key-fill"></i></div>
            <div class="kpi-val"><?= $keycount['id_keys'] ?></div>
            <div class="kpi-lbl">Total Keys</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#0094ff;--kpi-rgb:0,148,255">
            <div class="kpi-icon"><i class="bi bi-unlock-fill"></i></div>
            <div class="kpi-val"><?= $active['devices'] ?></div>
            <div class="kpi-lbl">Used Keys</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#ffd166;--kpi-rgb:255,209,102">
            <div class="kpi-icon"><i class="bi bi-lock-fill"></i></div>
            <div class="kpi-val"><?= $inactive['devices'] ?></div>
            <div class="kpi-lbl">Unused Keys</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#c084fc;--kpi-rgb:192,132,252">
            <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
            <div class="kpi-val"><?= $users['id_users'] ?></div>
            <div class="kpi-lbl">Total Users</div>
        </div>
    </div>

    <!-- KPI Row 2 -->
    <div class="kpi-grid">
        <div class="kpi-card" style="--kpi-color:#ff4d6d;--kpi-rgb:255,77,109">
            <div class="kpi-icon"><i class="bi bi-slash-circle-fill"></i></div>
            <div class="kpi-val"><?= $blockCount ?></div>
            <div class="kpi-lbl">Blocked Keys</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#ff4d6d;--kpi-rgb:255,77,109">
            <div class="kpi-icon"><i class="bi bi-person-x-fill"></i></div>
            <div class="kpi-val"><?= $banusers ?></div>
            <div class="kpi-lbl">Banned Users</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#00e5a0;--kpi-rgb:0,229,160">
            <div class="kpi-icon"><i class="bi bi-person-badge-fill"></i></div>
            <div class="kpi-val"><?= $ownerusers ?></div>
            <div class="kpi-lbl">Owners</div>
        </div>
        <div class="kpi-card" style="--kpi-color:#0094ff;--kpi-rgb:0,148,255">
            <div class="kpi-icon"><i class="bi bi-person-check-fill"></i></div>
            <div class="kpi-val"><?= $adminusers ?></div>
            <div class="kpi-lbl">Admins</div>
        </div>
    </div>

    <!-- Middle row: Expiry + Info + Chart -->
    <div class="bot-grid">

        <!-- Expiry -->
        <div class="panel-card">
            <div class="panel-head"><i class="bi bi-hourglass-split"></i> ACCOUNT EXPIRY</div>
            <div class="panel-body">
                <div id="exp-display">--:--:--:--</div>
                <div class="exp-label">Days · Hours · Mins · Secs</div>
                <div style="margin-top:14px">
                    <div style="font-size:11px;color:var(--muted);text-align:center">
                        Expires: <?= date('d M Y', $dateTime) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="panel-card">
            <div class="panel-head"><i class="bi bi-person-badge"></i> MY ACCOUNT</div>
            <div class="panel-body">
                <div class="info-row">
                    <span class="lbl"><i class="bi bi-shield-fill"></i> Role</span>
                    <span class="info-val"><?= getLevel($user->level) ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="bi bi-wallet2"></i> Balance</span>
                    <span class="info-val">₹<?= $user->saldo ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="bi bi-clock"></i> Logged In</span>
                    <span class="info-val"><?= $time::parse(session()->time_since)->humanize() ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="bi bi-door-open"></i> Auto-out</span>
                    <span class="info-val"><?= $time::now()->difference($time::parse(session()->time_login))->humanize() ?></span>
                </div>
            </div>
        </div>

        <!-- Key Usage + Resellers -->
        <div class="panel-card">
            <div class="panel-head"><i class="bi bi-bar-chart-fill"></i> KEY USAGE</div>
            <div class="panel-body">
                <div class="prog-wrap">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span style="font-size:12px;color:var(--muted)">Used vs Total</span>
                        <span style="font-size:12px;font-family:'Space Mono',monospace;color:var(--accent)"><?= $keyUsagePercent ?>%</span>
                    </div>
                    <div class="prog-bar-bg">
                        <div class="prog-bar-fill" id="keyBar" style="width:0%"></div>
                    </div>
                    <div class="prog-lbl">
                        <span><?= $active['devices'] ?> Used</span>
                        <span><?= $keycount['id_keys'] ?> Total</span>
                    </div>
                </div>
                <div style="margin-top:18px;text-align:center">
                    <div style="font-size:11px;color:var(--muted);margin-bottom:6px">TOTAL RESELLERS</div>
                    <div style="font-size:32px;font-weight:700;font-family:'Space Mono',monospace;color:var(--accent)"><?= $resellerusers ?></div>
                </div>
                <div style="margin-top:16px">
                    <canvas id="keyChart" height="80"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Expiry timer
var target = new Date("<?= $getDateTime ?>").getTime();
var intv = setInterval(function(){
    var diff = target - Date.now();
    if(diff <= 0){ clearInterval(intv); document.getElementById('exp-display').innerHTML='<span style="color:var(--danger)">EXPIRED</span>'; return; }
    var d = Math.floor(diff/86400000);
    var h = Math.floor((diff%86400000)/3600000);
    var m = Math.floor((diff%3600000)/60000);
    var s = Math.floor((diff%60000)/1000);
    document.getElementById('exp-display').textContent =
        String(d).padStart(2,'0')+':'+String(h).padStart(2,'0')+':'+String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');
},1000);

// Progress bar animate
setTimeout(()=>{ document.getElementById('keyBar').style.width='<?= $keyUsagePercent ?>%'; },300);

// Doughnut
const ctx = document.getElementById('keyChart').getContext('2d');
new Chart(ctx,{
    type:'doughnut',
    data:{
        labels:['Used','Unused','Blocked'],
        datasets:[{
            data:[<?= $active['devices'] ?>,<?= $inactive['devices'] ?>,<?= $blockCount ?>],
            backgroundColor:['rgba(0,229,160,.7)','rgba(0,148,255,.7)','rgba(255,77,109,.6)'],
            borderColor:['#00e5a0','#0094ff','#ff4d6d'],
            borderWidth:1
        }]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        cutout:'72%',
        plugins:{
            legend:{ position:'bottom', labels:{ color:'#6b7a96', font:{size:10}, padding:10 } }
        }
    }
});
</script>
<?= $this->endSection() ?>
