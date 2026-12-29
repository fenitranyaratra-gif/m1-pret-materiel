# Journal de la séance 5 : Flight PHP


|                                            |                                                         |
| ------------------------------------------ | ------------------------------------------------------- |
| **Numéro ETU**                            | ETU003577                                               |
| **Nom et prénom**                         | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                                   | 29/12/2026                                              |
| **Durée réelle**                         | 4h                                                      |
| **Dépôt public**                         | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal**                   | `journal/seance-05/journal-seance-05.md`                |
| **Dernier commit**                         | 29/12/2026 a 16h15                                      |
| **Système et version de Composer et PHP** | Windows PHP 8.3.38                                      |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                                                          | 1  | 2  | 3  | 4  |
| -------------------------------------------------------------------- | -- | -- | -- | -- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)            | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes                                | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque                              | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework                                    | ☐ | ☑ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

---

## 2. Journal des étapes


| Heure | Partie | Actions réalisées                                                                          | Difficulté rencontrée                                                          | Solution trouvée                                                         |
| ----- | ------ | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| 13:00 | 1      | Installation de Composer et de Flight, autoload PSR-4, suppression de`app/autoload.php`      | Composer n'était pas installé                                                  | Installation avec Composer-Setup.exe                                      |
| 13:40 | 2      | Point d'entrée, routes Flight, contrôleurs en classes simples                              | « Not found » (routes manquantes), puis erreur 500 (`afficher()` non définie) | Routes rétablies,`afficher()` et `erreur()` ajoutées dans `helpers.php` |
| 14:20 | 3      | Migration des contrôleurs et des vues, page active, tests avec`curl` et `tests/modeles.php` | Deux en-têtes affichés                                                         | ___                                                                       |
| 14:55 | 4      | Tableau de comparaison entre la séance 4 et Flight                                          | Aucun                                                                            | Aucun                                                                     |
| 15:03 | 5      | Lecture de`Route.php`, `Router.php` et `Engine.php`                                          | Trouver les lignes concernées                                                   | Recherche avec`findstr /n`                                                |
| 15:15 | 6      | Défi A :`/api/equipements` et `/api/equipements/@id` avec 404 en JSON                       | ___                                                                              | ___                                                                       |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la liste exacte des paquets installés on le lock, y compris les dépendances de Flight s'il y en a, avec leur version précise et l'endroit d'où ils viennent. On le versionne pour que tout le monde  pour que qd qlq le prend fait que ca marche
>
> `composer install` installe les versions notées dans `composer.lock`, sans les changer. `composer update` cherche les versions les plus récentes autorisées par `composer.json`, les installe et réécrit `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur dans la route, je donne seulement `[EquipementController::class, 'detail']`  mon code ne fait jamais `new EquipementController()`
> message : 500 Internal Server Error Flight extrait les paramètres de l'URL sous forme de chaînes : pour `/equipements/2`, il passe "2" et non 2

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge le routage, la lecture de la requête, le rendu des vues, les réponses 404 et 405 et la redirection. Composer remplace notre chargeur de classes. Il reste à notre charge les modèles et l'accès aux données, la vlidation, les règles metier

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight renvoie aussi 405 pour `GET /prets/3/retour`, mais en texte brut sans la mise en page Flight accepte aussi par défaut un `/` final et ignore la casse de l'adresse elle montre ce qui est réellement exécuté dans la version installée, y compris des détails qu'on ne remarque pas en suivant seulement les exemples, comme l'expression régulière construite ou les codes par défaut.

---

## 3. Vérifications des routes avec Flight


| Test                                                                  | Résultat observé | Conforme à l'attendu ? |
| --------------------------------------------------------------------- | ------------------ | ----------------------- |
| `GET /`                                                               | 200                | Oui                     |
| `GET /equipements/2`                                                  | 200                | Oui                     |
| `GET /equipements/abc`                                                | 404                | Oui                     |
| `GET /equipements/999`                                                | 404                | Oui                     |
| `POST /prets/nouveau` avec des données invalides                     | 422                | Oui                     |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303                | Oui                     |
| `GET /prets/3/retour` (route déclarée en POST seulement)            | 405                | Oui                     |
| `php tests/modeles.php`                                               | 10 test ok         | Oui                     |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, ligne 151, méthode `matchUrl()` : `preg_replace_callback` transforme `@id:[0-9]+` en `(?P<id>[0-9]+)`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 Method Not Allowed (`Allow: POST, OPTIONS`). `flight/net/Router.php` (lignes 283 à 287) repère la route dont l'adresse correspond mais pas la méthode, puis `_methodNotFound()` dans `flight/Engine.php` (ligne 912) envoie le 405.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 See Other, valeur par défaut de `_redirect()` dans `flight/Engine.php` (ligne 928), contre 302 en séance 4. Le 303 demande au navigateur de suivre la redirection en `GET` après un `POST`

---

## 5. Journal IA

### Échange n° 1

- **Partie / niveau** : Partie 1
- **Essai seul avant le prompt (durée, résultat)** : 15 min
- **Prompt envoyé** : Comment afficher les erreurs détaillées de Flight pendant le développement au lieu d'avoir juste erreur 500 ?
- **Réponse retenue (résumé)** : Cette configuration permet de désactiver la gestion automatique des erreurs par Flight afin de faciliter leur observation pendant le développement. Il faut cependant éviter de désactiver cette gestion en production.
- **Réponse rejetée ou modifiée, avec la raison** : Aucun
- **Vérification effectuée (documentation, test, relecture du code)** : Test de la configuration et observation du comportement de l'application.
- **Apprentissage (une phrase, avec vos mots)** : Il existe des paramètres de configuration dans Flight qui permettent d'adapter son comportement pendant le développement et le débogage

### Échange n° 2

- **Partie / niveau** : Partie 1
- **Essai seul avant le prompt (durée, résultat)** : 15 min. J'ai essayé de compléter la configuration `autoload` dans `composer.json`
- **Prompt envoyé** : Explique-moi comment fonctionne PSR-4 dans Composer avec l'espace de noms `App\` et le dossier `app/`. Pourquoi doit-on lancer `composer dump-autoload` après avoir modifié cette configuration ?
- **Réponse retenue (résumé)** : PSR-4 permet à Composer de retrouver automatiquement une classe à partir de son espace de noms et de son emplacement. `composer dump-autoload` régénère le chargeur automatique pour prendre en compte les changements.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Suppression de `app/autoload.php`, exécution de `composer dump-autoload` et lancement de `php tests/modeles.php`.
- **Apprentissage (une phrase, avec vos mots)** : Composer peut charger automatiquement mes propres classes si je lui indique leur organisation avec PSR-4.

### Échange n° 3

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai essayé de comprendre la syntaxe des routes avec les paramètres et les contraintes, notamment `@id:[0-9]+`.
- **Prompt envoyé** : Comment fonctionne cette syntaxe `Flight::route('GET /equipements/@id:[0-9]+', ...)` ?
- **Réponse retenue (résumé)** : `@id` définit un paramètre nommé qui sera transmis au contrôleur. `[0-9]+` impose que ce paramètre contienne uniquement un ou plusieurs chiffres.
- **Réponse rejetée ou modifiée, avec la raison** : Je n'ai pas remplacé la contrainte numérique par une route sans restrictionn
- **Vérification effectuée (documentation, test, relecture du code)** : Tests avec `/equipements/2` et `/equipements/abc`
- **Apprentissage (une phrase, avec vos mots)** : Une route Flight peut imposer un format précis aux paramètres directement dans sa déclaration.

### Échange n° 4

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai rencontré une erreur `TypeError`
- **Prompt envoyé** : Pourquoi Flight transmet-il un `string` alors que mon identifiant dans l'URL est numérique ?
- **Réponse retenue (résumé)** : Les paramètres extraits de l'URL sont transmis sous forme de chaînes de caractères. Il faut donc recevoir `string $id` dans le contrôleur, puis effectuer une conversion en entier avec `(int) $id` avant de l'utiliser.
- **Réponse rejetée ou modifiée, avec la raison** : Je n'ai pas conservé le type `int` directement dans la signature de la méthode
- **Vérification effectuée (documentation, test, relecture du code)** : Modification de la signature de `detail()` et test de `/equipements/2`.
- **Apprentissage (une phrase, avec vos mots)** : Une valeur numérique présente dans une URL reste une chaîne de caractères lorsqu'elle est transmise au contrôleur.

### Échange n° 5

- **Partie / niveau** : Partie 3
- **Essai seul avant le prompt (durée, résultat)** : 10 min
- **Prompt envoyé** : Après la migration vers Flight, j'obtiens une erreur `Call to undefined function App\Controllers\afficher()`. Pourquoi PHP cherche-t-il cette fonction dans le namespace de mon contrôleur ?
- **Réponse retenue (résumé)** : Les fonctions d'aide doivent être définies dans un fichier chargé avant leur utilisation. PHP recherche d'abord une fonction dans le namespace courant. Il faut donc charger `helpers.php` et utiliser les fonctions correctement.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Ajout de `afficher()` et `erreur()` dans `app/helpers.php`, puis test des pages
- **Apprentissage (une phrase, avec vos mots)** : Les fonctions d'aide doivent être chargées avant leur utilisation, même si les contrôleurs ne possèdent plus de classe parente.

### Échange n° 6

- **Partie / niveau** : Partie 3
- **Essai seul avant le prompt (durée, résultat)** : 5 min. J'ai eu du mal à retrouver les équivalents de `$_GET` et `$_POST` avec Flight.
- **Prompt envoyé** : Quelle est la différence entre `Flight::request()->query` et `Flight::request()->data` ? Comment récupérer le paramètre `q` envoyé dans une URL et les données d'un formulaire POST sans utiliser directement `$_GET` et `$_POST` ?
- **Réponse retenue (résumé)** : `query` permet d'accéder aux paramètres transmis dans l'URL avec GET, tandis que `data` permet d'accéder aux données envoyées dans le corps de la requête, notamment avec POST.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Tests de recherche d'équipements et de soumission du formulaire de prêt
- **Apprentissage (une phrase, avec vos mots)** : Flight fournit un objet de requête qui centralise la récupération des données envoyées par l'utilisateur

### Échange n° 7

- **Partie / niveau** : Partie 5
- **Essai seul avant le prompt (durée, résultat)** : 10 min
- **Prompt envoyé** : xplique-moi le fonctionnement de `preg_replace_callback` dans `matchUrl()` de flight
- **Réponse retenue (résumé)** : `preg_replace_callback` recherche les paramètres déclarés dans le motif de route et les remplace par des groupes nommés dans l'expression régulière. Cela permet à Flight de récupérer les valeurs correspondantes et de les transmettre au contrôleur.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture de `Route.php`, notamment de la méthode `matchUrl()` à la ligne 151, et recherche avec `findstr /n`.
- **Apprentissage (une phrase, avec vos mots)** : Lire le code source permet de comprendre comment une fonctionnalité annoncée dans la documentation est réellement exécuté


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.


| Message d'erreur exact                                                                                                                                                                                                                                                                                                                              | Cause trouvée                                                      | Correction                                                | Comment l'éviter                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------- | --------------------------------------------------------- | ------------------------------------------------------------------------------------- |
| `Fatal error: Uncaught Error: Call to undefined function App\Controllers\afficher() in D:\M1\Exo\m1-pret-materiel\seance-05\app\Controllers\AccueilController.php:10`                                                                                                                                                                               | La fonction`afficher()` n'existait pas encore dans `helpers.php`    | Ajout de`afficher()` et `erreur()` dans `app/helpers.php` | Créer les fonctions d'aide avant de les appeler, et tester après chaque contrôleur |
| `Fatal error: Uncaught TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in D:\M1\Exo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 and defined in D:\M1\Exo\m1-pret-materiel\seance-05\app\Controllers\EquipementController.php:20` | Flight passe les paramètres d'URL sous forme de chaînes           | Recevoir`string $id` puis convertir avec `(int) $id`      | Typer les paramètres d'URL en`string`                                                |
| `Warning: Constant DB_FILE already defined in D:\M1\Exo\m1-pret-materiel\seance-05\config\config.php on line 5`                                                                                                                                                                                                                                     | La constante est déjà définie avant le chargement de`config.php` | `defined('DB_FILE')                                       |                                                                                       |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : route \`GET /api/equipements\` conservée avec \`Flight::json\`, puis ajout de \`GET /api/equipements/@id\` avec la méthode \`apiDetail()\`. Un identifiant inconnu renvoie un message JSON avec le code 404
- **Résultat** (captures dans `journal/seance-05/captures/`) : ok
- **Limites constatées** : L'API est en lecture seule et n'a aucune authentification.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

Composer installe les bibliothèques et leurs dépendances, note leurs versions dans \`composer.lock\` et génère un chargeur automatique

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

\`vendor/\` contient du code téléchargé qu'on peut reconstruire avec \`composer install\`. \`composer.lock\` garantit que cette reconstruction utilise les mêmes versions partout

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

\`Flight::route()\` reçoit une méthode HTTP, un motif d'adresse et un tableau \`[Classe::class, 'methode']\`. Quand la requête correspond, Flight crée l'objet, appelle la méthode et lui passe les paramètres de l'URL sous forme de chaînes

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

La redirection utilise le code 303 au lieu de 302

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

L'accès aux données (modèles) et la validation des saisies

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

Ca évite de réécrire le routage et la gestion des requêtes. S'en passer convient à un très petit projet, ou pour apprendre le fonctionnement sans dépendance

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle de Composer et la déclaration des routes avec Flight
- **Une notion encore floue** : la façon dont Flight crée les contrôleurs
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : preg\_replace\_callback
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Résultat de l'installation de Docker (pour la séance 6)** : Installation succeed
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance


| Compétence                                                          | 1  | 2  | 3  | 4  |
| -------------------------------------------------------------------- | -- | -- | -- | -- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)            | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes                                | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☑ |
| Lire le code source d'une bibliothèque                              | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework                                    | ☐ | ☐ | ☑ | ☐ |

---

# 10. Comparaison partie 4 :


| Fonction                            | Séance 4                                              | Séance 5 (Flight)                                                                     | Lignes supprimées (estimation) |
| ----------------------------------- | ------------------------------------------------------ | -------------------------------------------------------------------------------------- | ------------------------------- |
| Lecture de la méthode et du chemin | `Request::methode()` et `chemin()`                     | `Flight::request()->method` et `->url`                                                 | 10                              |
| Correspondance des routes           | boucle +`preg_match` dans `Router`, table `routes.php` | `Flight::route('GET /equipements', …)`                                                | 20                              |
| Paramètres d'URL                   | captures regex +`intval`                               | `@id:[0-9]+` dans la route, reçu en argument (chaîne à convertir)                   | 3                               |
| Lecture de GET et POST              | `get()`, `post()`, `nettoyer()`                        | `Flight::request()->query` et `->data` (`trim` à faire soi-même)                     | ~12                             |
| Rendu des vues                      | `vue()` avec `extract` et tampon de sortie             | `Flight::render()` (échappement toujours à notre charge avec `e()`)                  | 8                               |
| Réponses 404 et 405                | fin de`repartir()` + `erreur()`                        | automatiques ; 404 personnalisée avec`Flight::map('notFound', …)`, 405 en texte brut | 10                              |
| Redirection                         | `rediriger()` (code 302)                               | `Flight::redirect()` (code 303)                                                        | 4                               |
| Chargement des classes              | `app/autoload.php`                                     | autoload PSR-4 de Composer                                                             | 10                              |

## 10. Liste de contrôle avant rendu

- [X]  `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [X]  `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-05/` du dépôt public
- [X]  Captures dans `journal/seance-05/captures/`
- [X]  Sources placées dans `seance-05/`, commits poussés
- [X]  Tag `seance-05` créé et poussé
