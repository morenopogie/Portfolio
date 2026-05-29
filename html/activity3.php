<?php
$pageTitle  = 'Activity 3 — Text Formatting';
$activePage = 'act3';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 03 · Text Formatting</span>
    <h1>Text Formatting Exercises</h1>
    <p>By <strong>Jhon Darrin G. Moreno</strong> — BS INFOTECH 3C &nbsp;|&nbsp; 11 exercises: superscript, subscript, lists, quotes, and more.</p>
  </div>

  <!-- Exercise 1 — Squares with superscript -->
  <div class="card">
    <div class="card-title">Exercise 1 — Print the squares of numbers 1–20 using superscript</div>
    <button class="source-toggle" id="btn3a" onclick="toggleSource('btn3a','code3a')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3a">&lt;p&gt;1&lt;sup&gt;2&lt;/sup&gt; = 1&lt;/p&gt;
&lt;p&gt;2&lt;sup&gt;2&lt;/sup&gt; = 4&lt;/p&gt;
&lt;p&gt;3&lt;sup&gt;2&lt;/sup&gt; = 9&lt;/p&gt;
&lt;p&gt;4&lt;sup&gt;2&lt;/sup&gt; = 16&lt;/p&gt;
&lt;p&gt;5&lt;sup&gt;2&lt;/sup&gt; = 25&lt;/p&gt;
&lt;p&gt;6&lt;sup&gt;2&lt;/sup&gt; = 36&lt;/p&gt;
&lt;p&gt;7&lt;sup&gt;2&lt;/sup&gt; = 49&lt;/p&gt;
&lt;p&gt;8&lt;sup&gt;2&lt;/sup&gt; = 64&lt;/p&gt;
&lt;p&gt;9&lt;sup&gt;2&lt;/sup&gt; = 81&lt;/p&gt;
&lt;p&gt;10&lt;sup&gt;2&lt;/sup&gt; = 100&lt;/p&gt;
... up to 20&lt;sup&gt;2&lt;/sup&gt; = 400</div>
    <div class="output-box">
      <?php for($i=1;$i<=20;$i++): ?>
      <p style="margin:2px 0;"><?= $i ?><sup>2</sup> = <?= $i*$i ?></p>
      <?php endfor; ?>
    </div>
  </div>

  <!-- Exercise 2 — 10 names alphabetized with subscript -->
  <div class="card">
    <div class="card-title">Exercise 2 — Print 10 names with subscript order numbers (unalphabetized then alphabetized)</div>
    <button class="source-toggle" id="btn3b" onclick="toggleSource('btn3b','code3b')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3b">&lt;h1&gt;Unalphabetized List&lt;/h1&gt;
Mark&lt;sub&gt;5&lt;/sub&gt;&lt;br&gt; Alan&lt;sub&gt;1&lt;/sub&gt;&lt;br&gt;
John&lt;sub&gt;4&lt;/sub&gt;&lt;br&gt; Chris&lt;sub&gt;2&lt;/sub&gt;&lt;br&gt;
Brian&lt;sub&gt;3&lt;/sub&gt;&lt;br&gt; Zack&lt;sub&gt;10&lt;/sub&gt;&lt;br&gt;
David&lt;sub&gt;6&lt;/sub&gt;&lt;br&gt; Ethan&lt;sub&gt;7&lt;/sub&gt;&lt;br&gt;
Frank&lt;sub&gt;8&lt;/sub&gt;&lt;br&gt; Kevin&lt;sub&gt;9&lt;/sub&gt;

&lt;h1&gt;Alphabetized List&lt;/h1&gt;
Alan&lt;sub&gt;1&lt;/sub&gt;&lt;br&gt; Chris&lt;sub&gt;2&lt;/sub&gt;&lt;br&gt;
Brian&lt;sub&gt;3&lt;/sub&gt;&lt;br&gt; John&lt;sub&gt;4&lt;/sub&gt;&lt;br&gt;
Mark&lt;sub&gt;5&lt;/sub&gt;&lt;br&gt; David&lt;sub&gt;6&lt;/sub&gt;&lt;br&gt;
Ethan&lt;sub&gt;7&lt;/sub&gt;&lt;br&gt; Frank&lt;sub&gt;8&lt;/sub&gt;&lt;br&gt;
Kevin&lt;sub&gt;9&lt;/sub&gt;&lt;br&gt; Zack&lt;sub&gt;10&lt;/sub&gt;</div>
    <div class="output-box" style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
      <div>
        <h3>Unalphabetized List</h3>
        Mark<sub>5</sub><br>Alan<sub>1</sub><br>John<sub>4</sub><br>
        Chris<sub>2</sub><br>Brian<sub>3</sub><br>Zack<sub>10</sub><br>
        David<sub>6</sub><br>Ethan<sub>7</sub><br>Frank<sub>8</sub><br>Kevin<sub>9</sub>
      </div>
      <div>
        <h3>Alphabetized List</h3>
        Alan<sub>1</sub><br>Chris<sub>2</sub><br>Brian<sub>3</sub><br>
        John<sub>4</sub><br>Mark<sub>5</sub><br>David<sub>6</sub><br>
        Ethan<sub>7</sub><br>Frank<sub>8</sub><br>Kevin<sub>9</sub><br>Zack<sub>10</sub>
      </div>
    </div>
  </div>

  <!-- Exercise 3 — Indented paragraphs using &nbsp; -->
  <div class="card">
    <div class="card-title">Exercise 3 — Two paragraphs indented using &amp;nbsp;</div>
    <button class="source-toggle" id="btn3c" onclick="toggleSource('btn3c','code3c')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3c">&lt;p&gt;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;This is the first indented paragraph.
It demonstrates how spacing can be created using non-breaking spaces.&lt;/p&gt;

&lt;p&gt;&amp;nbsp;&amp;nbsp;&amp;nbsp;&amp;nbsp;This is the second indented paragraph.
It follows the same formatting style as the first.&lt;/p&gt;</div>
    <div class="output-box">
      <p>&nbsp;&nbsp;&nbsp;&nbsp;This is the first indented paragraph. It demonstrates how spacing can be created using non-breaking spaces.</p>
      <p>&nbsp;&nbsp;&nbsp;&nbsp;This is the second indented paragraph. It follows the same formatting style as the first.</p>
    </div>
  </div>

  <!-- Exercise 4 — Ordered and unordered lists -->
  <div class="card">
    <div class="card-title">Exercise 4 — Print two lists: one ordered, one unordered</div>
    <button class="source-toggle" id="btn3d" onclick="toggleSource('btn3d','code3d')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3d">&lt;ol&gt;
    &lt;li&gt;Wake up&lt;/li&gt;
    &lt;li&gt;Eat breakfast&lt;/li&gt;
    &lt;li&gt;Go to school&lt;/li&gt;
    &lt;li&gt;Study&lt;/li&gt;
&lt;/ol&gt;

&lt;ul&gt;
    &lt;li&gt;Apple&lt;/li&gt;
    &lt;li&gt;Banana&lt;/li&gt;
    &lt;li&gt;Orange&lt;/li&gt;
    &lt;li&gt;Mango&lt;/li&gt;
&lt;/ul&gt;</div>
    <div class="output-box" style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
      <div>
        <strong>Ordered List:</strong>
        <ol><li>Wake up</li><li>Eat breakfast</li><li>Go to school</li><li>Study</li></ol>
      </div>
      <div>
        <strong>Unordered List:</strong>
        <ul><li>Apple</li><li>Banana</li><li>Orange</li><li>Mango</li></ul>
      </div>
    </div>
  </div>

  <!-- Exercise 5 — h1 + horizontal line + paragraph -->
  <div class="card">
    <div class="card-title">Exercise 5 — h1 heading, horizontal line (100% width), paragraph below</div>
    <button class="source-toggle" id="btn3e" onclick="toggleSource('btn3e','code3e')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3e">&lt;h1&gt;Importance of Education&lt;/h1&gt;
&lt;hr width="100%"&gt;
&lt;p&gt;Education helps people gain knowledge, develop skills,
and improve their future opportunities.&lt;/p&gt;</div>
    <div class="output-box">
      <h1>Importance of Education</h1>
      <hr style="width:100%;">
      <p>Education helps people gain knowledge, develop skills, and improve their future opportunities.</p>
    </div>
  </div>

  <!-- Exercise 6 — Preformatted text -->
  <div class="card">
    <div class="card-title">Exercise 6 — Print some preformatted text using &lt;pre&gt;</div>
    <button class="source-toggle" id="btn3f" onclick="toggleSource('btn3f','code3f')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3f">&lt;pre&gt;
Name:   Jhon Darrin
Course: BSIT
School: NEMSU

Line spacing and formatting
are preserved exactly.
&lt;/pre&gt;</div>
    <div class="output-box">
      <pre>Name:   Jhon Darrin
Course: BSIT
School: NEMSU

Line spacing and formatting
are preserved exactly.</pre>
    </div>
  </div>

  <!-- Exercise 7 — Long and short quotes -->
  <div class="card">
    <div class="card-title">Exercise 7 — Print a long quote and a short quote, cite the author</div>
    <button class="source-toggle" id="btn3g" onclick="toggleSource('btn3g','code3g')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3g">&lt;p&gt;
    "The only limit to our realization of tomorrow is our doubts of today."
    — Franklin D. Roosevelt
&lt;/p&gt;
&lt;p&gt;
    "Stay hungry."
    — Steve Jobs
&lt;/p&gt;</div>
    <div class="output-box">
      <p>"The only limit to our realization of tomorrow is our doubts of today." — Franklin D. Roosevelt</p>
      <p>"Stay hungry." — Steve Jobs</p>
    </div>
  </div>

  <!-- Exercise 8 — Deleted and inserted text -->
  <div class="card">
    <div class="card-title">Exercise 8 — Print deleted and inserted text</div>
    <button class="source-toggle" id="btn3h" onclick="toggleSource('btn3h','code3h')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3h">&lt;p&gt;This is &lt;del&gt;wrong&lt;/del&gt; &lt;ins&gt;correct&lt;/ins&gt; text.&lt;/p&gt;</div>
    <div class="output-box">
      <p>This is <del>wrong</del> <ins>correct</ins> text.</p>
    </div>
  </div>

  <!-- Exercise 9 — Definition list with 5 items -->
  <div class="card">
    <div class="card-title">Exercise 9 — Print a definition list with 5 items</div>
    <button class="source-toggle" id="btn3i" onclick="toggleSource('btn3i','code3i')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3i">&lt;dl&gt;
    &lt;dt&gt;HTML&lt;/dt&gt; &lt;dd&gt;HyperText Markup Language&lt;/dd&gt;
    &lt;dt&gt;CSS&lt;/dt&gt;  &lt;dd&gt;Cascading Style Sheets&lt;/dd&gt;
    &lt;dt&gt;CPU&lt;/dt&gt;  &lt;dd&gt;Central Processing Unit&lt;/dd&gt;
    &lt;dt&gt;RAM&lt;/dt&gt;  &lt;dd&gt;Random Access Memory&lt;/dd&gt;
    &lt;dt&gt;URL&lt;/dt&gt;  &lt;dd&gt;Uniform Resource Locator&lt;/dd&gt;
&lt;/dl&gt;</div>
    <div class="output-box">
      <dl>
        <dt><strong>HTML</strong></dt><dd>HyperText Markup Language</dd>
        <dt><strong>CSS</strong></dt><dd>Cascading Style Sheets</dd>
        <dt><strong>CPU</strong></dt><dd>Central Processing Unit</dd>
        <dt><strong>RAM</strong></dt><dd>Random Access Memory</dd>
        <dt><strong>URL</strong></dt><dd>Uniform Resource Locator</dd>
      </dl>
    </div>
  </div>

  <!-- Exercise 10 — Two addresses (envelope format) -->
  <div class="card">
    <div class="card-title">Exercise 10 — Two addresses in envelope format</div>
    <button class="source-toggle" id="btn3j" onclick="toggleSource('btn3j','code3j')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3j">&lt;!-- Sender: top left --&gt;
&lt;p&gt;
    Jhon Darrin&lt;br&gt;
    123 Baybay Street&lt;br&gt;
    Surigao del sur&lt;br&gt;
    Philippines
&lt;/p&gt;

&lt;br&gt;&lt;br&gt;&lt;br&gt;

&lt;!-- Receiver: centered --&gt;
&lt;p align="center"&gt;
    Juan Dela Cruz&lt;br&gt;
    456 Rizal Avenue&lt;br&gt;
    Cebu City&lt;br&gt;
    Philippines
&lt;/p&gt;</div>
    <div class="output-box" style="position:relative; min-height:160px; border-radius:6px; padding:1rem;">
      <div style="position:absolute; top:1rem; left:1rem; font-size:.875rem; line-height:1.8;">
        Jhon Darrin<br>
        123 Baybay Street<br>
        Surigao del sur<br>
        Philippines
      </div>
      <div style="text-align:center; padding-top:4rem; font-size:.875rem; line-height:1.8;">
        Juan Dela Cruz<br>
        456 Rizal Avenue<br>
        Cebu City<br>
        Philippines
      </div>
    </div>
  </div>

  <!-- Exercise 11 — Acronyms/abbreviations -->
  <div class="card">
    <div class="card-title">Exercise 11 — Print ten acronyms/abbreviations using &lt;abbr&gt;</div>
    <button class="source-toggle" id="btn3k" onclick="toggleSource('btn3k','code3k')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code3k">&lt;p&gt;&lt;abbr title="World Health Organization"&gt;WHO&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Information Technology"&gt;IT&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Department of Education"&gt;DepEd&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="As Soon As Possible"&gt;ASAP&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="HyperText Markup Language"&gt;HTML&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Cascading Style Sheets"&gt;CSS&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Uniform Resource Locator"&gt;URL&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Central Processing Unit"&gt;CPU&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Random Access Memory"&gt;RAM&lt;/abbr&gt;&lt;/p&gt;&lt;br&gt;
&lt;p&gt;&lt;abbr title="Operating System"&gt;OS&lt;/abbr&gt;&lt;/p&gt;</div>
    <div class="output-box">
      <p style="margin-bottom:.75rem;"><abbr title="World Health Organization" style="text-decoration:underline dotted; cursor:help;">WHO</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Information Technology" style="text-decoration:underline dotted; cursor:help;">IT</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Department of Education" style="text-decoration:underline dotted; cursor:help;">DepEd</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="As Soon As Possible" style="text-decoration:underline dotted; cursor:help;">ASAP</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="HyperText Markup Language" style="text-decoration:underline dotted; cursor:help;">HTML</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Cascading Style Sheets" style="text-decoration:underline dotted; cursor:help;">CSS</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Uniform Resource Locator" style="text-decoration:underline dotted; cursor:help;">URL</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Central Processing Unit" style="text-decoration:underline dotted; cursor:help;">CPU</abbr></p>
      <p style="margin-bottom:.75rem;"><abbr title="Random Access Memory" style="text-decoration:underline dotted; cursor:help;">RAM</abbr></p>
      <p><abbr title="Operating System" style="text-decoration:underline dotted; cursor:help;">OS</abbr></p>
      <p style="color:rgba(255,255,255,.45); font-size:.8rem; margin-top:1rem;">Note: Hover over each abbreviation to see its full meaning.</p>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity2.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity4.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
