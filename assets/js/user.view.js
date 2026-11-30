/* ============================================================
   user.view.js — COUCHE VIEW (MVC)
   Elle ne fait que dessiner le HTML. Aucune logique métier ici.
   ============================================================ */

const UserView = (function () {

  function badge(user) {
    const roleTone = user.role === 'Admin' ? 'violet' : user.role === 'Agent' ? 'lime' : 'blue';
    const statusTone = user.status === 'Active' ? 'mint' : 'red';
    return '<span class="badge ' + roleTone + '">' + esc(user.role) + '</span>' +
      '<span class="badge ' + statusTone + '">' + esc(user.status) + '</span>';
  }

  function table(users, canEdit, canDelete, canRole, canStatus, canReset) {
    if (!users.length) {
      return '<div class="card text-center muted">Aucun utilisateur trouvé.</div>';
    }
    return '<div class="table-wrap"><table>' +
      '<thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Créé le</th><th>Actions</th></tr></thead><tbody>' +
      users.map(function (u) {
        let actions = '<button class="btn ghost sm" data-view="' + u.id + '">👁 Voir</button>';
        if (canEdit) actions += '<button class="btn outline sm" data-edit="' + u.id + '">✎ Modifier</button>';
        if (canStatus) actions += '<button class="btn ghost sm" data-toggle="' + u.id + '">' +
          (u.status === 'Active' ? 'Désactiver' : 'Activer') + '</button>';
        if (canReset) actions += '<button class="btn ghost sm" data-reset="' + u.id + '">↻ Mot de passe</button>';
        if (canDelete) actions += '<button class="btn danger sm" data-delete="' + u.id + '">Supprimer</button>';
        return '<tr>' +
          '<td><strong>' + esc(u.name) + '</strong><br><span class="tiny muted">' + esc(u.id) + '</span></td>' +
          '<td class="muted">' + esc(u.email) + '</td>' +
          '<td>' + badge(u) + '</td>' +
          '<td class="tiny muted">' + esc(u.created) + '</td>' +
          '<td><div class="flex gap8 wrap">' + actions + '</div></td>' +
        '</tr>';
      }).join('') +
      '</tbody></table></div>';
  }

  function form(user) {
    const isEdit = !!user;
    return '<h3>' + (isEdit ? 'Modifier l’utilisateur' : 'Nouvel utilisateur') + '</h3>' +
      '<div class="divider"></div>' +
      '<div class="grid g2 gap16">' +
        '<div class="field"><label>Nom complet</label>' +
          '<input class="input" id="u-name" data-rule="required name" value="' + (user ? esc(user.name) : '') + '"></div>' +
        '<div class="field"><label>E-mail</label>' +
          '<input class="input" id="u-email" type="email" data-rule="required email" value="' + (user ? esc(user.email) : '') + '"></div>' +
        '<div class="field"><label>Rôle</label>' +
          '<select class="input" id="u-role" data-rule="required role">' +
            ['Admin', 'Agent', 'Conducteur'].map(function (r) {
              return '<option' + (user && user.role === r ? ' selected' : '') + '>' + r + '</option>';
            }).join('') +
          '</select></div>' +
        '<div class="field"><label>Statut</label>' +
          '<select class="input" id="u-status">' +
            ['Active', 'Inactive'].map(function (s) {
              return '<option' + (user && user.status === s ? ' selected' : '') + '>' + s + '</option>';
            }).join('') +
          '</select></div>' +
        '<div class="field" style="grid-column:1/-1"><label>' +
          (isEdit ? 'Nouveau mot de passe (laisser vide pour garder)' : 'Mot de passe') + '</label>' +
          '<input class="input" id="u-password" type="password" data-rule="' + (isEdit ? '' : 'required password') + '"></div>' +
      '</div>' +
      '<div class="flex gap8 mt24">' +
        '<button class="btn" id="u-save">' + (isEdit ? 'Enregistrer' : 'Créer l’utilisateur') + '</button>' +
        '<button class="btn outline" id="u-cancel">Annuler</button>' +
      '</div>';
  }

  function stats(users) {
    function count(role) { return users.filter(function (u) { return u.role === role; }).length; }
    return [
      ['Total utilisateurs', users.length, '#38e8d0'],
      ['Admins', count('Admin'), '#8b7cff'],
      ['Agents', count('Agent'), '#c6f24e'],
      ['Conducteurs', count('Conducteur'), '#4da3ff']
    ].map(function (s) {
      return '<div class="card reveal"><span class="badge">' + s[0] + '</span>' +
        '<div class="price mt16" style="color:' + s[2] + '">' + s[1] + '</div></div>';
    }).join('');
  }

  function detail(user) {
    return '<h3>' + esc(user.name) + '</h3>' +
      '<p class="muted small mt8">' + esc(user.email) + '</p>' +
      '<div class="divider"></div>' +
      '<div class="flex between small mb8"><span class="muted">Identifiant</span><strong>' + esc(user.id) + '</strong></div>' +
      '<div class="flex between small mb8"><span class="muted">Rôle</span>' + esc(user.role) + '</div>' +
      '<div class="flex between small mb8"><span class="muted">Statut</span>' + esc(user.status) + '</div>' +
      '<div class="flex between small mb8"><span class="muted">Créé le</span>' + esc(user.created) + '</div>';
  }

  return {
    badge: badge,
    table: table,
    form: form,
    stats: stats,
    detail: detail
  };
})();
