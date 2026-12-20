<?php
include('conn.php');
include('mail.php');

// for maintenance mode
$sql1 = "select * from onoff where id=1";
$result1 = mysqli_query($conn, $sql1);
$userDetails1 = mysqli_fetch_assoc($result1);

// for ftext and status
$sql2 = "select * from _ftext where id=1";
$result2 = mysqli_query($conn, $sql2);
$userDetails2 = mysqli_fetch_assoc($result2);

// for Features Status
$sql3 = "SELECT * FROM Feature WHERE id=1";
$result3 = mysqli_query($conn, $sql3);
$ModFeatureStatus = mysqli_fetch_assoc($result3);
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
    transition: transform 0.2s ease;
    height: 100%; /* Ensures cards stretch equally in row */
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
    text-transform: uppercase;
}
.panel-head .title i { color: var(--accent); font-size: 18px; }
.panel-body { padding: 24px; }

/* Custom Form Elements */
.form-label {
    display: block; font-size: 12px; color: var(--muted);
    margin-bottom: 8px; font-family: 'Space Mono', monospace; text-transform: uppercase;
}
.status-text {
    color: var(--accent);
    font-size: 12px;
    margin-left: 6px;
    font-family: 'Space Mono', monospace;
}

.form-control-custom {
    width: 100%; background: rgba(255,255,255,.02); border: 1px solid var(--border);
    color: var(--text); border-radius: 8px; padding: 12px 14px; font-size: 13px;
    transition: all 0.2s; box-sizing: border-box; margin-bottom: 20px;
}
.form-control-custom:focus {
    outline: none; border-color: var(--accent); background: rgba(0, 229, 160, 0.03);
    box-shadow: 0 0 10px rgba(0,229,160,.1);
}
.form-control-custom::placeholder { color: rgba(255,255,255,0.2); }
textarea.form-control-custom { min-height: 100px; resize: vertical; }

/* Neon Toggle Switch */
.switch { position: relative; display: inline-block; width: 46px; height: 24px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { 
    position: absolute; cursor: pointer; inset: 0; 
    background: rgba(255,255,255,0.05); border: 1px solid var(--border);
    transition: .3s; border-radius: 99px; 
}
.slider:before { 
    content: ""; position: absolute; height: 16px; width: 16px; 
    left: 3px; bottom: 3px; background: var(--muted); 
    transition: .3s; border-radius: 50%; 
}
.switch input:checked + .slider { background: rgba(0,229,160,0.15); border-color: var(--accent); }
.switch input:checked + .slider:before { 
    transform: translateX(22px); background: var(--accent); 
    box-shadow: 0 0 10px var(--accent); 
}

/* Feature Grid Layout */
.feature-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px; margin-bottom: 20px;
}
.feature-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 14px; background: rgba(255,255,255,0.02);
    border: 1px solid var(--border); border-radius: 8px;
    transition: border-color 0.2s;
}
.feature-item:hover { border-color: rgba(255,255,255,0.1); }
.feature-name { color: var(--text); font-size: 13px; font-weight: 500; }

.status-badge-container {
    background: rgba(255,255,255,0.02); border: 1px solid var(--border);
    border-radius: 8px; padding: 12px; margin-bottom: 20px;
    font-size: 11px; font-family: 'Space Mono', monospace; line-height: 1.8;
}

/* Action Button */
.btn-custom {
    background: rgba(0, 229, 160, 0.1); color: var(--accent);
    border: 1px solid var(--accent); padding: 12px; border-radius: 8px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Space Mono', monospace; text-transform: uppercase; letter-spacing: 1px;
}
.btn-custom:hover { background: var(--accent); color: #000; box-shadow: 0 0 15px rgba(0,229,160,.3); }

/* Spacing fix for bootstrap row */
.mb-4-custom { margin-bottom: 24px; }
</style>

<div class="page-container">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>

        <?php if($user->level != 2) : ?>
        <!-- Server Based Mode -->
        <div class="col-lg-6 mb-4-custom">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-tools"></i> SERVER BASED MODE</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="status_form" value="1">

                        <div class="feature-item" style="margin-bottom: 20px;">
                            <div>
                                <span class="feature-name">Maintenance Mode</span>
                                <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">
                                    Current Status: <span class="status-text"><?= strtoupper($userDetails1['status']); ?></span>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="radios" id="radio" value="on" <?= ($userDetails1['status']=="on")?'checked':'' ?>>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <label class="form-label">
                            Offline Message:
                            <span class="status-text" style="color:var(--muted);"><?= $userDetails1['myinput']; ?></span>
                        </label>
                        <textarea class="form-control-custom" name="myInput" id="myInput" placeholder="Server is under maintenance"></textarea>

                        <button type="submit" class="btn-custom"><i class="bi bi-save-fill"></i> Update Mode</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Change Floating Text -->
        <div class="col-lg-6 mb-4-custom">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-chat-left-text-fill"></i> CHANGE FLOATING TEXT</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="_ftext" value="1">

                        <div class="feature-item" style="margin-bottom: 20px;">
                            <div>
                                <span class="feature-name">Safe Mode</span>
                                <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">
                                    Current Status: <span class="status-text"><?= strtoupper($userDetails2['_status']); ?></span>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="_ftextr" id="_ftextr" value="Safe" <?= ($userDetails2['_status']=="Safe")?'checked':'' ?>>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <label class="form-label">
                            Current Floating Text:
                            <span class="status-text" style="color:var(--muted);"><?= $userDetails2['_ftext']; ?></span>
                        </label>
                        <input type="text" name="_ftext" id="_ftext" class="form-control-custom" placeholder="Give feedback else key removed!" required>

                        <button type="submit" class="btn-custom"><i class="bi bi-check-circle-fill"></i> Update Text</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>

        <!-- Mod Features -->
        <div class="col-lg-6 mb-4-custom">
            <div class="panel-card">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-sliders"></i> MOD FEATURES</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="feature_form" value="1">

                        <div class="status-badge-container">
                            <div style="color: var(--muted); margin-bottom: 6px;">CURRENT STATUS:</div>
                            <span style="color: <?= ($ModFeatureStatus['ESP']=='on')?'var(--accent)':'var(--danger)' ?>">ESP: <?= strtoupper($ModFeatureStatus['ESP']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['Item']=='on')?'var(--accent)':'var(--danger)' ?>">Items: <?= strtoupper($ModFeatureStatus['Item']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['AIM']=='on')?'var(--accent)':'var(--danger)' ?>">AIM: <?= strtoupper($ModFeatureStatus['AIM']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['SilentAim']=='on')?'var(--accent)':'var(--danger)' ?>">SilentAim: <?= strtoupper($ModFeatureStatus['SilentAim']); ?></span> |<br>
                            <span style="color: <?= ($ModFeatureStatus['BulletTrack']=='on')?'var(--accent)':'var(--danger)' ?>">BulletTrack: <?= strtoupper($ModFeatureStatus['BulletTrack']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['Memory']=='on')?'var(--accent)':'var(--danger)' ?>">Memory: <?= strtoupper($ModFeatureStatus['Memory']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['Floating']=='on')?'var(--accent)':'var(--danger)' ?>">Floating: <?= strtoupper($ModFeatureStatus['Floating']); ?></span> |
                            <span style="color: <?= ($ModFeatureStatus['Setting']=='on')?'var(--accent)':'var(--danger)' ?>">Setting: <?= strtoupper($ModFeatureStatus['Setting']); ?></span>
                        </div>

                        <div class="feature-grid">
                            <div class="feature-item">
                                <span class="feature-name">ESP</span>
                                <label class="switch">
                                    <input type="checkbox" name="ESP" id="ESP" value="on" <?= ($ModFeatureStatus['ESP']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Items</span>
                                <label class="switch">
                                    <input type="checkbox" name="Item" id="Item" value="on" <?= ($ModFeatureStatus['Item']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Aim-Bot</span>
                                <label class="switch">
                                    <input type="checkbox" name="AIM" id="AIM" value="on" <?= ($ModFeatureStatus['AIM']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Silent Aim</span>
                                <label class="switch">
                                    <input type="checkbox" name="SilentAim" id="SilentAim" value="on" <?= ($ModFeatureStatus['SilentAim']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Bullet Track</span>
                                <label class="switch">
                                    <input type="checkbox" name="BulletTrack" id="BulletTrack" value="on" <?= ($ModFeatureStatus['BulletTrack']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Memory</span>
                                <label class="switch">
                                    <input type="checkbox" name="Memory" id="Memory" value="on" <?= ($ModFeatureStatus['Memory']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Floating Texts</span>
                                <label class="switch">
                                    <input type="checkbox" name="Floating" id="Floating" value="on" <?= ($ModFeatureStatus['Floating']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Settings</span>
                                <label class="switch">
                                    <input type="checkbox" name="Setting" id="Setting" value="on" <?= ($ModFeatureStatus['Setting']=="on")?'checked':'' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-custom"><i class="bi bi-hdd-network-fill"></i> Update Features</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>

        <!-- Change Mod Name -->
        <div class="col-lg-6 mb-4-custom">
            <div class="panel-card" style="height: fit-content;">
                <div class="panel-head">
                    <div class="title"><i class="bi bi-pencil-square"></i> CHANGE MOD NAME</div>
                </div>
                <div class="panel-body">
                    <?= form_open() ?>
                        <input type="hidden" name="modname_form" value="1">

                        <label class="form-label">
                            Current Mod Name:
                            <span class="status-text"><?= $row['modname'] ?? ''; ?></span>
                        </label>
                        <input type="text" name="modname" id="modname" class="form-control-custom" placeholder="Enter your new Mod name" required>

                        <button type="submit" class="btn-custom"><i class="bi bi-vector-pen"></i> Update Name</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>