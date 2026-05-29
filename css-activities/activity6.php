<?php
$pageTitle  = 'Activity 6 — CSS Margin';
$activePage = 'act6';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 06 · CSS Margin — 15pts</span>
    <h1>CSS Margin</h1>
    <p>By <strong>Jhon Darrin Moreno</strong> — INFOTECH 3C &nbsp;|&nbsp; Demonstrating the CSS <code>margin</code> property on a box element.</p>
  </div>

  <div class="card">
    <div class="card-title">Style Gallery — CSS Margin Output</div>

    <button class="source-toggle" id="btn6" onclick="toggleSource('btn6','code6')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>

    <!-- EXACT CODE FROM PDF -->
    <div class="source-code-block" id="code6">&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
.box {
    padding: 20px;
    border: 2px solid black;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;div class="box"&gt;
    JHON DARRIN MORENO
&lt;/div&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

    <!-- EXACT OUTPUT from PDF — light blue background box with black border -->
    <div class="output-box">
      <style>
        .act6-box {
          padding: 20px;
          border: 2px solid black;
          background-color: #add8e6; /* light blue as shown in screenshot */
          display: inline-block;
          width: 60%;
        }
      </style>
      <div class="act6-box">
        JHON DARRIN MORENO
      </div>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="../html/activity5.php" class="btn btn-warning">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity7.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
