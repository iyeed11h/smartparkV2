/* ============================================================
   user.controller.js — COUCHE CONTROLLER (MVC)
   Relie le Model, la View et les événements de la page.
   ============================================================ */

const UserController = (function () {
  let editingId = null;
  let searchText = '';
  let roleFilter = 'Tous';

  function canAll() {
    return {
      edit: Auth.can('edit'),
      delete: Auth.can('delete'),
      role: Auth.can('changeRole'),
      status: Auth.can('toggleStatus'),
      reset: Auth.can('resetPassword')
    };
  }

  function filtered() {
    return UserModel.all().filter(function (u) {
      const q = searchText.toLowerCase();
      const matchText = (u.name + ' ' + u.email).toLowerCase().indexOf(q) !== -1;
      const matchRole = roleFilter === 'Tous' || u.role === roleFilter;
      return matchText && matchRole;
    });
  }

  function draw() {
    const users = filtered();
    const p = canAll();
    document.getElementById('user-stats').innerHTML = UserView.stats(UserModel.all());
    document.getElementById('user-table').innerHTML = UserView.table(users, p.edit, p.delete, p.role, p.status, p.reset);
    document.getElementById('user-count').textContent = users.length;
    setupReveal();
    bindRowActions();
  }

  function openForm(user) {
    editingId = user ? user.id : null;
    const box = document.getElementById('form-box');
    box.innerHTML = UserView.form(user);
    box.classList.remove('hidden');
    Validation.attachLiveValidation(box);
    document.getElementById('u-cancel').addEventListener('click', closeForm);
    document.getElementById('u-save').addEventListener('click', save);
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function closeForm() {
    editingId = null;
    const box = document.getElementById('form-box');
    box.classList.add('hidden');
    box.innerHTML = '';
  }

  function save() {
    const form = document.getElementById('form-box');
    if (!Validation.validateForm(form)) {
      toast('Corrigez les champs en rouge.');
      return;
    }
    const data = {
      name: document.getElementById('u-name').value,
      email: document.getElementById('u-email').value,
      role: document.getElementById('u-role').value,
      status: document.getElementById('u-status').value,
      password: document.getElementById('u-password').value
    };

    const exists = UserModel.findByEmail(data.email);
    if (exists && exists.id !== editingId) {
      toast('Cet e-mail est déjà utilisé.');
      Validation.showError(document.getElementById('u-email'), 'E-mail déjà utilisé.');
      return;
    }

    if (editingId) {
      UserModel.update(editingId, data);
      toast('Utilisateur mis à jour.');
    } else {
      UserModel.create(data);
      toast('Utilisateur créé.');
    }
    closeForm();
    draw();
  }

  function bindRowActions() {
    document.querySelectorAll('#user-table [data-view]').forEach(function (b) {
      b.addEventListener('click', function () {
        const u = UserModel.read(b.getAttribute('data-view'));
        document.getElementById('detail-box').innerHTML = u ? UserView.detail(u) : '';
        document.getElementById('detail').classList.remove('hidden');
      });
    });
    document.querySelectorAll('#user-table [data-edit]').forEach(function (b) {
      b.addEventListener('click', function () {
        const u = UserModel.read(b.getAttribute('data-edit'));
        if (u) openForm(u);
      });
    });
    document.querySelectorAll('#user-table [data-delete]').forEach(function (b) {
      b.addEventListener('click', function () {
        const id = b.getAttribute('data-delete');
        if (confirm('Supprimer définitivement cet utilisateur ?')) {
          UserModel.remove(id);
          toast('Utilisateur supprimé.');
          draw();
        }
      });
    });
    document.querySelectorAll('#user-table [data-toggle]').forEach(function (b) {
      b.addEventListener('click', function () {
        UserModel.toggleStatus(b.getAttribute('data-toggle'));
        toast('Statut mis à jour.');
        draw();
      });
    });
    document.querySelectorAll('#user-table [data-reset]').forEach(function (b) {
      b.addEventListener('click', function () {
        const np = prompt('Nouveau mot de passe (6 caractères minimum) :', 'smart2026');
        if (np && np.length >= 6) {
          UserModel.resetPassword(b.getAttribute('data-reset'), np);
          toast('Mot de passe réinitialisé.');
          draw();
        } else if (np) {
          toast('Mot de passe trop court.');
        }
      });
    });
  }

  function init() {
    if (!Auth.guard(['Admin'])) return;

    document.getElementById('session-bar').innerHTML = Auth.sessionBarHTML();
    Auth.bindLogout();
    Auth.applyRoleUI();

    document.getElementById('user-search').addEventListener('input', function (e) {
      searchText = e.target.value;
      draw();
    });
    document.getElementById('role-filter').addEventListener('change', function (e) {
      roleFilter = e.target.value;
      draw();
    });
    document.getElementById('add-user').addEventListener('click', function () { openForm(null); });
    document.getElementById('detail-close').addEventListener('click', function () {
      document.getElementById('detail').classList.add('hidden');
    });

    /* L'agent peut voir, l'admin peut modifier : on cache le bouton si besoin */
    if (!Auth.can('create')) document.getElementById('add-user').classList.add('hidden');

    draw();
  }

  return { init: init };
})();

document.addEventListener('DOMContentLoaded', function () {
  UserController.init();
});
