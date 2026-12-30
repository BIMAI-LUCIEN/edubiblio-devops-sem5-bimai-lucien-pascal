# Gestion Agile SCRUM & Jira — Projet EduBiblio (SEM5)

## 1. Configuration du projet Jira

- **Nom du projet :** `EduBiblio — Gestion de Bibliothèque SEM5`
- **Clé projet :** `EDUB`
- **Modèle :** Scrum (géré par l'équipe / géré par l'entreprise)
- **Équipe (4 membres) :**
  - **Membre 1 (Scrum Master / Lead DevOps) :** Bimai Lucien Pascal (Miguel)
  - **Membre 2 (Backend PHP / BDD) :** Membre B
  - **Membre 3 (Frontend / UX & Tests) :** Membre C
  - **Membre 4 (Qualité / SonarQube & Tests PHPUnit) :** Membre D
- **Invitations obligatoires :**
  - Tous les membres de l'équipe
  - **Encadrant :** `joelminka@ccntechnologies.com` (rôle : Membre / Administrateur selon consigne)
- **Intégration GitLab (optionnel recommandé) :** menu **Code** dans Jira → connecter le dépôt GitLab du groupe.

---

## 2. Product Backlog (12 User Stories)

> Un fichier CSV directement importable dans Jira est fourni : `docs/jira-backlog.csv`.

| ID | User Story | Priorité | Story Points | Sprint |
|---|---|---|---|---|
| **US-01** | En tant que bibliothécaire, je veux ajouter un livre avec ISBN, titre, auteur, catégorie et nombre d'exemplaires afin d'enrichir le catalogue. | Haute | 5 | Sprint 1 |
| **US-02** | En tant que visiteur/membre, je veux consulter la liste des livres et leur disponibilité en temps réel afin de trouver un ouvrage. | Haute | 3 | Sprint 1 |
| **US-03** | En tant que bibliothécaire, je veux gérer les catégories d'ouvrages afin d'organiser le catalogue par domaine. | Moyenne | 3 | Sprint 1 |
| **US-04** | En tant que membre, je veux rechercher un livre par titre, auteur ou ISBN afin de gagner du temps. | Haute | 5 | Sprint 2 |
| **US-05** | En tant que bibliothécaire, je veux inscrire un étudiant ou un enseignant avec son matricule et son rôle afin de contrôler les droits d'emprunt. | Haute | 5 | Sprint 2 |
| **US-06** | En tant que bibliothécaire, je veux activer ou désactiver un compte membre afin de bloquer les emprunts en cas d'infraction. | Moyenne | 3 | Sprint 2 |
| **US-07** | En tant que bibliothécaire, je veux enregistrer un emprunt avec vérification automatique du stock et du quota (3 étudiants / 5 enseignants) afin d'éviter les anomalies. | Haute | 8 | Sprint 3 |
| **US-08** | En tant que bibliothécaire, je veux enregistrer le retour d'un ouvrage et réincrémenter automatiquement le stock disponible afin de garder l'inventaire fiable. | Haute | 5 | Sprint 3 |
| **US-09** | En tant que bibliothécaire, je veux que le système calcule automatiquement les pénalités de retard (250 FCFA/jour, plafonnées à 5 000 FCFA) afin d'appliquer le règlement sans erreur. | Haute | 5 | Sprint 3 |
| **US-10** | En tant que membre, je veux consulter l'historique de mes emprunts en cours et passés afin de suivre mes échéances. | Moyenne | 3 | Sprint 4 |
| **US-11** | En tant que bibliothécaire, je veux visualiser la liste des emprunts en retard afin de relancer les retardataires. | Haute | 5 | Sprint 4 |
| **US-12** | En tant qu'administrateur, je veux consulter un tableau de bord statistique (ouvrages disponibles, emprunts actifs, pénalités cumulées) afin de piloter la bibliothèque. | Basse | 5 | Sprint 4 |

---

## 3. Sprint 0 — Initialisation & Socle DevOps (Durée : 1 semaine)

| Tâche Sprint 0 | Responsable | Estimation | Pièces jointes / Livrables Jira |
|---|---|---|---|
| Installation des environnements locaux (PHP 8.1+, Composer, MySQL 8, Xdebug, VS Code) | Toute l'équipe | 4h | Capture `php -v`, `composer -V`, `mysql --version` |
| Analyse et conception : MCD, MLD, diagrammes UML (Cas d'utilisation, Classes, Séquence) | Membre 1 & 2 | 6h | **Pièces jointes :** `docs/conception/mcd-mld.md`, `docs/conception/uml.md` |
| Élaboration du script SQL de création et peuplement de la base de données | Membre 2 | 3h | **Pièces jointes :** `database/schema.sql`, `database/seed.sql` |
| Création du groupe et projet GitLab + clonage sur les postes + lien Jira ↔ GitLab | Membre 1 | 2h | URL du groupe et dépôt GitLab |
| Installation et configuration de SonarQube + récupération de la commande `sonar-scanner` | Membre 4 | 3h | `sonar-project.properties` + capture projet SonarQube |
| Configuration du GitLab Runner et du pipeline CI/CD `.gitlab-ci.yml` (3 stages) | Membre 1 & 4 | 4h | `.gitlab-ci.yml` + capture pipeline vert |

---

## 4. Planification des 4 Sprints (1 semaine par sprint)

### Sprint 1 — Catalogue & Catégories (US-01, US-02, US-03)

| US | Tâche technique | Assigné | Estimation |
|---|---|---|---|
| US-01 | Créer la classe `App\Model\Book` et la validation (`Validator`) | Membre 2 | 3h |
| US-01 | Créer le formulaire d'ajout de livre + persistance PDO | Membre 3 | 4h |
| US-01 | **Écrire les tests unitaires PHPUnit (`BookTest`, `ValidatorTest`)** | Membre 4 | 3h |
| US-02 | Implémenter la vue catalogue (`public/index.php`) avec badges de disponibilité | Membre 3 | 4h |
| US-03 | Implémenter le CRUD des catégories (`categories`) | Membre 2 | 3h |
| US-03 | Vérifier le passage Quality Gate SonarQube + couverture > 80% | Membre 1 | 2h |

### Sprint 2 — Recherche & Gestion des Membres (US-04, US-05, US-06)

| US | Tâche technique | Assigné | Estimation |
|---|---|---|---|
| US-04 | Implémenter la recherche multi-critères (titre, auteur, ISBN) en requêtes préparées PDO | Membre 2 | 4h |
| US-05 | Créer la classe `App\Model\Member` (rôles & quotas) et validation matricule | Membre 2 | 3h |
| US-05 | **Écrire les tests unitaires PHPUnit (`MemberTest`)** | Membre 4 | 3h |
| US-06 | Interface de gestion et activation/désactivation des comptes membres | Membre 3 | 4h |
| US-04/06 | Revue de code GitLab Merge Request + contrôle SonarQube | Membre 1 | 2h |

### Sprint 3 — Emprunts, Retours & Pénalités (US-07, US-08, US-09)

| US | Tâche technique | Assigné | Estimation |
|---|---|---|---|
| US-07 | Créer `App\Model\Loan` et `App\Service\LoanService::createLoan()` | Membre 2 | 5h |
| US-08 | Implémenter `LoanService::returnLoan()` et mise à jour du stock | Membre 2 | 4h |
| US-09 | Implémenter `App\Service\PenaltyCalculator` (250 FCFA/j, plafond 5 000 FCFA) | Membre 1 | 3h |
| US-07/08/09 | **Écrire les tests unitaires PHPUnit (`LoanServiceTest`, `PenaltyCalculatorTest`)** | Membre 4 | 5h |
| US-07/08/09 | Écrans d'enregistrement d'emprunt et de retour | Membre 3 | 5h |

### Sprint 4 — Suivi, Relances & Tableau de bord (US-10, US-11, US-12)

| US | Tâche technique | Assigné | Estimation |
|---|---|---|---|
| US-10 | Vue historique personnel des emprunts d'un membre | Membre 3 | 4h |
| US-11 | Filtre et export de la liste des emprunts en retard (`isOverdue`) | Membre 2 | 4h |
| US-12 | Tableau de bord KPI (livres, emprunts actifs, pénalités) | Membre 3 | 4h |
| US-10/11/12 | **Compléter les tests unitaires PHPUnit et audit final SonarQube** | Membre 4 | 4h |
| Final | Préparation de la démo finale et consolidation de la documentation | Membre 1 | 3h |

---

## 5. Cérémonies Scrum & Démonstrations Teams

- **Daily Standup (15 min / jour à 09h00) :**
  1. Ce que j'ai fait hier.
  2. Ce que je fais aujourd'hui.
  3. Mes blocages éventuels.
- **Sprint Review / Démo (fin de chaque sprint — Microsoft Teams) :**
  - Réunion planifiée sous **Microsoft Teams** avec enregistrement activé.
  - **Invitation obligatoire :** `asmae.youala@ofppt-edu.ma` + tous les membres de l'équipe.
  - Ordre de passage : chaque membre présente ses User Stories réalisées, les tests PHPUnit exécutés dans le pipeline GitLab CI et le tableau de bord SonarQube (Quality Gate Passed + taux de couverture).
