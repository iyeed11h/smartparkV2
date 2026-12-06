/* ============================================================
   assets/front/js/notifications.js — cloche + centre de notifications.
   Aucune dépendance externe. Initialisation automatique de tous les
   [data-notif-root] (dropdown) et [data-notif-center] (page complète).
   ============================================================ */
(function () {
  'use strict';

  if (window.SmartParkNotifications) {
    return;
  }

  var POLL_MS = 45000;

  /* ---------- Helpers ---------- */
  function esc(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/[&<>"']/g, function (ch) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
      });
  }

  function safeTone(tone) {
    var value = String(tone || 'blue').toLowerCase().replace(/[^a-z0-9_-]/g, '');
    return value || 'blue';
  }

  function closest(node, selector) {
    if (!node) {
      return null;
    }
    if (node.closest) {
      return node.closest(selector);
    }
    while (node && node.nodeType === 1) {
      if (node.matches && node.matches(selector)) {
        return node;
      }
      node = node.parentNode;
    }
    return null;
  }

  function csrfFor(root) {
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (meta && meta.getAttribute('content')) {
      return meta.getAttribute('content');
    }
    if (root) {
      var own = root.getAttribute('data-csrf');
      if (own) {
        return own;
      }
    }
    var holder = document.querySelector('[data-notif-root][data-csrf], [data-notif-center][data-csrf]');
    return holder ? (holder.getAttribute('data-csrf') || '') : '';
  }

  function badgeLabel(count) {
    count = Math.max(0, parseInt(count, 10) || 0);
    return count > 99 ? '99+' : String(count);
  }

  /** Met à jour tous les badges et compteurs « non lues » de la page. */
  function applyUnread(count) {
    count = Math.max(0, parseInt(count, 10) || 0);

    var badges = document.querySelectorAll('[data-notif-badge]');
    for (var i = 0; i < badges.length; i++) {
      badges[i].textContent = badgeLabel(count);
      if (count > 0) {
        badges[i].removeAttribute('hidden');
      } else {
        badges[i].setAttribute('hidden', 'hidden');
      }
    }

    var counters = document.querySelectorAll('[data-notif-unread-count]');
    for (var j = 0; j < counters.length; j++) {
      counters[j].textContent = String(count);
    }

    var roots = document.querySelectorAll('[data-notif-root]');
    for (var k = 0; k < roots.length; k++) {
      roots[k].setAttribute('data-unread', String(count));
    }
  }

  function notice(container, message) {
    if (!container || !message) {
      return;
    }
    var el = container.querySelector('[data-notif-notice]');
    if (!el) {
      el = document.createElement('div');
      el.className = 'notif-notice';
      el.setAttribute('data-notif-notice', '');
      el.setAttribute('role', 'status');
      container.appendChild(el);
    }
    el.textContent = message;
    if (el.__notifTimer) {
      clearTimeout(el.__notifTimer);
    }
    el.__notifTimer = setTimeout(function () {
      if (el.parentNode) {
        el.parentNode.removeChild(el);
      }
    }, 4200);
  }

  function parseResponse(response) {
    return response.json().then(function (data) {
      data = data || {};
      data.__status = response.status;
      return data;
    }, function () {
      return { ok: false, message: 'Réponse invalide du serveur.', __status: response.status };
    });
  }

  function postJson(url, formData) {
    if (!url) {
      return Promise.resolve({ ok: false, message: 'URL indisponible.', __status: 0 });
    }
    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' },
      body: formData
    }).then(parseResponse).catch(function () {
      return { ok: false, message: 'Connexion impossible. Réessayez.', __status: 0 };
    });
  }

  function getFeed(url) {
    if (!url) {
      return Promise.resolve({ ok: false, message: 'Flux indisponible.', __status: 0 });
    }
    return fetch(url, {
      credentials: 'same-origin',
      cache: 'no-store',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(parseResponse).catch(function () {
      return { ok: false, message: 'Connexion impossible.', __status: 0 };
    });
  }

  /** Reconstruit une URL d'application à partir d'une clé de route brute. */
  function resolveLink(link, root) {
    link = String(link || '').trim();
    if (!link) {
      return '';
    }
    if (link.charAt(0) === '?' || link.charAt(0) === '#' || /^(https?:)?\/\//i.test(link)) {
      return link;
    }

    var base = root ? (root.getAttribute('data-base-url') || '') : '';
    if (!base) {
      var feed = root ? (root.getAttribute('data-feed-url') || '') : '';
      var q = feed.indexOf('?');
      base = q >= 0 ? feed.slice(0, q) : '';
    }
    if (!base) {
      base = window.location.pathname.replace(/[^/]*$/, '');
    }
    if (base.charAt(base.length - 1) !== '/') {
      base += '/';
    }
    return base + '?page=' + link.replace(/^\/+/, '');
  }

  /* ---------- Rendu du dropdown ---------- */
  function itemHtml(item, root) {
    var read = !!item.read;
    var id = esc(item.id);
    var link = resolveLink(item.link, root);
    var tone = safeTone(item.tone);
    var icon = esc(item.icon || 'i');
    var title = esc(item.title || 'Notification');
    var body = esc(item.body || '');
    var ago = esc(item.ago || '');

    return '<button type="button" class="notif-item' + (read ? '' : ' is-unread') + '"' +
      ' data-notif-id="' + id + '"' +
      (link ? ' data-notif-link="' + esc(link) + '"' : '') +
      ' aria-label="' + title + '">' +
      '<span class="notif-ico tone-' + tone + '" aria-hidden="true">' + icon + '</span>' +
      '<span class="notif-copy">' +
        '<span class="notif-title">' + title + '</span>' +
        (body ? '<span class="notif-text">' + body + '</span>' : '') +
        '<span class="notif-meta">' +
          (read ? '' : '<span class="notif-dot" aria-hidden="true"></span>') +
          '<span>' + ago + '</span>' +
        '</span>' +
      '</span>' +
    '</button>';
  }

  function renderList(list, items, emptyMessage, root) {
    if (!items || !items.length) {
      list.innerHTML = '<div class="notif-empty">' +
        '<span class="notif-empty-ico" aria-hidden="true">🔔</span>' +
        '<span>' + esc(emptyMessage || 'Aucune notification pour le moment.') + '</span>' +
      '</div>';
      return;
    }
    var html = '';
    for (var i = 0; i < items.length; i++) {
      html += itemHtml(items[i], root);
    }
    list.innerHTML = html;
  }

  /* ---------- Synchronisation avec la page centre ---------- */
  function refreshCenterFilterEmpty(center) {
    var list = center.querySelector('[data-notif-center-list]');
    var empty = center.querySelector('[data-notif-filter-empty]');
    if (!list || !empty) {
      return;
    }
    var cards = list.querySelectorAll('[data-notif-card]');
    if (!cards.length) {
      empty.hidden = true;
      return;
    }
    var filter = center.getAttribute('data-filter') || 'all';
    var visible = 0;
    for (var i = 0; i < cards.length; i++) {
      if (!cards[i].hidden) {
        visible++;
      }
    }
    empty.hidden = !(filter === 'unread' && visible === 0);
  }

  /**
   * Répercute une lecture dans les cartes du centre : id précis, ou toutes
   * les cartes si id vaut '*'.
   */
  function syncCenterRead(id, unread) {
    var centers = document.querySelectorAll('[data-notif-center]');
    for (var c = 0; c < centers.length; c++) {
      var center = centers[c];
      var cards = center.querySelectorAll('[data-notif-card]');
      for (var i = 0; i < cards.length; i++) {
        var card = cards[i];
        if (id !== '*' && card.getAttribute('data-notif-id') !== String(id)) {
          continue;
        }
        card.setAttribute('data-read', '1');
        card.classList.remove('is-unread');

        var pill = card.querySelector('.notif-center-new');
        if (pill && pill.parentNode) {
          pill.parentNode.removeChild(pill);
        }

        var action = card.querySelector('[data-notif-unread-action]');
        if (action) {
          if (action.tagName === 'A') {
            action.removeAttribute('data-notif-unread-action');
          } else if (action.parentNode) {
            action.parentNode.removeChild(action);
          }
        }

        if ((center.getAttribute('data-filter') || 'all') === 'unread') {
          card.hidden = true;
        }
      }
      refreshCenterFilterEmpty(center);
    }

    if (typeof unread === 'number') {
      applyUnread(unread);
    }
  }

  /* ---------- Initialisation du dropdown ---------- */
  function initRoot(root) {
    if (root.getAttribute('data-notif-ready') === '1') {
      return;
    }
    root.setAttribute('data-notif-ready', '1');

    var toggle = root.querySelector('[data-notif-toggle]');
    var panel = root.querySelector('[data-notif-panel]');
    var list = root.querySelector('[data-notif-list]');
    if (!toggle || !panel || !list) {
      return;
    }

    var feedUrl = root.getAttribute('data-feed-url') || '';
    var readUrl = root.getAttribute('data-read-url') || '';
    var readAllUrl = root.getAttribute('data-read-all-url') || '';
    var badge = root.querySelector('[data-notif-badge]');
    var readAllBtn = root.querySelector('[data-notif-read-all]');

    var state = {
      loaded: false,
      loading: false,
      items: [],
      open: false,
      unread: badge ? (parseInt(badge.textContent.replace(/[^0-9]/g, ''), 10) || 0) : 0
    };

    function setOpen(open) {
      state.open = open;
      panel.hidden = !open;
      root.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        load(false);
      }
    }

    function showLoadError(silent) {
      var hasItems = list.querySelector('.notif-item');
      if (!hasItems && !state.loaded) {
        list.innerHTML = '<div class="notif-empty notif-empty--error">' +
          '<span class="notif-empty-ico" aria-hidden="true">⚠</span>' +
          '<span>Notifications momentanément indisponibles. Réessayez dans un instant.</span>' +
        '</div>';
      } else if (!silent) {
        notice(panel, 'Actualisation impossible — affichage des dernières notifications connues.');
      }
    }

    function load(silent) {
      if (state.loading) {
        return;
      }
      state.loading = true;
      if (!silent && !state.loaded && !list.querySelector('.notif-item')) {
        list.innerHTML = '<div class="notif-loading">Chargement des notifications…</div>';
      }

      getFeed(feedUrl).then(function (data) {
        state.loading = false;
        if (!data || !data.ok) {
          showLoadError(silent);
          return;
        }
        state.loaded = true;
        state.items = Array.isArray(data.items) ? data.items : [];
        state.unread = typeof data.unread === 'number' ? data.unread : 0;
        renderList(list, state.items, 'Aucune notification pour le moment.', root);
        applyUnread(state.unread);
      });
    }

    function markItem(node) {
      var id = node.getAttribute('data-notif-id') || '';
      var link = node.getAttribute('data-notif-link') || '';
      var isUnread = node.classList.contains('is-unread');

      if (!isUnread) {
        if (link) {
          window.location.href = link;
        } else {
          setOpen(false);
        }
        return;
      }

      node.classList.add('is-pending');
      var form = new FormData();
      form.append('csrf_token', csrfFor(root));
      form.append('id', id);

      postJson(readUrl, form).then(function (data) {
        node.classList.remove('is-pending');
        if (data && data.ok) {
          node.classList.remove('is-unread');
          var dot = node.querySelector('.notif-dot');
          if (dot && dot.parentNode) {
            dot.parentNode.removeChild(dot);
          }
          for (var i = 0; i < state.items.length; i++) {
            if (String(state.items[i].id) === String(id)) {
              state.items[i].read = true;
            }
          }
          state.unread = typeof data.unread === 'number' ? data.unread : Math.max(0, state.unread - 1);
          applyUnread(state.unread);
          syncCenterRead(id, state.unread);
        } else if (data && data.message) {
          notice(panel, data.message);
        }
        if (link) {
          window.location.href = link;
        } else {
          setOpen(false);
        }
      });
    }

    function markAll() {
      if (!readAllUrl) {
        return;
      }
      if (readAllBtn) {
        readAllBtn.disabled = true;
      }
      var form = new FormData();
      form.append('csrf_token', csrfFor(root));

      postJson(readAllUrl, form).then(function (data) {
        if (readAllBtn) {
          readAllBtn.disabled = false;
        }
        if (!data || !data.ok) {
          notice(panel, (data && data.message) || 'Impossible de tout marquer comme lu.');
          return;
        }
        for (var i = 0; i < state.items.length; i++) {
          state.items[i].read = true;
        }
        state.unread = 0;
        state.loaded = true;
        renderList(list, state.items, 'Aucune notification pour le moment.', root);
        applyUnread(0);
        syncCenterRead('*', 0);
      });
    }

    toggle.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      setOpen(!state.open);
    });

    document.addEventListener('click', function (event) {
      if (state.open && !root.contains(event.target)) {
        setOpen(false);
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && state.open) {
        setOpen(false);
        toggle.focus();
      }
    });

    list.addEventListener('click', function (event) {
      var node = closest(event.target, '[data-notif-id]');
      if (!node || !list.contains(node)) {
        return;
      }
      event.preventDefault();
      markItem(node);
    });

    if (readAllBtn) {
      readAllBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        markAll();
      });
    }

    if (feedUrl) {
      setInterval(function () {
        load(true);
      }, POLL_MS);
    }
  }

  /* ---------- Initialisation du centre de notifications ---------- */
  function initCenter(center) {
    if (center.getAttribute('data-notif-center-ready') === '1') {
      return;
    }
    center.setAttribute('data-notif-center-ready', '1');

    var list = center.querySelector('[data-notif-center-list]');
    var readUrl = center.getAttribute('data-read-url') || '';
    var readAllUrl = center.getAttribute('data-read-all-url') || '';
    var chips = center.querySelectorAll('[data-notif-filter]');
    var readAllBtn = center.querySelector('[data-notif-read-all]');
    var currentFilter = 'all';
    center.setAttribute('data-filter', currentFilter);

    function applyFilter(filter) {
      currentFilter = filter || 'all';
      center.setAttribute('data-filter', currentFilter);

      for (var c = 0; c < chips.length; c++) {
        var active = chips[c].getAttribute('data-notif-filter') === currentFilter;
        chips[c].classList.toggle('is-active', active);
        chips[c].setAttribute('aria-pressed', active ? 'true' : 'false');
      }

      if (list) {
        var cards = list.querySelectorAll('[data-notif-card]');
        for (var i = 0; i < cards.length; i++) {
          var isRead = cards[i].getAttribute('data-read') === '1';
          cards[i].hidden = currentFilter === 'unread' && isRead;
        }
      }
      refreshCenterFilterEmpty(center);
    }

    function readCard(card, href) {
      var id = card.getAttribute('data-notif-id') || '';
      var form = new FormData();
      form.append('csrf_token', csrfFor(center));
      form.append('id', id);
      card.classList.add('is-pending');

      postJson(readUrl, form).then(function (data) {
        card.classList.remove('is-pending');
        if (data && data.ok) {
          syncCenterRead(id, data.unread);
        } else if (data && data.message) {
          notice(center, data.message);
        }
        if (href) {
          window.location.href = href;
        }
      });
    }

    function readAll() {
      if (!readAllUrl) {
        return;
      }
      if (readAllBtn) {
        readAllBtn.disabled = true;
      }
      var form = new FormData();
      form.append('csrf_token', csrfFor(center));

      postJson(readAllUrl, form).then(function (data) {
        if (readAllBtn) {
          readAllBtn.disabled = false;
        }
        if (data && data.ok) {
          syncCenterRead('*', 0);
          applyUnread(0);
        } else {
          notice(center, (data && data.message) || 'Impossible de tout marquer comme lu.');
        }
      });
    }

    for (var c = 0; c < chips.length; c++) {
      chips[c].addEventListener('click', function (event) {
        event.preventDefault();
        applyFilter(this.getAttribute('data-notif-filter'));
      });
    }

    if (readAllBtn) {
      readAllBtn.addEventListener('click', function (event) {
        event.preventDefault();
        readAll();
      });
    }

    if (list) {
      list.addEventListener('click', function (event) {
        var trigger = closest(event.target, '[data-notif-center-read]');
        if (!trigger || !list.contains(trigger)) {
          return;
        }
        var card = closest(trigger, '[data-notif-card]');
        if (!card) {
          return;
        }
        if (card.getAttribute('data-read') === '1') {
          return;
        }
        var href = trigger.getAttribute('href') || '';
        event.preventDefault();
        readCard(card, href);
      });
    }

    refreshCenterFilterEmpty(center);
  }

  /* ---------- Démarrage ---------- */
  function initAll() {
    var roots = document.querySelectorAll('[data-notif-root]');
    for (var i = 0; i < roots.length; i++) {
      initRoot(roots[i]);
    }

    var centers = document.querySelectorAll('[data-notif-center]');
    for (var j = 0; j < centers.length; j++) {
      initCenter(centers[j]);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }

  window.SmartParkNotifications = {
    init: initAll
  };
})();
