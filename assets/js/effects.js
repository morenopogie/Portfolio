/* ============================================================
   effects.js — Scroll-Reveal + Typewriter
   No external libraries. Safe on all portfolio pages.
   ============================================================ */
(function () {
  'use strict';

  /* ══════════════════════════════════════════════════════════
     SCROLL REVEAL
     - Adds .reveal (hidden) to cards / cards / headers
     - IntersectionObserver adds .visible → CSS animates in
     - transitionend cleans up classes so hover still works
  ══════════════════════════════════════════════════════════ */
  function initReveal() {
    if (!('IntersectionObserver' in window)) return; // graceful fallback

    var selectors = '.activity-card, .card, .page-header, .section-label';
    var targets   = Array.prototype.slice.call(document.querySelectorAll(selectors));
    if (!targets.length) return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;

        var el = entry.target;
        el.classList.add('visible');
        observer.unobserve(el);

        // Remove reveal classes once opacity transition ends
        // so .activity-card:hover keeps its own fast transition
        function cleanup(e) {
          if (e.propertyName !== 'opacity') return;
          el.classList.remove('reveal', 'visible');
          el.style.transitionDelay = '';
          el.removeEventListener('transitionend', cleanup);
        }
        el.addEventListener('transitionend', cleanup);
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });

    // Stagger cards inside each activity-grid by their position
    document.querySelectorAll('.activity-grid').forEach(function (grid) {
      grid.querySelectorAll('.activity-card').forEach(function (card, idx) {
        card.style.transitionDelay = (idx * 0.09) + 's';
      });
    });

    // Double rAF: let the browser paint the page first,
    // then apply hidden state — avoids flash of invisible content
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        targets.forEach(function (el) {
          el.classList.add('reveal');
          observer.observe(el);
        });
      });
    });
  }

  /* ══════════════════════════════════════════════════════════
     TYPEWRITER
     - Only runs when #hero-name exists (index.php only)
     - Types the name character-by-character with a cursor
  ══════════════════════════════════════════════════════════ */
  function initTypewriter() {
    var el = document.getElementById('hero-name');
    if (!el) return;

    var fullText = el.textContent.trim();
    el.textContent = '';

    // Blinking cursor element
    var cursor = document.createElement('span');
    cursor.className = 'tw-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    el.appendChild(cursor);

    var i     = 0;
    var speed = 68; // ms per character — feels natural, not too fast or slow

    function tick() {
      if (i < fullText.length) {
        el.insertBefore(document.createTextNode(fullText[i]), cursor);
        i++;
        setTimeout(tick, speed);
      }
      // Cursor keeps blinking after typing finishes — intentional
    }

    // Small delay so the page header card has finished its
    // reveal animation before the text starts appearing
    setTimeout(tick, 380);
  }

  /* ══════════════════════════════════════════════════════════
     BOOT
  ══════════════════════════════════════════════════════════ */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initReveal();
      initTypewriter();
    });
  } else {
    // Script loaded after DOMContentLoaded (footer placement)
    initReveal();
    initTypewriter();
  }

})();
