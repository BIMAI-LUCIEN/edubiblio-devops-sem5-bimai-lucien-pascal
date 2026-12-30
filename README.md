# EduBiblio — Mini-projet récapitulatif de pratique SEM5 (DevOps & Scrum)

Application web **PHP 8 POO / MySQL** de gestion de bibliothèque universitaire réalisée avec une chaîne DevOps complète : **Scrum (Jira)**, **Git/GitLab**, **PHPUnit + couverture Xdebug**, **SonarQube** et **GitLab CI/CD**.

---

## Architecture DevOps

```mermaid
flowchart LR
    Dev["Équipe (4 devs)\nVS Code + Git"] -->|pull / commit / push| GL["GitLab\n(Groupe + Projet)"]
    GL -->|Trigger auto| CI["GitLab CI/CD\n(3 stages)"]
    CI -->|Stage 1| S1["initiation"]
    S1 -->|Stage 2| S2["tests-unitaires\nPHPUnit + Xdebug Coverage"]
    S2 -->|Stage 3| S3["qualite-du-code\nsonar-scanner"]
    S3 -->|Clover + JUnit| SQ["SonarQube\nQuality Gate & Coverage"]
```

---

## Structure du projet

```text
.
├── .gitlab-ci.yml                       # Pipeline CI/CD (initiation, tests-unitaires, qualite-du-code)
├── sonar-project.properties             # Configuration SonarQube (sources, tests, Clover, JUnit)
├── composer.json                        # Autoload PSR-4 + PHPUnit 10
├── phpunit.xml                          # Configuration PHPUnit & périmètre de couverture
├── docker-compose.devops.yml            # Stack optionnelle MySQL 8 + SonarQube
├── config/
│   └── Database.php                     # Connexion PDO MySQL
├── database/
│   ├── schema.sql                       # Script de création de la base (pièce jointe Sprint 0)
│   └── seed.sql                         # Jeu de données de démonstration
├── public/
│   └── index.php                        # Interface Web catalogue
├── src/
│   ├── Model/                           # Book, Member, Loan
│   └── Service/                         # LoanService, PenaltyCalculator, Validator
├── tests/
│   └── Unit/                            # 5 suites PHPUnit (Book, Member, LoanService, PenaltyCalculator, Validator)
└── docs/
    ├── jira-scrum.md                    # Sprint 0, 12 User Stories, 4 Sprints, Daily & Démo Teams
    ├── jira-backlog.csv                 # Export CSV importable directement dans Jira
    ├── guide-gitlab-sonarqube-runner.md # Guide pas-à-pas GitLab, Runner et SonarQube
    └── conception/
        ├── mcd-mld.md                   # MCD, MLD et règles de gestion (pièce jointe Sprint 0)
        └── uml.md                       # Cas d'utilisation, Classes et Séquence (pièce jointe Sprint 0)
```

---

## Démarrage rapide en local

```bash
# 1. Installer les dépendances (PHPUnit)
composer install

# 2. Importer la base de données MySQL
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 3. Lancer les tests unitaires avec couverture de code (Xdebug requis)
XDEBUG_MODE=coverage vendor/bin/phpunit \
  --coverage-clover=phpunit-coverage-result.xml \
  --log-junit=phpunit-execution-result.xml

# 4. Lancer le serveur PHP local
php -S localhost:8000 -t public
```

---

## Checklist de conformité au cahier des charges SEM5

- [x] Projet Jira configuré avec invitation de `joelminka@ccntechnologies.com` (`docs/jira-scrum.md`)
- [x] Backlog product ≥ 10 User Stories (12 US dans `docs/jira-scrum.md` + `docs/jira-backlog.csv`)
- [x] Sprint 0 complet avec pièces jointes MCD/MLD/UML et script SQL
- [x] 4 Sprints planifiés avec découpage en tâches estimées incluant les tests unitaires et démo Teams (`asmae.youala@ofppt-edu.ma`)
- [x] Pipeline `.gitlab-ci.yml` à 3 stages (`initiation`, `tests-unitaires`, `qualite-du-code`)
- [x] Tests unitaires PHPUnit + génération Clover/JUnit pour SonarQube (**vérifié en CI : 17/17 tests OK, 95,29 % de couverture lignes, schéma + seed MySQL 8 validés**)
