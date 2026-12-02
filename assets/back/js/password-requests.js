/* assets/back/js/password-requests.js — page « Demandes de mot de passe ».
   Génère un mot de passe, révèle les champs et valide avant l'envoi.
   Le PHP (PasswordResetController) reste la source de vérité. */
(function () {
  'use strict';

  var MIN = 6;
  var CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%*';

  function randomPassword(length) {
    var bytes = new Uint32Array(length || 12);
    if (window.crypto && window.crypto.getRandomValues) {
      window.crypto.getRandomValues(bytes);
    } else {
      for (var i = 0; i < bytes.length; i++) bytes[i] = Math.floor(Math.random() * 4294967296);
    }
    var out = '';
    for (var j = 0; j < bytes.length; j++) out += CHARS.charAt(bytes[j] % CHARS.length);
    return out;
  }

  function setError(input, message) {
    if (!input) return;
    input.classList.toggle('invalid', !!message);
    var next = input.nextElementSibling;
    if (next && next.classList.contains('field-error')) next.remove();
    if (message) {
      var span = document.createElement('span');
      span.className = 'field-error';
      span.textContent = message;
      input.parentNode.insertBefore(span, input.nextSibling);
    }
  }

  function validate(form) {
    var password = form.querySelector('[name="password"]');
    var confirm = form.querySelector('[name="password_confirm"]');
    if (!password || !confirm) return true;

    var value = password.value || '';
    var ok = true;

    if (value.length < MIN) {
      setError(password, 'Le mot de passe doit contenir au moins ' + MIN + ' caractères.');
      ok = false;
    } else {
      setError(password, '');
    }

    if (confirm.value !== value) {
      setError(confirm, 'Les deux mots de passe ne correspondent pas.');
      ok = false;
    } else {
      setError(confirm, '');
    }

    if (!ok) password.focus();
    return ok;
  }

  function fill(form) {
    var password = form.querySelector('[name="password"]');
    var confirm = form.querySelector('[name="password_confirm"]');
    var reveal = form.querySelector('[data-toggle-password]');
    var value = randomPassword(12);
    [password, confirm].forEach(function (input) {
      if (!input) return;
      input.type = 'text';
      input.value = value;
    });
    /* Les champs générés sont visibles : le bouton doit proposer de les cacher. */
    if (reveal) reveal.textContent = 'Cacher';
    setError(password, '');
    setError(confirm, '');
    if (password) password.focus();
  }

  document.addEventListener('DOMContentLoaded', function () {
    /* Confirmation avant les actions destructrices. */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
      });
    });

    document.querySelectorAll('[data-pr-form]').forEach(function (form) {
      var generate = form.querySelector('[data-pr-generate]');
      if (generate) {
        generate.addEventListener('click', function () { fill(form); });
      }

      var reveal = form.querySelector('[data-toggle-password]');
      if (reveal) {
        reveal.addEventListener('click', function () {
          var input = form.querySelector('[name="password"]');
          if (!input) return;
          var show = input.type === 'password';
          input.type = show ? 'text' : 'password';
          reveal.textContent = show ? 'Cacher' : 'Voir';
        });
      }

      form.addEventListener('submit', function (e) {
        /* Le bouton « Refuser » ne doit pas être bloqué par la validation. */
        var submitter = e.submitter;
        if (submitter && submitter.hasAttribute('formnovalidate')) return;
        if (!validate(form)) e.preventDefault();
      });
    });
  });
})();
