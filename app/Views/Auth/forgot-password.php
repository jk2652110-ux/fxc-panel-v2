<?= $this->extend('Layout/Starter') ?>
<?= $this->section('css') ?>
<style>
body { display:flex; align-items:center; justify-content:center; min-height:100dvh; padding:20px; }
.auth-wrap { width:100%; max-width:400px; }
.auth-card { background:var(--card); border:1px solid rgba(168,85,247,.15); border-radius:20px; overflow:hidden; box-shadow:0 24px 48px rgba(0,0,0,.5); }
.auth-top { padding:24px 28px 18px; border-bottom:1px solid rgba(255,255,255,.06); text-align:center; }
.auth-logo { width:48px; height:48px; background:rgba(224,64,251,.1); border:1px solid rgba(224,64,251,.25); border-radius:13px; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:22px; color:var(--accent2); }
.auth-title { font-family:'Space Mono',monospace; font-size:15px; font-weight:700; color:var(--text); }
.auth-sub { font-size:12px; color:var(--muted); margin-top:3px; }
.auth-body { padding:22px 28px; }
.form-label { display:block; font-size:11px; font-family:'Space Mono',monospace; color:var(--muted); letter-spacing:.8px; text-transform:uppercase; margin-bottom:6px; }
.input-field { width:100%; background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08); border-radius:10px; color:var(--text); padding:11px 14px; font-size:14px; transition:.2s; }
.input-field:focus { outline:none; background:rgba(168,85,247,.05); border-color:rgba(168,85,247,.35); box-shadow:0 0 0 3px rgba(168,85,247,.08); }
.mb-field { margin-bottom:14px; }
.btn-primary-full { width:100%; padding:13px; background:linear-gradient(135deg,#7c3aed,#a855f7); border:none; border-radius:10px; color:#0b0416; font-weight:700; font-size:13px; font-family:'Space Mono',monospace; cursor:pointer; transition:.2s; }
.btn-primary-full:hover { transform:translateY(-1px); }
.auth-foot { padding:14px 28px; border-top:1px solid rgba(255,255,255,.05); text-align:center; }
.auth-foot a { color:var(--accent); font-weight:600; text-decoration:none; font-size:12px; }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-top">
      <div class="auth-logo"><i class="bi bi-envelope-fill"></i></div>
      <div class="auth-title">Forgot Password</div>
      <div class="auth-sub">We'll send a reset link to your email</div>
    </div>
    <div class="auth-body">
      <?= $this->include('Layout/msgStatus') ?>
      <?= form_open() ?>
        <div class="mb-field">
          <label class="form-label">Email Address</label>
          <input type="email" class="input-field" name="email" placeholder="Enter your email" required autocomplete="email">
        </div>
        <button type="submit" class="btn-primary-full">SEND RESET LINK →</button>
      <?= form_close() ?>
    </div>
    <div class="auth-foot"><a href="<?= site_url('login') ?>">← Back to Login</a></div>
  </div>
</div>
<?= $this->endSection() ?>
