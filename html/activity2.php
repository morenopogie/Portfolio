<?php
$pageTitle  = 'Activity 2 — Text Exercises';
$activePage = 'act2';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 02 · Text Exercise</span>
    <h1>Text Exercises</h1>
    <p>By <strong>Jhon Darrin G. Moreno</strong> — BS INFOTECH 3C &nbsp;|&nbsp; 6 exercises using colors, fonts, and text styling.</p>
  </div>

  <!-- Exercise 1 -->
  <div class="card">
    <div class="card-title">Exercise 1 — Print your name in green</div>
    <button class="source-toggle" id="btn2a" onclick="toggleSource('btn2a','code2a')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2a">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;h1 style="color: green;"&gt;Jhon Darrin G. Moreno&lt;/h1&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <h1 style="color: green;">Jhon Darrin G. Moreno</h1>
    </div>
  </div>

  <!-- Exercise 2 -->
  <div class="card">
    <div class="card-title">Exercise 2 — Print numbers 1–10, each a different color</div>
    <button class="source-toggle" id="btn2b" onclick="toggleSource('btn2b','code2b')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2b">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;p&gt;
        &lt;span style="color: red;"&gt;1&lt;/span&gt;
        &lt;span style="color: orange;"&gt;2&lt;/span&gt;
        &lt;span style="color: yellow;"&gt;3&lt;/span&gt;
        &lt;span style="color: green;"&gt;4&lt;/span&gt;
        &lt;span style="color: blue;"&gt;5&lt;/span&gt;
        &lt;span style="color: indigo;"&gt;6&lt;/span&gt;
        &lt;span style="color: violet;"&gt;7&lt;/span&gt;
        &lt;span style="color: brown;"&gt;8&lt;/span&gt;
        &lt;span style="color: pink;"&gt;9&lt;/span&gt;
        &lt;span style="color: gray;"&gt;10&lt;/span&gt;
    &lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <p style="font-size:1.2rem; font-weight:bold; letter-spacing:4px;">
        <span style="color:red;">1</span>
        <span style="color:orange;">2</span>
        <span style="color:#cccc00;">3</span>
        <span style="color:green;">4</span>
        <span style="color:blue;">5</span>
        <span style="color:indigo;">6</span>
        <span style="color:violet;">7</span>
        <span style="color:brown;">8</span>
        <span style="color:pink;">9</span>
        <span style="color:gray;">10</span>
      </p>
    </div>
  </div>

  <!-- Exercise 3 -->
  <div class="card">
    <div class="card-title">Exercise 3 — Print your name in Tahoma font</div>
    <button class="source-toggle" id="btn2c" onclick="toggleSource('btn2c','code2c')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2c">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;h2 style="font-family: Tahoma;"&gt;Jhon Darrin G. Moreno&lt;/h2&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <h2 style="font-family: Tahoma;">Jhon Darrin G. Moreno</h2>
    </div>
  </div>

  <!-- Exercise 4 -->
  <div class="card">
    <div class="card-title">Exercise 4 — Paragraph with 4–5 sentences, each a different font</div>
    <button class="source-toggle" id="btn2d" onclick="toggleSource('btn2d','code2d')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2d">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;p style="font-family: Arial;"&gt;
        I enjoy learning new things every day.
    &lt;/p&gt;
    &lt;p style="font-family: 'Times New Roman';"&gt;
        Technology continues to change the world.
    &lt;/p&gt;
    &lt;p style="font-family: Verdana;"&gt;
        Programming improves problem-solving skills.
    &lt;/p&gt;
    &lt;p style="font-family: 'Courier New';"&gt;
        Practice helps build confidence and mastery.
    &lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <p style="font-family: Arial;">I enjoy learning new things every day.</p>
      <p style="font-family: 'Times New Roman';">Technology continues to change the world.</p>
      <p style="font-family: Verdana;">Programming improves problem-solving skills.</p>
      <p style="font-family: 'Courier New';">Practice helps build confidence and mastery.</p>
    </div>
  </div>

  <!-- Exercise 5 -->
  <div class="card">
    <div class="card-title">Exercise 5 — Book description: names/titles underlined, adjectives bold+italic</div>
    <button class="source-toggle" id="btn2e" onclick="toggleSource('btn2e','code2e')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2e">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;p&gt;
        &lt;u&gt;&lt;b&gt;&lt;i&gt;The Hobbit&lt;/i&gt;&lt;/b&gt;&lt;/u&gt; by &lt;u&gt;J.R.R. Tolkien&lt;/u&gt; is a
        &lt;b&gt;&lt;i&gt;fantastical&lt;/i&gt;&lt;/b&gt; and &lt;b&gt;&lt;i&gt;adventurous&lt;/i&gt;&lt;/b&gt; story.
        It follows a journey through a &lt;b&gt;&lt;i&gt;dangerous&lt;/i&gt;&lt;/b&gt; and
        &lt;b&gt;&lt;i&gt;magical&lt;/i&gt;&lt;/b&gt; world.
    &lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <p>
        <u><b><i>The Hobbit</i></b></u> by <u>J.R.R. Tolkien</u> is a
        <b><i>fantastical</i></b> and <b><i>adventurous</i></b> story.
        It follows a journey through a <b><i>dangerous</i></b> and
        <b><i>magical</i></b> world.
      </p>
    </div>
  </div>

  <!-- Exercise 6 -->
  <div class="card">
    <div class="card-title">Exercise 6 — Print your name with every letter a different heading size</div>
    <button class="source-toggle" id="btn2f" onclick="toggleSource('btn2f','code2f')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code2f">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;
    &lt;h1&gt;J&lt;/h1&gt;
    &lt;h2&gt;H&lt;/h2&gt;
    &lt;h3&gt;O&lt;/h3&gt;
    &lt;h4&gt;N&lt;/h4&gt;
    &lt;h5&gt;D&lt;/h5&gt;
    &lt;h6&gt;A&lt;/h6&gt;
    &lt;h5&gt;R&lt;/h5&gt;
    &lt;h4&gt;R&lt;/h4&gt;
    &lt;h3&gt;I&lt;/h3&gt;
    &lt;h2&gt;N&lt;/h2&gt;
&lt;/body&gt;
&lt;/html&gt;</div>
    <div class="output-box">
      <h1 style="margin:0;">J</h1>
      <h2 style="margin:0;">H</h2>
      <h3 style="margin:0;">O</h3>
      <h4 style="margin:0;">N</h4>
      <h5 style="margin:0;">D</h5>
      <h6 style="margin:0;">A</h6>
      <h5 style="margin:0;">R</h5>
      <h4 style="margin:0;">R</h4>
      <h3 style="margin:0;">I</h3>
      <h2 style="margin:0;">N</h2>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity1.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity3.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
