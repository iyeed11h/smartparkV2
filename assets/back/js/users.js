/* assets/back/js/users.js — validation client du formulaire de gestion utilisateurs.
   Miroir de UserModel::validate() : le PHP reste la source de vérité.
   Règles : nom 3–80, e-mail valide, rôle/statut fermés, mot de passe ≥ 6 + confirmation. */
(function () {
  'use strict';

  var ROLES = ['Admin', 'Agent', 'Conducteur'];
  var STATUSES = ['Active', 'Inactive'];
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function setError(input, message) {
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

  function valueOf(form, name) {
    var field = form.querySelector('[name="' + name + '"]');
    return field ? (field.value || '').trim() : '';
  }

  function validate(form) {
    var ok = true;
    var firstInvalid = null;

    function fail(field, message) {
      if (!field) return;
      ok = false;
      setError(field, message);
      if (!firstInvalid) firstInvalid = field;
    }

    function pass(field) {
      if (field) setError(field, '');
    }

    var name = form.querySelector('[name="name"]');
    var email = form.querySelector('[name="email"]');
    var role = form.querySelector('[name="role"]');
    var status = form.querySelector('[name="status"]');
    var password = form.querySelector('[name="password"]');
    var confirm = form.querySelector('[name="password_confirm"]');

    var nameValue = valueOf(form, 'name');
    if (nameValue.length < 3) fail(name, 'Le nom doit contenir au moins 3 caractères.');
    else if (nameValue.length > 80) fail(name, 'Le nom ne doit pas dépasser 80 caractères.');
    else pass(name);

    var emailValue = valueOf(form, 'email');
    if (!EMAIL.test(emailValue)) fail(email, 'Adresse e-mail invalide.');
    else pass(email);

    if (role && ROLES.indexOf(role.value) === -1) fail(role, 'Rôle invalide.');
    else pass(role);

    if (status && STATUSES.indexOf(status.value) === -1) fail(status, 'Statut invalide.');
    else pass(status);

    var passwordValue = password ? (password.value || '') : '';
    var mustSetPassword = password && password.hasAttribute('required');
    if (mustSetPassword || passwordValue !== '') {
      if (passwordValue.length < 6) {
        fail(password, 'Le mot de passe doit contenir au moins 6 caractères.');
      } else {
        pass(password);
      }
    } else {
      pass(password);
    }

    var confirmValue = confirm ? (confirm.value || '') : '';
    if (mustSetPassword || passwordValue !== '') {
      if (confirmValue !== passwordValue) {
        fail(confirm, 'Les deux mots de passe ne correspondent pas.');
      } else {
        pass(confirm);
      }
    } else {
      pass(confirm);
    }

    if (firstInvalid) firstInvalid.focus();
    return ok;
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
      });
    });

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!validate(form)) e.preventDefault();
      });
      Array.prototype.forEach.call(form.querySelectorAll('input, select'), function (input) {
        input.addEventListener('blur', function () { validate(form); });
      });
    });
  });
})();
