# Journal de la séance 1 : HTML, CSS et Bootstrap


|                          |                                                         |
| ------------------------ | ------------------------------------------------------- |
| **Numéro ETU**          | ETU003577                                               |
| **Nom et prénom**       | RAKOTOARISON Fenitra Ny Aratra                          |
| **Date**                 | 21/12/2026                                              |
| **Durée réelle**       | 5 heures 30                                             |
| **Dépôt public**       | https://github.com/fenitranyaratra-gif/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                |
| **Dernier commit**       | 21/12/2026 à 18:59                                     |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).


| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML                      | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap                     | ☒ | ☐ | ☐ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.


| Heure | Partie | Actions réalisées                                                                     | Difficulté rencontrée                                                                                                                    | Solution trouvée                                                                                                                              |
| ----- | ------ | --------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| 13:01 | 1      | Squelette liste.html complété (8 trous), 4 équipements saisis, validateur W3C passé | Le serveur de validatorw3 a un problème,3 erreurs au validateur : valeur de lang invalide, charset invalide et balise<navbar> inexistante | Validation avec vnu.jar(node), verification des conventions dans les anciens fichiers index et correction lang="fr",charset="utf-8",<br />nav |
| 13:40 | 2      | Completer les attributs manquants du formulaire,test validation                         | Aucun                                                                                                                                      | Aucun                                                                                                                                          |
| 13:51 | 3      | Habiller avec bootstrap selon les cahiers de charge                                     | Manipuler les champs en une seule ligne                                                                                                    | Mettre dans un div et donner à chaque champ la moitié de la largeur                                                                         |
| 16:00 | 4      | Test responsivite                                                                       | Aucun                                                                                                                                      | Aucun                                                                                                                                          |
| 16:10 | 5      | Construction`detail.html` à partir de la maquette.                                    | Alignement de certains texte                                                                                                               | Docs dans section Justify content,Align-items                                                                                                 |
| 17:16 | 6      | Activer`data-bs-theme="dark"` avec un bouton de bascule en JavaScript                   | Activer\`data-bs-theme="dark"\` avec un bouton de bascule en JavaScript                                                                    | Je ne savais pas comment changer le thème ni récupérer le bouton en JavaScript                                                              |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Meta viewport indique au navigateur d'utiliser la largeur de l'écran de l'appareil, sans dézoomer. Séparer thead et tbody sert à donner une structure claire et compréhensible au tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Pour id elle identifie un élément unique dans la page, et name c est pour la donnée envoyée au formulaire qui va servir pour PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie quand la largeur de l'écran est **inférieure à 992 px**. À partir de 992 px, les liens sont affichés en ligne. C'est la classe **`navbar-expand-lg`** qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, question partie 1
- **Essai seul avant le prompt** (durée, résultat) : Meta viewport sert a dire d'adapter le site selon la taille de l'écran
- **Prompt envoyé** : Voila ma compréhension de meta viewport quel est mon erreur ?
- **Réponse retenue** (résumé) : Il indique au navigateur **sur quelle largeur afficher la page**.
- **Réponse rejetée ou modifiée**, avec la raison : Meta viewport indique au navigateur d'utiliser la largeur de l'écran de l'appareil, sans dézoomer.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page docs/Web/HTML
- **Apprentissage** (une phrase, avec vos mots) : Meta Viewport donc indique et definit la zone d affichage

### Échange n° 2

- **Partie / niveau** : Partie 3 Niveau 2
- **Essai seul avant le prompt** : 15 minutes, main class="container mx-auto p-2" style="width: 200px;"
- **Prompt envoyé** : Comment centrer un container avec des marges dans bootstrap?
- **Réponse retenue** : Liste des marges pour centrer un container mx-auto,my(marges haut et bas),mx-auto(centrage horizontal)
- **Réponse rejetée ou modifiée** : Choix vers my-3 pour que c est similaire pour toutes les pages
- **Vérification effectuée** : Test avec differents ecrans
- **Apprentissage** : Donc my-X signifie marge sur l axe vertical avec le X niveau d espacement

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : (durée 20 min), j'ai mis `div class="md-3"`sur chaq ligne
- **Prompt envoyé** (reformulé) : Comment faire pour que 2 champs soient sur la même ligne ?
- **Réponse retenue** : une `div class="row"` avec deux `div class="col-md-6"`, une par champ
- **Réponse rejetée ou modifiée** : j'ai gardé mes champs et mon ordre, et utilisé cette structure pour les deux dates
- **Vérification effectuée** : test à 500 px et à 900 px
- **Apprentissage** : `row` crée la ligne, et `col-md-6` donne à chaque champ la moitié de la largeur à partir de 768 px

### Échange n° 4

- **Partie / niveau** : Partie 6, défi niveau3
- **Essai seul avant le prompt** : (durée 10 min),Recherche sur le docs de bootstrap
- **Prompt envoyé** (reformulé) : Comment Bootstrap fait il pour passer le thème en mode sombre ?
- **Réponse retenue** : l'attribut `data-bs-theme="dark"` sur `<html>`, changé au clic d'un bouton avec JavaScript
- **Réponse rejetée ou modifiée** : utilisation de data-bs-theme="dark"
- **Vérification effectuée** : verif dans docs bootstrap dans custom color
- **Apprentissage** : Bootstrap change ses couleurs selon `data-bs-theme` ;

### Échange n° 5

- **Partie / niveau** : Partie 6, défi niveau3
- **Essai seul avant le prompt** : (durée 20 min) J avais essaye `getElementByID` mais c'etait incorrect
- **Prompt envoyé** (reformulé) : Comment deja récupérer en JavaScript un bouton HTML grâce à son id ?
- **Réponse retenue** : `document.getElementById("btn-theme")`, puis `addEventListener("click", ...)` pour réagir au clic
- **Réponse rejetée ou modifiée** : aucun
- **Vérification effectuée** : test avec le console.log si il arrive bien a recuperer l element
- **Apprentissage** : `getElementById` retrouve l'élément dont l'`id` est exactement celui demandé, ce qui permet d'agir dessus en JavaScript

---

## 4. Erreurs et corrections


| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| -------------------- | -------------- | ---------- | ----------------- |
|                      |                |            |                   |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : doucumentation et demande IA pour certaines notions pas maitrisées
- **Résultat** (captures dans `journal/seance-01/captures/`) : Le mode sombre et claire marche et ajouté dans le navbar
- **Limites constatées** :
  - Certaines lisibilité de certains composants ne s adapte pas au theme
  - Le code script doit etre present dans tous les fichiers

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle** :

* `<header>` : représente le debut/en tete d'une page ou d'une section
* `<nav>` : contient les liens pour les navigations
* `<main>` : contient le contenu principal de la page
* `<footer>` : représente le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

Pour que lorsqu'on clique sur le label, le champ associé reçoit le focus comme on a vu dans les tests

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

`md` = une largeur d'écran minimale de **768 px**.

* 500 px : la colonne occupe 100 % de la largeur disponible par défaut
* 900 px : la classe s'applique et la colonne occupe 50 % de la largeur de la ligne

**4. Différence entre `container` et `container-fluid`**

`container` : possède une largeur maximale qui varie selon la taille de l'écran et est centrée horizontalement

`container-fluid` : occupe 100 % de la largeur disponible quelle que soit la taille de l'écran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

Dépend de comment est l ordre d import si ils ont les appels sur un meme div avec des styles different c est le dernier qui est applique

**6. Intérêt et coût d'un framework CSS**

**Intérêts :**

* Accélère le développement
* Fournit des composants et des classes CSS déjà prêts
* Facilite la création de sites responsives

**Coûts / inconvénients :**

* Nécessite d'apprendre comment on fait
* On suit ce qui a été faits moins de personnalisation
* Crée une dépendance à la structure

---

## 7. Bilan

- **Une notion maintenant claire** : l'utilisation de bootstrap
- **Une notion encore floue** : **les breakpoints (**`xs`**, **`sm`**, **`md`**, **`lg`**, **`xl`**) et les classes de marge (**`mb`**, **`mt`**, etc.)**
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucun
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** :
  - Comment choisir le bon breakpoint (`sm`, `md`, `lg`…) pour une page, et que se passe-t-il en dessous de celui qu'on a choisi ?
  - Comment PHP récupère-t-il les données de notre formulaire, et comment les vérifier avant de les enregistrer ?

### Niveau perçu après la séance


| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML                      | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap                     | ☐ | ☐ | ☒ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [X]  Pages validées sans erreur
- [X]  Numéro ETU renseigné en tête de journal
- [X]  Journal placé dans `journal/seance-01/` du dépôt public
- [X]  Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X]  Sources placées dans `seance-01/`, commits poussés
- [X]  Tag `seance-01` créé et poussé
