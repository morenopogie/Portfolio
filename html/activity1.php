<?php
$pageTitle  = 'Activity 1 — HTML Basics';
$activePage = 'act1';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 01 · HTML Basics</span>
    <h1>HTML Basics</h1>
    <p>By <strong>Jhon Darrin G. Moreno</strong> — BS INFOTECH 3C &nbsp;|&nbsp; 6 exercises demonstrating fundamental HTML structure.</p>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 1 — Print your name to the screen
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 1 — Print your name to the screen</div>

    <button class="source-toggle" id="btn1a" onclick="toggleSource('btn1a','code1a')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1a">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;h1&gt;Jhon Darrin G. Moreno&lt;/h1&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <h1>Jhon Darrin G. Moreno</h1>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 2 — Print numbers 1–10
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 2 — Print the numbers 1–10 to the screen</div>

    <button class="source-toggle" id="btn1b" onclick="toggleSource('btn1b','code1b')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1b">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;p&gt;1 2 3 4 5 6 7 8 9 10&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <p>1 2 3 4 5 6 7 8 9 10</p>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 3 — Set title to "This is a webpage"
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 3 — Create a webpage and set its title to "This is a webpage"</div>

    <button class="source-toggle" id="btn1c" onclick="toggleSource('btn1c','code1c')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1c">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;This is a webpage&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;p&gt;Welcome to my webpage.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <div class="alert alert-info" style="font-size:.85rem;">
        🏷️ <strong>Page title set to:</strong> "This is a webpage" (visible in browser tab)
      </div>
      <p>Welcome to my webpage.</p>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 4 — Print message, set title to current date
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 4 — Print a message and set the title to the current date</div>

    <button class="source-toggle" id="btn1d" onclick="toggleSource('btn1d','code1d')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1d">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;February 4, 2026&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;p&gt;When was this webpage created? Check page's title for the answer.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <div class="alert alert-info" style="font-size:.85rem;">
        🏷️ <strong>Page title set to:</strong> "February 4, 2026"
      </div>
      <p>When was this webpage created? Check page's title for the answer.</p>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 5 — Print text WITHOUT a head section
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 5 — Print any text without including a head section</div>

    <button class="source-toggle" id="btn1e" onclick="toggleSource('btn1e','code1e')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1e">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;p&gt;This is any text of my choosing.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <p>This is any text of my choosing.</p>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════
       EXERCISE 6 — Repeat #5 but WITH a head section
  ═══════════════════════════════════════════════════ -->
  <div class="card">
    <div class="card-title">Exercise 6 — Repeat #5, but include a head section</div>

    <button class="source-toggle" id="btn1f" onclick="toggleSource('btn1f','code1f')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code1f">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;My Simple Page&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;p&gt;Pogi ka Sir.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>

    <div class="output-box">
      <div class="alert alert-info" style="font-size:.85rem;">
        🏷️ <strong>Page title:</strong> "My Simple Page"
      </div>
      <p>Pogi ka Sir.</p>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="../portfolio.php" class="btn btn-primary">← Back to Home</a>
    <a href="activity2.php" class="btn btn-warning">Next: Text Exercises →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
