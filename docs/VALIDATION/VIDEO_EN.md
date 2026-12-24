# Video deliverable — `SmartPark_Demo_Team.mp4`

> **Livrable n°1** : la vidéo de démonstration du projet intégré, **100 % en anglais**,
> à envoyer au tuteur **avant** la séance de validation.

| Élément | Valeur |
| --- | --- |
| Fichier | `SmartPark_Demo_Team.mp4` |
| Durée | **2 min 59 s** (dans la fourchette 2:45 → 3:00) |
| Format | MP4 · H.264 (High) · **1920 × 1080** · 30 i/s · AAC 192 kb/s |
| Langue | **anglais** : voix off (**« we / the team »**, jamais « I ») + sous-titres incrustés |
| Sous-titres | incrustés **et** fichier `SmartPark_Demo_Team.srt` (même découpage, 59 cues) |
| Taille | ~36 Mo — à envoyer par WeTransfer / Drive / YouTube non listé |
| Musique | nappe instrumentale douce, < 10 % du mix (voix toujours dominante) |

## Découpage final — 6 séquences, 19 scènes (exécution réelle à l'écran)

Les scènes 04 à 16 sont de **vraies sessions navigateur enregistrées en vidéo**
(Playwright + Edge, 1920 × 1080) : on voit le curseur se déplacer, cliquer, taper
les identifiants et les formulaires, soumettre, et l'application répondre.

| # | Séquence | Scènes | Contenu |
| :-: | --- | :-: | --- |
| 01 | The problem | s01–s02 | titre + chiffres : 30 min perdues, 100 % papier, 0 visibilité |
| 02 | The platform | s03 | accueil conducteur + back office côte à côte — « two sides, one platform » |
| 03 | Driver journey | s04–s07 | connexion → recherche parkings → réservation (plan 2D, place, créneau, total) → paiement → ticket QR `SP-4XPH7Z` |
| 04 | Services | s08–s10 | catalogue Services (compatibilité véhicule, créneau, parking) → CRUD admin + erreurs de validation → réservations de services suivies |
| 05 | Modules in action | s11–s15 | remboursements (Accepter → Effectué) → abonnement (souscription Trimestriel + journal admin) → véhicules (ajout véhicule + document Assurance) → parkings admin (erreurs nom / capacité → Parking El Menzah) → réclamations (statut Résolu) |
| 06 | Back office & trust | s16–s18 | notifications → analytique → console Agent (ticket `SP-4XPH7Z` validé : « Entrée validée. Barrière ouverte. ») → sécurité serveur → architecture MVC / PDO / repli JSON |

### Plan par plan

| t | Scène | Écran |
| :-: | --- | --- |
| 0:00 | s01 | diapo « SmartPark — Intelligent parking for Tunis » |
| 0:09 | s02 | le problème (30 min, 100 % papier, 0 visibilité) |
| 0:17 | s03 | deux faces : accueil conducteur + back office |
| 0:27 | s04 | **live** — connexion (saisie e-mail + mot de passe, tableau de bord conducteur) |
| 0:34 | s05 | **live** — recherche : filtres, résultats, fiche parking (plan 2D) |
| 0:43 | s06 | **live** — réservation : place B04, durée, total 2,000 DT |
| 0:52 | s07 | **live** — paiement (carte, CVV) → réservation confirmée + QR `SP-4XPH7Z` |
| 1:01 | s08 | **live** — front Services : service compatible Tesla, créneau, parking, confirmation |
| 1:10 | s09 | **live** — admin Services : erreurs de validation (prix, durée) puis création « Vidange express » |
| 1:21 | s10 | **live** — admin réservations de services : passage au statut « Terminé » |
| 1:29 | s11 | **live** — admin remboursements : Accepter puis Marquer « Effectué » |
| 1:38 | s12 | **live** — Abonnement : souscription Trimestrielle (320,000 DT) puis journal des abonnements en back office |
| 1:48 | s13 | **live** — Véhicules : ajout véhicule + document Assurance (validité 31/12/2027) |
| 1:59 | s14 | **live** — admin Parkings : erreurs nom (chiffres) / capacité (max 500) puis ajout « Parking El Menzah » |
| 2:10 | s15 | **live** — admin Réclamations : passage au statut « Résolu » |
| 2:18 | s16 | **live** — notifications (tout marquer lu), analytique, console Agent : validation du ticket `SP-4XPH7Z` |
| 2:29 | s17 | diapo sécurité : bcrypt, CSRF, guards, PDO |
| 2:39 | s18 | architecture MVC → PDO → MySQL puis bascule JSON |
| 2:51 | s19 | carte finale + QR code du dépôt + encadrant |

## Ce que la vidéo prouve (grille de validation)

- [x] **Parcours complet exécuté en direct** : recherche → réservation → ticket QR → paiement → validation à la barrière
- [x] **Les 6 modules couverts en front et en back office** : Parking, Réservation/Paiement, Services, Abonnement, Véhicules, Avis/Réclamations
- [x] **Validation côté client et côté serveur** : erreurs affichées en direct (services, parkings) puis règles serveur
- [x] **Contrôle d'accès par rôle** : back office admin vs espace conducteur
- [x] **Architecture** : MVC partagé, 14 tables, PDO préparé, CSRF, repli JSON
- [x] **Voix d'équipe** : la narration dit toujours « we / the team »
- [x] **Dépôt public** accessible via le QR code final

## Comment la vidéo a été fabriquée (reproductible)

Tout est scripté dans `C:\Users\iyeed\Documents\smartpark-video\` :

| Fichier | Rôle |
| --- | --- |
| `record.py` | enregistrement vidéo réel des scènes live : Playwright + Edge, curseur et saisie réels, 1920 × 1080 |
| `tts.py` | voix off anglaise (`en-US-AndrewMultilingualNeural`, −8 %) + minutage des phrases |
| `build.py` | découpage / normalisation des clips, diapositives Ken Burns, fondus, overlays de section, sous-titres ASS, mixage, encodage final |
| `slides/*.html` | diapositives titre / problème / sécurité / architecture / fin |

> Les scènes live sont de **vraies pages** de l'application (PHP 8, repli JSON automatique), pas des maquettes.

## Envoi

1. Envoyer `SmartPark_Demo_Team.mp4` (+ `SmartPark_Demo_Team.srt`) au tuteur.
2. Mettre le lien (WeTransfer / Drive) dans le mail **avant** la séance.
3. Garder le fichier sur la clé USB de démo, en secours.
