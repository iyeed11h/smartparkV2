(function () {
  'use strict';

  var root = document.getElementById('dash-root');
  if (!root) return;

  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {
    reduceMotion = false;
  }

  function formatValue(n) {
    return String(Math.round(n));
  }

  function animateCounts() {
    var nodes = root.querySelectorAll('[data-count]');
    for (var i = 0; i < nodes.length; i++) {
      (function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) target = 0;
        if (reduceMotion) {
          el.textContent = formatValue(target);
          return;
        }
        var duration = 900;
        var start = null;
        var from = 0;
        function step(ts) {
          if (start === null) start = ts;
          var progress = Math.min((ts - start) / duration, 1);
          var eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = formatValue(from + (target - from) * eased);
          if (progress < 1) {
            window.requestAnimationFrame(step);
          } else {
            el.textContent = formatValue(target);
          }
        }
        window.requestAnimationFrame(step);
      })(nodes[i]);
    }
  }

  function animateBars() {
    var bars = root.querySelectorAll('.dash-bar-fill[data-width]');
    for (var i = 0; i < bars.length; i++) {
      (function (bar, idx) {
        var w = parseInt(bar.getAttribute('data-width'), 10);
        if (isNaN(w)) w = 0;
        w = Math.max(0, Math.min(100, w));
        if (reduceMotion) {
          bar.style.width = w + '%';
          return;
        }
        bar.style.width = '0%';
        window.setTimeout(function () {
          bar.style.width = w + '%';
        }, 120 + idx * 60);
      })(bars[i], i);
    }
  }

  function startClock() {
    var clock = document.getElementById('dash-clock');
    if (!clock) return;
    var formatter = null;
    try {
      formatter = new Intl.DateTimeFormat('fr-FR', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
    } catch (e) {
      formatter = null;
    }

    function tick() {
      var now = new Date();
      if (formatter) {
        clock.textContent = formatter.format(now);
      } else {
        var hh = String(now.getHours()).padStart ? String(now.getHours()).padStart(2, '0') : ('0' + now.getHours()).slice(-2);
        var mm = String(now.getMinutes()).padStart ? String(now.getMinutes()).padStart(2, '0') : ('0' + now.getMinutes()).slice(-2);
        var ss = String(now.getSeconds()).padStart ? String(now.getSeconds()).padStart(2, '0') : ('0' + now.getSeconds()).slice(-2);
        clock.textContent = hh + ':' + mm + ':' + ss;
      }
    }

    tick();
    window.setInterval(tick, 1000);
  }

  function revealSections() {
    var items = root.querySelectorAll('.dash-reveal');
    if (!items.length) return;

    function show(el, delay) {
      if (reduceMotion) {
        el.classList.add('is-visible');
        return;
      }
      window.setTimeout(function () {
        el.classList.add('is-visible');
      }, delay);
    }

    if (reduceMotion || typeof IntersectionObserver === 'undefined') {
      for (var j = 0; j < items.length; j++) {
        items[j].classList.add('is-visible');
      }
      return;
    }

    var revealed = 0;
    var observer = new IntersectionObserver(function (entries) {
      for (var k = 0; k < entries.length; k++) {
        var entry = entries[k];
        if (entry.isIntersecting) {
          show(entry.target, Math.min(revealed * 70, 280));
          revealed += 1;
          observer.unobserve(entry.target);
        }
      }
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    for (var n = 0; n < items.length; n++) {
      observer.observe(items[n]);
    }

    window.setTimeout(function () {
      for (var m = 0; m < items.length; m++) {
        items[m].classList.add('is-visible');
      }
    }, 1400);
  }

  startClock();
  revealSections();
  animateCounts();
  animateBars();
})();
