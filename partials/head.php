<?php
// Shared <head> and styles for all pages
$app_title = $app_title ?? 'Fix My Speaker App';
$meta_description = $meta_description ?? 'Blast water and dust out using targeted tones and noise.';
// Build canonical URL if server context available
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
      --bg:#0b0f14; --bg2:#112033; --card:#121824; --muted:#8093ad; --text:#e6edf6; --accent:#0891b2; --accent-2:#10b981; --danger:#ef4444;
      --chip:#111827; --ghost:#141c29; --ghost-text:var(--text); --border:rgba(255,255,255,.07);
      --ok:#10b981; --warn:#f59e0b; --radius:16px; --pad:16px;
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
    a{color:inherit}
    .card{background:linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.01));border:1px solid var(--border);backdrop-filter: blur(6px);border-radius:var(--radius);padding:var(--pad);transition:background .3s,border-color .3s}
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
    .chip{font-size:13px;padding:10px 12px;border-radius:999px;border:1px solid var(--border);background:var(--chip);text-decoration:none}
    .ghost{background:var(--ghost);color:var(--ghost-text)}
    button{min-height:44px;border-radius:12px;padding:12px 14px;border:0;cursor:pointer}
    :where(button, a, select, input, .chip):focus-visible{outline:2px solid var(--accent); outline-offset:2px}
    @media (max-width: 900px){
      .site-nav{display:none}
      .hamburger{display:inline-flex}
    }
  </style>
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
        <a class="chip" href="/">Home</a>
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
