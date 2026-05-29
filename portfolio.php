<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$pageTitle  = 'Home';
$activePage = 'home';
$rootPath   = '';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="page-wrapper">

  <!-- Hero -->
  <div class="page-header">
    <span class="badge-tag">Final Examination · BS INFOTECH 3C</span>
    <h1 id="hero-name">Jhon Darrin G. Moreno</h1>
    <p>A comprehensive showcase of HTML, CSS, PHP, and MySQL skills — 12 activities in one place.</p>
  </div>

  <!-- HTML Activities -->
  <div class="section-label">HTML &amp; Content — Activities 1 to 5</div>
  <div class="activity-grid">

    <div class="activity-card">
      <div class="act-num">Activity 01 · HTML</div>
      <h3>HTML Basics</h3>
      <p>Fundamental HTML structure: doctype, head, body, headings, paragraphs, and basic tags.</p>
      <a href="html/activity1.php" class="btn btn-warning">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 02 · HTML</div>
      <h3>Text Exercises</h3>
      <p>Working with various HTML text elements, lists, blockquotes, and inline elements.</p>
      <a href="html/activity2.php" class="btn btn-warning">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 03 · HTML</div>
      <h3>Text Formatting</h3>
      <p>Bold, italic, underline, strikethrough, superscript, subscript, and more formatting tags.</p>
      <a href="html/activity3.php" class="btn btn-warning">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 04 · HTML</div>
      <h3>Link Exercises</h3>
      <p>Anchor tags, external/internal links, email links, target attributes, and navigation.</p>
      <a href="html/activity4.php" class="btn btn-warning">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 05 · HTML</div>
      <h3>Image Exercises</h3>
      <p>Embedding images, alt text, width/height, image links, and figure/figcaption usage.</p>
      <a href="html/activity5.php" class="btn btn-warning">View Activity</a>
    </div>

  </div>

  <!-- CSS Activities -->
  <div class="section-label">CSS Design — Activities 6 to 10</div>
  <div class="activity-grid">

    <div class="activity-card">
      <div class="act-num">Activity 06 · CSS</div>
      <h3>CSS Margin</h3>
      <p>Controlling spacing around elements using margin shorthand, auto-centering, and negatives.</p>
      <a href="css-activities/activity6.php" class="btn btn-primary">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 07 · CSS</div>
      <h3>CSS Padding (Left)</h3>
      <p>Inner spacing control with padding, padding-left, and how it affects element layout.</p>
      <a href="css-activities/activity7.php" class="btn btn-primary">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 08 · CSS</div>
      <h3>CSS Outline</h3>
      <p>Styling outlines vs borders — outline-style, outline-color, outline-width, and offset.</p>
      <a href="css-activities/activity8.php" class="btn btn-primary">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 09 · CSS</div>
      <h3>CSS Table Styling</h3>
      <p>Beautiful table designs using border-collapse, striping, hover effects, and responsive tables.</p>
      <a href="css-activities/activity9.php" class="btn btn-primary">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 10 · CSS</div>
      <h3>CSS Dimensions</h3>
      <p>Width, height, min/max dimensions, viewport units (vw/vh), and overflow handling.</p>
      <a href="css-activities/activity10.php" class="btn btn-primary">View Activity</a>
    </div>

  </div>

  <!-- PHP/MySQL Activities -->
  <div class="section-label">PHP &amp; MySQL — Activities 11 to 12</div>
  <div class="activity-grid">

    <div class="activity-card">
      <div class="act-num">Activity 11 · PHP + MySQL</div>
      <h3>MySQL Database Integration</h3>
      <p>Live CRUD operations — view, add, edit, and delete customer records from a MySQL database.</p>
      <a href="php/activity11.php" class="btn btn-success">View Activity</a>
    </div>

    <div class="activity-card">
      <div class="act-num">Activity 12 · PHP Sessions</div>
      <h3>Members Only Area</h3>
      <p>Secure login system using <code>$_SESSION</code>. Protected page that restricts unauthorized users.</p>
      <a href="members.php" class="btn btn-danger">View Activity</a>
    </div>

  </div>

</div><!-- end .page-wrapper -->

<?php include 'includes/footer.php'; ?>
