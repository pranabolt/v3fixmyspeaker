<?php $app_title='How It Works — Fix My Speaker App'; $meta_description='Step-by-step: using sound patterns to eject water and dust safely.'; include __DIR__.'/partials/head.php'; ?>
<section class="card" style="display:grid;gap:10px">
  <h2 style="margin:0 0 8px 0">How It Works</h2>
  <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
    <div class="card"><b>1) Generate sound</b><p class="hint" style="margin:6px 0 0">The app creates tones, sweeps, and noise in real time using the Web Audio API—no files to download.</p></div>
    <div class="card"><b>2) Move moisture</b><p class="hint" style="margin:6px 0 0">Low-to-mid frequencies push water away from speaker grills and ports by creating air movement.</p></div>
    <div class="card"><b>3) Loosen dust</b><p class="hint" style="margin:6px 0 0">Higher frequencies help vibrate dust particles so they can be dislodged.</p></div>
    <div class="card"><b>4) Optional vibration</b><p class="hint" style="margin:6px 0 0">On supported phones, vibration (if enabled) adds mechanical motion to assist cleaning.</p></div>
  </div>
  <h3 style="margin:10px 0 4px 0;font-size:16px">Tips</h3>
  <ul class="hint" style="margin:0 0 0 18px;padding:0">
    <li>Start at low volume, then increase as needed.</li>
    <li>Hold the speaker facing down so water can exit.</li>
    <li>Try multiple presets; 15–45s runs are usually enough.</li>
  </ul>
</section>
<?php include __DIR__.'/partials/foot.php'; ?>
