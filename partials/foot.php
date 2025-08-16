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
</div>
<script>
(function(){
  const root = document.documentElement;
  root.setAttribute('data-theme','light');
  const themeColor = document.getElementById('themeColor');
  themeColor && themeColor.setAttribute('content', '#f6f7fb');

  // Mobile menu toggle
  const menuBtn = document.getElementById('menuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const menuOverlay = document.getElementById('menuOverlay');
  const menuClose = document.getElementById('menuClose');
  function lockScroll(lock){ document.body.style.overflow = lock ? 'hidden' : ''; document.body.style.touchAction = lock ? 'none' : ''; }
  function closeMenu(){ if (!mobileMenu) return; mobileMenu.classList.remove('open'); if(menuOverlay){ menuOverlay.classList.remove('open'); } lockScroll(false); if (menuBtn){ menuBtn.setAttribute('aria-expanded','false'); } }
  function openMenu(){ if (!mobileMenu) return; mobileMenu.classList.add('open'); if(menuOverlay){ menuOverlay.classList.add('open'); } lockScroll(true); if (menuBtn){ menuBtn.setAttribute('aria-expanded','true'); } }
  if (menuBtn && mobileMenu){
    menuBtn.addEventListener('click', ()=>{
      const isOpen = mobileMenu.classList.contains('open');
      isOpen ? closeMenu() : openMenu();
    });
  mobileMenu.addEventListener('click', (e)=>{ if (e.target.tagName === 'A') closeMenu(); });
  if (menuClose) menuClose.addEventListener('click', closeMenu);
    if (menuOverlay){ menuOverlay.addEventListener('click', closeMenu); }
    window.addEventListener('keydown', (e)=>{ if (e.key === 'Escape') closeMenu(); });
    window.addEventListener('resize', ()=>{ if (window.innerWidth > 900) closeMenu(); });
  }
})();
</script>
</body>
</html>
