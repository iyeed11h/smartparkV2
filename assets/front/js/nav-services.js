/* assets/front/js/nav-services.js
   Menu déroulant « Services » de la navbar front office.
   Autonome : aucune dépendance, aucune modification de script.js. */
(function () {
  'use strict';

  function whenReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
    } else {
      callback();
    }
  }

  function closest(element, selector) {
    if (!element || element.nodeType !== 1) return null;
    return element.closest ? element.closest(selector) : null;
  }

  whenReady(function () {
    var dropdown = document.querySelector('.nav-dropdown');
    var toggle = dropdown ? dropdown.querySelector('.nav-drop-toggle') : null;
    var menu = dropdown ? dropdown.querySelector('.nav-dropdown-menu') : null;

    /* ---------- Menu « Services » ---------- */
    if (dropdown && toggle && menu) {
      var items = Array.prototype.slice.call(menu.querySelectorAll('[role="menuitem"]'));

      function isOpen() {
        return dropdown.classList.contains('is-open');
      }

      function setOpen(open, focusToggle) {
        dropdown.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');

        if (!open && focusToggle) toggle.focus();
      }

      function focusItem(index) {
        if (!items.length) return;
        var next = (index + items.length) % items.length;
        items[next].focus();
      }

      toggle.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setOpen(!isOpen());
      });

      toggle.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
          if (event.key === 'ArrowDown') {
            event.preventDefault();
            setOpen(true);
            focusItem(0);
          }
        } else if (event.key === 'Escape' && isOpen()) {
          event.preventDefault();
          setOpen(false, true);
        }
      });

      menu.addEventListener('click', function (event) {
        if (closest(event.target, 'a')) setOpen(false);
      });

      menu.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp' && event.key !== 'Home' && event.key !== 'End' && event.key !== 'Escape') {
          return;
        }

        var index = items.indexOf(document.activeElement);

        if (event.key === 'Escape') {
          event.preventDefault();
          setOpen(false, true);
          return;
        }

        event.preventDefault();
        if (event.key === 'Home') {
          focusItem(0);
        } else if (event.key === 'End') {
          focusItem(items.length - 1);
        } else if (event.key === 'ArrowDown') {
          focusItem(index < 0 ? 0 : index + 1);
        } else {
          focusItem(index < 0 ? items.length - 1 : index - 1);
        }
      });

      document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (!dropdown.contains(event.target)) setOpen(false);
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isOpen()) {
          event.preventDefault();
          setOpen(false, true);
        }
      });
    }

    /* ---------- Bouton mobile existant ----------
       script.js gère déjà l'ouverture de .nav-links. On referme seulement le
       menu Services au clic, avec un repli si aucun autre script ne répond. */
    var navToggle = document.querySelector('.nav-toggle');
    var navLinks = document.querySelector('.nav-links');

    if (navToggle && navLinks) {
      navToggle.addEventListener('click', function () {
        if (dropdown && menu) {
          dropdown.classList.remove('is-open');
          if (toggle) toggle.setAttribute('aria-expanded', 'false');
          menu.setAttribute('aria-hidden', 'true');
        }

        var wasOpen = navLinks.classList.contains('open');

        /* Laisse script.js répondre d'abord ; s'il ne l'a pas fait, on prend
           le relais pour que le menu mobile reste utilisable seul. */
        window.setTimeout(function () {
          if (navLinks.classList.contains('open') === wasOpen) {
            var opened = !wasOpen;
            navLinks.classList.toggle('open', opened);
            navToggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
          }
        }, 0);
      });
    }
  });
})();
