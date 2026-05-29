<?php
$pageTitle  = 'Activity 9 — CSS Table Styling';
$activePage = 'act9';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 09 · CSS Table — 25pts</span>
    <h1>CSS Table Styling</h1>
    <p>By <strong>Jhon Darrin Moreno</strong> — INFOTECH 3C &nbsp;|&nbsp; Styled table with <code>border-collapse</code>, lightgray header, centered text.</p>
  </div>

  <div class="card">
    <div class="card-title">Style Gallery — CSS Table Output</div>

    <button class="source-toggle" id="btn9" onclick="toggleSource('btn9','code9')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>

    <!-- EXACT CODE FROM PDF -->
    <div class="source-code-block" id="code9">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
table {
    width: 50%;
    border-collapse: collapse;
}

th, td {
    border: 2px solid black;
    padding: 10px;
    text-align: center;
}

th {
    background-color: lightgray;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;table&gt;
    &lt;tr&gt;
        &lt;th&gt;Full Name&lt;/th&gt;
    &lt;/tr&gt;
    &lt;tr&gt;
        &lt;td&gt;JHON DARRIN MORENO&lt;/td&gt;
    &lt;/tr&gt;
&lt;/table&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

    <!-- EXACT OUTPUT from PDF -->
    <div class="output-box">
      <style>
        .act9-table {
          width: 50%;
          border-collapse: collapse;
        }
        .act9-table th, .act9-table td {
          border: 2px solid black;
          padding: 10px;
          text-align: center;
        }
        .act9-table th {
          background-color: lightgray;
        }
      </style>

      <table class="act9-table">
        <tr>
          <th>Full Name</th>
        </tr>
        <tr>
          <td>JHON DARRIN MORENO</td>
        </tr>
      </table>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity8.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="activity10.php" class="btn btn-primary">Next →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
