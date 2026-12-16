# Video deliverable — `SmartPark_Demo_Team.mp4`

> **Livrable n°1** : la vidéo de démonstration du projet intégré, **100 % en anglais**,
> à envoyer au tuteur **avant** la séance de validation.

| Élément | Valeur |
| --- | --- |
| Fichier | `SmartPark_Demo_Team.mp4` |
| Durée | **2 min 53 s** (dans la fourchette 2:45 → 3:00) |
| Format | MP4 · H.264 (High) · **1920 × 1080** · 30 i/s · AAC 192 kb/s |
| Langue | **anglais** : voix off + sous-titres incrustés |
| Sous-titres | incrustés **et** fichier `SmartPark_Demo_Team.srt` (même découpage) |
| Taille | ~50 Mo — à envoyer par WeTransfer / Drive / YouTube non listé |
| Musique | nappe instrumentale douce, < 10 % du mix (voix toujours dominante) |

## Découpage final — 6 séquences, 20 plans

| # | Séquence | Plans | Contenu |
| :-: | --- | :-: | --- |
| 01 | The problem | 2 | titre + chiffres : 30 min perdues, 100 % papier, 0 visibilité |
| 02 | SmartPark | 1 | accueil + back office côte à côte — « two sides, one platform » |
| 03 | Driver journey | 8 | connexion → espace → recherche → réservation → ticket QR → abonnement (vérifié en back office) → réclamation suivie en back office |
| 04 | Services module | 6 | catalogue front → CRUD back office → réservations suivies → **double validation** (navigateur puis serveur) → accès refusé |
| 05 | Architecture | 2 | schéma MVC → PDO → MySQL, puis bascule JSON |
| 06 | Conclusion | 1 | carte finale + QR code du dépôt + encadrant |

### Plan par plan

| t | Plan | Écran |
| :-: | --- | --- |
| 0:00 | titre | diapo « SmartPark — Intelligent parking for Tunis » |
| 0:13 | le problème | diapo chiffres (30 min, 100 % papier, 0 visibilité) |
| 0:22 | deux faces | accueil conducteur + back office côte à côte |
| 0:37 | connexion | formulaire de connexion (comptes de démonstration) |
| 0:40 | espace personnel | tableau de bord conducteur |
| 0:48 | recherche | parkings disponibles : adresse, horaires, prix, places libres |
| 0:57 | réservation | formulaire : parking, place, date, créneau, paiement |
| 1:03 | ticket | « Mes réservations » + billets QR générés |
| 1:12 | abonnement | formules d'abonnement mensuel |
| 1:20 | vérification | back office : abonnements (l'agent valide les documents) |
| 1:27 | réclamation | back office : réclamations, priorité et statut |
| 1:33 | catalogue | front office Services : lavage, recharge, entretien |
| 1:46 | back office | CRUD services, règles de validation affichées |
| 1:56 | réservations | back office : toutes les réservations de services |
| 2:04 | validation navigateur | champ obligatoire signalé côté client |
| 2:10 | validation serveur | bannière « Erreurs de validation » renvoyée par PHP |
| 2:15 | contrôle d'accès | conducteur renvoyé hors d'une page admin |
| 2:24 | architecture | MVC partagé, PDO, MySQL, 14 tables |
| 2:37 | repli JSON | bascule automatique si MySQL est indisponible |
| 2:45 | fin | QR code du dépôt + « Supervisor · Amir YAZIDI » |

## Ce que la vidéo prouve (grille de validation)

- [x] **Parcours complet** : recherche → réservation → ticket QR → paiement
- [x] **Module personnel** montré **en front office et en back office**
- [x] **Double validation** : erreur navigateur (plan 15) **puis** erreur serveur (plan 16)
- [x] **Contrôle d'accès par rôle** : un conducteur ne peut pas ouvrir une page admin
- [x] **Architecture** : MVC partagé, 14 tables, PDO préparé, CSRF, repli JSON
- [x] **Dépôt public** accessible via le QR code final

## Comment la vidéo a été fabriquée (reproductible)

Tout est scripté dans `C:\Users\iyeed\Documents\smartpark-video\` :

| Fichier | Rôle |
| --- | --- |
| `capture.ps1` / `capture-guest.ps1` | captures d'écran réelles via Edge headless + CDP (1920 × 1080 @2x) |
| `tts.py` | voix off anglaise (`en-US-AndrewMultilingualNeural`, −8 %) + minutage des phrases |
| `build.py` | habillage, Ken Burns, fondus, sous-titres ASS, mixage, encodage |
| `slides/*.html` | diapositives titre / problème / architecture / fin (1920 × 1080) |

> Les captures sont de **vraies pages** de l'application (PHP 8 + MySQL), pas des maquettes.

## Envoi

1. Envoyer `SmartPark_Demo_Team.mp4` (+ `SmartPark_Demo_Team.srt`) au tuteur.
2. Mettre le lien (WeTransfer / Drive) dans le mail **avant** la séance.
3. Garder le fichier sur la clé USB de démo, en secours.
