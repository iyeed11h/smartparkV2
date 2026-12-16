# Checklist — une Pull Request par membre

> **Pourquoi :** le mail du tuteur est explicite —
> « *Aucune réclamation relative au travail réalisé ne sera prise en considération
> sans un historique Git permettant de justifier les contributions.* »
>
> Le code des 6 modules est **déjà** dans `main`, mais une branche ne prouve rien
> si elle n'a **pas de Pull Request à ton nom**. Objectif : chaque membre obtient
> son badge 🟣 **Merged** sur <https://github.com/iyeed11h/smartparkV2/branches>.

---

## 0. État actuel (à connaître avant de commencer)

| Branche | Sur GitHub | Contenu propre |
| --- | :-: | --- |
| `03-Iyeed-Services` | ✅ | 🟣 **Merged #7** |
| `01-Maamoun-Parking` | ❌ | 0 commit propre (tout est déjà dans `main`) |
| `02-Aziz-Reservation-Paiement` | ❌ | 0 commit propre |
| `04-Adem-Abonnement` | ❌ | 0 commit propre |
| `05-AmenAllah-Vehicules` | ❌ | 0 commit propre |
| `06-Youcef-Avis-Reclamations` | ❌ | 0 commit propre |

⚠️ **Conséquence :** une PR ne peut pas être créée sur une branche **identique**
à `main` (« *There isn't anything to compare* »). Il faut donc **un vrai commit
personnel** sur ta branche. C'est aussi ce qui rend ta contribution **visible**
dans l'historique — exactement ce que demande le tuteur.

---

## 1. Le principe (4 étapes, 5 minutes)

```
1. ma branche  ──merge main──►  identique à main
2. + 1 fichier personnel (docs/VALIDATION/CONTRIBUTIONS/<moi>.md)
3. commit + push               ──►  ma branche apparaît sur GitHub
4. Pull Request → main → Merge ──►  badge 🟣 Merged + mon nom dans l'historique
```

---

## 2. Commandes — à adapter à ton nom

Ouvre un terminal **à la racine du projet** (`C:\xampp\htdocs\smartpark` ou ton dossier).

```bash
git fetch origin --prune
git checkout 01-Maamoun-Parking        # ← TA branche
git merge --ff-only origin/main        # ← te mettre à jour (obligatoire)
```

Créer **ton** fichier de contribution `docs/VALIDATION/CONTRIBUTIONS/maamoun.md` :

```markdown
# Contribution — Maamoun

**Module :** Parking + billets
**Branche :** `01-Maamoun-Parking`

## Fonctionnalités livrées
- Carte des places et places disponibles
- Réservation en ligne + règles métier (durée, chevauchement)
- Génération automatique du ticket de parking
- Back office : `?page=admin/parkings`, `?page=admin/parking-tickets`

## Fichiers principaux
- `mvc/controllers/ParkingController.php`
- `mvc/models/ParkingRecordModel.php`, `ParkingTicketModel.php`
- `mvc/views/front/modules/parking/manage.php`
- `mvc/views/back/modules/parking/manage.php`, `parking_ticket/manage.php`

## Tables
`parking_records`, `parking_tickets`

## Tests effectués
- [x] Réservation valide → ticket généré
- [x] Date passée refusée (JS + PHP)
- [x] Accès back office refusé à un conducteur
```

Puis :

```bash
git add docs/VALIDATION/CONTRIBUTIONS/maamoun.md
git commit -m "docs(validation): contribution de Maamoun (module Parking)"
git push -u origin 01-Maamoun-Parking
```

---

## 3. Tableau récapitulatif

| Membre | Branche | Fichier à créer | Message de commit |
| --- | --- | --- | --- |
| Maamoun | `01-Maamoun-Parking` | `maamoun.md` | `docs(validation): contribution de Maamoun (module Parking)` |
| Aziz | `02-Aziz-Reservation-Paiement` | `aziz.md` | `docs(validation): contribution de Aziz (reservation, paiement, remboursement)` |
| Iyeed | `03-Iyeed-Services` | déjà fait ✅ | 🟣 Merged #7 |
| Adem | `04-Adem-Abonnement` | `adem.md` | `docs(validation): contribution de Adem (abonnement et journal)` |
| Amen Allah | `05-AmenAllah-Vehicules` | `amen-allah.md` | `docs(validation): contribution de Amen Allah (vehicules et documents)` |
| Youcef | `06-Youcef-Avis-Reclamations` | `youcef.md` | `docs(validation): contribution de Youcef (avis et reclamations)` |

---

## 4. Ouvrir la Pull Request

1. Aller sur : `https://github.com/iyeed11h/smartparkV2/compare/main...<TA-BRANCHE>?expand=1`
   *(exemple : `...compare/main...01-Maamoun-Parking?expand=1`)*
2. Titre : `Module Parking — contribution de Maamoun`
3. Description :

```markdown
## Module
Parking + billets (`parking_records`, `parking_tickets`)

## Contenu
- contribution personnelle : `docs/VALIDATION/CONTRIBUTIONS/maamoun.md`

## Vérifications
- [x] pages front et back office testées
- [x] validation JS + PHP
- [x] aucun fichier `storage/*.json` ni `.env` commité
```

4. **Create pull request** → **Merge pull request** → **Confirm merge**.
5. (facultatif) **Delete branch** : garde-la, elle sert de preuve.

Résultat : sur `/branches`, ta ligne affiche **🟣 Merged**.

---

## 5. Après le merge

```bash
git checkout main
git pull --ff-only origin main
```

Répéter à chaque nouvelle modification :

```bash
git checkout <ma-branche>
git merge origin/main      # se remettre à jour AVANT de coder
git add <mes fichiers>
git commit -m "feat(<module>): ..."
git push
# puis Pull Request sur GitHub (pas de merge local !)
```

---

## 6. Problèmes fréquents

| Symptôme | Cause | Solution |
| --- | --- | --- |
| *There isn't anything to compare* | la branche est identique à `main` | ajoute ton fichier de contribution (étape 2) |
| *remote: Permission denied* | tu n'as pas les droits d'écriture (le dépôt est **public** : lecture seule) | demande à Iyeed **Settings → Collaborators → Add people**, ou fais un **fork** puis une Pull Request |
| `git push` demande un mot de passe | GitHub n'accepte plus les mots de passe | utiliser un **token** (Settings → Developer settings → Tokens) |
| *non-fast-forward* | ta branche et `main` ont divergé | `git pull --rebase origin <ta-branche>` puis push |
| Merge bloqué « conflicts » | 2 membres ont touché le même fichier | `git merge origin/main`, résoudre, `git add` + commit |
| Le badge n'apparaît pas | merge fait en local (`git merge`) | refaire **via Pull Request** sur GitHub |

> ❌ **Ne jamais** pousser : `storage/*.json`, `storage/*.log`, `.env`,
> `config/ai.local.php`, `vendor/`, `node_modules/` (déjà dans `.gitignore`).

---

## 7. Vérification finale (à faire par Iyeed)

- [ ] `/branches` : **6 branches** avec badge 🟣 *Merged*
- [ ] `/graphs/contributors` : chaque membre apparaît avec ses commits
- [ ] `main` contient les 6 fichiers `docs/VALIDATION/CONTRIBUTIONS/*.md`
- [ ] Aucune PR ouverte en attente
- [ ] Le projet démarre sur une seule machine (XAMPP + `database.sql`)
