# Journal de la séance 6 : Docker


|                                            |                                                         |
| ------------------------------------------ | ------------------------------------------------------- |
| **Numéro ETU**                            | ETU003577                                               |
| **Nom et prénom**                         | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                                   | 30/12/2026                                              |
| **Durée réelle**                         | 4h                                                      |
| **Dépôt public**                         | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal**                   | `journal/seance-06/journal-seance-06.md`                |
| **Dernier commit**                         | 30/12/2026 a 12h25                                      |
| **Système et version de Composer et PHP** | Windows PHP 8.3.38                                      |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                                              | 1  | 2  | 3  | 4  |
| -------------------------------------------------------- | -- | -- | -- | -- |
| Lancer et arrêter un conteneur                          | ☐ | ☑ | ☐ | ☐ |
| Lire un`Dockerfile`                                      | ☐ | ☑ | ☐ | ☐ |
| Écrire un fichier Docker Compose                        | ☑ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données           | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

---

## 2. Journal des étapes


| Heure | Partie                                  | Actions réalisées                                                                                | Difficulté rencontrée                                                                                           | Solution trouvée                                    |
| ----- | --------------------------------------- | -------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------- |
| 09:00 | 1. Mise en place et premiers conteneurs | Démarrage de Docker, copie dans`seance-06`, exécution de PHP, Composer et des tests en conteneur | Démon Docker non démarré ;`$(pwd)` non reconnu par CMD                                                         | Ouverture de Docker Desktop ; remplacement par`%cd%` |
| 10:10 | 2. Dockerfile                           | Création du Dockerfile et du`.dockerignore`, construction et lancement de l'image                 | Apache ne démarrait pas : balises Markdown dans`apache.conf`                                                     | Suppression des balises et reconstruction            |
| 10:15 | 3. Docker Compose                       | Écriture de`docker-compose.yml`, lecture de `DB_FILE` dans `config.php`                           | Constante`NOM_APPLICATION` et route `GET /prets/nouveau` manquantes ; page blanche après la création d'un prêt | Constante et route rétablies                        |
| 11:35 | 4. Persistance                          | Tests avec`down` et `down -v`, `docker volume inspect`                                             | Test sans volume à faire                                                                                         |                                                      |
| 11:55 | 5. Couches et cache                     | Mesure des durées de construction,`docker history`, `docker images`                               |                                                                                                                   |                                                      |
| 12:01 | 6. Défi B et vérifications            | Tests sur l'hôte, lancement avec`php -S`, ajout du `healthcheck`                                  | Résultat du`healthcheck` à vérifier                                                                            |                                                      |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse :
>
> `--rm` supprime automatiquement le conteneur quand il s'arrête, pour ne pas accumuler des conteneurs inutiles
>
> `-v` monte un volume : ici, mon dossier courant est relié au dossier `/app` du conteneur. Le conteneur peut donc lire mon code, et ce qu'il écrit (comme `vendor/`) reste sur mon PC.
>
> La version de PHP du conteneur peut être différente de celle de ma machine parce que le conteneur est isolé et utilise le PHP de son image (ici 8.3, choisie dans la commande). Donc l'application s'exécute avec la version du conteneur pas avec celle de mon PC et elle reste la même d'une machine à l'autre

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : On copie pour réutiliser ces deux fichiers qui ne changent pas, Docker réutilise la couche de `composer install` au lieu de retélécharger les dépendances. Docker réutilise les couches en cache (`CACHED`). Pour /public c est pour que seuls les fichiers destinés au navigateur soient accessibles, ce qui protège les données sensibles.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :
>
> La configuration vient de l'environnement pour rendre l'application portable et éviter de modifier le code selon l'environnement d'exécution
>
> `docker compose down` supprime les conteneurs, mais conserve les volumes et les données mais docker compose down -v` supprime aussi les volumes et donc les données qu'ils contiennent.
>
> Le prêt reste donc présent après un redémarrage avec `docker compose up` comme dans la partie

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :
>
> Docker stocke le volume /var/lib/docker/volumes/seance-06_donnees/_data, comme indiqué par la commande `docker volume inspect`.
>
> Les données qui méritent un volume sont principalement la base de données SQLite (`pret.sqlite`), car elle contient les équipements, les emprunts et les informations enregistrées

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si `COPY composer.json composer.lock` et `RUN composer install` étaient placés après `COPY . .`, chaque modification du code invaliderait le cache Docker et relancerait l'installation des dépendances Composer, même si `composer.json` et `composer.lock` n'ont pas changé. Docker réutilise le cache tant que les fichiers Composer restent identiques.

---

## 3. Vérifications de l'application conteneurisée


| Test                                                                              | Résultat observé                                                                                                      | Conforme à l'attendu ? |
| --------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------- | ----------------------- |
| `docker compose up --build` : application accessible sur `http://localhost:8080`  | Conteneur démarré, application accessible après correction des erreurs. Page blanche après la création d'un prêt. | Partiellement           |
| Logs du premier démarrage : création de la base                                 | « Première exécution : création de la base », « Base créée : 4 équipements »                                  | okk                     |
| Logs d'un second démarrage : pas de recréation                                  | Aucun message de création                                                                                              | ok                      |
| Prêt créé, puis`docker compose down` et `docker compose up` : prêt présent ? | oui                                                                                                                     | ok                      |
| `docker compose down -v` puis `docker compose up` : état de la base              | Volume supprimé puis recréé, base réinitialisée avec 4 équipements                                                | ok                      |
| Application lancée sans Docker (`php -S localhost:8000 -t public`)               | Application accessible sur le port 8000                                                                                 | ok                      |
| `php tests/modeles.php` sur la machine hôte                                      | Les 10 tests affichent`OK`                                                                                              |                         |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : a base n'est pas recréée après `down` puis `up` , `down -v`** : le volume est supprimé, la base est recréée au démarrage.
- **Expérience B : durée de la 2e construction sans modification** : environ 2,4 s avec `docker compose up --build`
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : **9,5 s**. Les étapes 2 à 7 restent en cache ; les étapes **8 à 13** sont recalculées
- **Expérience B : taille de l'image et couche la plus lourde** : image **775 MB** sur le disque, **366 MB**, un `RUN apt-get update...` de l'image de base `php:8.3-apache`, juste après `ENV PHPIZE_DEPS`

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

* **Partie / niveau** : Partie 1 / niveau 1 (guidé)
* **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai lancé les commandes et répondu aux questions mais demande des verifications avec une IA
* **Prompt envoyé** : « Voila ma comprehension dis moi mon erreur » (avec les 3 questions et mes réponses)
* **Réponse retenue (résumé)** : `--rm` supprime le conteneur à son arrêt, `-v` relie un dossier de mon PC à un dossier du conteneur, et la version de PHP est celle de l'image demandée
* **Réponse rejetée ou modifiée, avec la raison** : correction de ma comprehension
* **Vérification effectuée** : `docker ps -a` ne montre aucun conteneur `php` lancé avec `--rm`, alors que les `hello-world` lancés avant sont restés
* **Apprentissage** : J'ai compris que les options Docker ont chacune un rôle précis : certaines contrôlent la durée de vie du conteneur, d'autres permettent de partager des fichiers

### Échange n° 2

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** : plus comprehension
- **Prompt envoyé** : « Pourquoi copier `composer.json` et `composer.lock` avant le reste du code dans le Dockerfile ? »
- **Réponse retenue (résumé)** : Docker utilise le cache pour éviter de réexécuter les instructions dont les fichiers n'ont pas changé. Les dépendances Composer ne sont donc pas réinstallées à chaque modification du code.
- **Réponse rejetée ou modifiée, avec la raison** : Aucun
- **Vérification effectuée** : Comparaison des résultats de `docker compose up --build` et observation des étapes indiquées comme `CACHED`
- **Apprentissage** : J'ai compris que l'ordre des instructions dans un Dockerfile permet de gagner du temps lors des reconstructions de l'image

### Échange n° 3

- **Partie / niveau** : Partie 4 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : J'ai observé le comportement de la base après les commandes `down` et `down -v`, mais je voulais mieux comprendre où les données étaient conservées.
- **Prompt envoyé** : « Où Docker stocke-t-il les volumes sur ma machine et quelles données de mon application doivent être conservées ? »
- **Réponse retenue (résumé)** : Docker stocke les volumes dans un emplacement géré par son moteur. Dans mon projet, le volume `donnees` permet de conserver le fichier `pret.sqlite` même lorsque le conteneur est supprimé.
- **Réponse rejetée ou modifiée, avec la raison** : Aucun
- **Vérification effectuée** : Utilisation de `docker volume inspect` et vérification de la présence du prêt après `docker compose down` puis `docker compose up`
- **Apprentissage** : J'ai compris que le volume permet de séparer les données de l'application du cycle de vie du conteneur

### Échange n° 4

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : J'ai écrit mon fichier `docker-compose.yml`, mais j'avais des difficultés à organiser correctement les services et à comprendre certaines erreurs de configuration.
- **Prompt envoyé** : « Corrige mon fichier Docker Compose et explique les erreurs de structure et d'indentation. »
- **Réponse retenue (résumé)** : Un seul bloc `services` doit contenir le service `web`. Le `healthcheck` doit être placé dans ce service et le volume `donnees` doit être déclaré séparément à la racine du fichier.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée, j'ai conservé les paramètres de configuration de mon projet.
- **Vérification effectuée** : Relecture du fichier `docker-compose.yml` et vérification avec `docker compose ps`.
- **Apprentissage** : J'ai compris l'importance de respecter la structure YAML et de placer chaque configuration au bon niveau.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : comprehension
- **Prompt envoyé** : « Vérifie mes réponses sur les différences entre une image et un conteneur, les volumes, le cache Docker et les variables d'environnement. »
- **Réponse retenue (résumé)** : Une image sert de modèle pour créer un conteneur, un volume conserve les données, le cache accélère les constructions et les variables d'environnement permettent de configurer l'application sans modifier le code.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai reformulé certaines réponses pour utiliser mes propres mots et éviter les explications trop techniques.
- **Vérification effectuée** : Relecture des réponses et comparaison avec les manipulations réalisées pendant le TP.
- **Apprentissage** : J'ai pu apprenre les notions abordées pendant la séance et identifier celles que je dois encore approfondir

---

## 6. Erreurs et corrections


| Message d'erreur exact                                                                                                                        | Cause trouvée                                                 | Correction                                           | Comment l'éviter                                                    |
| --------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------- | ---------------------------------------------------- | -------------------------------------------------------------------- |
| `failed to connect to the docker API at npipe:////./pipe/dockerDesktopLinuxEngine; check if the path is correct and if the daemon is running` | Le moteur Docker n'était pas démarré                        | Ouverture de Docker Desktop                          | Vérifier « Engine running » avant de commencer                    |
| `create $(pwd): "$(pwd)" includes invalid characters for a local volume name`                                                                 | CMD ne reconnaît pas`$(pwd)`                                  | Remplacement par`"%cd%"`                             | Adapter la syntaxe au terminal utilisé                              |
| `Warning: Constant DB_FILE already defined in /app/config/config.php on line 5`                                                               | La constante était définie deux fois                         | Ajout de`if (!defined('DB_FILE'))`                   | Vérifier si une constante existe avant de la définir               |
| `Syntax error on line 1 of /etc/apache2/conf-enabled/application.conf: Invalid command '```apache'`                                           | Balises Markdown copiées dans`docker/apache.conf`             | Suppression des balises et reconstruction de l'image | Relire les fichiers après un copier-coller                          |
| `Uncaught Error: Undefined constant "NOM_APPLICATION" in /var/www/html/app/Views/layout.php:9`                                                | Constante absente de`config/config.php` après la modification | Rétablissement de la constante                      | Ne modifier que la partie concernée, puis tester dans le navigateur |
| `Method Not Allowed. Allowed Methods are: POST, OPTIONS`                                                                                      | Route`GET /prets/nouveau` absente                              | Ajout de la route vers`formulaire`                   | Comparer les routes avec la séance précédente                     |
|                                                                                                                                               |                                                                |                                                      |                                                                      |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : ajout d'un `healthcheck` au service `web` dans `docker-compose.yml`. Il appelle `http://localhost/` avec `curl -f` depuis le conteneur (port 80), toutes les 10 s, avec un délai maximal de 3 s, 3 essais et 10 s de tolérance au démarrage. Vérification avec `docker compose ps`.
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** : le test ne vérifie que la page `/`

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

Une image est un modèle qui contient les éléments nécessaires pour exécuter une application. Un conteneur est une instance de cette image en cours d'exécution

**2. Rôle d'un volume et exemple de donnée à y placer**

Un volume permet de conserver les données même si le conteneur est supprimé. Par exemple, on peut y stocker la base de données SQLite

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

Docker utilise un système de cache. En plaçant les instructions qui changent rarement en premier, on évite de les réexécuter à chaque modification du code et on accélère la construction

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

Cela permet de modifier la configuration sans changer le code source, notamment pour adapter l'application à différents environnements

**5. À quoi sert un fichier `.dockerignore` ?**

Il permet d'exclure certains fichiers et dossiers du contexte de construction Docker, afin de réduire sa taille et d'éviter de copier des fichiers inutiles

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

* Docker facilite l'installation et garantit un environnement de travail identique sur différentes machines surtout pour un etudiant
* **Limite :** Il peut consommer beaucoup de ressources sur un ordinateur peu puissant.

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement des volumes Docker et leur rôle dans la persistance des données.
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : La configuration du `healthcheck` dans le fichier `docker-compose.yml`, notamment les paramètres `interval`, `timeout` et `retries`.
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite stocke les données dans un fichier tandis qu'un serveur de base de données fonctionne avec un service dédié
  2. SQLite ne nécessite pas d'installation d'un serveur, contrairement à PostgreSQL ou MySQL.
  3. Un serveur de base de données permet généralement de gérer plusieurs connexions simultanées plus efficacement

### Niveau perçu après la séance


| Compétence                                              | 1  | 2  | 3  | 4  |
| -------------------------------------------------------- | -- | -- | -- | -- |
| Lancer et arrêter un conteneur                          | ☐ | ☐ | ☑ | ☐ |
| Lire un`Dockerfile`                                      | ☐ | ☐ | ☑ | ☐ |
| Écrire un fichier Docker Compose                        | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données           | ☐ | ☐ | ☑ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X]  `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [X]  Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-06/` du dépôt public
- [X]  Captures dans `journal/seance-06/captures/`
- [X]  Sources placées dans `seance-06/`, commits poussés
- [X]  Tag `seance-06` créé et poussé
