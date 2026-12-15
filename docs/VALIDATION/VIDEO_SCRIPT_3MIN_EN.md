# Video demo — 3 minutes (English)

> **Livrable n°1** : vidéo de démonstration du projet intégré, **en anglais**,
> à envoyer au tuteur **avant** la séance de validation.
> Durée cible : **2 min 45 → 3 min 00** — ni plus, ni moins.

| Élément | Valeur imposée |
| --- | --- |
| Durée | 2:45 → 3:00 |
| Format | MP4 (H.264), **1920 × 1080**, 25 ou 30 i/s |
| Audio | **voix off en anglais**, musique très basse (facultatif) |
| Sous-titres | **anglais** (incrustés ou `.srt` joint) |
| Langue | **100 % anglais** (aucun texte français à l'écran) |
| Nom du fichier | `SmartPark_Demo_Team.mp4` |
| Envoi | au tuteur, avant la séance (lien WeTransfer / Drive / YouTube non listé) |

---

## 1. À préparer avant d'enregistrer

- [ ] XAMPP démarré : **Apache + MySQL**, base `smartpark` importée (`database.sql`)
- [ ] 3 comptes prêts : `admin@smartpark.tn / admin123`, `agent@smartpark.tn / agent123`, `user@smartpark.tn / user123`
- [ ] Quelques données de démo (1 réservation, 1 abonnement, 1 véhicule, 1 réclamation)
- [ ] Navigateur : fenêtre **1920 × 1080**, zoom **100 %**, barre de favoris **masquée**, mode **clair** (plus lisible en vidéo)
- [ ] Notifications Windows coupées, onglets perso fermés
- [ ] **Une répétition complète** avant l'enregistrement (chronomètre en main)

> Astuce : enregistre chaque bloc **séparément** (5 fichiers), puis assemble.
> Une erreur = on refait 15 s, pas 3 minutes.

---

## 2. Découpage (6 blocs)

| Temps | Bloc | À l'écran |
| --- | --- | --- |
| 0:00 – 0:15 | Problème | affiche / photo de parking plein + titre |
| 0:15 – 0:35 | Solution | page d'accueil SmartPark |
| 0:35 – 1:45 | Démo parcours conducteur | recherche → réservation → paiement → ticket |
| 1:45 – 2:30 | **Mon module** | mon module + son back office |
| 2:30 – 2:50 | Intégration & architecture | schéma MVC / base / rôles |
| 2:50 – 3:00 | Conclusion | écran final + nom de l'équipe |

---

## 3. Script complet (à lire / enregistrer)

> Débit normal ≈ **135 mots par minute**. Ne pas accélérer : le validateur doit
> comprendre sans efforts. Les pauses sont indiquées par `…`.

**[0:00 — Problème]**

> In Tunis, finding a parking spot can easily waste half an hour of your day.
> Drivers circle the block, queues build up at the entrance, and payments are
> still mostly cash. … For the operators, everything is managed on paper.

**[0:15 — Solution]**

> SmartPark solves both sides of the problem with a single web platform.
> Drivers find a spot, book it, pay online and manage their vehicles,
> subscriptions and services. … Administrators run the whole operation from
> one back office.

**[0:35 — Démo conducteur]**

> Let's sign in as a driver. … Here is my user space: every service of the
> platform in one place. I search for a parking, I can see the available spots,
> the price per hour, and the opening hours. … I choose my slot, I confirm,
> and I pay online. … The reservation is created, and a parking ticket is
> generated automatically. … I can also open a subscription, register my
> vehicle and its documents, or send a complaint — everything is linked to my
> account.

**[1:45 — Mon module]**

> Now, the part I personally built: the Services module.
> On the front office, a driver can browse the catalogue, pick a service and
> book it for a date and a time.
> On the back office, the administrator creates, edits and deletes services,
> and follows every reservation.
> Each record is validated twice: in the browser, and again on the server.
> Access is restricted by role — a driver can never reach the admin pages.

**[2:30 — Intégration & architecture]**

> Six modules, one application. A shared MVC kernel, one MySQL schema with
> fourteen tables, PDO prepared statements, CSRF protection on every form and
> role-based access control. … And if MySQL is not available, the platform
> switches to a JSON fallback, so the demo always works.

**[2:50 — Conclusion]**

> SmartPark: park smarter, not harder. … Thank you for watching.

**Total : ≈ 300 mots → 2 min 50 s à débit normal.** ✅

---

## 4. Liste des plans (shot list)

| # | Plan | Action précise |
| --- | --- | --- |
| 1 | Titre | diapositive « SmartPark — Integrated Project » |
| 2 | Accueil | `http://localhost/smartpark/` |
| 3 | Connexion | `?page=login` → `user@smartpark.tn` |
| 4 | Espace conducteur | `?page=user-space` (survoler les cartes) |
| 5 | Recherche | module Parking : liste des places disponibles |
| 6 | Réservation | choisir une place + une date → confirmer |
| 7 | Paiement | montant + validation → **ticket généré** |
| 8 | Mon module (front) | `?page=<mon-module>/manage` |
| 9 | Mon module (back) | `?page=admin/<mon-module>` → création / modification |
| 10 | Preuve validation | soumettre un formulaire vide → messages d'erreur |
| 11 | Rôles | ouvrir une page admin avec le compte conducteur → **refus** |
| 12 | Schéma | diapositive architecture (MVC → PDO → MySQL / JSON) |
| 13 | Fin | nom de l'équipe + dépôt GitHub |

---

## 5. Variante individuelle (recommandée)

La vidéo d'équipe montre **tous** les modules. Pour le post LinkedIn, chacun peut
aussi produire **sa** version courte :

- garder blocs **1, 2, 6** ;
- remplacer le bloc 3 par **son** parcours ;
- garder **son** bloc 4 (2:30 → 1:30 environ).

→ 5 vidéos individuelles + 1 vidéo d'équipe = preuve visuelle de la contribution
de chacun.

---

## 6. Montage

1. **CapCut / DaVinci Resolve / Clipchamp** (gratuits) : importer les 5 blocs.
2. Couper les hésitations, garder les transitions simples (aucun effet « kitsch »).
3. Ajouter les **sous-titres anglais** (générés puis **corrigés à la main**).
4. Musique instrumentale, volume **≤ 15 %**, voix toujours dominante.
5. Exporter : **MP4 / H.264 / 1080p / 8–12 Mbps**.
6. Vérifier : durée ≤ 3:00, aucun mot français, nom de fichier correct.

---

## 7. Checklist finale

- [ ] Durée entre 2:45 et 3:00
- [ ] Voix off **anglaise**, audible, sans bruit de fond
- [ ] Sous-titres anglais
- [ ] Aucun message d'erreur PHP / warning à l'écran
- [ ] Aucune donnée personnelle (e-mails réels, mots de passe visibles)
- [ ] Le **module du narrateur** est bien montré, front **et** back office
- [ ] Nom de l'équipe + dépôt GitHub visibles à la fin
- [ ] Fichier envoyé au tuteur **avant** la séance
