<?php
/* Page d'accueil du front office.
   Les variables ci-dessous évitent de répéter les mêmes tests dans le HTML. */
$isLoggedIn = is_logged_in();
$isAdmin    = has_role(array('Admin'));

$accountUrl   = url($isLoggedIn ? 'user-space' : 'login');
$accountLabel = $isLoggedIn ? 'Mon espace' : 'Se connecter';
$familyUrl    = url($isLoggedIn ? 'family' : 'login');
$teamUrl      = url($isAdmin ? 'admin' : 'admin/login');
?>
<?= flash_html() ?>

<!-- ============================================================
     Hero : message principal + parking 3D
     ============================================================ -->
<section class="hero">
  <div class="container hero-inner">
    <div class="hero-copy reveal">
      <div class="eyebrow">Parking intelligent · Tunis</div>
      <h1 class="mt16">Trouvez, réservez<br><span class="grad">et payez</span><br>votre place en ligne.</h1>
      <p class="desc">SmartPark, c'est la fin des tours en rond en ville. Vous voyez les places libres en direct, vous réservez en quelques clics et vous accédez au parking sans attendre.</p>

      <div class="flex gap12 wrap mt32">
        <a class="btn lg" href="#cest-quoi">Découvrir SmartPark</a>
        <a class="btn outline lg" href="<?= $accountUrl ?>"><?= $accountLabel ?> →</a>
      </div>

      <div class="trust mt32">
        <div><b data-count="6">6</b> parkings connectés</div>
        <div><b data-count="750">750</b> places suivies en direct</div>
        <div><b>24/7</b> disponibilité</div>
      </div>
    </div>

    <!-- Parking 3D en CSS pur : trois niveaux et voitures animées. -->
    <div class="scene reveal">
      <div class="scene-glow" aria-hidden="true"></div>

      <div class="tower-orbit" aria-hidden="true">
        <div class="tower">
          <div class="slab s1">
            <span class="slot" style="left:18px;top:26px"></span>
            <span class="slot" style="left:64px;top:26px"></span>
            <span class="slot" style="left:156px;top:74px"></span>
            <span class="slot" style="left:202px;top:120px"></span>
            <span class="car moving" style="left:18px;top:26px;color:var(--mint)"></span>
          </div>
          <div class="slab s2">
            <span class="slot" style="left:64px;top:18px"></span>
            <span class="slot" style="left:110px;top:64px"></span>
            <span class="slot" style="left:200px;top:64px"></span>
            <span class="slot" style="left:18px;top:156px"></span>
            <span class="car moving delay" style="left:110px;top:64px;color:var(--violet)"></span>
          </div>
          <div class="slab s3">
            <span class="slot" style="left:24px;top:110px"></span>
            <span class="slot" style="left:70px;top:156px"></span>
            <span class="slot" style="left:160px;top:156px"></span>
            <span class="slot" style="left:206px;top:24px"></span>
            <span class="car moving" style="left:24px;top:110px;color:var(--orange)"></span>
          </div>
        </div>
      </div>

      <div class="float-card a">
        <span class="muted tiny"><i class="live-dot"></i> DISPONIBLE</span>
        <b style="color:var(--mint)">42 places</b>
        <span class="muted">au centre-ville</span>
      </div>
      <div class="float-card b">
        <span class="muted tiny">⚡ RÉSERVATION</span>
        <b style="color:var(--lime)">3 min</b>
        <span class="muted">pour trouver une place</span>
      </div>

      <div class="scene-notes">
        <span><b>🟢 Données en direct</b><small>voyez une place avant d’arriver</small></span>
        <span><b>📱 Tout en ligne</b><small>réservation et paiement sans borne</small></span>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     01 · C'est quoi SmartPark ?
     ============================================================ -->
<section class="section container" id="cest-quoi">
  <div class="section-head reveal">
    <div class="eyebrow">01 · C’est quoi SmartPark ?</div>
    <h2>Une application qui gère votre place, de A à Z.</h2>
    <p class="muted">SmartPark connecte les conducteurs aux parkings de Tunis. En une seule interface : vous trouvez une place disponible, vous la réservez, vous payez et vous accédez au parking. Côté exploitant, les agents et les administrateurs suivent et gèrent l’ensemble.</p>
  </div>

  <div class="bento">
    <div class="card reveal">
      <span class="badge mint">01</span>
      <h3 class="mt16">🔎 Voir les places libres</h3>
      <p class="muted mt8">Disponibilité mise à jour en direct pour chaque parking, avec le tarif et la distance.</p>
    </div>
    <div class="card reveal">
      <span class="badge violet">02</span>
      <h3 class="mt16">📅 Réserver en avance</h3>
      <p class="muted mt8">Choisissez la date, l’heure et la durée. Votre place vous attend à l’arrivée.</p>
    </div>
    <div class="card reveal">
      <span class="badge lime">03</span>
      <h3 class="mt16">💳 Payer en ligne</h3>
      <p class="muted mt8">Règlement sécurisé à la réservation, avec historique dans votre espace.</p>
    </div>
    <div class="card reveal">
      <span class="badge orange">04</span>
      <h3 class="mt16">🛡️ Entrer sans attendre</h3>
      <p class="muted mt8">Accès contrôlé par role et QR code : plus de file d’attente au portail.</p>
    </div>
  </div>

  <div class="impact-grid mt24 reveal">
    <div class="card impact-card">
      <span class="badge mint">Temps gagné</span>
      <div class="price mt16">18 → 3 min</div>
      <p class="muted small mt8">recherche de place réduite à moins de 3 minutes</p>
    </div>
    <div class="card impact-card">
      <span class="badge lime">Ville plus propre</span>
      <div class="price mt16">42 %</div>
      <p class="muted small mt8">d’émissions CO₂ en moins grâce aux réservations</p>
    </div>
  </div>
</section>

<!-- ============================================================
     02 · Comment ça marche ?
     ============================================================ -->
<section class="section section-alt" id="comment-ca-marche">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">02 · Comment ça marche ?</div>
      <h2>Quatre étapes, une seule application.</h2>
      <p class="muted">Simple pour le conducteur, pratique pour les équipes sur place.</p>
    </div>

    <div class="step-grid four">
      <div class="card step-card reveal">
        <span class="step-num">01</span>
        <h3>Chercher</h3>
        <p class="muted">Indiquez votre destination et votre heure d’arrivée.</p>
      </div>
      <div class="card step-card reveal">
        <span class="step-num">02</span>
        <h3>Réserver</h3>
        <p class="muted">Choisissez la place disponible qui vous convient.</p>
      </div>
      <div class="card step-card reveal">
        <span class="step-num">03</span>
        <h3>Payer</h3>
        <p class="muted">Réglez en ligne et recevez votre confirmation.</p>
      </div>
      <div class="card step-card reveal">
        <span class="step-num">04</span>
        <h3>Accéder</h3>
        <p class="muted">Présentez votre QR code au portail et garez-vous.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     03 · Pour qui ?
     Les liens et les cartes dépendent du rôle de l'utilisateur.
     ============================================================ -->
<section class="section container" id="pour-qui">
  <div class="section-head reveal">
    <div class="eyebrow">03 · Pour qui ?</div>
    <h2>Un espace adapté à chaque rôle.</h2>
    <p class="muted">Chaque utilisateur voit uniquement les outils qui le concernent.</p>
  </div>

  <div class="space-grid">
    <a class="card space-card reveal" href="<?= $accountUrl ?>">
      <div class="space-top"><span class="badge mint">Conducteur</span><span class="space-ico">🚗</span></div>
      <h3>Votre espace personnel</h3>
      <p class="muted">Réservations, historique, profil et fiches famille. Tout ce qu’il faut pour garer sans chercher.</p>
      <div class="space-list"><span>✓ Réserver une place</span><span>✓ Suivre ses réservations</span><span>✓ Fiches famille & QR code</span></div>
      <span class="space-cta">Ouvrir mon espace →</span>
    </a>

    <a class="card space-card reveal" href="<?= $familyUrl ?>">
      <div class="space-top"><span class="badge violet">Familles</span><span class="space-ico">♧</span></div>
      <h3>Les fiches famille</h3>
      <p class="muted">Regroupez les membres, partagez une carte publique et retrouvez tout le monde au même endroit.</p>
      <div class="space-list"><span>✓ CRUD fiche famille</span><span>✓ Membres & QR code</span><span>✓ Lien public par jeton</span></div>
      <span class="space-cta">Gérer les familles →</span>
    </a>

    <?php if (!$isLoggedIn || $isAdmin): ?>
      <!-- Visiteur ou administrateur : accès au back office. -->
      <a class="card space-card reveal" href="<?= $teamUrl ?>">
        <div class="space-top"><span class="badge orange">Équipe</span><span class="space-ico">⚙︎</span></div>
        <h3>Agents & administrateurs</h3>
        <p class="muted">Suivi des accès, gestion des utilisateurs et des rôles, tableau de bord et statistiques.</p>
        <div class="space-list"><span>✓ Contrôle d’accès</span><span>✓ CRUD utilisateurs</span><span>✓ Tableau de bord</span></div>
        <span class="space-cta">Ouvrir le back office →</span>
      </a>
    <?php else: ?>
      <!-- Conducteur connecté : aucun outil d'administration visible. -->
      <a class="card space-card reveal" href="<?= url('profile') ?>">
        <div class="space-top"><span class="badge orange">Votre compte</span><span class="space-ico">👤</span></div>
        <h3>Mon profil</h3>
        <p class="muted">Consultez vos informations et votre rôle. Les outils de l’équipe ne sont pas accessibles.</p>
        <div class="space-list"><span>✓ Identité</span><span>✓ Rôle assigné</span><span>✓ Session active</span></div>
        <span class="space-cta">Voir mon profil →</span>
      </a>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================
     Appel à l'action final
     ============================================================ -->
<section class="container mb80" id="demarrer">
  <div class="card cta-band reveal">
    <div>
      <div class="eyebrow">Votre place vous attend</div>
      <h2 class="mt16">Prêt à garer sans chercher ?</h2>
      <p class="muted mt8">Connectez-vous pour découvrir votre espace, ou créez un compte en quelques secondes.</p>
    </div>
    <div class="flex gap12 wrap">
      <a class="btn lg" href="<?= $accountUrl ?>"><?= $accountLabel ?> →</a>
      <?php if (!$isLoggedIn): ?>
        <a class="btn outline lg" href="<?= url('register') ?>">Créer un compte</a>
      <?php endif; ?>
    </div>
  </div>
</section>
