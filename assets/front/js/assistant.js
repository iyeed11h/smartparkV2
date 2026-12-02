/* ============================================================
   assets/front/js/assistant.js — widget de l'assistant SmartPark.
   Aucune dépendance externe ; messages affichés en texte sûr.
   ============================================================ */
(function () {
  'use strict';

  var root = document.getElementById('sp-chat');
  if (!root) return;

  var endpoint = root.getAttribute('data-endpoint') || '';
  var token = root.getAttribute('data-token') || '';

  var panel = root.querySelector('.sp-chat-panel');
  var launch = root.querySelector('.sp-chat-launch');
  var closeBtn = root.querySelector('.sp-chat-close');
  var messages = root.querySelector('.sp-chat-messages');
  var suggestions = root.querySelector('.sp-chat-suggestions');
  var form = root.querySelector('.sp-chat-form');
  var input = root.querySelector('.sp-chat-input');
  var send = root.querySelector('.sp-chat-send');

  if (!panel || !launch || !closeBtn || !messages || !suggestions || !form || !input || !send) {
    return;
  }

  var busy = false;
  var isOpen = false;
  var maxLength = 600;

  /* ---------- Ouverture / fermeture ---------- */
  function setOpen(state) {
    isOpen = !!state;
    panel.classList.toggle('is-open', isOpen);
    panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    launch.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    document.body.classList.toggle('sp-chat-open', isOpen);

    if (isOpen) {
      panel.removeAttribute('inert');
      window.requestAnimationFrame(function () {
        input.focus();
        scrollBottom();
      });
    } else {
      panel.setAttribute('inert', '');
      launch.focus();
    }
  }

  launch.addEventListener('click', function () {
    setOpen(!isOpen);
  });

  closeBtn.addEventListener('click', function () {
    setOpen(false);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && isOpen) {
      event.preventDefault();
      setOpen(false);
    }
  });

  /* ---------- Affichage ---------- */
  function scrollBottom() {
    messages.scrollTop = messages.scrollHeight;
  }

  function appendMessage(role, text) {
    var wrap = document.createElement('article');
    wrap.className = 'sp-chat-msg sp-chat-msg--' + role;

    var bubble = document.createElement('div');
    bubble.className = 'sp-chat-bubble';
    bubble.textContent = String(text);

    wrap.appendChild(bubble);
    messages.appendChild(wrap);
    scrollBottom();
    return wrap;
  }

  function appendError(text) {
    var wrap = appendMessage('bot', text);
    var bubble = wrap.querySelector('.sp-chat-bubble');
    if (bubble) bubble.classList.add('sp-chat-bubble--error');
  }

  function addTyping() {
    var wrap = document.createElement('article');
    wrap.className = 'sp-chat-msg sp-chat-msg--bot';
    wrap.setAttribute('role', 'status');
    wrap.setAttribute('aria-label', 'L’assistant écrit');

    var bubble = document.createElement('div');
    bubble.className = 'sp-chat-bubble sp-chat-typing';

    for (var i = 0; i < 3; i++) {
      var dot = document.createElement('span');
      dot.className = 'sp-chat-dot';
      dot.setAttribute('aria-hidden', 'true');
      bubble.appendChild(dot);
    }

    var label = document.createElement('span');
    label.className = 'sp-chat-sr-only';
    label.textContent = 'L’assistant écrit…';
    bubble.appendChild(label);

    wrap.appendChild(bubble);
    messages.appendChild(wrap);
    scrollBottom();
    return wrap;
  }

  function renderSuggestions(list) {
    if (!Array.isArray(list)) return;

    suggestions.innerHTML = '';
    list.slice(0, 3).forEach(function (text) {
      if (typeof text !== 'string' || text.trim() === '') return;

      var chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'sp-chat-chip';
      chip.setAttribute('data-question', text);
      chip.textContent = text;
      suggestions.appendChild(chip);
    });
  }

  /* ---------- Envoi ---------- */
  function setBusy(state) {
    busy = !!state;
    send.disabled = busy;
    form.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  function statusMessage(status) {
    if (status === 429) {
      return 'Vous avez envoyé beaucoup de messages. Patientez quelques minutes avant de réessayer.';
    }
    if (status === 403) {
      return 'Votre session a expiré. Rechargez la page puis réessayez.';
    }
    if (status === 422) {
      return 'Votre message doit contenir entre 1 et 600 caractères.';
    }
    return 'Le service est momentanément indisponible. Réessayez dans un instant.';
  }

  function sendMessage(raw) {
    if (busy) return;

    var message = String(raw == null ? '' : raw).trim();
    if (message === '') {
      input.focus();
      return;
    }
    if (message.length > maxLength) {
      message = message.slice(0, maxLength);
    }

    if (endpoint === '') {
      appendError('L’assistant n’est pas disponible pour le moment. Réessayez plus tard.');
      return;
    }

    appendMessage('user', message);
    input.value = '';
    resizeInput();
    setBusy(true);

    var typing = addTyping();
    var finish = function () {
      if (typing.parentNode) typing.remove();
      setBusy(false);
      if (isOpen) input.focus();
    };

    fetch(endpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ message: message, _token: token })
    })
      .then(function (response) {
        return response.json().then(
          function (data) { return { ok: response.ok, status: response.status, data: data }; },
          function () { return { ok: response.ok, status: response.status, data: {} }; }
        );
      })
      .then(function (result) {
        if (typing.parentNode) typing.remove();

        if (!result.ok) {
          appendError(statusMessage(result.status));
          return;
        }

        var data = result.data || {};
        if (typeof data.reply === 'string' && data.reply.trim() !== '') {
          appendMessage('bot', data.reply);
          renderSuggestions(data.suggestions);
        } else {
          appendError('Je n’ai pas pu formuler de réponse. Reformulez votre question ou réessayez.');
        }
      })
      .catch(function () {
        if (typing.parentNode) typing.remove();
        appendError('Connexion impossible. Vérifiez votre réseau puis réessayez.');
      })
      .then(finish, finish);
  }

  /* ---------- Formulaire ---------- */
  function resizeInput() {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight || 40, 96) + 'px';
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    sendMessage(input.value);
  });

  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault();
      sendMessage(input.value);
    }
  });

  input.addEventListener('input', function () {
    if (input.value.length > maxLength) {
      input.value = input.value.slice(0, maxLength);
    }
    resizeInput();
  });

  /* ---------- Suggestions cliquables ---------- */
  suggestions.addEventListener('click', function (event) {
    if (!event.target || typeof event.target.closest !== 'function') return;

    var chip = event.target.closest('.sp-chat-chip');
    if (!chip || busy) return;

    var question = chip.getAttribute('data-question') || chip.textContent || '';
    sendMessage(question);
  });
})();
