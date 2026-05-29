<?php
$pageTitle  = 'Activity 7 — CSS Padding Left';
$activePage = 'act7';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 07 · CSS Padding – Left Padding — 20pts</span>
    <h1>CSS Padding (Left)</h1>
    <p>By <strong>Jhon Darrin Moreno</strong> — INFOTECH 3C &nbsp;|&nbsp; Demonstrating <code>padding-left</code> with a lightgreen background.</p>
  </div>

  <div class="card">
    <div class="card-title">Style Gallery — CSS Padding-Left Output</div>

    <button class="source-toggle" id="btn7" onclick="toggleSource('btn7','code7')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>

    <!-- EXACT CODE FROM PDF -->
    <div class="source-code-block" id="code7">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
.padding-example {
    padding-left: 20pt;
    background-color: lightgreen;
    border: 2px solid black;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;div class="padding-example"&gt;
    JHON DARRIN MORENO
&lt;/div&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

    <!-- EXACT OUTPUT from PDF — lightgreen box with padding-left and black border -->
    <div class="output-box">
      <style>
        .act7-padding-example {
          padding-left: 20pt;
          background-color: lightgreen;
          border: 2px solid black;
          width: 100%;
        }
      </style>
      <div class="act7-padding-example">
        JHON DARRIN MORENO
      </div>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity6.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity8.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
