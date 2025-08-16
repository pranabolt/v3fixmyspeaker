<?php $app_title='About — Fix My Speaker App'; $meta_description='What Fix My Speaker App is, why it exists, and how we built it.'; include __DIR__.'/partials/head.php'; ?>
<section class="card" style="display:grid;gap:10px">
  <h2 style="margin:0 0 8px 0">About Fix My Speaker App</h2>
  <p class="hint">Fix My Speaker App helps push out trapped water and loosen dust using sound. It runs in your browser and needs no install, account, or tracking.</p>
  <p class="hint">Under the hood, it uses the Web Audio API to generate tones, sweeps, pulses, and noise patterns. These patterns are tuned to move moisture and particles away from speaker grills.</p>
  <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
    <div class="card"><b>Private by design</b><p class="hint" style="margin:6px 0 0">No analytics. Preferences live in your browser’s local storage.</p></div>
    <div class="card"><b>Mobile-first</b><p class="hint" style="margin:6px 0 0">Large touch targets, safe-area support, reduced-motion aware.</p></div>
    <div class="card"><b>Fast + lightweight</b><p class="hint" style="margin:6px 0 0">No external dependencies for core use. Loads quickly on slow networks.</p></div>
  </div>
  <p class="hint" style="margin-top:8px">Important: Keep volumes reasonable. Short sessions are safer than long ones.</p>
</section>
<?php include __DIR__.'/partials/foot.php'; ?>
