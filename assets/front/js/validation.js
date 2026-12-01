/* ============================================================
   validation.js — contrôle des saisies (Input Validation)
   Utilisable par tous les formulaires. Pas de React, pas de JSX.
   ============================================================ */

const Validation = (function () {

  /* 1. Règles simples, réutilisables */
  const rules = {
    required: function (value) {
      return value.trim().length > 0;
    },
    email: function (value) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
    },
    password: function (value) {
      return value.length >= 6;
    },
    name: function (value) {
      return value.trim().length >= 2 && /^[\p{L} .'-]+$/u.test(value.trim());
    },
    role: function (value) {
      return ['Admin', 'Agent', 'Conducteur'].indexOf(value) !== -1;
    }
  };

  /* 2. Messages par défaut */
  const messages = {
    required: 'Ce champ est obligatoire.',
    email: 'Entrez une adresse e-mail valide.',
    password: 'Le mot de passe doit contenir au moins 6 caractères.',
    name: 'Entrez un nom valide (2 caractères minimum).',
    role: 'Choisissez un rôle valide.'
  };

  /* 3. Afficher / effacer une erreur sous un champ */
  function showError(input, message) {
    clearError(input);
    const small = document.createElement('small');
    small.className = 'field-error';
    small.textContent = message;
    input.classList.add('invalid');
    input.parentElement.appendChild(small);
  }

  function clearError(input) {
    input.classList.remove('invalid');
    const old = input.parentElement.querySelector('.field-error');
    if (old) old.remove();
  }

  function clearForm(form) {
    form.querySelectorAll('.field-error').forEach(function (e) { e.remove(); });
    form.querySelectorAll('.invalid').forEach(function (e) { e.classList.remove('invalid'); });
  }

  /* 4. Valider un formulaire entier
      Chaque champ peut avoir : data-rule="required email" etc. */
  function validateForm(form) {
    clearForm(form);
    let ok = true;
    const fields = form.querySelectorAll('[data-rule]');

    fields.forEach(function (input) {
      const list = input.getAttribute('data-rule').split(/\s+/);
      for (let i = 0; i < list.length; i += 1) {
        const rule = list[i];
        if (!rules[rule]) continue;
        if (!rules[rule](input.value)) {
          showError(input, messages[rule] || 'Valeur invalide.');
          ok = false;
          break;
        }
      }
    });

    return ok;
  }

  /* 5. Validation en direct quand l'utilisateur quitte le champ */
  function attachLiveValidation(form) {
    form.querySelectorAll('[data-rule]').forEach(function (input) {
      input.addEventListener('blur', function () {
        clearError(input);
        const list = input.getAttribute('data-rule').split(/\s+/);
        for (let i = 0; i < list.length; i += 1) {
          const rule = list[i];
          if (rules[rule] && !rules[rule](input.value)) {
            showError(input, messages[rule] || 'Valeur invalide.');
            break;
          }
        }
      });
      input.addEventListener('input', function () { clearError(input); });
    });
  }

  /* 6. Validation automatique pour les formulaires déjà présents
      On ne bloque rien : on vérifie seulement required / type=email. */
  function autoAttach() {
    document.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        let ok = true;
        form.querySelectorAll('input[required], input[type="email"]').forEach(function (input) {
          if (input.hasAttribute('required') && !rules.required(input.value)) {
            showError(input, messages.required);
            ok = false;
          } else if (input.type === 'email' && input.value && !rules.email(input.value)) {
            showError(input, messages.email);
            ok = false;
          }
        });
        if (!ok) e.preventDefault();
      });
    });
  }

  return {
    rules: rules,
    validateForm: validateForm,
    clearForm: clearForm,
    clearError: clearError,
    showError: showError,
    attachLiveValidation: attachLiveValidation,
    autoAttach: autoAttach
  };
})();

document.addEventListener('DOMContentLoaded', function () {
  Validation.autoAttach();
});
