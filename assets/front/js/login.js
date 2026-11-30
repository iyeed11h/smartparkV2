/* ============================================================
   login.js — formulaire de connexion + création de session
   ============================================================ */

function message(text, ok) {
  const box = document.getElementById('msg');
  box.textContent = text;
  box.className = 'badge ' + (ok ? 'mint' : 'red') + ' mb16';
  box.classList.remove('hidden');
}

function fillDemo(email, pass) {
  document.getElementById('email').value = email;
  document.getElementById('password').value = pass;
}

document.querySelectorAll('.demo').forEach(function (b) {
  b.addEventListener('click', function () {
    fillDemo(b.getAttribute('data-email'), b.getAttribute('data-pass'));
  });
});

document.getElementById('login-form').addEventListener('submit', function (e) {
  e.preventDefault();
  if (!Validation.validateForm(this)) return;

  const result = Auth.login(
    document.getElementById('email').value,
    document.getElementById('password').value
  );

  if (!result.ok) {
    message(result.message, false);
    return;
  }

  message('Connexion réussie. Redirection…', true);
  const next = query('next');
  const redir = next ? decodeURIComponent(next) : '';
  const target = redir.indexOf('index.php?page=legacy/') === 0
    ? redir
    : (result.user.role === 'Conducteur' ? 'index.php?page=legacy/index' : 'index.php?page=legacy/users');
  setTimeout(function () { window.location.href = target; }, 500);
});

/* Si déjà connecté, on affiche un petit rappel */
if (Auth.current()) {
  message('Vous êtes déjà connecté en tant que ' + Auth.current().role + '.', true);
}
