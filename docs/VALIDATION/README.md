# Validation finale — Semaine 13 · SmartPark

> **Source :** mail de IBN ELFEKIH Oumeima
> **Encadrant :** Amir YAZIDI
> **Principe :** validation **technique** + livrables **en anglais** + post **LinkedIn individuel** (1,5 pt)

## Les 4 obligations

| # | Obligation | Format | Qui | Où |
| :-: | --- | --- | --- | --- |
| 1 | Projet intégré sur **une seule machine** | Démo live | Équipe | Séance |
| 2 | Démo de groupe **10–15 min** | Oral + écran | Équipe | Séance |
| 3 | **Vidéo 3 min** + **affiche commerciale** | **Anglais** | Équipe | À envoyer au tuteur **avant** la séance |
| 4 | **Post LinkedIn** | **Anglais**, 100–300 mots | **Chaque étudiant** | LinkedIn + capture dans le rapport |

## Fichiers de ce dossier

| Fichier | Contenu |
| --- | --- |
| [`SmartPark_Poster_A3.pdf`](SmartPark_Poster_A3.pdf) | **l'affiche prête** — A3, 1 page, prête à envoyer au tuteur |
| [`POSTER_EN.html`](POSTER_EN.html) | source de l'affiche (modifiable) → *Imprimer* → PDF |
| [`dashboard.png`](dashboard.png) | capture du back office utilisée dans l'affiche |
| [`qr.png`](qr.png) | QR code du dépôt (public) |
| [`VIDEO_EN.md`](VIDEO_EN.md) | **la vidéo** : spécifications, découpage final, méthode de fabrication |
| [`SmartPark_Demo_Team.srt`](SmartPark_Demo_Team.srt) | sous-titres anglais (mêmes cues que la vidéo) |
| [`VIDEO_SCRIPT_3MIN_EN.md`](VIDEO_SCRIPT_3MIN_EN.md) | script minuté (180 s), voix off anglaise, plan de tournage |
| [`CHECKLIST_PR.md`](CHECKLIST_PR.md) | étapes pour que chaque membre merge sa branche **via Pull Request** |
| [`POST_LINKEDIN_EN.md`](POST_LINKEDIN_EN.md) | post prêt à publier + critères de notation (1,5 pt) |

> ⚠️ **Ne pas séparer `POSTER_EN.html`, `dashboard.png` et `qr.png`** : l'affiche
> a besoin des deux images pour s'imprimer correctement.

## Plan de la semaine

| Jour | Action | Responsable |
| :-: | --- | --- |
| J1 | Chaque membre ouvre sa **PR** → `main` (badge 🟣 Merged) | Tous |
| J1–J2 | Test d'intégration sur **une machine** : `database.sql`, 3 comptes, 14 pages admin | Iyeed |
| J2 | Tournage de la **vidéo 3 min** (script) | 2 personnes |
| J3 | **Affiche** exportée en PDF/PNG | 1 personne |
| J3–J4 | **Posts LinkedIn** individuels + captures | Tous |
| J5 | Envoi **vidéo + affiche** au tuteur | Iyeed |
| Séance | Démo 10–15 min, chacun explique son module | Tous |

## Checklist technique avant la séance

- [ ] XAMPP démarré (Apache + MySQL), base `smartpark` importée
- [ ] `admin@smartpark.tn / admin123`, `agent@smartpark.tn / agent123`, `user@smartpark.tn / user123`
- [ ] Les 6 modules accessibles : parking, réservation, services, abonnement, véhicules, avis
- [ ] Back office admin : 14 pages en HTTP 200
- [ ] Thème clair / sombre OK
- [ ] Aucun `Fatal error` / `Warning` affiché
- [ ] Historique Git : PR mergées visibles sur `/branches`
- [ ] Vidéo + affiche prêtes **en anglais**

## Rappels du mail

- **Tout en anglais** : vidéo, affiche, post.
- **Un post par étudiant** (pas un post d'équipe) ; même contenu de base, intro personnelle.
- **Aucune réclamation sans historique Git** → commits + PR au nom de chacun.
- Les livrables comptent pour la **présélection au Bal des Projets**.
