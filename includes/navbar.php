<?php
// includes/navbar.php
if (!isset($rootPath))  $rootPath  = '';
if (!isset($activePage)) $activePage = '';

function navActive($page, $active) {
    return $page === $active ? ' active' : '';
}
?>
<nav class="navbar">
  <div class="navbar-inner">
    <a class="navbar-brand" href="<?= $rootPath ?>portfolio.php">
      &lt;<span>Portfolio</span>/&gt;
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>

    <ul class="nav-menu" id="navMenu">

      <li>
        <a href="<?= $rootPath ?>portfolio.php" class="<?= navActive('home', $activePage) ?>">
          Home
        </a>
      </li>

      <li>
        <button class="dropbtn">HTML &#9662;</button>
        <ul class="dropdown-menu">
          <li><a href="<?= $rootPath ?>html/activity1.php" class="<?= navActive('act1', $activePage) ?>">
            <span>1.</span> HTML Basics <span class="badge">HTML</span>
          </a></li>
          <li><a href="<?= $rootPath ?>html/activity2.php" class="<?= navActive('act2', $activePage) ?>">
            <span>2.</span> Text Exercises <span class="badge">HTML</span>
          </a></li>
          <li><a href="<?= $rootPath ?>html/activity3.php" class="<?= navActive('act3', $activePage) ?>">
            <span>3.</span> Text Formatting <span class="badge">HTML</span>
          </a></li>
          <li><a href="<?= $rootPath ?>html/activity4.php" class="<?= navActive('act4', $activePage) ?>">
            <span>4.</span> Link Exercises <span class="badge">HTML</span>
          </a></li>
          <li><a href="<?= $rootPath ?>html/activity5.php" class="<?= navActive('act5', $activePage) ?>">
            <span>5.</span> Image Exercises <span class="badge">HTML</span>
          </a></li>
        </ul>
      </li>

      <li>
        <button class="dropbtn">CSS &#9662;</button>
        <ul class="dropdown-menu">
          <li><a href="<?= $rootPath ?>css-activities/activity6.php" class="<?= navActive('act6', $activePage) ?>">
            <span>6.</span> CSS Margin <span class="badge">CSS</span>
          </a></li>
          <li><a href="<?= $rootPath ?>css-activities/activity7.php" class="<?= navActive('act7', $activePage) ?>">
            <span>7.</span> CSS Padding Left <span class="badge">CSS</span>
          </a></li>
          <li><a href="<?= $rootPath ?>css-activities/activity8.php" class="<?= navActive('act8', $activePage) ?>">
            <span>8.</span> CSS Outline <span class="badge">CSS</span>
          </a></li>
          <li><a href="<?= $rootPath ?>css-activities/activity9.php" class="<?= navActive('act9', $activePage) ?>">
            <span>9.</span> CSS Table Styling <span class="badge">CSS</span>
          </a></li>
          <li><a href="<?= $rootPath ?>css-activities/activity10.php" class="<?= navActive('act10', $activePage) ?>">
            <span>10.</span> CSS Dimensions <span class="badge">CSS</span>
          </a></li>
        </ul>
      </li>

      <li>
        <button class="dropbtn">PHP / DB &#9662;</button>
        <ul class="dropdown-menu">
          <li><a href="<?= $rootPath ?>php/activity11.php" class="<?= navActive('act11', $activePage) ?>">
            <span>11.</span> MySQL Integration <span class="badge">PHP</span>
          </a></li>
          <li><a href="<?= $rootPath ?>members.php" class="<?= navActive('act12', $activePage) ?>">
            <span>12.</span> Members Only <span class="badge">PHP</span>
          </a></li>
        </ul>
      </li>

      <?php if (isset($_SESSION['user'])): ?>
      <li>
        <a href="<?= $rootPath ?>logout.php" class="btn btn-sm" style="color:var(--muted);border:1px solid rgba(255,255,255,.15);padding:.38rem .85rem;">Logout</a>
      </li>
      <?php endif; ?>

    </ul>
  </div>
</nav>

<script>
(function () {
  var toggle  = document.getElementById('navToggle');
  var menu    = document.getElementById('navMenu');
  var navbar  = document.querySelector('.navbar');

  // ── Hamburger toggle (morphs to X) ────────────────────────
  toggle.addEventListener('click', function () {
    menu.classList.toggle('open');
    toggle.classList.toggle('open');   // triggers hamburger → X CSS
  });

  // ── Dropdown toggle (click-based, all screen sizes) ────────
  document.querySelectorAll('.dropbtn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var li = this.closest('li');
      var isOpen = li.classList.contains('open');

      // Close every other open dropdown first
      document.querySelectorAll('.nav-menu > li.open').forEach(function (el) {
        el.classList.remove('open');
      });

      // Toggle this one
      if (!isOpen) {
        li.classList.add('open');
      }
    });
  });

  // ── Close on outside click ─────────────────────────────────
  document.addEventListener('click', function () {
    document.querySelectorAll('.nav-menu > li.open').forEach(function (el) {
      el.classList.remove('open');
    });
  });

  // ── Close on Escape key ────────────────────────────────────
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.nav-menu > li.open').forEach(function (el) {
        el.classList.remove('open');
      });
      menu.classList.remove('open');
      toggle.classList.remove('open');
    }
  });

  // ── Scroll: darken navbar once user scrolls down ───────────
  window.addEventListener('scroll', function () {
    if (window.scrollY > 20) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  }, { passive: true });
})();
</script>
