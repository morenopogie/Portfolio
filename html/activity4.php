<?php
$pageTitle  = 'Activity 4 — Link Exercises';
$activePage = 'act4';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 04 · Link Exercise</span>
    <h1>Link Exercises</h1>
    <p>By <strong>Jhon Darrin G. Moreno</strong> — BS INFOTECH 3C &nbsp;|&nbsp; 5 exercises: external links, new-window links, anchor/jump links.</p>
  </div>

  <!-- Exercise 1 — Search engine links -->
  <div class="card">
    <div class="card-title">Exercise 1 — Links to various search engines</div>
    <button class="source-toggle" id="btn4a" onclick="toggleSource('btn4a','code4a')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code4a">&lt;a href="https://www.google.com"&gt;Google&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.yahoo.com"&gt;Yahoo&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.altavista.com"&gt;AltaVista&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.lycos.com"&gt;Lycos&lt;/a&gt;&lt;br&gt;</div>
    <div class="output-box">
      <a href="https://www.google.com" target="_blank" rel="noopener">Google</a><br>
      <a href="https://www.yahoo.com" target="_blank" rel="noopener">Yahoo</a><br>
      <a href="https://www.altavista.com" target="_blank" rel="noopener">AltaVista</a><br>
      <a href="https://www.lycos.com" target="_blank" rel="noopener">Lycos</a>
    </div>
  </div>

  <!-- Exercise 2 — 5 links that open in new window -->
  <div class="card">
    <div class="card-title">Exercise 2 — Links to 5 websites that open in a new window (target="_blank")</div>
    <button class="source-toggle" id="btn4b" onclick="toggleSource('btn4b','code4b')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code4b">&lt;a href="https://www.google.com"    target="_blank"&gt;Google&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.facebook.com"  target="_blank"&gt;Facebook&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.youtube.com"   target="_blank"&gt;YouTube&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.wikipedia.org" target="_blank"&gt;Wikipedia&lt;/a&gt;&lt;br&gt;
&lt;a href="https://www.twitter.com"   target="_blank"&gt;Twitter&lt;/a&gt;&lt;br&gt;</div>
    <div class="output-box">
      <a href="https://www.google.com"    target="_blank" rel="noopener">Google</a><br>
      <a href="https://www.facebook.com"  target="_blank" rel="noopener">Facebook</a><br>
      <a href="https://www.youtube.com"   target="_blank" rel="noopener">YouTube</a><br>
      <a href="https://www.wikipedia.org" target="_blank" rel="noopener">Wikipedia</a><br>
      <a href="https://www.twitter.com"   target="_blank" rel="noopener">Twitter</a>
    </div>
  </div>

  <!-- Exercise 3 — Link at top jumps to bottom -->
  <div class="card">
    <div class="card-title">Exercise 3 — Link at top jumps to bottom of page</div>
    <button class="source-toggle" id="btn4c" onclick="toggleSource('btn4c','code4c')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code4c">&lt;a href="#bottom"&gt;Go to Bottom&lt;/a&gt;

&lt;p&gt;Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;br&gt;&lt;br&gt;
Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;br&gt;&lt;br&gt;
Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;/p&gt;

&lt;a id="bottom"&gt;&lt;/a&gt;</div>
    <div class="output-box" style="max-height:160px; overflow:auto; border-radius:6px; padding:1rem;">
      <a href="#ex3-bottom">Go to Bottom ↓</a>
      <p style="margin:1rem 0;">Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <a id="ex3-bottom" style="color:rgba(255,255,255,.45); font-size:.8rem;">— Bottom of page —</a>
    </div>
  </div>

  <!-- Exercise 4 — Link at bottom jumps to top -->
  <div class="card">
    <div class="card-title">Exercise 4 — Link at bottom jumps to top of page</div>
    <button class="source-toggle" id="btn4d" onclick="toggleSource('btn4d','code4d')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code4d">&lt;a id="top"&gt;&lt;/a&gt;

&lt;p&gt;Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;br&gt;&lt;br&gt;
Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;/p&gt;

&lt;a href="#top"&gt;Go to Top&lt;/a&gt;</div>
    <div class="output-box" style="max-height:160px; overflow:auto; border-radius:6px; padding:1rem;">
      <a id="ex4-top" style="color:rgba(255,255,255,.45); font-size:.8rem;">— Top of page —</a>
      <p style="margin:1rem 0;">Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <a href="#ex4-top">Go to Top ↑</a>
    </div>
  </div>

  <!-- Exercise 5 — Both: top-to-bottom AND bottom-to-top -->
  <div class="card">
    <div class="card-title">Exercise 5 — Top-to-bottom link + bottom-to-top link on same page</div>
    <button class="source-toggle" id="btn4e" onclick="toggleSource('btn4e','code4e')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code4e">&lt;a href="#bottom2"&gt;Go to Bottom&lt;/a&gt;

&lt;p&gt;Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;br&gt;&lt;br&gt;
Lorem ipsum dolor sit amet, consectetur adipiscing elit.&lt;/p&gt;

&lt;a id="bottom2"&gt;&lt;/a&gt;
&lt;a href="#top2"&gt;Go to Top&lt;/a&gt;
&lt;a id="top2"&gt;&lt;/a&gt;</div>
    <div class="output-box" style="max-height:160px; overflow:auto; border-radius:6px; padding:1rem;">
      <a href="#ex5-bottom">Go to Bottom ↓</a>
      <p style="margin:1rem 0;">Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br><br>
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <a id="ex5-bottom"></a>
      <a href="#ex5-top">Go to Top ↑</a>
      <a id="ex5-top"></a>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity3.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity5.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
