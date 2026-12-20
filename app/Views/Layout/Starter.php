<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= site_url('getkey/img/logo.jpg') ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <title><?= BASE_NAME ?> — <?= isset($title) ? $title : 'Panel' ?></title>
    <?= $this->renderSection('css') ?>
    <?= link_tag('assets/css/natacode.css') ?>
    <script src="https://code.jquery.com/jquery-3.6.0.js" crossorigin="anonymous"></script>

    <style>
    /* ====== PREMIUM CYBERPUNK GLOBAL RESET & BASE ====== */
    :root {
        --bg:           #0d1117; /* Deeper space dark */
        --surface:      #131824;
        --card:         #1a2130;
        --border:       #2a3441;
        --accent:       #00e5a0;
        --accent-glow:  rgba(0, 229, 160, 0.4);
        --accent2:      #0094ff;
        --danger:       #ff4d6d;
        --warn:         #ffc107;
        --text:         #e2e8f0;
        --muted:        #8b949e;
        --nav-h:        64px;
        --radius:       12px;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    /* Custom Selection Highlight */
    ::selection {
        background: var(--accent);
        color: #000;
        text-shadow: none;
    }

    body {
        background-color: var(--bg);
        /* Ambient glowing orbs in the background */
        background-image: 
            radial-gradient(circle at 15% 0%, rgba(0, 229, 160, 0.05), transparent 30%),
            radial-gradient(circle at 85% 20%, rgba(0, 148, 255, 0.05), transparent 30%);
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        min-height: 100dvh;
        padding-bottom: 60px;
        overflow-x: hidden;
    }

    /* Premium Animated Scanline Overlay */
    body::before {
        content: '';
        position: fixed; inset: 0;
        background: repeating-linear-gradient(
            0deg, 
            transparent, 
            transparent 2px, 
            rgba(0,229,160,.015) 2px, 
            rgba(0,229,160,.015) 4px
        );
        pointer-events: none;
        z-index: 9999;
    }

    /* ====== ADVANCED SCROLLBAR ====== */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { 
        background: var(--surface); 
        border-left: 1px solid var(--border); 
    }
    ::-webkit-scrollbar-thumb { 
        background: #3c4a5c; 
        border-radius: 99px; 
        transition: 0.3s;
    }
    ::-webkit-scrollbar-thumb:hover { 
        background: var(--accent); 
        box-shadow: 0 0 10px var(--accent);
    }

    /* ====== TABLE OVERRIDES (Global Premium) ====== */
    table, .table, .table th, .table td, .table thead th {
        background-color: transparent !important;
        border-color: var(--border) !important;
        color: var(--text) !important;
    }
    .table-striped tbody tr:nth-of-type(odd) { background: rgba(255,255,255,.015) !important; }
    .table-hover tbody tr { transition: background 0.2s, transform 0.2s; }
    .table-hover tbody tr:hover { 
        background: rgba(0,229,160,.04) !important; 
    }

    /* ====== TERMINAL STATUS FOOTER ====== */
    footer {
        position: fixed; bottom: 0; left: 0; width: 100%;
        background: rgba(13, 17, 23, 0.9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-top: 1px solid var(--border);
        padding: 10px 0;
        z-index: 1000;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.4);
    }
    footer small {
        color: var(--muted);
        font-size: 11px;
        letter-spacing: 1px;
        font-family: 'Space Mono', monospace;
        text-transform: uppercase;
    }
    footer .accent-dot { 
        color: var(--accent); 
        display: inline-block;
        animation: pulseDot 2s infinite ease-in-out;
    }
    
    @keyframes pulseDot {
        0%, 100% { opacity: 1; text-shadow: 0 0 8px var(--accent); transform: scale(1); }
        50% { opacity: 0.3; text-shadow: none; transform: scale(0.8); }
    }
    </style>
</head>
<body>
    <?= $this->include('Layout/Header') ?>
    
    <main>
        <div class="container-fluid px-3 py-4 mb-3" id="content" style="max-width:1280px; margin:auto; margin-top: var(--nav-h);">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="text-center">
        <small>
            <span class="accent-dot">◆</span>
            &nbsp; <?= BASE_NAME ?> &nbsp;·&nbsp;
            <?= date('D, d M Y') ?> &nbsp;
            <span class="accent-dot">◆</span>
        </small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2"></script>
    <?= script_tag('assets/js/natacode.js') ?>
    <?= $this->renderSection('js') ?>
</body>
</html>