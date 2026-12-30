# Guide de Configuration — GitLab, GitLab Runner & SonarQube

## 1. Création du groupe et du projet GitLab

1. Sur GitLab, aller dans **Groups → New group → Create group** (ex. `edubiblio-sem5-team`).
2. Dans **Manage → Members**, inviter les 4 membres de l'équipe avec le rôle **Maintainer** (ou **Developer**).
3. Dans le groupe, cliquer sur **New project → Create blank project** nommé `edubiblio`.
4. Chaque membre clone le dépôt localement :
   ```bash
   git clone https://gitlab.com/edubiblio-sem5-team/edubiblio.git
   cd edubiblio
   ```

---

## 2. Configuration de SonarQube

1. Démarrer SonarQube localement (soit via l'installation locale sur `http://localhost:9000`, soit via `docker compose -f docker-compose.devops.yml up -d`).
2. Se connecter à `http://localhost:9000` (identifiants par défaut : `admin` / `admin`, puis changer le mot de passe).
3. Cliquer sur **Create Project → Manually** :
   - **Project display name :** `EduBiblio SEM5`
   - **Project key :** `edubiblio-sem5`
4. Générer un **Project Analysis Token** et le copier.
5. *(Optionnel GitLab integration)* : dans SonarQube, **Administration → Configuration → General Settings → DevOps Platform Integrations → GitLab** pour lier le projet GitLab et afficher les décorations de Merge Requests.
6. Dans GitLab : **Settings → CI/CD → Variables → Add variable** :
   - Clé : `SONAR_TOKEN` (cocher **Mask variable**)
   - Valeur : le token généré à l'étape 4.

---

## 3. Installation et enregistrement du GitLab Runner

1. Dans GitLab : **Settings → CI/CD → Runners → New project runner**.
2. Copier le token d'enregistrement (`glrt-...`).
3. Sur la machine Windows (ou Linux) qui héberge PHP/Xdebug et `sonar-scanner` :
   ```powershell
   # Exemple d'enregistrement d'un Runner shell Windows
   .\gitlab-runner.exe register `
     --url https://gitlab.com/ `
     --token "glrt-VOTRE_TOKEN" `
     --executor "shell" `
     --description "sem5-local-runner"
   .\gitlab-runner.exe install
   .\gitlab-runner.exe start
   ```
4. Vérifier que le Runner apparaît avec une pastille verte dans GitLab (**Settings → CI/CD → Runners**).

---

## 4. Test du pipeline CI/CD

À chaque `git push` :
1. **`initiation-job`** affiche la bannière d'initialisation, la version de PHP et installe les dépendances Composer.
2. **`tests-unitaires-job`** active `XDEBUG_MODE=coverage`, exécute `vendor/bin/phpunit` et génère les artifacts `phpunit-execution-result.xml` (JUnit) et `phpunit-coverage-result.xml` (Clover).
3. **`qualite-du-code-job`** lance `sonar-scanner` avec `-Dsonar.qualitygate.wait=true`, remonte les tests et la couverture dans SonarQube, et valide le Quality Gate.
