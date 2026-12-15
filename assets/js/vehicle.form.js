/* ============================================================
   assets/js/vehicle.form.js — filtre des marques par première lettre.
   Le select #brand-letter ne filtre que l'affichage : la valeur
   réellement envoyée est celle du select #brand (validation PHP).
   ============================================================ */
(function () {
  'use strict';

  function init() {
    var letterSelect = document.getElementById('brand-letter');
    var brandSelect = document.getElementById('brand');
    if (!letterSelect || !brandSelect) return;

    /* On garde les nœuds d'origine : ils sont simplement déplacés. */
    var allOptions = Array.prototype.slice.call(
      brandSelect.querySelectorAll('option[data-letter]')
    );

    function render() {
      var letter = letterSelect.value;
      var current = brandSelect.value;

      while (brandSelect.firstChild) {
        brandSelect.removeChild(brandSelect.firstChild);
      }

      var placeholder = document.createElement('option');
      placeholder.value = '';
      placeholder.textContent = '— Choisir —';
      brandSelect.appendChild(placeholder);

      allOptions.forEach(function (option) {
        if (letter === '' || option.getAttribute('data-letter') === letter) {
          brandSelect.appendChild(option);
        }
      });

      var found = false;
      Array.prototype.forEach.call(brandSelect.options, function (option) {
        if (option.value === current && current !== '') found = true;
      });
      brandSelect.value = found ? current : '';
    }

    letterSelect.addEventListener('change', render);

    /* À l'ouverture en modification : la lettre suit la marque enregistrée. */
    if (brandSelect.value !== '') {
      var selected = allOptions.filter(function (option) {
        return option.value === brandSelect.value;
      })[0];
      if (selected) {
        var letter = selected.getAttribute('data-letter');
        if (letter) letterSelect.value = letter;
      }
    }

    render();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
