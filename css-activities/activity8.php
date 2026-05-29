<?php
$pageTitle  = 'Activity 8 — CSS Outline';
$activePage = 'act8';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 08 · CSS Outline — 30pts</span>
    <h1>CSS Outline</h1>
    <p>By <strong>Jhon Darrin Moreno</strong> — INFOTECH 3C &nbsp;|&nbsp; Demonstrating <code>outline: 5px solid red</code> combined with a black border.</p>
  </div>

  <div class="card">
    <div class="card-title">Style Gallery — CSS Outline Output</div>

    <button class="source-toggle" id="btn8" onclick="toggleSource('btn8','code8')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>

    <!-- EXACT CODE FROM PDF -->
    <div class="source-code-block" id="code8">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
.outline-example {
    border: 2px solid black;
    outline: 5px solid red;
    padding: 20px;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;div class="outline-example"&gt;
    JHON DARRIN MORENO
&lt;/div&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

    <!-- EXACT OUTPUT from PDF — box with black border AND red outline -->
    <div class="output-box" style="padding:2rem;">
      <style>
        .act8-outline-example {
          border: 2px solid black;
          outline: 5px solid red;
          padding: 20px;
          display: inline-block;
          width: 90%;
        }
      </style>
      <div class="act8-outline-example">
        JHON DARRIN MORENO
      </div>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity7.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity9.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
