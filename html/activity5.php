<?php
$pageTitle  = 'Activity 5 — Image Exercises';
$activePage = 'act5';
$rootPath   = '../';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 05 · Image Exercise</span>
    <h1>Image Exercises</h1>
    <p>By <strong>Jhon Darrin G. Moreno</strong> — BS INFOTECH 3C &nbsp;|&nbsp; 4 exercises: image display, borders, image links, self-linking images.</p>
  </div>

  <!-- Exercise 1 — 5 images with titles -->
  <div class="card">
    <div class="card-title">Exercise 1 — Display five different images with titles, skipping two lines between each</div>
    <button class="source-toggle" id="btn5a" onclick="toggleSource('btn5a','code5a')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code5a">&lt;img src="Image1.jpg" alt="Image 1" title="Mixeco One"&gt;
&lt;br&gt;Mixeco One&lt;br&gt;&lt;br&gt;

&lt;img src="Image2.jpg" alt="Image 2" title="Austria Two"&gt;
&lt;br&gt;Austria&lt;br&gt;&lt;br&gt;

&lt;img src="Image3.jpg" alt="Image 3" title="USA Three"&gt;
&lt;br&gt;USA&lt;br&gt;&lt;br&gt;

&lt;img src="Image4.jpg" alt="Image 4" title="Paris Four"&gt;
&lt;br&gt;Paris&lt;br&gt;&lt;br&gt;

&lt;img src="Image5.jpg" alt="Image 5" title="Turkey Five"&gt;</div>
    <div class="output-box">
      <div style="display:flex; flex-wrap:wrap; gap:1.5rem;">
        <?php
        $images = [
          ['label'=>'Mixeco One',  'color'=>'#c0392b', 'text'=>'Mexico'],
          ['label'=>'Austria',     'color'=>'#2980b9', 'text'=>'Austria'],
          ['label'=>'USA',         'color'=>'#16a085', 'text'=>'USA'],
          ['label'=>'Paris',       'color'=>'#8e44ad', 'text'=>'Paris'],
          ['label'=>'Turkey Five', 'color'=>'#e67e22', 'text'=>'Turkey'],
        ];
        foreach($images as $img): ?>
        <div style="text-align:center;">
          <img src="https://placehold.co/130x100/<?= ltrim($img['color'],'#') ?>/white?text=<?= urlencode($img['text']) ?>"
               alt="<?= $img['label'] ?>" title="<?= $img['label'] ?>"
               style="display:block; border-radius:4px;">
          <br>
          <span style="font-size:.85rem; color:#475569;"><?= $img['label'] ?></span>
          <br><br>
        </div>
        <?php endforeach; ?>
      </div>
      <p style="color:rgba(255,255,255,.5); font-size:.8rem; margin-top:.5rem;">
        Note: Replace placeholder images with your actual image files (Image1.jpg – Image5.jpg) in the <code>assets/images/</code> folder.
      </p>
    </div>
  </div>

  <!-- Exercise 2 — Image with border=2, 200x200 -->
  <div class="card">
    <div class="card-title">Exercise 2 — Image with border size 2, width 200, height 200</div>
    <button class="source-toggle" id="btn5b" onclick="toggleSource('btn5b','code5b')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code5b">&lt;img src="Image1.jpg"
     alt="Bordered Image"
     width="200"
     height="200"
     border="2"
     title="Bordered Image"&gt;</div>
    <div class="output-box">
      <img src="https://placehold.co/200x200/2563eb/white?text=Bordered+Image"
           alt="Bordered Image"
           width="200"
           height="200"
           style="border: 2px solid black;"
           title="Bordered Image">
    </div>
  </div>

  <!-- Exercise 3 — Image as link to search engine (new window) -->
  <div class="card">
    <div class="card-title">Exercise 3 — Image that links to a search engine (opens in new window)</div>
    <button class="source-toggle" id="btn5c" onclick="toggleSource('btn5c','code5c')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code5c">&lt;a href="https://www.google.com" target="_blank"&gt;
    &lt;img src="Image2.jpg"
         alt="Google Link Image"
         title="Click to open Google"&gt;
&lt;/a&gt;</div>
    <div class="output-box">
      <a href="https://www.google.com" target="_blank" rel="noopener">
        <img src="https://placehold.co/250x160/ea4335/white?text=Click+to+Open+Google"
             alt="Google Link Image"
             title="Click to open Google"
             style="border-radius:6px; display:block;">
      </a>
      <p style="color:rgba(255,255,255,.45); font-size:.8rem; margin-top:.5rem;">↑ Click the image to open Google in a new tab.</p>
    </div>
  </div>

  <!-- Exercise 4 — Self-linking image -->
  <div class="card">
    <div class="card-title">Exercise 4 — Image that links to itself (displays alone in browser)</div>
    <button class="source-toggle" id="btn5d" onclick="toggleSource('btn5d','code5d')">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      View Source
    </button>
    <div class="source-code-block" id="code5d">&lt;a href="Image1.jpg"&gt;
    &lt;img src="Image1.jpg"
         alt="Self-linking Image"
         title="Click to view image alone"&gt;
&lt;/a&gt;</div>
    <div class="output-box">
      <!-- Using a placeholder since we don't have the actual image file -->
      <a href="https://placehold.co/400x300/f59e0b/white?text=Self-Linking+Image" target="_blank">
        <img src="https://placehold.co/250x160/f59e0b/white?text=Click+to+View+Alone"
             alt="Self-linking Image"
             title="Click to view image alone"
             style="border-radius:6px; display:block;">
      </a>
      <p style="color:rgba(255,255,255,.45); font-size:.8rem; margin-top:.5rem;">↑ Click to view the image by itself in the browser.</p>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="activity4.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="../css-activities/activity6.php" class="btn btn-primary">Next: CSS Activities →</a>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
