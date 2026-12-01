/* assets/js/module.validation.js — validation client des formulaires CRUD.
   Miroir léger de la validation serveur : champs requis et valeurs numériques > 0.
   La validation PHP reste autoritaire (voir ModuleCrudModel::validate()). */
(function () {
  'use strict';

  function validate(form) {
    var ok = true;
    var fields = form.querySelectorAll('[data-validate-field]');

    Array.prototype.forEach.call(fields, function (input) {
      var value = (input.value || '').trim();
      var error = '';

      if (input.required && !value) {
        error = 'Champ obligatoire.';
      } else if (input.type === 'number' && value !== '' && !(Number(value) > 0)) {
        error = 'La valeur doit être supérieure à 0.';
      }

      input.classList.toggle('invalid', !!error);
      var next = input.nextElementSibling;
      if (next && next.classList.contains('field-error')) next.remove();
      if (error) {
        ok = false;
        var span = document.createElement('span');
        span.className = 'field-error';
        span.textContent = error;
        input.parentNode.insertBefore(span, input.nextSibling);
      }
    });
    return ok;
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-module-form]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!validate(form)) event.preventDefault();
      });
      Array.prototype.forEach.call(form.querySelectorAll('[data-validate-field]'), function (input) {
        input.addEventListener('blur', function () { validate(form); });
      });
    });
  });
})();
