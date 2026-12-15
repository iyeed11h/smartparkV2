/* assets/js/module.validation.js — validation client des 6 modules CRUD.
   Miroir de ModuleCrudModel::validate() : les métadonnées des champs
   (minlength, maxlength, pattern, min, max, data-future) sont rendues par
   module_field_attributes() dans les partials _form.php. Le PHP reste autoritaire. */
(function () {
  'use strict';

  function attribute(input, name) {
    return input.getAttribute(name);
  }

  function validDate(value) {
    var parts = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
    if (!parts) return null;
    var year = parseInt(parts[1], 10);
    var month = parseInt(parts[2], 10);
    var day = parseInt(parts[3], 10);
    var date = new Date(year, month - 1, day);
    if (isNaN(date.getTime()) || date.getFullYear() !== year ||
        date.getMonth() !== month - 1 || date.getDate() !== day) {
      return null;
    }
    return date;
  }

  function errorFor(input, value) {
    if (input.required && !value) return 'Champ obligatoire.';
    if (!value) return '';

    var minLength = attribute(input, 'minlength');
    if (minLength !== null && value.length < parseInt(minLength, 10)) {
      return 'Ce champ doit contenir au moins ' + minLength + ' caractères.';
    }
    var maxLength = attribute(input, 'maxlength');
    if (maxLength !== null && value.length > parseInt(maxLength, 10)) {
      return 'Ce champ ne doit pas dépasser ' + maxLength + ' caractères.';
    }

    var pattern = attribute(input, 'pattern');
    if (pattern) {
      var matches = false;
      try {
        matches = new RegExp('^(?:' + pattern + ')$').test(value);
      } catch (ignore) {
        matches = true; // motif invalide : la validation serveur tranchera
      }
      if (!matches) return input.title || 'Format invalide.';
    }

    if (input.type === 'number') {
      var number = Number(value);
      if (isNaN(number)) return 'La valeur doit être un nombre.';
      var min = attribute(input, 'min');
      if (min !== null && number < parseFloat(min)) return 'Valeur minimale : ' + min + '.';
      var max = attribute(input, 'max');
      if (max !== null && number > parseFloat(max)) return 'Valeur maximale : ' + max + '.';
    }

    /* Prix entier rendu en type="text" (sans flèches ni décimales). */
    if (attribute(input, 'data-integer') !== null) {
      if (!/^[0-9]+$/.test(value)) return input.title || 'Nombre entier requis.';
      var integerValue = parseInt(value, 10);
      var intMin = attribute(input, 'min');
      if (intMin !== null && integerValue < parseInt(intMin, 10)) return 'Valeur minimale : ' + intMin + '.';
      var intMax = attribute(input, 'max');
      if (intMax !== null && integerValue > parseInt(intMax, 10)) return 'Valeur maximale : ' + intMax + '.';
    }

    if (input.type === 'date') {
      var date = validDate(value);
      if (!date) return 'Date invalide (AAAA-MM-JJ).';
      if (attribute(input, 'data-future')) {
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        if (date < today) return 'La date doit être dans le futur.';
      }
    }

    return '';
  }

  function setError(input, message) {
    input.classList.toggle('invalid', !!message);
    if (message) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');

    var next = input.nextElementSibling;
    if (next && next.classList.contains('field-error')) next.remove();
    if (!message) return;

    var span = document.createElement('span');
    span.className = 'field-error';
    span.textContent = message;
    input.parentNode.insertBefore(span, input.nextSibling);
  }

  function validateField(input) {
    var error = errorFor(input, (input.value || '').trim());
    setError(input, error);
    return !error;
  }

  function validate(form) {
    var ok = true;
    var firstInvalid = null;
    Array.prototype.forEach.call(form.querySelectorAll('[data-validate-field]'), function (input) {
      if (!validateField(input)) {
        ok = false;
        if (!firstInvalid) firstInvalid = input;
      }
    });
    if (firstInvalid) firstInvalid.focus();
    return ok;
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-module-form]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!validate(form)) event.preventDefault();
      });
      Array.prototype.forEach.call(form.querySelectorAll('[data-validate-field]'), function (input) {
        input.addEventListener('blur', function () { validateField(input); });
        input.addEventListener('input', function () {
          if (input.classList.contains('invalid')) validateField(input);
        });
      });
    });
  });
})();
