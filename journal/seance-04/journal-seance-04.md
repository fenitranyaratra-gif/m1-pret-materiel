# Journal de la séance 4 : MVC fait maison


|                                |                                                         |
| ------------------------------ | ------------------------------------------------------- |
| **Numéro ETU**                | ETU003577                                               |
| **Nom et prénom**             | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                       | 28/12/2026                                              |
| **Durée réelle**             | 5h                                                      |
| **Dépôt public**             | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-04/journal-seance-04.md`                |
| **Dernier commit**             | 28/12/2026 a 16h                                        |
| **Système et version de PHP** | Windows PHP 8.3.38                                      |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                                               | 1  | 2  | 3  | 4  |
| --------------------------------------------------------- | -- | -- | -- | -- |
| Écrire une classe PHP (méthodes, propriétés,`static`) | ☐ | ☑ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur                      | ☐ | ☑ | ☐ | ☐ |
| Écrire un test automatisé simple                        | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches         | ☐ | ☑ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes


| Heure | Partie | Actions réalisées                                                                 | Difficulté rencontrée                                                                                 | Solution trouvée                                                                             |
| ----- | ------ | ----------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| 11:30 | 1      | Classes`Database` et `Equipement`                                                   | Aucun                                                                                                   | Aucun                                                                                         |
| 13:00 | 2      | `autoload.php` et `public/index.php`                                                | Aucun                                                                                                   | Aucun                                                                                         |
| 13:40 | 3      | `Request`, `Controller`, `Router`, 3 contrôleurs, modèle `Pret`, vues déplacées | `routes.php` renvoyait `1`, variables des vues différentes, `NOM_APPLICATION` et `url()` non définies | `return` du tableau, noms alignés, constante dans `config.php`, fonctions dans `helpers.php` |
| 14:25 | 4      | Script`tests/modeles.php` avec 10 vérifications                                    | Aucun                                                                                                   | Aucun                                                                                         |
| 15:00 | 5      | Règle des 14 jours et audit`grep`                                                  | La 3ᵉ commande avec guillemets doubles ne détecte rien                                                | Guillemets simples ; les trois commandes n'affichent rien                                     |
| 15:20 | 6      | Méthode`json()` et route `/api/equipements`                                        | Aucun                                                                                                   | Aucun                                                                                         |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :`static` appartient à la classe et non à un objet on peut l'appeler directement avec le nom de la classe, sans créer une instance.
> Pour la connexion à la base de données c'est pour éviter de créer une nouvelle connexion à chaque appel comme dans la séance 3
>
> * `self::` c est pour accéder aux propriétés et méthodes statiques de la classe actuelle
> * `$this->` permet d'accéder aux propriétés et méthodes d'un objet

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : il appelle la fonction du chargeur lorsqu'il rencontre une classe qui n'a pas encore été chargée. Apres test si PHP a besoin de cette classe une erreur se produit `Class not found` se produit

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Parce qu'elle n'est pas appelée seulement par les contrôleurs le routeur s'en sert aussi pour les erreurs 404 et 405. Les règles sont écrites à un seul fichier et on ne les modifie qu'une fois si on doit modifier

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les composants `Request`, le routeur, les contrôleurs et les vues car ils dépendent d'une requête HTTP et du navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un seul fichier modifié : `app/Models/Pret.php`, méthode `valider()` En séance 2, c'était `formulaire.php` mélangée au SQL et au HTML

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)


| Test                                                          | Résultat observé                                                           | Conforme à l'attendu ? |
| ------------------------------------------------------------- | ---------------------------------------------------------------------------- | ----------------------- |
| Nombre de vérifications écrites et nombre réussies         | 10 écrites 10 réussies                                                     | oui                     |
| `grep -rn "Database" app/Controllers app/Views`               | Aucune ligne                                                                 | oui                     |
| `grep -rnE "echo                                              | Aucune ligne                                                                 | oui                     |
| `grep -rnE "\$_GET                                            | Aucune ligne                                                                 | oui                     |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200 : pages, 404 : adresse ou équipement inconnu , 405 : mauvaise méthode | oui                     |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : un prêt ne peut pas dépasser 14 jours. 1 fichier modifié : \`app/Models/Pret.php\`, méthode \`valider()\`.
- **Même modification dans la séance 2 : fichiers concernés** : 1 fichier, \`formulaire.php\` où la validation est mélangée au SQL et au HTML
- **Conclusion sur la séparation des responsabilités** : En séance 2, elle est liée à une seule page et ne peut être testée qu'en passant par le formulaire

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

* **Partie / niveau** : Partie 2 – Niveau 1
* **Essai seul avant le prompt (durée, résultat)** : une erreur indiquant que la constante `RACINE` n'était pas définie
* **Prompt envoyé** : «Comment définir la constante RACINE dans config.php ?
* **Réponse retenue (résumé)** : Utiliser `define('RACINE', dirname(__DIR__));` pour définir le chemin absolu de la racine du projet
* **Réponse rejetée ou modifiée, avec la raison** : Aucun
* **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `config.php` et exécution de `php essai.php` pour vérifier que la constante est correctement définie
* **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser `dirname(__DIR__)` pour récupérer le chemin du dossier parent et à définir une constante PHP avec `define() similaire dans la seance 3

### Échange n° 2

* **Partie / niveau** : Partie 3 – Niveau 2
* **Essai seul avant le prompt (durée, résultat)** : certaines erreurs ne s'affichaient pas dans le navigateur, ce qui rendait le débogage difficile
* **Prompt envoyé** : « Comment afficher les erreurs PHP lorsqu'elles ne s'affichent pas dans le navigateur ? »
* **Réponse retenue (résumé)** : Ajouter `error_reporting(E_ALL);` et `ini_set('display_errors', '1');` au début du fichier `index.php`
* **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée
* **Vérification effectuée (documentation, test, relecture du code)** : Ajout des deux instructions dans `public/index.php`, puis vérification de leur présence avant les `require`.
* Apprentissage (une phrase, avec vos mots) : J'ai appris à activer l'affichage des erreurs PHP pour identifier plus facilement les problèmes

### Échange n° 3

* **Partie / niveau** : Partie 4 – Niveau 2
* **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de définir le chemin de la base de données, mais je ne savais pas comment créer un fichier temporaire.
* **Prompt envoyé** : « Comment définir un fichier SQLite temporaire en PHP pour tester mes modèles sans modifier ma vraie base de données ? »
* **Réponse retenue (résumé)** : Utiliser `sys_get_temp_dir()` pour récupérer le dossier temporaire et construire le chemin de la base avec `tempnam()`.
* **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée.
* **Vérification effectuée (documentation, test, relecture du code)** : Vérification du chemin généré et exécution du script pour confirmer que la base temporaire est créée.
* **Apprentissage (une phrase, avec vos mots)** : J'ai appris à créer une base SQLite temporaire pour effectuer des tests sans toucher à mes données réelles.

### Échange n° 4

* **Partie / niveau** : Partie 6 – Niveau 3
* **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de renvoyer les équipements sous forme de JSON
* **Prompt envoyé** : « Comment transformer un tableau PHP en réponse JSON ? »
* **Réponse retenue (résumé)** : Utiliser `json_encode()` pour convertir les données PHP en JSON.
* **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée.
* **Vérification effectuée (documentation, test, relecture du code)** : Tester la conversion avec `json_encode()` et vérifier le résultat obtenu
* **Apprentissage (une phrase, avec vos mots)** : convertir les données PHP en JSON pour les transmettre à une application

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.


| Message d'erreur exact                                                    | Cause trouvée                                                    | Correction                                                            | Comment l'éviter                                                                           |
| ------------------------------------------------------------------------- | ----------------------------------------------------------------- | --------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- |
| `Fatal error: Uncaught Error: Undefined constant "RACINE" in essai.php:4` | La constante`RACINE` n'était pas définie avant son utilisation. | RACINE`dans`config/config.php`avec`define('RACINE', dirname(__DIR__)) | Vérifier que les fichiers de configuration sont chargés avant d'utiliser leurs constantes |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : ajout d'une méthode \`json()\` dans le contrôleur de base (code de statut, en-tête \`Content-Type\`, encodage), puis d'une méthode \`api()\` dans \`EquipementController\` qui réutilise \`Equipement::tous()\`, et de la route \`GET /api/equipements\`
- **Résultat** (captures dans `journal/seance-04/captures/`) : ok
- **Limites constatées** : les erreurs 404 et 405 de l'API sont renvoyées en HTML et non en JSON, la route est en lecture seule et sans authentification

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

* Le modèle s'occupe des données et des règles de gestion
* La vue sert à afficher les informations en HTML
* Le contrôleur récupère la requête, fait appel au modèle et choisit quoi afficher ou vers quelle page rediriger

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

* Le modèle ne doit pas gérer l'affichage HTML ni récupérer directement les données avec `$_GET` ou `$_POST`
* La vue et le contrôleur ne doivent pas contenir de requêtes SQL ni appeler directement `Database

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

PHP fait appel au chargeur lorsqu'une classe est utilisée pour la première fois pour éviter de faire un `require` pour chaque fichier

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

Pour tester plus rapidement les fonctionnalités et de vérifier plusieurs cas automatiquement et on utilise une base temporaire pour ne pas modifier les vraies données

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

Une méthode `static` appartient à la classe et peut être appelée sans créer d'objet, par exemple `Equipement::trouver(3)`

Une méthode d'instance nécessite de créer un objet et permet d'utiliser `$this` comme `$requete->chemin()`

**6. Deux limites de ce MVC fait maison**

* Les formulaires ne sont pas encore protégés
* Le routeur reste assez simple et les modèles sont difficiles à tester séparément parce qu'ils utilisent directement la connexion à la base de données

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement de l'architecture MVC vraiment crees
- **Une notion encore floue** : Le fonctionnement de l'architecture MVC
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `pl_autoload_register()` dans `app/autoload.php`.
- **Part du travail assistée par l'IA** (estimation en %) : 35%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1.Le chargeur automatique
- 2.Le système de routage des URL
  3.Le moteur de vues avec échappement twig
- **Question à poser en début de séance 5** :  Comment savoir quand il devient intéressant d'utiliser une bibliothèque ou un framework plutôt que de développer soi même certaines fonctionnalités ?

### Niveau perçu après la séance


| Compétence                                               | 1  | 2  | 3  | 4  |
| --------------------------------------------------------- | -- | -- | -- | -- |
| Écrire une classe PHP (méthodes, propriétés,`static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur                      | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple                        | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches         | ☐ | ☐ | ☐ | ☑ |

---

## 10. Liste de contrôle avant rendu

- [X]  `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [X]  Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-04/` du dépôt public
- [X]  Captures dans `journal/seance-04/captures/`
- [X]  Sources placées dans `seance-04/`, commits poussés
- [X]  Tag `seance-04` créé et poussé
