/* ============================================================
   auth.js — sessions, rôles et contrôle d'accès
   Simulation côté navigateur (localStorage).
   Dans un vrai projet : sessions PHP + mots de passe hachés.
   ============================================================ */

const Auth = (function () {
  const KEY = 'session';

  /* Matrice d'autorisation : qui peut faire quoi */
  const PERMISSIONS = {
    Admin: ['view', 'create', 'edit', 'delete', 'changeRole', 'toggleStatus', 'resetPassword', 'accessUsers', 'accessAdmin'],
    Agent: ['view'],
    Conducteur: []
  };

  function current() {
    return storeGet(KEY, null);
  }

  function login(email, password) {
    const user = UserModel.authenticate(email, password);
    if (!user) {
      return { ok: false, message: 'E-mail, mot de passe incorrect ou compte désactivé.' };
    }
    const session = {
      id: user.id,
      name: user.name,
      email: user.email,
      role: user.role
    };
    storeSet(KEY, session);
    return { ok: true, user: session };
  }

  function logout() {
    localStorage.removeItem('smartpark:session');
  }

  function hasRole() {
    const s = current();
    if (!s) return false;
    return Array.prototype.slice.call(arguments).indexOf(s.role) !== -1;
  }

  function can(action) {
    const s = current();
    if (!s) return false;
    return (PERMISSIONS[s.role] || []).indexOf(action) !== -1;
  }

  /* Redirection si l'utilisateur n'a pas le bon rôle */
  function guard(roles, redirect) {
    const allowed = !roles || hasRole.apply(null, roles);
    if (!current() || !allowed) {
      const next = encodeURIComponent(window.location.pathname.split('/').pop() + window.location.search);
      window.location.href = (redirect || 'index.php?page=legacy/login') + '&next=' + next;
      return false;
    }
    return true;
  }

  /* Cache les éléments data-roles="Admin Agent" selon le rôle */
  function applyRoleUI() {
    document.querySelectorAll('[data-roles]').forEach(function (el) {
      const roles = el.getAttribute('data-roles').split(/\s+/);
      el.classList.toggle('hidden', !hasRole.apply(null, roles));
    });
  }

  function sessionBarHTML() {
    const s = current();
    if (!s) {
      return '<a class="btn sm" href="index.php?page=legacy/login">Se connecter</a>';
    }
    const tone = s.role === 'Admin' ? 'violet' : s.role === 'Agent' ? 'lime' : 'mint';
    return '<span class="badge ' + tone + '">' + esc(s.role) + '</span>' +
      '<span class="muted small">' + esc(s.name) + '</span>' +
      '<button class="btn outline sm" id="logout-btn">Déconnexion</button>';
  }

  function bindLogout() {
    const btn = document.getElementById('logout-btn');
    if (btn) {
      btn.addEventListener('click', function () {
        logout();
        toast('Session fermée.');
        window.location.href = 'index.php?page=legacy/index';
      });
    }
  }

  return {
    current: current,
    login: login,
    logout: logout,
    hasRole: hasRole,
    can: can,
    guard: guard,
    applyRoleUI: applyRoleUI,
    sessionBarHTML: sessionBarHTML,
    bindLogout: bindLogout,
    PERMISSIONS: PERMISSIONS
  };
})();
