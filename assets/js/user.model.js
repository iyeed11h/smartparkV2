/* ============================================================
   user.model.js — COUCHE MODEL (MVC)
   Données utilisateurs + opérations CRUD dans localStorage.
   ============================================================ */

const DEFAULT_USERS = [
  { id: 'U-01', name: 'Karim Trabelsi', email: 'user@smartpark.tn', password: 'user123', role: 'Conducteur', status: 'Active', created: '2026-01-10' },
  { id: 'U-02', name: 'Ines Gharbi', email: 'ines@smartpark.tn', password: 'ines123', role: 'Conducteur', status: 'Active', created: '2026-02-14' },
  { id: 'U-03', name: 'Sarra Ben Youssef', email: 'sarra@smartpark.tn', password: 'sarra123', role: 'Conducteur', status: 'Active', created: '2026-03-02' },
  { id: 'U-04', name: 'Mehdi Jlassi', email: 'agent@smartpark.tn', password: 'agent123', role: 'Agent', status: 'Active', created: '2026-04-18' },
  { id: 'U-05', name: 'Admin SmartPark', email: 'admin@smartpark.tn', password: 'admin123', role: 'Admin', status: 'Active', created: '2026-01-01' }
];

const UserModel = (function () {
  const KEY = 'users';

  function all() {
    const list = storeGet(KEY, DEFAULT_USERS);
    return Array.isArray(list) ? list : DEFAULT_USERS.slice();
  }

  function save(list) {
    storeSet(KEY, list);
    return list;
  }

  function find(id) {
    return all().find(function (u) { return u.id === id; }) || null;
  }

  function findByEmail(email) {
    return all().find(function (u) {
      return u.email.toLowerCase() === String(email).toLowerCase();
    }) || null;
  }

  function nextId() {
    const nums = all().map(function (u) { return parseInt(String(u.id).replace(/\D/g, ''), 10) || 0; });
    return 'U-' + String(Math.max.apply(null, nums.concat([0])) + 1).padStart(2, '0');
  }

  /* CREATE */
  function create(data) {
    const list = all();
    const user = {
      id: nextId(),
      name: data.name.trim(),
      email: data.email.trim().toLowerCase(),
      password: data.password,
      role: data.role,
      status: data.status || 'Active',
      created: '17 nov. 2026'
    };
    list.push(user);
    save(list);
    return user;
  }

  /* READ */
  function read(id) { return find(id); }

  /* UPDATE */
  function update(id, data) {
    const list = all().map(function (u) {
      if (u.id !== id) return u;
      return {
        id: u.id,
        name: data.name ? data.name.trim() : u.name,
        email: data.email ? data.email.trim().toLowerCase() : u.email,
        password: data.password || u.password,
        role: data.role || u.role,
        status: data.status || u.status,
        created: u.created
      };
    });
    save(list);
    return find(id);
  }

  /* DELETE */
  function remove(id) {
    save(all().filter(function (u) { return u.id !== id; }));
    return true;
  }

  /* Fonctions métier du module utilisateurs */
  function setRole(id, role) { return update(id, { role: role }); }
  function setStatus(id, status) { return update(id, { status: status }); }
  function toggleStatus(id) {
    const u = find(id);
    return u ? setStatus(id, u.status === 'Active' ? 'Inactive' : 'Active') : null;
  }
  function resetPassword(id, newPassword) { return update(id, { password: newPassword }); }

  /* Connexion (simulation : mot de passe en clair dans le navigateur) */
  function authenticate(email, password) {
    const u = findByEmail(email);
    if (!u || u.password !== password) return null;
    if (u.status !== 'Active') return null;
    return u;
  }

  return {
    all: all,
    read: read,
    create: create,
    update: update,
    remove: remove,
    setRole: setRole,
    setStatus: setStatus,
    toggleStatus: toggleStatus,
    resetPassword: resetPassword,
    authenticate: authenticate,
    findByEmail: findByEmail,
    DEFAULT_USERS: DEFAULT_USERS
  };
})();
