/* assets/front/js/form-validation.js — validation client (miroir de PHP) */
(function (global) {
  'use strict';

  function validate(form) {
    var ok = true;
    var fields = form.querySelectorAll('[data-rule]');

    Array.prototype.forEach.call(fields, function (input) {
      var rules = (input.getAttribute('data-rule') || '').split(/\s+/).filter(Boolean);
      var value = (input.value || '').trim();
      var error = '';

      if (rules.indexOf('required') !== -1 && !value) error = 'Champ obligatoire.';
      else if (rules.indexOf('email') !== -1 && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) error = 'E-mail invalide.';
      else if (rules.indexOf('name') !== -1 && value.length < 2) error = 'Nom trop court.';
      else if (rules.indexOf('password') !== -1 && value && value.length < 6) error = '6 caractères minimum.';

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

  global.SPARK = global.SPARK || {};
  global.SPARK.validate = validate;

  global.SPARK.initPage = function () {
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!validate(form)) e.preventDefault();
      });
      Array.prototype.forEach.call(form.querySelectorAll('[data-rule]'), function (input) {
        input.addEventListener('blur', function () { validate(form); });
      });
    });

    document.querySelectorAll('[data-fill]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var form = btn.closest('form') || document.querySelector('form[data-validate]');
        if (!form) return;
        var email = form.querySelector('[name="email"]');
        var pass = form.querySelector('[name="password"]');
        if (email) email.value = btn.getAttribute('data-fill');
        if (pass) pass.value = btn.getAttribute('data-pass') || '';
      });
    });

    var spinner = document.getElementById('page-spinner');
    if (spinner) {
      window.addEventListener('load', function () { spinner.classList.remove('active'); });
      document.querySelectorAll('form').forEach(function (f) {
        f.addEventListener('submit', function () { spinner.classList.add('active'); });
      });
    }
  };
})(window);
