# Journal de la séance 2 : PHP à l'ancienne et SQLite


|                                |                                                         |
| ------------------------------ | ------------------------------------------------------- |
| **Numéro ETU**                | ETU003577                                               |
| **Nom et prénom**             | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                       | 22/12/2026                                              |
| **Durée réelle**             |                                                         |
| **Dépôt public**             | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`                |
| **Dernier commit**             | 22/12/2026 a 19:00                                      |
| **Système et version de PHP** | Windows PHP 8.3.38                                      |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées                   | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes


| Heure | Partie | Actions réalisées                                       | Difficulté rencontrée                                | Solution trouvée                                                                  |
| ----- | ------ | --------------------------------------------------------- | ------------------------------------------------------ | ---------------------------------------------------------------------------------- |
| 09:48 | 1      | Complétez les trous pour la base de données             | Trouver les constantes derrière la classe PDO dans db | Doucumentation et réference avec le test.php fait pour la préparation séance 02 |
| 11:27 | 2      | Remplacer le tableau statique par des données de la base | Utiilisation de certaines méthodes                    | Aide IA et utilisation du méthode appropriées                                    |
| 13:57 | 3      | Faire le formulaire selon le cahier des charges           | Recupérer le id dans le lien                          | Utilisation de GET                                                                 |
| 14:30 | 4      | Page Détail selon cahier des charges                     | Utilisation erreur 404, requetes prepares              | Utilisation des codes https                                                        |
| 15:15 | 5      | Factorisation avec include                                | Aucun                                                  | Aucun                                                                              |
| 16:00 | 6      | Reproduction des failles                                  | Compréhension des concaténation des pourquoi         | Compréhension a travers des tests                                                 |
| 17:15 | 7      | Défi retour de prêt A                                   | Aucun                                                  | Aucun                                                                              |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la deuxieme fois qu'on relance il recree les tables car dans le chema a chq fois il efface les tables avant de les créer, c est l exception de PDO qd il y a qlqchs qui échoue, il n est pas versionné car il est exclu avec git et il est géneré a chq execution

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= $x ?>` c est le raccourci de `<?php echo $x ?>` : il affiche une valeur sans utiliser php et (int) transforme l id en entier pour que l on utilise dans le lien

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Non le resultat n est pas la meme avec la redirection, F5 recharge seulement `detail.php` en GET : le formulaire n'est pas renvoyé. Sans redirection, le navigateur propose de renvoyer le formulaire, et le même POST est traité une seconde fois. On aurait un prêt en double

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Une vingtaine include fait que le code marche qd meme sans arreter tous le processus `include` affiche un avertissement et continue, `require` provoque une erreur fatale et arrête le scriptmais require montre un erreur et ne montre plus la page.
>
> Si on oublie de les définir ou utilise le même nom pour autre chose on a un avertissement ou un mauvais affichage.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :
>
> Donc d'après les expériences :
>
> * **Requête préparée** : protège la base de données contre les injections SQL lors de l'enregistrement ou de la recherche des données comme l'exp A
> * **Échappement HTML (**`e()`**)** : protège l'affichage dans le navigateur contre les scripts HTML dangereux
> * **Différence** : les deux sont complémentaires car l'une doit être appliquée pour la saisie et préparée à l'enregistrement et l'autre échappée à l'affichage

---

## 3. Tests du formulaire (partie 3)


| Test                                                                                    | Résultat observé                                                                               | Conforme au cahier des charges ? |
| --------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------ | -------------------------------- |
| Formulaire vide                                                                         | Messages d'erreur pour les champs vides                                                          | Ouii                             |
| E-mail invalide                                                                         | Erreur                                                                                           | Oui                              |
| Retour antérieur à la sortie                                                          | « Le retour est antérieur à la sortie » la saisie est conservée                             | Oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                       | Redirection vers`detail.php` le prêt apparaît dans l'historique, l'état passe à  Prêté  | Oui                              |
| Actualisation (F5) après enregistrement                                                | La page de détail se recharge, pas de second prêt                                              | Oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | « Équipement pas disponible » rien n'est enregistré                                          | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** :
  `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`

* **Recherche normale** : `Caméra` affiche seulement CA-007, Caméra.
* **Recherche `' OR '1'='1`** :
  * Les 4 équipements s'affichent
  * L'apostrophe saisie ferme le texte et la suite est lue comme du SQL et `LIKE '%'` accepte toutes les désignations

- **Correction appliquée** (copiez la ligne de code) :
  `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');`
  `$stmt->execute(["%$q%"]);`
- **Résultat après correction** :
  - aucun équipement affiché

### Expérience B : faille XSS

* **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
* **Valeur enregistrée** : `<script>alert('XSS')</script>`
* **Comportement observé** : une fenêtre d'alerte « XSS » s'ouvre à chaque chargement de la page de l'équipement, et le nom n'apparaît pas dans la liste.
* **Explication** : le nom est inséré tel quel dans le HTML, donc le navigateur l'exécute comme du JavaScript. Comme il est stocké en base, tous les visiteurs de la page sont touchés.
* **Correction et résultat** : `<?= e($pret['emprunteur']) ?>`. Plus d'alerte, le nom s'affiche comme du texte.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : Methode c'est la fonction une action qu on va appeler exemple -> fetchColumn, et la constante c est qlqchs qui va etre utiliser PDO::ATTR_ERRMODE
- **Prompt envoyé** : Est ce que ma compréhension est correct ?
- **Réponse retenue** (résumé) : Et **Méthodes** : généralement en `camelCase`, et **Constantes** : généralement en `MAJUSCULES_AVEC_UNDERSCORES`
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation des méthodes de php
- **Apprentissage** (une phrase, avec vos mots) : Une constante est une **valeur** fixe , une **méthode** est une **action**

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt** : j'ai utilisé fetchColumn en suivant juste celui utilisé avant
- **Prompt envoyé** : Quelles sont les differentes methode pour recuperer une tableau avec query qui retourne un objet ?
- **Réponse retenue** : fetch, fetchAll, fetchColumn
- **Réponse rejetée ou modifiée** : J ai utilisé fetchAll qui était approprié selon la demande
- **Vérification effectuée** : Verifier si il était bien récupéré avec le tableau
- **Apprentissage** : les differentes méthodes de récupération

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : (test  pdt 15 minutes )j'ai utilisé get['id'] mais ca pas marché je savais pas comment on recupere
- **Prompt envoyé** : Comment on récupere l'id dans un lien dans php comme php?a=3 ?
- **Réponse retenue** : utilisation de (int) ($\_GET['a'] ?? 0)
- **Réponse rejetée ou modifiée** : J ai utilisé en adaptant par rapport a mon formmulaire
- **Vérification effectuée** : Test avec differents id
- **Apprentissage** : utilisation de get pour récuperer le formulaire

### Échange n° 4

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : (test  pdt 15 minutes )j'ai utilisé des conditions mais je connaissais pas l'attribut pour faire que c est selectionné
- **Prompt envoyé** : Parmi un choix option dans select comment faire si on veut que un de ces select soit choisi par defaut?
- **Réponse retenue** : attribut HTML `selected` sur l'élément `<option>` concernéutilisation de (int) ($\_GET['a'] ?? 0
- **Réponse rejetée ou modifiée** : J ai ajouté juste la condition
- **Vérification effectuée** : Test avec differents id
- **Apprentissage** : utilisation de selected pour la présélection

### Échange n° 5

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : (test  pdt 15 minutes ) utilisation direct avec les variables
- **Prompt envoyé** : Comment faire des requêtes SQL avec des paramètres en PDO ?
- **Réponse retenue** : Utilisation de prepare() pour préparer la requête, des ? comme marqueurs de position et de execute() pour transmettre les valeurs.
- **Réponse rejetée ou modifiée** :J'ai adapté la requête avec mes propres variables et les colonnes de ma table prets
- **Vérification effectuée** : Test de l'insertion avec différentes valeurs pour vérifier que les données étaient correctement enregistrées.
- **Apprentissage** : Utilisation des requêtes préparées et paramétrées avec PDO pour transmettre les valeurs

### Échange n° 6

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : (test  pdt 20 minutes ) J'avais essayé d'exécuter mes deux requêtes sans transaction
- **Prompt envoyé** : Comment faire  transaction avec PDO pour exécuter plusieurs requêtes SQL ?
- **Réponse retenue** : Utilisation de beginTransaction(), commit() et rollBack() avec un bloc try...catch.
- **Réponse rejetée ou modifiée** : J'ai adapté la transaction à mon formulaire de prêt
- **Vérification effectuée** : Test de l'enregistrement d'un prêt
- **Apprentissage** : Utilisation des transactions PDO

### Échange n° 7

- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt** :j'ai utilisé echo pour l'erreur mais le résultat n est pas le résultat attendu
- **Prompt envoyé** : Comment renvoyer une erreur 404 en PHP ?
- **Réponse retenue** : Utilisation de http_response_code(404) pour définir le code de réponse HTTP à 404 (Not Found)
- **Réponse rejetée ou modifiée** : J'ai adapté le code à mon application
- **Vérification effectuée** : Test avec un identifiant inexistant
- **Apprentissage** :Utilisation de http_response_code()Utilisation des transactions PDO

### Échange n° 7

- **Partie / niveau** : Partie 7, niveau 3
- **Essai seul avant le prompt** :j'ai utilisé juste la date de retour une date fixe
- **Prompt envoyé** : Comment récupérer la date actuelle en PHP pour l'enregistrer?
- **Réponse retenue** : Utilisation de date('Y-m-d') pour récupérer la date actuelle au format année-mois-jour
- **Réponse rejetée ou modifiée** : J'ai intégré cette fonction dans ma requête préparée UPDATE avec execute()
- **Vérification effectuée** : Test du retour d'un prêt et vérification
- **Apprentissage** : Utilisation de la fonction date() en PHP

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.


| Message d'erreur exact                                                                                                                   | Cause trouvée                                                                                                                                          | Correction                                                                      | Comment l'éviter                                                                                                               |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| Call to undefined method PDOStatement::FETCH_COLUMN()                                                                                    | fetch Column est une méthode non une constante                                                                                                         | Changer en fetchColumn                                                         | Comprendre méthode et constante                                                                                                |
| Warning: foreach() argument must be of type array                                                                                        | fetch Column renvoie une seule valeur                                                                                                                  | fetchAll retourne tous le tableau                                              | Voir quelle est la plus approprié selon ce qu on veut fectchColumn(une seule valeur),fetch(une seule ligne),toutes les lignes, |
| **Fatal error**: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference"Warning: foreach()  | La valeur de`q` était collée directement dans la requête. Une apostrophe saisie a cassé les guillemets du SQL.fetch Column renvoie une seule valeu | Requête préparée avec`prepare` et `execute`fetchAll retourne tous le tablea | Ne jamais concaténer une saisie dans du SQL                                                                                    |
| Warning: foreach() argument must be of type array                                                                                        | fetch Column renvoie une seule valeur                                                                                                                  | fetchAll retourne tous le tableau                                              | Voir quelle est la plus approprié selon ce qu on veut fectchColumn(une seule valeur),fetch(une seule ligne),toutes les lignes, |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** :
  - Copie des codes similaires des autres pages (recuperation id, et recherche id avec requetes, erreur 404 si id Invalide ,code de transactions)
  - Changements des requetes en Update avec date retour en prenant la date actuelle demande IA comment, et update etat
  - Redirection de la page copie des codes deja faites avec redirection
- **Résultat** (captures dans `journal/seance-02/captures/`) :
  - Changement d'etat
- **Limites constatées** :
  - La date est tjrs actuelle on peut pas choisir de date

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

* **GET** : récupére des informations via l'URL comme dans detail pour récupérer l'ID d'un prêt ou d'un équipement.
* **POST** : permet d'envoyer des données au serveur je l'ai utilisé pour ajouter un prêt

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Pour éviter les injections SQL et séparer les valeurs de la requête SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

Il permet de convertir les caractères spéciaux HTML pour éviter l'exécution de scripts dangereux dans le navigateur. Il protège contre les attaques XSS comme dans l'expérience qu on a fait

**4. Pourquoi rediriger après un POST réussi ?**

Pour éviter que le formulaire soit renvoyé si l'utilisateur actualise la page et donc éviter les doublons

**5. Différence entre `include` et `require`**

* `include` : affiche un avertissement si le fichier n'existe pas mais le script continue
* `require` : provoque une erreur fatale et arrête le script si le fichier n'existe pas

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

* Tout le code est dans un même fichier ce qui rend le code difficile à lire et à modifier
* Le code est moins réutilisable on est obligé de recopier pour l utilisation de certaines choses comme ce que j ai fait dans le défi

---

## 9. Bilan

- **Une notion maintenant claire** : L'utilisation de PDO pour communiquer avec SQLite, notamment les requêtes préparées et les méthodes `fetch()` et `fetchAll()`.
- **Une notion encore floue** : aucun
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION` c a d l'origine meme ou le trouver car je l ai coupié de test
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Certaines parties se répetent
  2. Mélanges de HTML et requetes avec PHP
  3. Certaines codes peuvent être regroupées dans des fonctions
- **Question à poser en début de séance 3** : Comment séparer les traitements, les requêtes SQL et l'affichage HTML ?

### Niveau perçu après la séance


| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS             | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X]  `php init.php` recrée la base sans erreur
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-02/` du dépôt public
- [X]  Captures dans `journal/seance-02/captures/`
- [X]  Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X]  Tag `seance-02` créé et poussé
