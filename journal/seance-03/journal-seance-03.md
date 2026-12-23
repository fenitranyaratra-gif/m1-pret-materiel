# Journal de la séance 3 : point d'entrée unique et routage


|                                |                                                         |
| ------------------------------ | ------------------------------------------------------- |
| **Numéro ETU**                | ETU003577                                               |
| **Nom et prénom**             | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                       | 23/12/2026                                              |
| **Durée réelle**             | 5 Heures                                                |
| **Dépôt public**             | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-03/journal-seance-03.md`                |
| **Dernier commit**             | 23/12/2026 à 15:15                                     |
| **Système et version de PHP** | Windows PHP 8.3.38                                      |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                                           | 1  | 2  | 3  | 4  |
| ----------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)             | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple             | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers               | ☐ | ☒ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                | ☒ | ☐ | ☐ | ☐ |

Les trois défauts de la séance 2 que j'ai repérés à la fin du TP précédent.

1. Certaines parties se répetent
2. Mélanges de HTML et requetes avec PHP
3. Certaines codes peuvent être regroupées dans des fonctions

---

## 2. Journal des étapes


| Heure | Partie | Actions réalisées                                                                                                     | Difficulté rencontrée                                      | Solution trouvée                                                            |
| ----- | ------ | ----------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------ | ---------------------------------------------------------------------------- |
| 9:20  | 1      | Création d'un point d'entrée unique**public/index.php**                                                               | Une seule connexion                                          | Utilisation static lors de la déclaration du variable                       |
| 10:20 | 2      | Compléter les trous, tester pour les routes                                                                            | Aucun                                                        | Aucun                                                                        |
| 11:00 | 3      | Migrer l'application selon le cahier des charges                                                                        | Utilisation de`ob_start()` et récupération du contenu HTML | Utilisation de`ob_get_clean()` pour récupérer le contenu dans une variable |
| 13:00 | 4      | Tester le routeur et corriger                                                                                           | Aucun                                                        | Aucun                                                                        |
| 13:50 | 5      | Déplacer temporairement la base dans`public/`, tester les accès, noter les codes HTTP, puis la remettre dans `data/`. | Aucun                                                        | Aucun                                                                        |
| 14:25 | 6      | Message de confirmation défi B                                                                                         | Aucun                                                        | Aucun                                                                        |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans `rtrim`, `/equipements` correspond à la route mais `/equipements/` non le routeur répond 404. Avec `rtrim`, la barre finale est retirée et les deux adresses affichent la même page
>
> Il est passé au racine du serveur car c est celui qu on expose lors du lancement et évitez qu'on expose les autres fichiers

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` permet de transmettre les éléments d'un tableau comme arguments d'une fonction.
> 404 signifie que le chemin demandé n'existe pas et la 405 signifie que le chemin existe, mais que la méthode HTTP utilisée n'est pas autorisée.
> intval()` permet de convertir les valeurs transmises aux fonctions sont bien des nombres entiers plutôt que des chaînes de caractères

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul public/index.php est accessible et toutes les requêtes passent par `index.php`, qui choisit l'action grâce au routeur
>
> Les pages répétaient l'appel de `db.php` et la connexion. Les pages d'affichage sont réunis dans `layout.php`, appelé par `vue()`. Les contrôles d'erreur (404, 405) et les redirections sont regroupés dans `erreur()`, le routeur et `rediriger()`. La connexion est centralisée dans `connecter()`

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de données doivent être placés **en dehors du dossier public**. Le serveur n'expose que `public/`, qui contient uniquement `index.php` et les fichiers destinés au navigateur

---

## 3. Tests du routeur (partie 4)


| Test                                        | Résultat observé                  | Conforme à l'attendu ? |
| ------------------------------------------- | ----------------------------------- | ----------------------- |
| `GET /`                                     | Dans page Accueil                   | oui                     |
| `GET /equipements/`                         | Dans liste équipements             | oui                     |
| `GET /equipements/3?q=x`                    | Details de Raspberry id=3           | oui                     |
| `GET /equipements/999`                      | Erreur 404 Équipement introuvable | oui                     |
| `GET /equipements/abc`                      | Erreur 404 Équipement introuvable | oui                     |
| `POST /equipements`                         | Erreu 405 avec postman              | oui                     |
| `GET /prets/3/retour`                       | Erreu 405 avec postman              | oui                     |
| `POST /prets/3/retour` (prêt déjà rendu) | Erreur 404 avec postman            | oui                     |
| `GET /index.php`                            | Erreur 404 page introuvable         | oui                     |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : **`/pret.sqlite`, base dans `public/`** : attendu **200**, le fichier de la base est téléchargé
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : attendu **404** pour `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite`, car ces fichiers sont hors de `public/`
- **Explication du risque** :tout fichier placé dans le dossier public peut être téléchargé par quiconque connaît ou devine son nom et donc on peut avoir la base sans passer par l'application
- **Règle d'architecture retenue** : le dossier public ne contient que `index.php` et les fichiers destinés au navigateur

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 , niveau 1 (compréhension)
- **Essai seul avant le prompt (durée, résultat)** : la fonction rtrim j ai utilisé mais je comprenais pas j'ai vu le nom de la fonction dans la question
- **Prompt envoyé** : Comment marche `rtrim` ?
- **Réponse retenue (résumé)** : `rtrim()` permet de supprimer les espaces ou les caractères indiqués à la fin d’une chaîne de caractères
- **Réponse rejetée ou modifiée, avec la raison** : Aucune
- **Vérification effectuée (documentation, test, relecture du code)** : J’ai regardé des exemples pour comprendre la différence entre `trim()`, `ltrim()` et `rtrim()`
- **Apprentissage (une phrase, avec vos mots)** : J’ai appris que `rtrim()` right trim supprime les caractères à la fin d’une chaîne, tandis que `trim()` les supprime au début et à la fin

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** : (15 min) utilisation d une variable $pdo mais qui a été initialisé a chq fois
- **Prompt envoyé** : Comment faire en sorte qu’une variable soit initialisée une seule fois en PHP ?
- **Réponse retenue (résumé)** : Utiliser static lors de sa déclaration
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Test de connection
- **Apprentissage (une phrase, avec vos mots)** : Utiliser static pour qu une variable ne s initialise pas a chq fois

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : (15 min) utiliser ob_start mais avec erreur
- **Prompt envoyé** : Comment utiliser ob_start et ob_clean ?
- **Réponse retenue (résumé)** : `ob_start()` permet de commencer à capturer le contenu généré, tandis que `ob_clean()` vide le tampon sans le fermer.
- **Réponse rejetée ou modifiée, avec la raison** : Aucun
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai repris un exemple de code et testé les fonctions pour comprendre leur fonctionnement et vérifier le résultat.
- **Apprentissage (une phrase, avec vos mots)** : 'ai appris que `ob_start()` permet de stocker temporairement le HTML généré pour pouvoir le récupérer avec `ob_get_clean()`

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.


| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | -------------- | ---------- | ----------------- |
|                        |                |            |                   |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Doucumentation sur l'utilisation de la session PHP,`session_start()` dans `index.php`, `definir_message()` après le `commit()`, puis `lire_message()` dans `layout.php`, qui affiche le message et le supprime avec `unset`
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :
  * un nouveau message remplace le précédent s'il n'a pas encore été affiché

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

C est `public/index.php` : il reçoit toutes les requêtes et le routeur choisit l'action à exécuter et évite de répéter dans chaque page la connexion la mise en page et les contrôles comme la séance 2.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

Seuls les fichiers de `public/` sont accessibles par une adresse pour éviter que les donnees sensibles sont accede par le visiteur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

`$_SERVER['REQUEST_URI']` contient le chemin et les paramètres, par exemple `/equipements/3?q=cam`. `parse_url(..., PHP_URL_PATH)` isole le chemin, et `rtrim` retire la barre finale, sauf pour `/`

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 : la page ou la ressource demandée n'existe pas et 405 : le chemin existe, mais pas pour cette méthode

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

`ob_start()` met l'affichage du gabarit dans un tampon. `ob_get_clean()` le récupère dans `$contenu` et vide le tampon, puis `layout.php` l'affiche

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

`action_enregistrer()` mélange validation requêtes SQL et affichage
Les actions sont des fonctions globales, sans structure par objet.

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement du routeur et la différence entre les erreurs 404 et 405
- **Une notion encore floue** : Le rôle de `array_map()` et du déballage `...` dans l'appel d'une fonction
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `$action(...array_map('intval', $trouve));`
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.Accès aux données mélangé à la logique
  2.Validation enfermée dans l'action
  3.Les actions sont des fonctions globales
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance


| Compétence                                           | 1  | 2  | 3  | 4  |
| ----------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)             | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple             | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers               | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web                | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X]  `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X]  Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-03/` du dépôt public
- [X]  Captures dans `journal/seance-03/captures/`
- [X]  Sources placées dans `seance-03/`, commits poussés
- [X]  Tag `seance-03` créé et poussé
