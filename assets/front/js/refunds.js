/* assets/front/js/refunds.js — annulation et remboursement.
   Le PHP reste autoritaire ; ce script améliore seulement le confort :
   le motif n'est envoyé que si la case « remboursement » est cochée. */
(function () {
  'use strict';

  document.querySelectorAll('form[data-refund-form]').forEach(function (form) {
    var checkbox = form.querySelector('input[name="refund"]');
    var motif = form.querySelector('select[name="motif"]');
    if (!checkbox || !motif) return;

    function sync() {
      motif.disabled = !checkbox.checked;
    }
    checkbox.addEventListener('change', sync);
    sync();
  });
})();
