<?php
// includes/footer.php
$year = date('Y');
?>
<footer>
  <p>
    &copy; <?= $year ?> <span>Jhon Darrin G. Moreno</span> — BS INFOTECH 3C &nbsp;|&nbsp; Built with HTML, CSS, PHP &amp; MySQL &nbsp;|&nbsp; Final Examination
  </p>
</footer>

<!-- Scroll-Reveal + Typewriter -->
<script src="<?= $rootPath ?? '' ?>assets/js/effects.js"></script>

<!-- View Source Toggle Script (used on Activity pages 1–5) -->
<script>
function toggleSource(btnId, codeId) {
    const code = document.getElementById(codeId);
    const btn  = document.getElementById(btnId);
    const isVisible = code.classList.toggle('visible');
    btn.innerHTML = isVisible
        ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 12.5a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z"/></svg> Hide Source'
        : '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M9.9 4.24A9.12 9.12 0 0112 4c4.88 0 9 3.36 10 8a9.85 9.85 0 01-1.42 3.17M6.2 6.2A9.87 9.87 0 002 12c1 4.64 5.12 8 10 8a9.87 9.87 0 006.6-2.52M3 3l18 18"/></svg> View Source';
}
</script>
</body>
</html>
