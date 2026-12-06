/* ============================================================
   map.js — carte interactive Leaflet + OpenStreetMap (SmartPark)
   - Aucun module ES, aucun CDN au runtime.
   - API globale : window.SmartParkMap
   ============================================================ */
(function () {
  'use strict';

  var OSM_URL = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
  var OSM_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';
  var TUNIS_CENTER = [36.818, 10.2];
  var FALLBACK_POSITIONS = [[18, 30], [40, 20], [64, 22], [82, 46], [30, 66], [58, 76]];

  var mapEl = null;
  var map = null;
  var tileLayer = null;
  var markerLayer = null;
  var markers = {};
  var fallbackNodes = {};
  var current = [];
  var pending = null;
  var hasSelection = false;
  var initialized = false;
  var fallbackMode = false;
  var highlightId = null;
  var userMarker = null;
  var userCircle = null;
  var statusTimer = null;

  /* ---------- Utilitaires ---------- */
  function byId(id) {
    return document.getElementById(id);
  }

  function escHTML(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function safeColor(value) {
    return /^#[0-9a-f]{3,8}$/i.test(String(value || '')) ? String(value) : '#38e8d0';
  }

  function hasCoordinates(p) {
    return !!p && p.lat !== null && p.lat !== undefined && p.lng !== null && p.lng !== undefined &&
      isFinite(Number(p.lat)) && isFinite(Number(p.lng));
  }

  function stateOf(p) {
    if (!p) return 'full';
    if (p.status === 'Complet' || Number(p.free) <= 0) return 'full';
    if (p.status === 'Presque complet') return 'busy';
    return 'available';
  }

  function priceLabel(p) {
    var n = Number(p.price);
    if (!isFinite(n)) return '—';
    return n.toFixed(1).replace('.', ',') + ' DT/h';
  }

  function getParking(id) {
    if (typeof PARKINGS === 'undefined' || !PARKINGS) return null;
    for (var i = 0; i < PARKINGS.length; i += 1) {
      if (PARKINGS[i].id === id) return PARKINGS[i];
    }
    return null;
  }

  function notify(message) {
    if (typeof window.toast === 'function') {
      try { window.toast(message); } catch (e) { /* pas bloquant */ }
    }
  }

  function setStatus(message, autoClearMs) {
    var el = byId('map-status');
    if (!el) return;
    el.textContent = message ? String(message) : '';
    if (statusTimer) {
      clearTimeout(statusTimer);
      statusTimer = null;
    }
    if (message && autoClearMs) {
      statusTimer = setTimeout(function () { el.textContent = ''; }, autoClearMs);
    }
  }

  function hasLeaflet() {
    return typeof window.L !== 'undefined' && window.L && typeof window.L.map === 'function';
  }

  /* ---------- Contenu des marqueurs / popups ---------- */
  function popupHTML(p) {
    var state = stateOf(p);
    var tone = state === 'full' ? 'red' : state === 'busy' ? 'orange' : 'mint';
    return '<div class="sp-popup">' +
      '<div class="sp-popup__top">' +
        '<span class="sp-popup__name">' + escHTML(p.name) + '</span>' +
        '<span class="sp-popup__badge sp-popup__badge--' + tone + '">' + escHTML(p.status) + '</span>' +
      '</div>' +
      '<div class="sp-popup__address">' + escHTML(p.address) + '</div>' +
      '<div class="sp-popup__grid">' +
        '<div><span class="sp-popup__k">Places libres</span><strong>' + escHTML(p.free) + ' / ' + escHTML(p.total) + '</strong></div>' +
        '<div><span class="sp-popup__k">Tarif</span><strong>' + priceLabel(p) + '</strong></div>' +
      '</div>' +
      '<a class="sp-popup__link" href="?page=parking&amp;id=' + encodeURIComponent(p.id) + '">Voir le parking <span aria-hidden="true">→</span></a>' +
    '</div>';
  }

  function pinIcon(p) {
    var state = stateOf(p);
    var color = safeColor(p.color);
    var html = '<span class="map-pin is-' + state + '" style="--pin:' + color + '">' +
      (state === 'available' ? '<span class="map-pin__halo"></span>' : '') +
      '<span class="map-pin__body"><span class="map-pin__letter">P</span></span>' +
      '<span class="map-pin__tail"></span>' +
    '</span>';
    return window.L.divIcon({
      className: 'map-pin-wrap',
      html: html,
      iconSize: [40, 50],
      iconAnchor: [20, 48],
      popupAnchor: [0, -44]
    });
  }

  function userIcon() {
    return window.L.divIcon({
      className: 'map-user-wrap',
      html: '<span class="map-user"><span class="map-user__ring"></span><span class="map-user__dot"></span></span>',
      iconSize: [28, 28],
      iconAnchor: [14, 14]
    });
  }

  /* ---------- Carte Leaflet ---------- */
  function init() {
    if (initialized) return true;
    mapEl = byId('map');
    if (!mapEl) return false;

    initialized = true;
    bindToolbar();

    if (pending) {
      current = pending.slice();
      pending = null;
    }

    if (!hasLeaflet()) {
      fallbackMode = true;
      buildFallback();
      return true;
    }

    try {
      map = window.L.map(mapEl, {
        center: TUNIS_CENTER,
        zoom: 12,
        zoomControl: false,
        attributionControl: false,
        scrollWheelZoom: true,
        worldCopyJump: true
      });

      window.L.control.zoom({ position: 'topright' }).addTo(map);

      tileLayer = window.L.tileLayer(OSM_URL, {
        maxZoom: 19,
        attribution: OSM_ATTRIBUTION,
        crossOrigin: true
      }).addTo(map);

      tileLayer.on('tileerror', function (event) {
        if (event && event.tile) {
          event.tile.style.visibility = 'hidden';
        }
        if (mapEl) mapEl.classList.add('has-tile-errors');
      });

      tileLayer.on('tileload', function () {
        if (mapEl) mapEl.classList.remove('has-tile-errors');
      });

      markerLayer = window.L.layerGroup().addTo(map);

      renderMarkers(current, true);
      scheduleSizeFix();
      return true;
    } catch (error) {
      fallbackMode = true;
      map = null;
      if (mapEl) {
        mapEl.classList.remove('leaflet-container', 'leaflet-touch', 'leaflet-fade-anim', 'leaflet-grab');
        mapEl.innerHTML = '';
      }
      buildFallback();
      return true;
    }
  }

  function scheduleSizeFix() {
    var fix = function () {
      if (!map) return;
      map.invalidateSize();
    };
    setTimeout(fix, 120);
    setTimeout(fix, 500);
    window.addEventListener('load', function () {
      if (!map) return;
      map.invalidateSize();
      if (current.length) fitToCurrent(false);
    });
  }

  function renderMarkers(list, fit) {
    if (fallbackMode) {
      renderFallback(list);
      if (fit) pulseFallback();
      return;
    }
    if (!map || !markerLayer) return;

    markerLayer.clearLayers();
    markers = {};

    (list || []).forEach(function (p) {
      if (!hasCoordinates(p)) return;

      var marker = window.L.marker([Number(p.lat), Number(p.lng)], {
        icon: pinIcon(p),
        title: p.name,
        alt: p.name + ' — ' + p.status,
        riseOnHover: true,
        keyboard: true
      });

      marker.bindPopup(popupHTML(p), {
        maxWidth: 290,
        minWidth: 235,
        closeButton: true,
        autoPanPadding: [44, 44]
      });

      marker.on('click', function () {
        markActiveCard(p.id);
      });

      marker.on('mouseover', function () {
        setHighlight(p.id, true);
      });

      marker.on('mouseout', function () {
        if (highlightId === p.id) setHighlight(p.id, false);
      });

      marker.addTo(markerLayer);
      markers[p.id] = marker;
    });

    if (fit) fitToCurrent(false);
  }

  function fitToCurrent(animate) {
    if (!map) return;

    var points = [];
    (current || []).forEach(function (p) {
      if (hasCoordinates(p)) points.push([Number(p.lat), Number(p.lng)]);
    });

    if (!points.length) {
      map.setView(TUNIS_CENTER, 12, { animate: !!animate, duration: .6 });
      return;
    }

    if (points.length === 1) {
      map.setView(points[0], 14, { animate: !!animate, duration: .6 });
      return;
    }

    map.fitBounds(window.L.latLngBounds(points), {
      padding: [46, 46],
      maxZoom: 14,
      animate: !!animate,
      duration: .7
    });
  }

  function openParking(id) {
    if (!id) return;

    if (fallbackMode) {
      var node = fallbackNodes[id];
      if (node) {
        node.classList.add('is-map-active');
        setTimeout(function () { node.classList.remove('is-map-active'); }, 1400);
      }
      return;
    }

    var marker = markers[id];
    if (marker && marker.openPopup) marker.openPopup();
  }

  function setHighlight(id, on) {
    if (!id) return;

    if (fallbackMode) {
      var node = fallbackNodes[id];
      if (node) node.classList.toggle('is-map-active', !!on);
      return;
    }

    if (on && highlightId && highlightId !== id) {
      var previous = markers[highlightId];
      if (previous && previous.getElement) {
        var previousEl = previous.getElement();
        if (previousEl && previousEl.classList) previousEl.classList.remove('is-highlighted');
      }
    }

    highlightId = on ? id : (highlightId === id ? null : highlightId);
    var marker = markers[id];
    if (marker && marker.getElement) {
      var el = marker.getElement();
      if (el && el.classList) el.classList.toggle('is-highlighted', !!on);
    }
  }

  function markActiveCard(id) {
    var cards = document.querySelectorAll('#results .parking-card');
    for (var i = 0; i < cards.length; i += 1) {
      var isTarget = cards[i].getAttribute('data-parking-id') === id;
      cards[i].classList.toggle('is-map-active', isTarget);
    }
  }

  /* ---------- Carte de secours ---------- */
  function buildFallback() {
    if (!mapEl) return;

    mapEl.innerHTML = '';
    mapEl.classList.add('is-fallback');

    var wrap = document.createElement('div');
    wrap.className = 'map-fallback';

    var all = (typeof PARKINGS !== 'undefined' && PARKINGS) ? PARKINGS : [];
    fallbackNodes = {};

    all.forEach(function (p, index) {
      var pos = FALLBACK_POSITIONS[index % FALLBACK_POSITIONS.length];
      var link = document.createElement('a');
      link.className = 'fallback-pin is-' + stateOf(p);
      link.href = '?page=parking&id=' + encodeURIComponent(p.id);
      link.title = p.name;
      link.setAttribute('data-parking-id', p.id);
      link.style.left = pos[0] + '%';
      link.style.top = pos[1] + '%';
      link.style.setProperty('--pin', safeColor(p.color));
      link.innerHTML = '<span class="fallback-pin__letter">P</span>' +
        '<span class="fallback-pin__label">' + escHTML(p.name) + '</span>';

      link.addEventListener('mouseenter', function () { setHighlight(p.id, true); });
      link.addEventListener('mouseleave', function () { setHighlight(p.id, false); });
      link.addEventListener('focus', function () { setHighlight(p.id, true); });
      link.addEventListener('blur', function () { setHighlight(p.id, false); });

      wrap.appendChild(link);
      fallbackNodes[p.id] = link;
    });

    var note = document.createElement('div');
    note.className = 'map-fallback__note';
    note.textContent = 'Carte simplifiée — mode de secours';
    wrap.appendChild(note);

    mapEl.appendChild(wrap);

    if (!hasSelection) current = all.slice();
    renderFallback(current);
    bindToolbar();
  }

  function renderFallback(list) {
    var visible = {};
    (list || []).forEach(function (p) { visible[p.id] = true; });

    Object.keys(fallbackNodes).forEach(function (id) {
      fallbackNodes[id].style.display = visible[id] ? '' : 'none';
    });
  }

  function pulseFallback() {
    var nodes = Object.keys(fallbackNodes)
      .map(function (id) { return fallbackNodes[id]; })
      .filter(function (node) { return node.style.display !== 'none'; });

    nodes.forEach(function (node) { node.classList.add('is-map-active'); });
    setTimeout(function () {
      nodes.forEach(function (node) { node.classList.remove('is-map-active'); });
    }, 900);

    setStatus('Carte simplifiée — recentrage indisponible', 2800);
  }

  /* ---------- Effets de la barre d'outils ---------- */
  function bindToolbar() {
    var recenter = byId('map-recenter');
    var geolocate = byId('map-geolocate');

    if (recenter && !recenter.getAttribute('data-bound')) {
      recenter.setAttribute('data-bound', '1');
      recenter.addEventListener('click', recenterMap);
    }

    if (geolocate && !geolocate.getAttribute('data-bound')) {
      geolocate.setAttribute('data-bound', '1');
      geolocate.addEventListener('click', locateUser);
    }
  }

  function recenterMap() {
    if (fallbackMode) {
      pulseFallback();
      return;
    }
    if (!map) return;
    fitToCurrent(true);
    setStatus('');
  }

  function resetGeoButton(button) {
    if (!button) return;
    button.disabled = false;
    button.classList.remove('is-loading');
  }

  function locateUser() {
    var button = byId('map-geolocate');

    if (!navigator.geolocation) {
      setStatus('Géolocalisation non prise en charge par ce navigateur', 4000);
      notify('Géolocalisation indisponible');
      return;
    }

    if (button) {
      button.disabled = true;
      button.classList.add('is-loading');
    }
    setStatus('Localisation en cours…');

    navigator.geolocation.getCurrentPosition(function (position) {
      var lat = position.coords.latitude;
      var lng = position.coords.longitude;

      if (fallbackMode) {
        var wrap = mapEl ? mapEl.querySelector('.map-fallback') : null;
        if (wrap) {
          var dot = wrap.querySelector('.fallback-user');
          if (!dot) {
            dot = document.createElement('span');
            dot.className = 'fallback-user';
            wrap.appendChild(dot);
          }
          dot.title = 'Position détectée : ' + lat.toFixed(3) + ', ' + lng.toFixed(3);
        }
        setStatus('Position détectée : ' + lat.toFixed(3) + ', ' + lng.toFixed(3), 6000);
      } else if (map) {
        if (userMarker) map.removeLayer(userMarker);
        if (userCircle) map.removeLayer(userCircle);

        userCircle = window.L.circle([lat, lng], {
          radius: 140,
          color: '#4da3ff',
          weight: 1.5,
          opacity: .8,
          fillColor: '#4da3ff',
          fillOpacity: .14
        }).addTo(map);

        userMarker = window.L.marker([lat, lng], {
          icon: userIcon(),
          title: 'Votre position',
          alt: 'Votre position',
          zIndexOffset: 1000,
          keyboard: false
        }).addTo(map);

        map.flyTo([lat, lng], Math.max(map.getZoom(), 14), { duration: .8 });
        setStatus('Position trouvée', 4500);
      }

      notify('Position trouvée');
      resetGeoButton(button);
    }, function (error) {
      var message = 'Position indisponible';
      if (error && error.code === 1) message = 'Autorisation de localisation refusée';
      if (error && error.code === 3) message = 'Localisation expirée, réessayez';
      setStatus(message, 5000);
      notify(message);
      resetGeoButton(button);
    }, {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 60000
    });
  }

  /* ---------- API de synchronisation ---------- */
  function setParkings(list) {
    current = Array.isArray(list) ? list.slice() : [];
    hasSelection = true;

    if (!initialized) {
      pending = current.slice();
      init();
      return;
    }

    if (fallbackMode) {
      renderFallback(current);
      return;
    }

    renderMarkers(current, true);
  }

  function invalidate() {
    if (!map) return;
    map.invalidateSize();
  }

  /* ---------- Démarrage ---------- */
  window.SmartParkMap = {
    init: init,
    setParkings: setParkings,
    open: openParking,
    focus: openParking,
    highlight: setHighlight,
    invalidate: invalidate,
    recenter: recenterMap,
    locate: locateUser,
    getMap: function () { return map; },
    isFallback: function () { return fallbackMode; }
  };

  function boot() {
    if (byId('map')) init();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  }
  boot();
})();
