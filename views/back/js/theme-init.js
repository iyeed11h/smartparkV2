/* theme-init.js — applique le thème avant le rendu CSS (évite le flash). */
(function () {
  'use strict';

  function read() {
    try { return localStorage.getItem('smartpark:theme'); } catch (e) { return null; }
  }
  function write(theme) {
    try { localStorage.setItem('smartpark:theme', theme); } catch (e) {}
  }

  var saved = read();
  var theme = saved === 'light' || saved === 'dark' ? saved : 'dark';
  document.documentElement.setAttribute('data-theme', theme);

  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;

    function paint() {
      var dark = document.documentElement.getAttribute('data-theme') === 'dark';
      btn.textContent = dark ? '☀️' : '🌙';
      btn.setAttribute('aria-label', dark ? 'Activer le thème clair' : 'Activer le thème sombre');
      btn.setAttribute('title', dark ? 'Thème clair' : 'Thème sombre');
    }
    paint();

    btn.addEventListener('click', function () {
      var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      write(next);
      paint();
    });
  });
})();
