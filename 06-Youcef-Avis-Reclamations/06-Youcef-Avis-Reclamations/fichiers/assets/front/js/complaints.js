/* ============================================================
   complaints.js — avis et réclamations
   ============================================================ */

let rating = 5;

document.getElementById('parking').innerHTML = PARKINGS.map(function (p) {
  return '<option>' + p.short + '</option>';
}).join('');

function allComplaints() {
  return storeGet('complaints', COMPLAINTS_SEED);
}

function draw() {
  document.getElementById('list').innerHTML = allComplaints().map(function (c) {
    const tone = c.status === 'Résolu' ? 'mint' : c.status === 'À traiter' ? 'red' : 'orange';
    return '<div class="hist-row reveal" style="display:flex;justify-content:space-between;gap:16px;padding:16px 0;border-bottom:1px solid var(--line);flex-wrap:wrap">' +
      '<div class="flex gap12"><div class="panel" style="width:40px;height:40px;display:grid;place-items:center">💬</div>' +
      '<div><strong style="font-size:13px">' + c.subject + '</strong><p class="tiny muted mt8">' + c.id + ' · ' + c.parking + ' · ' + c.date + ' · Priorité ' + c.priority + '</p></div></div>' +
      '<span class="badge ' + tone + '">' + c.status + '</span></div>';
  }).join('');
  setupReveal();
}

/* les étoiles : on change la note au clic */
function paintStars() {
  let html = '';
  for (let i = 1; i <= 5; i += 1) html += '<span data-star="' + i + '" style="color:' + (i <= rating ? 'var(--lime)' : 'var(--muted)') + '">★</span>';
  document.getElementById('stars').innerHTML = html;
  document.querySelectorAll('#stars [data-star]').forEach(function (s) {
    s.addEventListener('click', function () { rating = Number(s.getAttribute('data-star')); paintStars(); });
  });
}
paintStars();

document.getElementById('send').addEventListener('click', function () {
  const subject = document.getElementById('subject').value.trim();
  const message = document.getElementById('message').value.trim();
  if (!subject || !message) { toast('Remplissez le sujet et le message.'); return; }
  const list = allComplaints();
  list.unshift({
    id: 'RC-' + (32 + list.length),
    subject: subject,
    parking: document.getElementById('parking').value,
    date: '17 nov. 2026',
    status: 'À traiter',
    priority: 'Moyenne'
  });
  storeSet('complaints', list);
  document.getElementById('subject').value = '';
  document.getElementById('message').value = '';
  toast('Votre avis a été envoyé. Merci !');
  draw();
});

draw();
