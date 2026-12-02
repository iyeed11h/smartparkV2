/* assets/front/js/scene3d.js
   Animation 3D réelle et interactive (requestAnimationFrame).
   La tour de l'accueil et la carte du parking sont pilotées en JavaScript :
   les styles inline restent actifs même avec prefers-reduced-motion. */
(function () {
  'use strict';

  var towerOrbit = document.querySelector('.tower-orbit');
  var tower = towerOrbit ? towerOrbit.querySelector('.tower') : null;
  var map = document.getElementById('map3d');
  var plane = map ? map.querySelector('.plane') : null;

  /* Garde-fou : aucune scène sur cette page, on ne fait rien. */
  if (!tower && !plane) return;

  document.body.classList.add('scene3d-ready');

  function clamp(value, min, max) {
    return Math.max(min, Math.min(max, value));
  }

  function supportsPointer() {
    return !!window.PointerEvent;
  }

  function observeVisibility(element, onChange) {
    if (!('IntersectionObserver' in window)) {
      onChange(true);
      return null;
    }

    var observer = new IntersectionObserver(function (entries) {
      if (entries.length) onChange(!!entries[0].isIntersecting);
    }, { threshold: 0.01 });

    observer.observe(element);
    return observer;
  }

  function releaseCapture(element, pointerId) {
    if (!element || !element.releasePointerCapture) return;
    try {
      if (!element.hasPointerCapture || element.hasPointerCapture(pointerId)) {
        element.releasePointerCapture(pointerId);
      }
    } catch (error) {
      /* Le pointeur a déjà été relâché par le navigateur. */
    }
  }

  /* ================================================================
     Tour de l'accueil
     ================================================================ */
  var towerState = null;
  var towerRaf = 0;
  var towerToggle = null;
  var towerHint = null;
  var towerHintHidden = false;
  var towerScene = null;

  function initTower() {
    if (!tower || !towerOrbit) return;

    towerScene = towerOrbit.closest('.scene') || towerOrbit.parentElement;

    tower.style.animation = 'none';
    tower.style.willChange = 'transform';
    towerOrbit.style.touchAction = 'pan-y';

    towerState = {
      angle: -32,
      rx: 58,
      phase: 0,
      velocity: 0,
      dragging: false,
      paused: false,
      visible: true,
      lastInteraction: -1e9,
      lastTime: 0,
      startX: 0,
      startAngle: -32,
      lastMoveX: 0,
      lastMoveTime: 0,
      pointerId: null
    };

    renderTower();
    createTowerControls();

    if (supportsPointer()) {
      towerOrbit.addEventListener('pointerdown', onTowerDown);
      towerOrbit.addEventListener('pointermove', onTowerMove);
      towerOrbit.addEventListener('pointerup', onTowerUp);
      towerOrbit.addEventListener('pointercancel', onTowerUp);
      towerOrbit.addEventListener('lostpointercapture', function () {
        if (towerState && towerState.dragging) onTowerUp({ pointerId: towerState.pointerId });
      });
    }

    observeVisibility(towerOrbit, function (visible) {
      towerState.visible = visible;
      if (visible) {
        towerWake();
      } else {
        towerHalt();
      }
    });

    towerWake();
  }

  function createTowerControls() {
    if (!towerScene) return;

    towerToggle = document.createElement('button');
    towerToggle.type = 'button';
    towerToggle.className = 'scene3d-toggle';
    towerToggle.textContent = '⏸';
    towerToggle.setAttribute('aria-label', 'Mettre la rotation 3D en pause');
    towerToggle.setAttribute('title', 'Mettre la rotation 3D en pause');
    towerToggle.setAttribute('aria-pressed', 'false');
    towerScene.appendChild(towerToggle);

    towerHint = document.createElement('div');
    towerHint.className = 'scene3d-hint';
    towerHint.textContent = '🖱 Glissez pour tourner';
    towerScene.appendChild(towerHint);

    towerToggle.addEventListener('click', function () {
      setTowerPaused(!towerState.paused);
    });
  }

  function renderTower() {
    if (!towerState || !tower) return;
    var angle = towerState.angle % 360;
    tower.style.transform = 'rotateX(' + towerState.rx.toFixed(2) + 'deg) rotateZ(' + angle.toFixed(2) + 'deg)';
  }

  function hideTowerHint() {
    if (!towerHint || towerHintHidden) return;
    towerHintHidden = true;
    towerHint.classList.add('is-hidden');
  }

  function setTowerPaused(paused) {
    if (!towerState) return;
    towerState.paused = paused;

    if (towerToggle) {
      towerToggle.textContent = paused ? '▶' : '⏸';
      towerToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
      towerToggle.classList.toggle('is-paused', paused);
      var label = paused ? 'Reprendre la rotation 3D' : 'Mettre la rotation 3D en pause';
      towerToggle.setAttribute('aria-label', label);
      towerToggle.setAttribute('title', label);
    }

    if (paused) {
      towerState.velocity = 0;
      towerHalt();
    } else {
      towerState.lastInteraction = performance.now() - 2600;
      towerWake();
    }
  }

  function towerShouldRun() {
    if (!towerState || !towerState.visible || document.hidden) return false;
    if (towerState.dragging) return false;
    if (towerState.paused) return Math.abs(towerState.velocity) > 0.2;
    return true;
  }

  function towerWake() {
    if (!towerShouldRun() || towerRaf) return;
    towerState.lastTime = performance.now();
    towerRaf = window.requestAnimationFrame(towerFrame);
  }

  function towerHalt() {
    if (!towerRaf) return;
    window.cancelAnimationFrame(towerRaf);
    towerRaf = 0;
  }

  function towerFrame(now) {
    towerRaf = 0;
    if (!towerState) return;

    var dt = Math.min(50, Math.max(0, now - towerState.lastTime)) / 1000;
    towerState.lastTime = now;

    if (!document.hidden && towerState.visible && !towerState.dragging) {
      var idle = now - towerState.lastInteraction;

      /* Reprise de l'auto-rotation ~2,5 s après le dernier glisser. */
      if (!towerState.paused && idle > 2500) {
        towerState.angle += 9 * dt;
        towerState.phase += dt;
      }

      /* Inertie du glisser, même si l'auto-rotation est en pause. */
      if (Math.abs(towerState.velocity) > 0.05) {
        towerState.angle += towerState.velocity * dt;
        towerState.velocity *= Math.exp(-dt * 3.2);
      } else {
        towerState.velocity = 0;
      }

      /* Légère oscillation du point de vue vertical. */
      if (!towerState.paused) {
        towerState.rx = 58 + 3 * Math.sin(towerState.phase * 0.8);
      }

      renderTower();
    }

    if (towerShouldRun()) {
      towerState.lastTime = now;
      towerRaf = window.requestAnimationFrame(towerFrame);
    }
  }

  function onTowerDown(event) {
    if (!towerState || towerState.dragging) return;
    if (event.pointerType === 'mouse' && event.button !== 0) return;

    towerState.dragging = true;
    towerState.pointerId = event.pointerId;
    towerState.startX = event.clientX;
    towerState.startAngle = towerState.angle;
    towerState.lastMoveX = event.clientX;
    towerState.lastMoveTime = performance.now();
    towerState.velocity = 0;
    towerState.lastInteraction = performance.now();

    towerOrbit.classList.add('is-dragging');
    hideTowerHint();
    towerHalt();

    try {
      towerOrbit.setPointerCapture(event.pointerId);
    } catch (error) {
      /* Certains navigateurs refusent la capture : le glisser reste utilisable. */
    }
  }

  function onTowerMove(event) {
    if (!towerState || !towerState.dragging || event.pointerId !== towerState.pointerId) return;

    var now = performance.now();
    var dx = event.clientX - towerState.startX;
    var step = event.clientX - towerState.lastMoveX;
    var elapsed = Math.max(1, now - towerState.lastMoveTime);

    towerState.angle = towerState.startAngle + dx * 0.4;
    towerState.velocity = clamp((step / elapsed) * 1000 * 0.4, -300, 300);
    towerState.lastMoveX = event.clientX;
    towerState.lastMoveTime = now;
    towerState.lastInteraction = now;

    if (Math.abs(dx) > 2) hideTowerHint();
    if (event.cancelable) event.preventDefault();
    renderTower();
  }

  function onTowerUp(event) {
    if (!towerState || !towerState.dragging) return;
    if (event && event.pointerId !== undefined && event.pointerId !== towerState.pointerId) return;

    towerState.dragging = false;
    towerOrbit.classList.remove('is-dragging');
    releaseCapture(towerOrbit, towerState.pointerId);

    /* Un maintien sans mouvement ne doit pas projeter la tour. */
    if (performance.now() - towerState.lastMoveTime > 120) {
      towerState.velocity = 0;
    }

    towerState.lastInteraction = performance.now();
    towerWake();
  }

  /* ================================================================
     Carte 3D du parking
     ================================================================ */
  var mapState = null;
  var mapRaf = 0;
  var suppressMapClick = false;
  var suppressMapTimer = 0;

  function initMap() {
    if (!map || !plane) return;

    plane.style.animation = 'none';
    plane.style.willChange = 'transform';
    map.style.touchAction = 'pan-y';

    mapState = {
      rx: 55,
      rz: -20,
      visible: true,
      pressed: false,
      dragging: false,
      pointerId: null,
      startX: 0,
      startY: 0,
      startRx: 55,
      startRz: -20,
      lastInteraction: -1e9,
      lastTime: 0
    };

    renderMap();

    if (supportsPointer()) {
      map.addEventListener('pointerdown', onMapDown);
      map.addEventListener('pointermove', onMapMove);
      map.addEventListener('pointerup', onMapUp);
      map.addEventListener('pointercancel', onMapUp);
      map.addEventListener('lostpointercapture', function () {
        if (mapState && mapState.pressed) onMapUp({ pointerId: mapState.pointerId });
      });

      /* Annule le clic uniquement après un vrai glisser, pas sur un tap. */
      map.addEventListener('click', function (event) {
        if (!suppressMapClick) return;
        suppressMapClick = false;
        if (suppressMapTimer) {
          window.clearTimeout(suppressMapTimer);
          suppressMapTimer = 0;
        }
        event.preventDefault();
        event.stopPropagation();
      }, true);
    }

    observeVisibility(map, function (visible) {
      mapState.visible = visible;
      if (visible) {
        mapWake();
      } else {
        mapHalt();
      }
    });

    mapWake();
  }

  function renderMap() {
    if (!mapState || !plane) return;
    var rx = mapState.rx.toFixed(2);
    var rz = (mapState.rz % 360).toFixed(2);
    plane.style.transform = 'rotateX(' + rx + 'deg) rotateZ(' + rz + 'deg)';
  }

  function mapShouldRun() {
    return !!mapState && mapState.visible && !mapState.dragging && !document.hidden;
  }

  function mapWake() {
    if (!mapShouldRun() || mapRaf) return;
    mapState.lastTime = performance.now();
    mapRaf = window.requestAnimationFrame(mapFrame);
  }

  function mapHalt() {
    if (!mapRaf) return;
    window.cancelAnimationFrame(mapRaf);
    mapRaf = 0;
  }

  function mapFrame(now) {
    mapRaf = 0;
    if (!mapState) return;

    var dt = Math.min(50, Math.max(0, now - mapState.lastTime)) / 1000;
    mapState.lastTime = now;

    if (!document.hidden && mapState.visible && !mapState.dragging) {
      if (now - mapState.lastInteraction > 1200) {
        mapState.rz += 4 * dt;
      }
      renderMap();
    }

    if (mapShouldRun()) {
      mapState.lastTime = now;
      mapRaf = window.requestAnimationFrame(mapFrame);
    }
  }

  function onMapDown(event) {
    if (!mapState) return;
    if (event.pointerType === 'mouse' && event.button !== 0) return;

    mapState.pressed = true;
    mapState.dragging = false;
    mapState.pointerId = event.pointerId;
    mapState.startX = event.clientX;
    mapState.startY = event.clientY;
    mapState.startRx = mapState.rx;
    mapState.startRz = mapState.rz;
    mapState.lastInteraction = performance.now();
  }

  function onMapMove(event) {
    if (!mapState || !mapState.pressed || event.pointerId !== mapState.pointerId) return;

    var dx = event.clientX - mapState.startX;
    var dy = event.clientY - mapState.startY;

    /* Tant que le seuil n'est pas franchi, le clic sur .spot reste intact. */
    if (!mapState.dragging) {
      if (Math.sqrt(dx * dx + dy * dy) <= 4) return;

      mapState.dragging = true;
      map.classList.add('is-dragging');
      mapHalt();

      try {
        map.setPointerCapture(event.pointerId);
      } catch (error) {
        /* La capture est une optimisation, pas une obligation. */
      }
    }

    if (event.cancelable) event.preventDefault();

    mapState.rz = mapState.startRz + dx * 0.25;
    mapState.rx = clamp(mapState.startRx - dy * 0.25, 28, 68);
    mapState.lastInteraction = performance.now();
    renderMap();
  }

  function onMapUp(event) {
    if (!mapState || !mapState.pressed) return;
    if (event && event.pointerId !== undefined && event.pointerId !== mapState.pointerId) return;

    var wasDragging = mapState.dragging;

    mapState.pressed = false;
    mapState.dragging = false;
    map.classList.remove('is-dragging');
    releaseCapture(map, mapState.pointerId);

    if (wasDragging) {
      suppressMapClick = true;
      if (suppressMapTimer) window.clearTimeout(suppressMapTimer);
      suppressMapTimer = window.setTimeout(function () {
        suppressMapClick = false;
        suppressMapTimer = 0;
      }, 450);
    }

    mapState.lastInteraction = performance.now();
    mapWake();
  }

  /* ================================================================
     Pauses globales : onglet caché et scène hors écran
     ================================================================ */
  initTower();
  initMap();

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      towerHalt();
      mapHalt();
    } else {
      towerWake();
      mapWake();
    }
  });
})();
