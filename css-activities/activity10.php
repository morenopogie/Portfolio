<?php
$pageTitle  = 'Activity 10 — CSS Dimensions';
$activePage = 'act10';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 10 · CSS Dimension — 35pts</span>
    <h1>CSS Dimensions</h1>
    <p>By <strong>Jhon Darrin Moreno</strong> — INFOTECH 3C &nbsp;|&nbsp; Demonstrating <code>width: 300px</code>, <code>height: 150px</code>, <code>background-color: lightcoral</code>, and centered text.</p>
  </div>

  <div class="card">
    <div class="card-title">Style Gallery — CSS Dimension Output</div>

    <button class="source-toggle" id="btn10" onclick="toggleSource('btn10','code10')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>

    <!-- EXACT CODE FROM PDF -->
    <div class="source-code-block" id="code10">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
.dimension-example {
    width: 300px;
    height: 150px;
    background-color: lightcoral;
    border: 2px solid black;
    text-align: center;
    line-height: 150px;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;div class="dimension-example"&gt;
    JHON DARRIN MORENO
&lt;/div&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

    <!-- EXACT OUTPUT from PDF — 300x150 lightcoral box centered text -->
    <div class="output-box">
      <style>
        .act10-dimension-example {
          width: 300px;
          height: 150px;
          background-color: lightcoral;
          border: 2px solid black;
          text-align: center;
          line-height: 150px;
        }
      </style>
      <div class="act10-dimension-example">
        JHON DARRIN MORENO
      </div>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity9.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="../php/activity11.php" class="btn btn-success">Next: PHP/MySQL →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
