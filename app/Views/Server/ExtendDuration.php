<?php
include('conn.php');

// for maintainece mode
$sql1 ="select * from onoff where id=1";
$result1 = mysqli_query($conn, $sql1);
$userDetails1 = mysqli_fetch_assoc($result1);

// for ftext and status
$sql2 ="select * from _ftext where id=1";
$result2 = mysqli_query($conn, $sql2);
$userDetails2 = mysqli_fetch_assoc($result2);

// for Features Status
$sql3 = "SELECT * FROM Feature WHERE id=1";
$result3 = mysqli_query($conn, $sql3);
$ModFeatureStatus = mysqli_fetch_assoc($result3);

/* -----------------------------
   Extend ALL Keys (POST)
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['extend_keys_form'])) {
    $input = trim($_POST['duration'] ?? '');
    if (preg_match('/^(\d+[HD])$/i', $input, $matches)) {
        $extra_duration = strtoupper($matches[1]);
        preg_match('/^(\d+)([HD])$/', $extra_duration, $d_match);
        $extra_hours = ($d_match[2] === "H") ? (int)$d_match[1] : ((int)$d_match[1] * 24);

        $stmt = $conn->prepare("UPDATE keys_code SET duration = duration + ?");
        $stmt->bind_param("i", $extra_hours);

        if ($stmt->execute()) {
            session()->setFlashdata('message', "✅ All keys extended by {$extra_duration}!");
            session()->setFlashdata('alert-class', 'success');
        } else {
            session()->setFlashdata('message', "❌ Failed to extend keys: " . $stmt->error);
            session()->setFlashdata('alert-class', 'danger');
        }
        $stmt->close();
    } else {
        session()->setFlashdata('message', "❌ Invalid duration format. Use e.g. 30D or 5H");
        session()->setFlashdata('alert-class', 'danger');
    }
}

/* -----------------------------
   Extend SINGLE Key (POST)
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['extend_single_form'])) {
    $user_key = trim($_POST['user_key'] ?? '');
    $input    = trim($_POST['duration'] ?? '');

    if ($user_key === '') {
        session()->setFlashdata('message', "❌ Please enter a User Key.");
        session()->setFlashdata('alert-class', 'danger');
    } elseif (!preg_match('/^\d+[HD]$/i', $input)) {
        session()->setFlashdata('message', "❌ Invalid duration format. Use e.g. 30D or 5H");
        session()->setFlashdata('alert-class', 'danger');
    } else {
        $extra_duration = strtoupper($input);
        preg_match('/^(\d+)([HD])$/', $extra_duration, $d_match);
        $extra_hours = ($d_match[2] === "H") ? (int)$d_match[1] : ((int)$d_match[1] * 24);

        $stmt = $conn->prepare("UPDATE keys_code SET duration = duration + ? WHERE user_key = ?");
        $stmt->bind_param("is", $extra_hours, $user_key);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                session()->setFlashdata('message', "✅ Extended key '{$user_key}' by {$extra_hours} hours.");
                session()->setFlashdata('alert-class', 'success');
            } else {
                session()->setFlashdata('message', "⚠️ No key updated. Check if the USER KEY exists.");
                session()->setFlashdata('alert-class', 'warning');
            }
        } else {
            session()->setFlashdata('message', "❌ Failed to extend key: " . $stmt->error);
            session()->setFlashdata('alert-class', 'danger');
        }
        $stmt->close();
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
    --bg: #151521;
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

/* Panel Card Structure */
.panel-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    overflow: hidden;
    position: relative;
    transition: transform 0.2s ease;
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

/* Hint Text */
.hint-text {
    display: block; color: var(--muted); font-size: 11px;
    margin-top: 8px; font-family: 'Space Mono', monospace;
}
.hint-text b { color: var(--accent); font-weight: normal; }

/* Buttons */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 14px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

/* Hide bulk controls */
#labula, #hulala { display: none !important; visibility: hidden !important; height: 0 !important; margin: 0 !important; padding: 0 !important; }

/* SweetAlert overrides */
.swal2-title-custom { font-family: 'Space Mono', monospace !important; font-size: 18px !important; color: #fff !important; }
</style>

<div class="page-container">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
    </div>

    <?php if($user->level != 2) : ?>

    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-key-fill"></i> EXTEND SINGLE KEY</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="extend_single_form" value="1">
                        <div class="mb-4">
                            <label class="form-label">USER KEY</label>
                            <input type="text" name="user_key" class="form-control-custom" placeholder="Enter exact USER KEY" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">ADD DURATION</label>
                            <input type="text" name="duration" class="form-control-custom" placeholder="e.g. 30D or 12H" required>
                            <span class="hint-text">Use <b>nD</b> for days or <b>nH</b> for hours (e.g., 30D, 12H).</span>
                        </div>
                        <button type="submit" class="btn-custom mt-2">
                            <i class="bi bi-clock-history"></i> EXTEND KEY
                        </button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-clock-fill"></i> EXTEND ALL KEYS</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="extend_keys_form" value="1">
                        <div class="mb-4">
                            <label for="duration" class="form-label">DURATION TO ADD</label>
                            <input type="text" 
                                   name="duration" 
                                   id="duration" 
                                   class="form-control-custom" 
                                   placeholder="E.g., 30D or 5H" 
                                   required>
                            <span class="hint-text">Format: Number followed by <b>H</b> (hours) or <b>D</b> (days). Example: 30D = 30 days.</span>
                        </div>
                        <button type="submit" class="btn-custom mt-2">
                            <i class="bi bi-hourglass-split"></i> EXTEND ALL KEYS
                        </button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<?php
  // flash messages for SweetAlert
  $flashMsg   = session()->getFlashdata('message') ?? '';
  $flashClass = session()->getFlashdata('alert-class') ?? ''; // success | danger | warning
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var msg  = <?= json_encode($flashMsg,   JSON_UNESCAPED_UNICODE) ?>;
  var kind = <?= json_encode($flashClass, JSON_UNESCAPED_UNICODE) ?>;

  if(!msg) return;

  var icon = (kind === 'success') ? 'success'
           : (kind === 'warning') ? 'warning'
           : 'error';

  if (window.Swal && Swal.fire) {
    Swal.fire({
      title: (icon === 'success') ? 'SUCCESS!' : (icon === 'warning' ? 'NOTE' : 'FAILED!'),
      text:  msg.replace(/✅|❌|⚠️/g,'').trim(),
      icon:  icon,
      confirmButtonText: 'OK',
      confirmButtonColor: '#00e5a0',
      background: '#1e1e2d',
      color: '#fff',
      backdrop: 'rgba(0,0,0,.75)',
      customClass: {
          title: 'swal2-title-custom'
      }
    });
  } else {
    alert(msg.replace(/✅|❌|⚠️/g,'').trim());
  }
});
</script>

<?= $this->endSection() ?>