<?php
// index.php — PHP wrapper for the provided HTML/JS app.
// You can add server-side logic later (auth, plans, rate limiting, etc.)
$app_title = "Fix My Speaker App";
$meta_description = "Play speaker-cleaning tones, sweeps, and noise to help eject water and dust. Uses sound + optional vibration.";
// Load environment and optional DB connection
@require_once __DIR__ . '/config.php';
// Prepare badge text
if (isset($ENVIRONMENT)) {
  $env_text = 'Env: ' . htmlspecialchars((string)$ENVIRONMENT, ENT_QUOTES, 'UTF-8');
} else { $env_text = 'Env: —'; }
if (isset($DB_CONNECTED) && $DB_CONNECTED) {
  $db_text = 'DB: OK'; $db_title = 'Database connection successful';
} else {
  $db_text = 'DB: —';
  $db_title = isset($DB_LAST_ERROR) && $DB_LAST_ERROR ? ('DB error: ' . $DB_LAST_ERROR) : 'DB not connected';
}
// Build a canonical URL for SEO/sharing if possible
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? '';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$canonical = $host ? ($scheme . '://' . $host . $uri) : '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($app_title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8') ?>">
  <?php if (!empty($canonical)): ?>
  <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>" />
  <?php endif; ?>
  <!-- Social sharing -->
  <meta property="og:title" content="<?= htmlspecialchars($app_title, ENT_QUOTES, 'UTF-8') ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8') ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:image" content="/favicon.svg" />
  <meta name="twitter:card" content="summary" />
  <meta name="theme-color" id="themeColor" content="#f6f7fb" />
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="alternate icon" href="/favicon.ico" />
  <link rel="apple-touch-icon" href="/favicon.svg" />
  <style>
    :root{
      /* dark (default) */
      --bg:#0b0f14; --bg2:#112033; --card:#121824; --muted:#8093ad; --text:#e6edf6; --accent:#7cdfff; --accent-2:#4de3a4; --danger:#ff7575;
      --chip:#111827; --ghost:#141c29; --ghost-text:var(--text); --border:rgba(255,255,255,.07);
      --ok:#10b981; --warn:#f59e0b;
      --radius:16px; --pad:16px;
    }
    :root[data-theme="light"]{
      --bg:#f6f7fb; --bg2:#dbeafe; --card:#ffffff; --muted:#4b5563; --text:#0b1220; --accent:#0891b2; --accent-2:#10b981; --danger:#ef4444;
      --chip:#eef2ff; --ghost:#e6eefc; --ghost-text:#0b1220; --border:rgba(0,0,0,.08);
      --ok:#059669; --warn:#b45309;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;background:radial-gradient(1200px 800px at 80% -20%, var(--bg2) 0%, var(--bg) 50%), var(--bg);color:var(--text);font:16px/1.45 system-ui, -apple-system, Segoe UI, Roboto, Inter, Helvetica, Arial, sans-serif;transition:background .3s,color .3s;padding-bottom:calc(env(safe-area-inset-bottom,0) + 8px)}
    .wrap{max-width:1080px;margin:0 auto;padding:24px}
    header{display:flex;gap:16px;align-items:center;justify-content:space-between;margin-bottom:18px}
  .brand{display:flex;gap:12px;align-items:center}
  .brand-link{color:inherit;text-decoration:none}
  .logo{width:36px;height:36px;border-radius:12px;background:var(--ghost);display:grid;place-items:center;color:var(--ghost-text)}
  .logo svg{width:20px;height:20px;fill:currentColor}
    h1{margin:0;font-size:clamp(18px, 2.6vw, 20px);letter-spacing:.2px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.01));border:1px solid var(--border);backdrop-filter: blur(6px);border-radius:var(--radius);padding:var(--pad);transition:background .3s,border-color .3s}
    .grid{display:grid;gap:16px}
    @media(min-width:900px){ .grid{grid-template-columns:1.2fr .8fr} }
    .hero{display:flex;flex-direction:column;gap:16px}
    .title{font-size:clamp(22px, 4vw, 28px);font-weight:700;letter-spacing:.3px}
    .subtitle{color:var(--muted)}
    .controls{display:flex;flex-wrap:wrap;gap:12px}
    button{appearance:none;border:0;border-radius:12px;padding:12px 14px;cursor:pointer;color:#061018;background:#1b2433;transition:transform .2s ease, box-shadow .2s ease;box-shadow:inset 0 -1px 0 rgba(255,255,255,.06), 0 8px 18px rgba(0,0,0,.25)}
    button:hover{transform:translateY(-1px);} button:disabled{opacity:.6;cursor:not-allowed}
    .primary{background:linear-gradient(180deg, var(--accent-2), #32c28b);color:#04130d;font-weight:700}
    .danger{background:linear-gradient(180deg, #ff9b9b,var(--danger));color:#330808;font-weight:700}
  .ghost{background:var(--ghost);color:var(--ghost-text)}
  .chip{font-size:13px;padding:10px 12px;border-radius:999px;border:1px solid var(--border);background:var(--chip)}
  .row{display:flex;gap:12px;align-items:center}
  .icon-btn{min-height:auto;height:36px;width:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:var(--ghost);color:var(--ghost-text)}
  .hamburger{height:36px;width:44px;display:none;align-items:center;justify-content:center;border-radius:10px;background:var(--ghost);border:0;cursor:pointer}
  .hamburger span{display:block;width:20px;height:2px;background:var(--ghost-text);margin:2px 0;border-radius:2px}
  .site-nav a{text-decoration:none}
  .menu-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(2px);display:none;z-index:90}
  .menu-overlay.open{display:block}
  .mobile-menu{position:fixed;top:0;bottom:0;left:0;width:min(320px,86vw);transform:translateX(-105%);transition:transform .25s ease;z-index:100;display:block;padding:12px}
  .mobile-menu.open{transform:translateX(0)}
  .mobile-menu .menu-items{display:grid;gap:8px;box-shadow:0 10px 30px rgba(0,0,0,.35);height:100%;overflow:auto}
  .mobile-menu .menu-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
    .spread{display:flex;align-items:center;justify-content:space-between}
    label{font-size:13px;color:var(--muted)}
    input[type="range"], select{width:100%}
    .preset-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px}
    .preset{display:flex;justify-content:space-between;align-items:center;padding:12px 14px;border:1px solid var(--border);border-radius:12px;background:#0f1725}
    :root[data-theme="light"] .preset{background:#ffffff}
    .preset b{font-size:14px}
    .status{font-variant-numeric:tabular-nums;color:var(--muted)}
    .canvas-wrap{position:relative;border-radius:14px;overflow:hidden;background:linear-gradient(180deg,#0f1a2a,#0b1120);border:1px solid var(--border)}
    :root[data-theme="light"] .canvas-wrap{background:linear-gradient(180deg,#eaf1ff,#dbeafe)}
    canvas{display:block;width:100%;height:180px}
    .hint{font-size:12px;color:var(--muted)}
    footer{margin-top:16px;color:var(--muted);font-size:12px}
    .badge{padding:6px 10px;border-radius:999px;border:1px solid var(--border)}
    .progress{height:6px;border-radius:999px;background:rgba(255,255,255,.08);overflow:hidden}
    .progress>i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--accent-2),var(--accent));transition:width .2s}
    .warn{color:var(--warn)}
    button{min-height:44px; touch-action:manipulation}
    body{-webkit-tap-highlight-color: transparent}
    /* Accessibility: focus-visible outlines */
    :where(button, a, select, input, .chip, .preset):focus-visible{outline:2px solid var(--accent); outline-offset:2px}
    :where(button, a):focus{outline:none}

    nav.card{flex-wrap:wrap}
    @media (max-width: 900px){
      .wrap{padding:18px}
      header{flex-wrap:wrap; gap:10px}
      .site-nav{display:none}
      .hamburger{display:inline-flex}
      .row{flex-wrap:wrap}
      .grid{grid-template-columns:1fr}
      .title{font-size:clamp(20px, 6vw, 24px)}
      canvas{height:160px}
    }
    @media (max-width: 640px){
  h1{font-size:clamp(16px, 5.2vw, 18px)}
  .title{font-size:clamp(18px, 6vw, 22px)}
      .subtitle{font-size:14px}
      .card{padding:14px}
      .controls{flex-direction:column}
      .controls > *{width:100%}
      .chip{width:100%; text-align:center}
      .preset-list{grid-template-columns:repeat(auto-fill,minmax(140px,1fr))}
      nav.card{justify-content:center !important; gap:8px !important}
      nav.card .row{width:100%; justify-content:center}
      #modalSheet{width:96vw !important;}
      #cookie{left:12px; right:12px; bottom:calc(env(safe-area-inset-bottom,0) + 12px)}
    }
    @media (max-width: 380px){
      .chip, .badge{font-size:11px; padding:8px 10px}
      button{padding:11px 12px}
      canvas{height:140px}
    }
    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce){
      *, *::before, *::after { animation: none !important; transition: none !important; }
    }
  </style>
<!-- end head -->
</head>
<body>
  <div class="wrap">
    <header>
      <a class="brand brand-link" href="/" aria-label="Home">
        <div class="logo" aria-hidden="true">
          <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M4 8.5v7c0 .55.45 1 1 1h2.38c.27 0 .53.11.71.29l3.2 3.2c.63.63 1.71.18 1.71-.71V5.42c0-.89-1.08-1.34-1.71-.71l-3.2 3.2a1 1 0 0 1-.71.29H5c-.55 0-1 .45-1 1zM17.3 8.3a1 1 0 1 0-1.4 1.42 3 3 0 0 1 0 4.24 1 1 0 1 0 1.4 1.42 5 5 0 0 0 0-7.07zM19.8 5.8a1 1 0 0 0-1.4 1.42 7.5 7.5 0 0 1 0 10.6 1 1 0 1 0 1.4 1.42 9.5 9.5 0 0 0 0-13.44z"/></svg>
        </div>
  <h1>Fix My Speaker App</h1>
      </a>
      <div class="row">
        <nav id="siteNav" class="site-nav row" style="gap:8px; flex-wrap:wrap">
          <a class="chip" href="/about.php">About</a>
          <a class="chip" href="/how-it-works.php">How It Works</a>
          <a class="chip" href="/faq.php">FAQ</a>
          <a class="chip" href="/contact.php">Contact</a>
          <a class="chip" href="/blog.php">Blog</a>
        </nav>
        <button class="hamburger" id="menuToggle" aria-label="Open menu" aria-controls="mobileMenu" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
    </header>

  <div id="menuOverlay" class="menu-overlay" aria-hidden="true"></div>
  <div id="mobileMenu" class="mobile-menu" role="dialog" aria-modal="true" aria-label="Main menu">
      <div class="card menu-items">
        <div class="menu-header">
          <strong>Menu</strong>
          <button class="icon-btn" id="menuClose" aria-label="Close menu">✕</button>
        </div>
        <a class="chip" href="/">Home</a>
        <a class="chip" href="/about.php">About</a>
        <a class="chip" href="/how-it-works.php">How It Works</a>
        <a class="chip" href="/faq.php">FAQ</a>
        <a class="chip" href="/contact.php">Contact</a>
        <a class="chip" href="/blog.php">Blog</a>
      </div>
    </div>

    

    <div class="grid">
      <section class="card hero">
        <div>
          <div class="title">Blast water and dust out of your speakers</div>
          <div class="subtitle">Plays targeted tones, sweeps, pulses, and noise to help eject trapped water or debris. Optional phone vibration enhances the effect. Start quiet, then increase.</div>
        </div>
        <div class="canvas-wrap">
          <canvas id="viz" aria-label="Audio visualizer"></canvas>
        </div>
        <div class="controls">
          <button class="primary" id="startBtn">Start Cleaning</button>
          <button class="danger" id="stopBtn" disabled>Stop</button>
          <span class="chip status" id="status">Idle</span>
          <button class="ghost" id="pauseBtn" disabled>Pause</button>
        </div>
        <div class="progress" aria-hidden="true"><i id="progressBar"></i></div>
        <div class="card" style="padding:12px">
          <div class="spread">
            <label for="volume">Volume</label>
            <span id="volLabel" class="status">60%</span>
          </div>
          <input id="volume" type="range" min="0" max="100" value="60" />
          <div id="volWarn" class="hint" style="margin-top:6px"></div>

          <div class="spread" style="margin-top:10px">
            <label for="duration">Duration</label>
            <span id="durLabel" class="status">30s</span>
          </div>
          <input id="duration" type="range" min="5" max="90" step="5" value="30" />
          <div class="row" style="margin-top:10px">
            <label class="row" style="gap:8px"><input id="vibrateToggle" type="checkbox" /> Enable vibration (mobile)</label>
          </div>
        </div>

        <div class="card" style="padding:12px;display:grid;gap:8px">
          <div class="spread"><h3 style="margin:0;font-size:16px">Custom Tone</h3><span class="hint">For stubborn cases</span></div>
          <label>Waveform</label>
          <select id="wave">
            <option value="sine">Sine</option>
            <option value="square">Square</option>
            <option value="sawtooth">Sawtooth</option>
            <option value="triangle">Triangle</option>
          </select>
          <label>Frequency <span id="freqOut" class="status">440 Hz</span></label>
          <input id="freq" type="range" min="120" max="10000" step="1" value="440" />
          <div class="row">
            <button class="ghost" id="playCustom">Play Custom</button>
            <button class="ghost" id="stopCustom" disabled>Stop Custom</button>
            <div class="chip">Route:
              <button class="ghost" id="routeL">Left</button>
              <button class="ghost" id="routeR">Right</button>
              <button class="ghost" id="routeC">Stereo</button>
            </div>
          </div>
        </div>

        <div class="row" style="flex-wrap:wrap">
          <button class="ghost" id="testLeft">Test Left</button>
          <button class="ghost" id="testRight">Test Right</button>
          <button class="ghost" id="deepClean">Deep Clean 45s</button>
        </div>
      </section>

      <aside class="card">
        <div class="spread" style="margin-bottom:8px">
          <h3 style="margin:0;font-size:16px">Presets</h3>
          <span class="hint">Tap to load pattern</span>
        </div>
        <div class="preset-list">
          <div class="preset"><b>Water Eject</b><button class="ghost" data-preset="eject">Run</button></div>
          <div class="preset"><b>Sub Sweep</b><button class="ghost" data-preset="bass">Run</button></div>
          <div class="preset"><b>Treble Burst</b><button class="ghost" data-preset="treble">Run</button></div>
          <div class="preset"><b>White Noise</b><button class="ghost" data-preset="noise">Run</button></div>
          <div class="preset"><b>Pulse Train</b><button class="ghost" data-preset="pulse">Run</button></div>
          <div class="preset"><b>Brown Noise</b><button class="ghost" data-preset="brown">Run</button></div>
          <div class="preset"><b>Eject Sweep+</b><button class="ghost" data-preset="ejectplus">Run</button></div>
        </div>
        <hr style="opacity:.1;margin:16px 0" />
        <h3 style="margin:0 0 8px 0;font-size:16px">Tips</h3>
        <ul class="hint" style="margin:0 0 6px 18px;padding:0">
          <li>Start low volume. Increase gradually.</li>
          <li>Face speakers downward to let moisture drain.</li>
          <li>Try multiple presets if needed.</li>
          <li>If sound is muted on iOS, ensure Silent Mode is off.</li>
        </ul>
        <p class="hint" style="margin-top:10px">Disclaimer: This tool plays strong sounds. Use at your own risk. Avoid prolonged loud playback.</p>
      </aside>
    </div>

    

    <footer class="card" style="margin-top:16px">
      <div class="row" style="justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div class="row" style="gap:10px;align-items:center">
          <div class="logo" aria-hidden="true" style="width:28px;height:28px;border-radius:10px;display:grid;place-items:center;background:var(--ghost);color:var(--ghost-text)">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M4 8.5v7c0 .55.45 1 1 1h2.38c.27 0 .53.11.71.29l3.2 3.2c.63.63 1.71.18 1.71-.71V5.42c0-.89-1.08-1.34-1.71-.71l-3.2 3.2a1 1 0 0 1-.71.29H5c-.55 0-1 .45-1 1zM17.3 8.3a1 1 0 1 0-1.4 1.42 3 3 0 0 1 0 4.24 1 1 0 1 0 1.4 1.42 5 5 0 0 0 0-7.07zM19.8 5.8a1 1 0 0 0-1.4 1.42 7.5 7.5 0 0 1 0 10.6 1 1 0 1 0 1.4 1.42 9.5 9.5 0 0 0 0-13.44z"/></svg>
          </div>
          <strong>Fix My Speaker App</strong>
        </div>
        <nav class="row" aria-label="Footer" style="gap:10px;flex-wrap:wrap">
          <a class="chip" href="/">Home</a>
          <a class="chip" href="/about.php">About</a>
          <a class="chip" href="/how-it-works.php">How It Works</a>
          <a class="chip" href="/faq.php">FAQ</a>
          <a class="chip" href="/contact.php">Contact</a>
          <a class="chip" href="/blog.php">Blog</a>
        </nav>
      </div>
      <hr style="opacity:.1;margin:12px 0" />
      <div class="row" style="justify-content:space-between;flex-wrap:wrap;color:var(--muted);font-size:12px;gap:10px">
        <span>© 2025 Fix My Speaker App • <a href="https://1kbapps.com" target="_blank" rel="noopener" style="color:inherit;text-decoration:none">1kbapps.com</a></span>
      </div>
    </footer>

    

    <div id="cookie" class="card" style="position:fixed;left:16px;right:16px;bottom:16px;display:none;z-index:40">
      <div class="spread"><span class="hint">We store a small local setting to remember this choice. No tracking.</span><button class="ghost" id="acceptCookie">Got it</button></div>
    </div>
  </div>

<script>
(() => {
  const root = document.documentElement;
  root.setAttribute('data-theme','light');
  const themeColor = document.getElementById('themeColor');
  themeColor && themeColor.setAttribute('content', '#f6f7fb');

  // Mobile menu toggle
  const menuBtn = document.getElementById('menuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const menuOverlay = document.getElementById('menuOverlay');
  const menuClose = document.getElementById('menuClose');
  function closeMenu(){ if (!mobileMenu) return; mobileMenu.classList.remove('open'); menuOverlay && menuOverlay.classList.remove('open'); if (menuBtn){ menuBtn.setAttribute('aria-expanded','false'); } document.body.style.overflow=''; }
  function openMenu(){ if (!mobileMenu) return; mobileMenu.classList.add('open'); menuOverlay && menuOverlay.classList.add('open'); if (menuBtn){ menuBtn.setAttribute('aria-expanded','true'); } document.body.style.overflow='hidden'; }
  if (menuBtn && mobileMenu){
    menuBtn.addEventListener('click', ()=>{
      const isOpen = mobileMenu.classList.contains('open');
      isOpen ? closeMenu() : openMenu();
    });
  mobileMenu.addEventListener('click', (e)=>{ if (e.target.tagName === 'A') closeMenu(); });
  menuClose && menuClose.addEventListener('click', closeMenu);
    menuOverlay && menuOverlay.addEventListener('click', closeMenu);
    window.addEventListener('keydown', (e)=>{ if (e.key === 'Escape') closeMenu(); });
    window.addEventListener('resize', ()=>{ if (window.innerWidth > 900) closeMenu(); });
  }

  const $ = (sel) => document.querySelector(sel);
  const startBtn = $('#startBtn');
  const stopBtn = $('#stopBtn');
  const statusEl = $('#status');
  const pauseBtn = $('#pauseBtn');
  const vol = $('#volume');
  const volLabel = $('#volLabel');
  const volWarn = $('#volWarn');
  const dur = $('#duration');
  const durLabel = $('#durLabel');
  const vibrateToggle = $('#vibrateToggle');
  const cookie = document.getElementById('cookie');
  const acceptCookie = document.getElementById('acceptCookie');

  

  if (!localStorage.getItem('fms-cookie-ok')) { cookie.style.display='block'; }
  acceptCookie.addEventListener('click', ()=>{ localStorage.setItem('fms-cookie-ok','1'); cookie.style.display='none'; });
  const viz = document.getElementById('viz');
  const progressBar = document.getElementById('progressBar');

  const waveSel = document.getElementById('wave');
  const freqSlider = document.getElementById('freq');
  const freqOut = document.getElementById('freqOut');
  const playCustom = document.getElementById('playCustom');
  const stopCustom = document.getElementById('stopCustom');
  const routeL = document.getElementById('routeL');
  const routeR = document.getElementById('routeR');
  const routeC = document.getElementById('routeC');
  const testLeft = document.getElementById('testLeft');
  const testRight = document.getElementById('testRight');
  const deepClean = document.getElementById('deepClean');

  let ctx, gain, analyser, raf, currentSource, stopCurrent, startedAt, pan;
  let customSource;
  // Single-sound guard: track the active playback session and any deep-clean timer
  let currentSession = 0;
  let deepCleanTimer = null;
  // Pause/resume tracking for timed runs
  let isPaused = false;
  let pausedAt = 0;
  let currentDeadline = null; // timestamp ms when the run should end
  let currentTotalMs = 0;     // total planned duration in ms for current run

  const supportsVibration = 'vibrate' in navigator;
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function ensureAudio() {
    if (!ctx) {
      const AC = window.AudioContext || window.webkitAudioContext;
      ctx = new AC();
      gain = ctx.createGain();
      analyser = ctx.createAnalyser();
      analyser.fftSize = 1024;
      pan = ctx.createStereoPanner ? ctx.createStereoPanner() : null;
      if (pan) { gain.connect(pan); pan.connect(analyser); } else { gain.connect(analyser); }
      analyser.connect(ctx.destination);
      setVolume(parseInt(vol.value,10));
    }
  }

  function setVolume(v){
    if (!gain) return;
    const linear = Math.pow(v/100, 1.6);
    gain.gain.setTargetAtTime(linear, ctx.currentTime, 0.01);
    volLabel.textContent = Math.round(v) + '%';
    if (v >= 85) { volWarn.textContent = 'Warning: high volume. Keep it brief.'; volWarn.classList.add('warn'); }
    else { volWarn.textContent = ''; volWarn.classList.remove('warn'); }
  }

  vol.addEventListener('input', e => setVolume(parseInt(e.target.value,10)) );
  dur.addEventListener('input', e => { durLabel.textContent = e.target.value + 's'; });

  const canvasCtx = viz.getContext('2d');
  let isActive = false; // whether audio is playing
  let idleBars = null;  // precomputed idle bar heights [0..1]
  const BARS = 64;
  function ensureCanvasSize(){
    const w = viz.clientWidth, h = viz.clientHeight;
    if (viz.width !== w) viz.width = w;
    if (viz.height !== h) viz.height = h;
    return {w,h};
  }
  function genIdleBars(){
    // Static pleasant curve + slight randomness (but fixed per load)
    idleBars = new Array(BARS).fill(0).map((_,i)=>{
      const t = i/(BARS-1);
      const wave = 0.6 + 0.35*Math.sin(t*3.2*Math.PI) * (0.85 + 0.15*Math.sin(t*1.1*Math.PI));
      const jitter = 0.04 * (Math.sin(i*12.9898)*43758.5453 % 1);
      return Math.min(0.98, Math.max(0.06, wave + jitter));
    });
  }
  function drawIdle(){
    if (!idleBars) genIdleBars();
    const {w,h} = ensureCanvasSize();
    canvasCtx.clearRect(0,0,w,h);
    for (let i=0;i<BARS;i++){
      const x = (i/BARS)*w;
      const barW = w/BARS - 2;
      const barH = Math.max(2, idleBars[i] * h);
      canvasCtx.fillStyle = 'rgba(124,223,255,0.35)';
      canvasCtx.fillRect(x, h-barH, barW, barH);
    }
  }
  function drawActive(){
    const {w,h} = ensureCanvasSize();
    canvasCtx.clearRect(0,0,w,h);
    if (!analyser){ drawIdle(); return; }
    const data = new Uint8Array(analyser.frequencyBinCount);
    analyser.getByteFrequencyData(data);
    const step = Math.floor(data.length / BARS);
    for (let i=0;i<BARS;i++){
      const v = data[i*step]/255;
      const x = (i/BARS)*w;
      const barW = w/BARS - 2;
      const barH = Math.max(2, v * h);
      canvasCtx.fillStyle = `rgba(124,223,255,${0.25 + 0.6*v})`;
      canvasCtx.fillRect(x, h-barH, barW, barH);
    }
  }
  function draw(){
    // Respect reduced motion: keep a static (idle) frame even when active
    if (reduceMotion) { drawIdle(); raf = requestAnimationFrame(draw); return; }
    if (isActive) drawActive(); else drawIdle();
    raf = requestAnimationFrame(draw);
  }
  // kick off persistent loop
  draw();

  function stopAll(){
    if (deepCleanTimer) { try{ clearTimeout(deepCleanTimer); } catch{} deepCleanTimer = null; }
    if (!ctx) return;
    // Don't call stopCurrent here to avoid re-entrancy loops; let callers stop sources directly
  try{ if (currentSource) currentSource.stop(0); } catch{}
  currentSource = null;
    if (customSource) { try{ customSource.stop(0); } catch{} customSource = null; }
    gain.gain.setTargetAtTime(0.0001, ctx.currentTime, 0.03);
    statusEl.textContent = 'Stopped';
    startBtn.disabled = false;
    stopBtn.disabled = true;
  pauseBtn.disabled = true; pauseBtn.textContent = 'Pause'; isPaused = false;
    playCustom.disabled = false;
    stopCustom.disabled = true;
    isActive = false;
    if (progressBar) progressBar.style.width = '0%';
  }

  function runFor(seconds, fn){
    // Start a new session and stop anything currently playing
    currentSession += 1;
    const sessionAtStart = currentSession;
    if (deepCleanTimer) { try{ clearTimeout(deepCleanTimer); } catch{} deepCleanTimer = null; }
    stopAll();
    ensureAudio();
    // Restore gain to the current volume (stopAll() mutes it)
    setVolume(parseInt(vol.value,10));
    startBtn.disabled = true; stopBtn.disabled = false;
    pauseBtn.disabled = false; pauseBtn.textContent = 'Pause';
    statusEl.textContent = 'Running…';
    if (ctx.state === 'suspended') ctx.resume();
  isActive = true;
    startedAt = Date.now();
    currentTotalMs = seconds*1000;
    currentDeadline = startedAt + currentTotalMs;
    let cancelled = false;
    stopCurrent = () => { cancelled = true; cleanup(); };

    function cleanup(){
      if (currentSession !== sessionAtStart) return; // ignore stale cleanup
      try{ if (currentSource) currentSource.stop(0); }catch{}
      currentSource = null;
  stopCurrent = null;
      if (supportsVibration) navigator.vibrate(0);
      stopAll();
    }

    const tick = () => {
      if (currentSession !== sessionAtStart || cancelled) return;
      const now = Date.now();
      const left = Math.max(0, currentDeadline - now);
      const elapsed = currentTotalMs - left;
      const pct = Math.min(100, (elapsed / currentTotalMs) * 100);
      if (progressBar) progressBar.style.width = pct + '%';
      statusEl.textContent = `Running… ${Math.ceil(left/1000)}s left`;
      if (left <= 0 || cancelled) return; else setTimeout(tick, 200);
    };
    tick();

  setTimeout(()=>{ if (currentSession !== sessionAtStart || cancelled) return; cleanup(); }, currentTotalMs+50);

    fn({
      now: () => ctx.currentTime,
      mkOsc: ({type='sine', freq=440}) => { const osc = ctx.createOscillator(); osc.type = type; osc.frequency.value = freq; osc.connect(gain); return osc; },
      mkNoise: () => { const bufferSize = 2 * ctx.sampleRate; const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate); const data = buffer.getChannelData(0); for (let i=0;i<bufferSize;i++){ data[i] = Math.random()*2-1; } const src = ctx.createBufferSource(); src.buffer = buffer; src.loop = true; src.connect(gain); return src; },
      setGain: (v, t=0.01) => gain.gain.setTargetAtTime(v, ctx.currentTime, t),
  vibrate: (pat) => (supportsVibration && !reduceMotion && vibrateToggle.checked) ? navigator.vibrate(pat) : false,
      onSource: (src) => { currentSource = src; },
      panTo: (p) => { if (pan) pan.pan.setTargetAtTime(p, ctx.currentTime, 0.01); },
      endTime: currentDeadline
    });
  }

  const presets = {
    eject: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkOsc,setGain,now,onSource,vibrate,endTime})=>{
        const osc = mkOsc({type:'square', freq:7000});
        onSource(osc); osc.start();
        const base = now();
        for (let i=0;i<seconds*4;i++){
          const t0 = base + i*0.25;
          const t1 = t0 + 0.22;
          osc.frequency.setValueAtTime(7000, t0);
          osc.frequency.exponentialRampToValueAtTime(180, t1);
          gain.gain.setValueAtTime(gain.gain.value, t1);
          gain.gain.setTargetAtTime(0.0001, t1, 0.005);
          gain.gain.setTargetAtTime(Math.pow(vol.value/100,1.6), t1+0.02, 0.005);
        }
        const vib = () => { if (Date.now() < endTime) { vibrate([50,60,50,80]); setTimeout(vib, 220); } };
        vib();
      });
    },
    bass: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkOsc,onSource})=>{
        const osc = mkOsc({type:'sine', freq:60});
        onSource(osc); osc.start();
        const start = ctx.currentTime;
        osc.frequency.setValueAtTime(60,start);
        osc.frequency.exponentialRampToValueAtTime(220,start+seconds/2);
        osc.frequency.exponentialRampToValueAtTime(55,start+seconds*0.95);
      });
    },
    treble: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkOsc,onSource})=>{
        const osc = mkOsc({type:'sawtooth', freq:2000});
        onSource(osc); osc.start();
        const start = ctx.currentTime;
        for (let i=0;i<seconds;i++){
          const t = start + i;
          osc.frequency.setValueAtTime(2000, t);
          osc.frequency.exponentialRampToValueAtTime(8000, t+0.5);
          osc.frequency.setValueAtTime(1200, t+0.9);
        }
      });
    },
    noise: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkNoise,onSource})=>{ const n = mkNoise(); onSource(n); n.start(); });
    },
    pulse: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkOsc,onSource})=>{
        const osc = mkOsc({type:'triangle', freq:440});
        onSource(osc); osc.start();
        const start = ctx.currentTime; const cycles = seconds*2;
        for (let i=0;i<cycles;i++){
          const t0 = start + i*0.5;
          const t1 = t0 + 0.25;
          osc.frequency.setValueAtTime(300, t0);
          osc.frequency.exponentialRampToValueAtTime(2000, t1);
        }
      });
    },
    brown: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkNoise,onSource,setGain})=>{
        // Shape white noise into brownian-ish by integrating via Biquad lowpass
        const src = mkNoise();
        const lp = ctx.createBiquadFilter();
        lp.type = 'lowpass';
        lp.frequency.value = 400; // heavy rolloff -> more low-end energy
        src.disconnect(); src.connect(lp); lp.connect(gain);
        onSource(src); src.start();
        // Gentle pulsing in gain to move water
        const base = ctx.currentTime;
        for (let i=0;i<seconds;i++){
          const t = base + i;
          gain.gain.setTargetAtTime(Math.pow(vol.value/100,1.6)*0.8, t, 0.01);
          gain.gain.setTargetAtTime(Math.pow(vol.value/100,1.6), t+0.5, 0.01);
        }
      });
    },
    ejectplus: () => {
      const seconds = parseInt(dur.value,10);
      runFor(seconds, ({mkOsc,onSource})=>{
        const osc = mkOsc({type:'square', freq:6500});
        onSource(osc); osc.start();
        const start = ctx.currentTime;
        // Alternating rapid high-to-low sweeps + brief sub pulses
        for (let i=0;i<seconds*2;i++){
          const t0 = start + i*0.5;
          const t1 = t0 + 0.4;
          const f0 = (i%2===0) ? 8000 : 7000;
          const f1 = (i%2===0) ? 150 : 220;
          osc.frequency.setValueAtTime(f0, t0);
          osc.frequency.exponentialRampToValueAtTime(f1, t1);
        }
        // Add a short low sub-oscillator for pressure bursts
        const sub = mkOsc({type:'sine', freq:80});
        sub.connect(gain); sub.start(start);
        for (let i=0;i<seconds;i++){
          const t = start + i;
          sub.frequency.setValueAtTime(70, t);
          sub.frequency.linearRampToValueAtTime(110, t+0.2);
          sub.frequency.setValueAtTime(70, t+0.4);
        }
      });
    }
  };

  function deepCleanSequence(){
    if (deepCleanTimer) { try{ clearTimeout(deepCleanTimer); } catch{} deepCleanTimer = null; }
    stopAll();
    ensureAudio();
    const plan = [
      () => presets.eject(),
      () => presets.bass(),
      () => presets.noise()
    ];
    let i = 0;
    const origDur = parseInt(dur.value,10);
    dur.value = 15; dur.dispatchEvent(new Event('input'));
    const runNext = () => {
      if (i >= plan.length) { dur.value = origDur; dur.dispatchEvent(new Event('input')); return; }
  // Restore volume before each step, then run preset
  setVolume(parseInt(dur.value ? vol.value : 60,10));
  plan[i++]();
      const snap = currentSession;
      deepCleanTimer = setTimeout(()=>{ if (currentSession !== snap) return; runNext(); }, parseInt(dur.value,10)*1000 + 300);
    };
    runNext();
  }

  function setPan(val){ ensureAudio(); if (pan) pan.pan.setTargetAtTime(val, ctx.currentTime, 0.01); }

  freqSlider.addEventListener('input', ()=>{ freqOut.textContent = `${freqSlider.value} Hz`; });
  playCustom.addEventListener('click', ()=>{
    currentSession += 1;
    if (deepCleanTimer) { try{ clearTimeout(deepCleanTimer); } catch{} deepCleanTimer = null; }
    stopAll();
    ensureAudio();
  setVolume(parseInt(vol.value,10));
    if (ctx.state === 'suspended') ctx.resume();
    if (customSource) { try{ customSource.stop(0);}catch{} }
    const osc = ctx.createOscillator();
    osc.type = waveSel.value; osc.frequency.value = parseFloat(freqSlider.value);
    osc.connect(gain); if (pan) pan.pan.setValueAtTime(0, ctx.currentTime);
    customSource = osc; osc.start();
    playCustom.disabled = true; stopCustom.disabled = false; statusEl.textContent = 'Custom tone playing';
    isActive = true;
  startBtn.disabled = true; stopBtn.disabled = false;
  });
  stopCustom.addEventListener('click', ()=>{ if (customSource){ try{ customSource.stop(0);}catch{} customSource=null; } playCustom.disabled=false; stopCustom.disabled=true; statusEl.textContent='Stopped'; isActive = false; });
  routeL.addEventListener('click', ()=> setPan(-1));
  routeR.addEventListener('click', ()=> setPan(1));
  routeC.addEventListener('click', ()=> setPan(0));

  testLeft.addEventListener('click', ()=>{
    runFor(5, ({mkOsc,onSource,panTo})=>{ const osc = mkOsc({type:'sine',freq:440}); onSource(osc); osc.start(); panTo(-1); });
  });
  testRight.addEventListener('click', ()=>{
    runFor(5, ({mkOsc,onSource,panTo})=>{ const osc = mkOsc({type:'sine',freq:440}); onSource(osc); osc.start(); panTo(1); });
  });
  deepClean.addEventListener('click', deepCleanSequence);

  startBtn.addEventListener('click', () => { presets.eject(); statusEl.textContent = 'Running Water Eject…'; });
  stopBtn.addEventListener('click', stopAll);
  pauseBtn && pauseBtn.addEventListener('click', async () => {
    if (!ctx || (!isActive && !isPaused)) return;
    if (!isPaused) {
      // Pause
      isPaused = true;
      pausedAt = Date.now();
      // Reduce gain quickly to avoid clicks and pause context
      try{ gain.gain.setTargetAtTime(0.0001, ctx.currentTime, 0.02); }catch{}
      try{ await ctx.suspend(); }catch{}
      pauseBtn.textContent = 'Resume';
      statusEl.textContent = 'Paused';
    } else {
      // Resume
      const pausedMs = Date.now() - pausedAt;
      currentDeadline = currentDeadline ? currentDeadline + pausedMs : null;
      isPaused = false;
      try{ await ctx.resume(); }catch{}
      setVolume(parseInt(vol.value,10));
      pauseBtn.textContent = 'Pause';
      statusEl.textContent = 'Running…';
    }
  });
  document.querySelectorAll('[data-preset]').forEach(btn => { btn.addEventListener('click', () => { const p = btn.getAttribute('data-preset'); if (presets[p]) { presets[p](); statusEl.textContent = 'Running ' + btn.parentElement.querySelector('b').textContent + '…'; } }); });

  window.addEventListener('touchend', () => { if (ctx && ctx.state === 'suspended') ctx.resume(); }, {passive:true});
  window.addEventListener('resize', ()=>{ idleBars = null; /* loop will redraw with new size */ });
})();
</script>
</body>
</html>
