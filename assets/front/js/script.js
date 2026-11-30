/* assets/front/js/script.js
   Scripts partagés du front office MVC.
   Chaque fonction s'occupe d'une seule chose : le code reste facile à lire. */
(function () {
  'use strict';

  /* ------------------------------------------------------------------ */
  /* Utilitaires                                                         */
  /* ------------------------------------------------------------------ */

  // Sélectionne des éléments et renvoie un vrai tableau (forEach, map...).
  function all(selector) {
    return Array.prototype.slice.call(document.querySelectorAll(selector));
  }

  // L'utilisateur préfère-t-il réduire les animations ?
  function lessMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  // Défilement doux, sauf si l'utilisateur préfère réduire les animations.
  function scrollMode() {
    return lessMotion() ? 'auto' : 'smooth';
  }

  // Écoute le scroll sans ralentir le navigateur.
  function onScroll(callback) {
    window.addEventListener('scroll', callback, { passive: true });
  }

  // Attend que le HTML soit prêt avant de démarrer.
  function whenReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
    } else {
      callback();
    }
  }

  // Referme le menu mobile et remet le bouton dans son état initial.
  function closeMobileMenu() {
    const menu = document.querySelector('.nav-links');
    if (!menu) return;
    menu.classList.remove('open');

    const toggle = document.querySelector('.nav-toggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  }

  /* ------------------------------------------------------------------ */
  /* Point d'entrée                                                      */
  /* ------------------------------------------------------------------ */

  whenReady(function () {
    initConfirmations();
    initReveals();
    initNavbarState();
    initScrollProgress();
    initBackToTop();
    initMobileMenu();
    initSmoothAnchors();
    initActiveLink();
    initCounters();
  });

  /* ------------------------------------------------------------------ */
  /* Formulaires                                                         */
  /* ------------------------------------------------------------------ */

  // Demande confirmation avant certains envois (suppression, etc.).
  function initConfirmations() {
    all('[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        const message = form.getAttribute('data-confirm');
        if (!window.confirm(message)) event.preventDefault();
      });
    });
  }

  /* ------------------------------------------------------------------ */
  /* Animations d'apparition                                             */
  /* ------------------------------------------------------------------ */

  // La base CSS met .reveal en opacity:0 ; on ajoute .visible au bon moment.
  function initReveals() {
    const elements = all('.reveal');
    if (!elements.length) return;

    function reveal(element) { element.classList.add('visible'); }
    function revealAll() { elements.forEach(reveal); }

    if (lessMotion() || !('IntersectionObserver' in window)) {
      revealAll();
      return;
    }

    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        reveal(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.08 });

    elements.forEach(function (element) {
      const box = element.getBoundingClientRect();
      const alreadyOnScreen = box.top < window.innerHeight && box.bottom > 0;
      if (alreadyOnScreen) {
        window.requestAnimationFrame(function () { reveal(element); });
      } else {
        observer.observe(element);
      }
    });

    // Filet de sécurité : si l'observer ne se déclenche pas, on affiche quand même.
    window.setTimeout(revealAll, 1200);
  }

  /* ------------------------------------------------------------------ */
  /* Navigation et défilement                                            */
  /* ------------------------------------------------------------------ */

  // Ajoute une ombre à la navbar quand on quitte le haut de la page.
  function initNavbarState() {
    const navbar = document.querySelector('.navbar.front-nav') || document.querySelector('header.navbar');
    if (!navbar) return;

    function update() {
      navbar.classList.toggle('scrolled', window.pageYOffset > 20);
    }
    update();
    onScroll(update);
  }

  // Remplit la barre de progression en haut de la page.
  function initScrollProgress() {
    const bar = document.querySelector('.scroll-progress');
    if (!bar) return;

    function update() {
      const total = document.documentElement.scrollHeight - window.innerHeight;
      const percent = total > 0 ? (window.pageYOffset / total) * 100 : 0;
      bar.style.width = Math.max(0, Math.min(100, percent)) + '%';
    }
    update();
    onScroll(update);
    window.addEventListener('resize', update);
  }

  // Affiche le bouton "retour en haut" et gère son clic.
  function initBackToTop() {
    const button = document.querySelector('.to-top');
    if (!button) return;

    function update() {
      button.classList.toggle('show', window.pageYOffset > 320);
    }
    update();
    onScroll(update);

    button.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: scrollMode() });
    });
  }

  // Ouvre/ferme le menu sur petit écran.
  function initMobileMenu() {
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.querySelector('.nav-links');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', function () {
      const opened = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
    });

    // Un clic sur un lien ou en dehors du menu le referme.
    menu.addEventListener('click', function (event) {
      if (event.target.closest && event.target.closest('a')) closeMobileMenu();
    });
    document.addEventListener('click', function (event) {
      if (!menu.contains(event.target) && !toggle.contains(event.target)) closeMobileMenu();
    });
  }

  // Retrouve la section visée par un lien "#section" ou "/#section".
  function findAnchorTarget(link) {
    const href = link.getAttribute('href') || '';
    const hashPosition = href.indexOf('#');
    if (hashPosition < 0) return null;

    const linkPage = href.slice(0, hashPosition);
    const currentPage = location.pathname;
    if (linkPage && linkPage !== currentPage && linkPage !== currentPage + location.search) return null;

    const id = decodeURIComponent(href.slice(hashPosition + 1).split('?')[0]);
    return id ? document.getElementById(id) : null;
  }

  // Défilement fluide vers les sections de la page d'accueil.
  function initSmoothAnchors() {
    all('a[href*="#"]').forEach(function (link) {
      const target = findAnchorTarget(link);
      if (!target) return;

      link.addEventListener('click', function (event) {
        event.preventDefault();
        target.scrollIntoView({ behavior: scrollMode(), block: 'start' });

        const href = link.getAttribute('href') || '';
        const id = decodeURIComponent(href.slice(href.indexOf('#') + 1).split('?')[0]);
        if (window.history.replaceState) window.history.replaceState(null, '', '#' + id);

        closeMobileMenu();
      });
    });
  }

  // Met en évidence le lien de la section actuellement visible.
  function initActiveLink() {
    const sections = all('section[id]');
    const hashLinks = all('.nav-links a[href*="#"]');
    if (!sections.length || !hashLinks.length) return;

    const links = all('.nav-links a');
    const activeAtStart = links.map(function (link) {
      return link.classList.contains('active');
    });

    function update() {
      const line = window.pageYOffset + 150;
      let current = '';
      sections.forEach(function (section) {
        if (section.offsetTop <= line) current = section.id;
      });

      links.forEach(function (link, index) {
        const isHashLink = hashLinks.indexOf(link) !== -1;
        const isActive = isHashLink
          ? link.getAttribute('href').indexOf('#' + current) !== -1
          : (current ? false : activeAtStart[index]);
        link.classList.toggle('active', isActive);
      });
    }

    update();
    onScroll(update);
  }

  /* ------------------------------------------------------------------ */
  /* Compteurs animés                                                    */
  /* ------------------------------------------------------------------ */

  function initCounters() {
    const counters = all('[data-count]');
    if (!counters.length) return;

    function finalText(element) {
      const value = parseInt(element.getAttribute('data-count'), 10) || 0;
      const unit = element.getAttribute('data-suffix') || '';
      return value + unit;
    }

    function countUp(element) {
      const end = parseInt(element.getAttribute('data-count'), 10) || 0;
      const unit = element.getAttribute('data-suffix') || '';
      const started = performance.now();
      const duration = 1100;

      function frame(now) {
        const progress = Math.min(1, (now - started) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = Math.round(end * eased) + unit;
        if (progress < 1) window.requestAnimationFrame(frame);
      }
      window.requestAnimationFrame(frame);
    }

    if (lessMotion() || !('IntersectionObserver' in window)) {
      counters.forEach(function (element) { element.textContent = finalText(element); });
      return;
    }

    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        observer.unobserve(entry.target);
        countUp(entry.target);
      });
    }, { threshold: 0.5 });

    counters.forEach(function (element) { observer.observe(element); });
  }
})();
