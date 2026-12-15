# Guide Git / GitHub — un fichier par membre

> Dépôt : <https://github.com/iyeed11h/smartparkV2>
> Board : <https://github.com/users/iyeed11h/projects/1/views/>

Chaque membre a **son propre fichier** avec :

- la liste exacte des fichiers de son module ;
- les commandes pour **commit + push** sur sa branche ;
- la procédure pour **merge dans `main`** (Pull Request ou local) ;
- la checklist avant de pousser.

## Les six fichiers

| Membre | Module | Branche | Fichier à envoyer |
| --- | --- | --- | --- |
| Maamoun | Parking + billets | `01-Maamoun-Parking` | [`01-Maamoun-Parking.md`](01-Maamoun-Parking.md) |
| Aziz Ben Ahmed | Réservation / Paiement / Remboursement | `02-Aziz-Reservation-Paiement` | [`02-Aziz-Reservation-Paiement.md`](02-Aziz-Reservation-Paiement.md) |
| Iyeed | Services + intégration | `03-Iyeed-Services` | [`03-Iyeed-Services.md`](03-Iyeed-Services.md) |
| Adem | Abonnement + journal | `04-Adem-Abonnement` | [`04-Adem-Abonnement.md`](04-Adem-Abonnement.md) |
| Amen Allah | Véhicules + documents | `05-AmenAllah-Vehicules` | [`05-AmenAllah-Vehicules.md`](05-AmenAllah-Vehicules.md) |
| Youcef | Avis / Réclamations | `06-Youcef-Avis-Reclamations` | [`06-Youcef-Avis-Reclamations.md`](06-Youcef-Avis-Reclamations.md) |

## Branche `part/03-Iyeed-Services` : la partie Iyeed seulement

Une branche Git normale (`01-…`, `02-…`, `03-…`) contient **tout le projet**.
C'est normal, et c'est même obligatoire : c'est ce qui permet de merger dans `main`.

Pour voir ou envoyer **uniquement la partie d'un membre**, il existe une branche
supplémentaire, sans historique et sans le reste du projet : `part/03-Iyeed-Services`.
Elle contient seulement : le code du module Services (front + back office),
les fichiers d'intégration, `GUIDE_GIT.md` et `TACHES_BACKOFFICE.md`.

```bash
# Récupérer la branche et voir son contenu
git fetch origin --prune
git checkout part/03-Iyeed-Services
git ls-tree -r --name-only HEAD
```

> ⚠️ Cette branche `part/…` ne sert **pas** à merger dans `main`.
> Pour travailler et merger, on utilise la branche complète `03-Iyeed-Services`.

Liste des branches sur GitHub :
<https://github.com/iyeed11h/smartparkV2/branches/all>

## Les 2 règles d'or

1. **On ne pousse jamais directement sur `main`.**
   Chacun pousse sur **sa branche**, puis on merge dans `main` via une Pull Request.
2. **On ne pousse que les fichiers de son module.**
   Les fichiers partagés (`config/routes.php`, `database.sql`, `docs/`) ne se modifient
   qu'après accord avec Iyeed (intégration).

## Commandes communes

```bash
# Se placer sur sa branche et récupérer le dernier état
git fetch origin --prune
git checkout <SA-BRANCHE>
git pull origin <SA-BRANCHE>

# Voir ce qui a changé
git status
git diff
```

## Fusion dans `main`

### Méthode recommandée : Pull Request GitHub

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...<SA-BRANCHE>?expand=1`
2. Vérifier : **base = `main`**, **compare = sa branche**.
3. Cliquer **Create pull request**.
4. Titre : `Module <Nom> — <résumé>`.
5. Cliquer **Merge pull request** → **Confirm merge**.
6. **Ne pas supprimer la branche** (on continue à travailler dessus).

### Méthode locale (si tu as Git en ligne de commande)

```bash
git checkout main
git pull origin main
git merge --no-ff <SA-BRANCHE> -m "merge: module <nom>"
git push origin main
```

## Après le merge

Remettre sa branche à jour avec `main` :

```bash
git checkout <SA-BRANCHE>
git merge main
git push origin <SA-BRANCHE>
```

## En cas de conflit

```bash
git status
# ouvrir les fichiers en conflit, garder la bonne version
git add <fichiers-résolus>
git commit -m "fix: résolution des conflits avec main"
git push origin <SA-BRANCHE>
```

- **Jamais** `git push --force` sur `main`.
- En cas de doute, ne pas merger : demander à Iyeed.

## Ce qu'il ne faut jamais pousser

- `storage/*.json` et `storage/*.log` (données locales) ;
- `config/ai.local.php` (clé API) ;
- `.env` ;
- `node_modules/`, `vendor/` (déjà ignorés par `.gitignore`).
