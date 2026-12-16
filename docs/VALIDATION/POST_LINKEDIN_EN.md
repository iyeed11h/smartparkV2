# Post LinkedIn — obligatoire, individuel, noté (1,5 pt)

> **1 post par étudiant**, en **anglais**, sur **son** profil LinkedIn.
> Chaque étudiant n'obtient sa part de la note **que s'il a publié**.
> Le lien du post + une capture visible doivent figurer dans le rapport final.

---

## 1. Critères de notation (document du tuteur)

| Critère | Points | Ce qui est vérifié |
| --- | :-: | --- |
| **Longueur** | 0,50 | **100 → 300 mots** (ni moins, ni plus) |
| **Mentions** | 0,25 | `Esprit School of Engineering` + **tuteur** + partenaires |
| **Hashtags** | 0,25 | **5 maximum** — dont `#IntegratedProject` et `#Technologies` **obligatoires** |
| **Visuels** | 0,25 | captures d'interfaces / schéma d'architecture |
| **Call to action** | 0,25 | une question au lecteur en fin de post |
| **Total** | **1,50** | + lien et capture dans le rapport |

**Consignes du mail :** contenu **commun** à toute l'équipe (harmonisation), avec
une **courte introduction personnalisée**. Chacun publie **son propre** post.

---

## 2. Post prêt à publier (~215 mots → conforme)

```
🚀 Proud to share SmartPark, our Integrated Project at Esprit School of Engineering!

Parking in Tunis is a daily challenge: full lots, wasted time and uncertain payments. With my team, we designed SmartPark, a web platform that lets drivers find a parking space, book and pay online, manage their subscriptions, vehicles and extra services, and report issues — while administrators pilot everything from a single back office.

My contribution focused on the Services module and the project integration: the services catalogue, service reservations, the admin back office, and the shared MVC foundation — routing, role-based access control, CSRF protection and session security.

Technically, the platform runs on PHP 8 with a custom MVC, MySQL with PDO prepared statements, and a JSON fallback so the demo still works without a database server. Every module follows the same rules: validation on both client and server, ownership checks, and a clean Git workflow with branches and pull requests.

The biggest challenge was integrating six modules built in parallel into one coherent application: one database schema, one UI, one security model.

What do you think of this approach? I would love to hear how you handle integration in your own projects 👇

#IntegratedProject #Technologies #Teamwork #ProblemSolving #Innovation
```

> ⚠️ **Ne pas changer** le 1er paragraphe, les 2 hashtags obligatoires ni la
> question finale : c'est ce qui assure l'harmonisation notée.

---

## 3. Le paragraphe 2 — à personnaliser (obligatoire)

Remplacer le paragraphe « My contribution… » par **le sien** :

| Membre | Paragraphe 2 à utiliser |
| --- | --- |
| **Maamoun** | *My contribution focused on the Parking module: the parking map and available spots, online booking rules, automatic ticket generation, and the parking back office for agents and administrators.* |
| **Aziz** | *My contribution focused on the Reservation, Payment and Refund module: the reservation lifecycle, the online payment flow, refund requests and their validation rules.* |
| **Iyeed** | *My contribution focused on the Services module and the project integration: the services catalogue, service reservations, the admin back office, and the shared MVC foundation — routing, role-based access control, CSRF protection and session security.* |
| **Adem** | *My contribution focused on the Subscription module and the data layer: subscription plans, renewals, the subscription log, and the MySQL schema with its PDO connection and JSON fallback.* |
| **Amen Allah** | *My contribution focused on the Vehicles module and the driver profile: vehicle records, uploaded documents, the driver space, and the password reset workflow validated by an administrator.* |
| **Youcef** | *My contribution focused on the Reviews and Complaints module and the back-office foundation: the complaint workflow, the admin dashboard, user management with roles, and the light/dark theme.* |

> Garder les 3 autres paragraphes **identiques** pour tout le monde.

---

## 4. Avant de cliquer sur « Post »

- [ ] Je suis sur **mon** profil (pas la page de l'école ni celle d'un camarade)
- [ ] Langue : **anglais**
- [ ] **100 → 300 mots** (copier le texte dans un compteur de mots)
- [ ] Paragraphe 2 = **mon** module
- [ ] Mentions : `@Esprit School of Engineering`, `@Amir YAZIDI` (encadrant), `@IBN ELFEKIH Oumeima` (responsable module), partenaires
- [ ] **5 hashtags max**, dont `#IntegratedProject` et `#Technologies`
- [ ] **2 à 4 visuels** : accueil, mon module (front), mon module (back office), schéma d'architecture
- [ ] Question finale (CTA) présente
- [ ] Aucune faute visible, aucun mot de passe / e-mail réel sur les captures
- [ ] Publication **publique** (visible par tous, pas « connections only »)

**Créneaux qui portent le mieux :** mardi–jeudi, **8h–9h** ou **19h–21h**.

---

## 5. Après publication (preuve pour le rapport)

1. Sur le post → `⋯` → **Copy link to post**.
2. Faire une **capture d'écran** du post publié (nom + date visibles).
3. Enregistrer les deux dans le rapport final :

```
https://www.linkedin.com/posts/<mon-post>
capture : linkedin_<prenom>.png
```

4. Répondre aux commentaires dans les 48 h (l'engagement est vu par le tuteur).

---

## 6. Visuels à préparer (mêmes pour toute l'équipe)

| # | Visuel | Où |
| --- | --- | --- |
| 1 | Page d'accueil SmartPark | `http://localhost/smartpark/` |
| 2 | **Mon module** — front office | `?page=<mon-module>/manage` |
| 3 | **Mon module** — back office | `?page=admin/<mon-module>` |
| 4 | Schéma d'architecture (MVC → PDO → MySQL / JSON) | diapositive `docs/ARCHITECTURE_EXPLICATION.md` |

Format conseillé : **1200 × 627 px** (ratio LinkedIn), fond propre, zoom 100 %.
