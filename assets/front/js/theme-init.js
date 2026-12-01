/* theme-init.js — thème clair/sombre du front office.
   Utilise la MEME preference que le back office : localStorage['smartpark:theme'].
   Ainsi, le choix fait par l'Admin dans le back vaut aussi sur l'accueil et pour
   le Conducteur, et inversement. */
(function () {
  'use strict';

  var KEY = 'smartpark:theme';

  function read() {
    try { return localStorage.getItem(KEY); } catch (e) { return null; }
  }
  function write(theme) {
    try { localStorage.setItem(KEY, theme); } catch (e) { /* mode prive */ }
  }
  function apply(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) {
      meta.setAttribute('content', theme === 'light' ? '#f3f6fb' : '#070b14');
    }
  }

  var saved = read();
  apply(saved === 'light' || saved === 'dark' ? saved : 'dark');

  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;

    function paint() {
      var dark = document.documentElement.getAttribute('data-theme') === 'dark';
      btn.textContent = dark ? '☀️' : '🌙';
      btn.setAttribute('aria-label', dark ? 'Activer le theme clair' : 'Activer le theme sombre');
      btn.setAttribute('title', dark ? 'Theme clair' : 'Theme sombre');
    }

    paint();
    btn.addEventListener('click', function () {
      var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      apply(next);
      write(next);
      paint();
    });
  });
})();
