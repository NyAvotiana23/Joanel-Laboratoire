# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003155 |
| **Nom et prénom** | RAKOTONDRAMANANA Ny Avotiana Joanël |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyAvotiana23/Joanel-Laboratoire |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | X | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | X | ☐ | ☐ |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | ☐ | X | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 30 min | 1 | Mise en place des fichiers et création du premier fichier liste | Rappel des sémantiques HTML | Utilisation , vue des valeurs par défauts puis IA si nécessaire |
| 10 min | 2 | Copie du template de départ puis remplissage | | |
| 30 min | 3 | Habillage avec bootstrap | Non connaissance des styles bootstrap | Utilisation de l'IA et documentation |
| 20 min | 4 | Captures d'ecran des pages | | |
| 20 min | 5 | Habillage basique de la page détail | Non maitrise des styles bootstrap | Utilisation de l'IA et documentation |
| 10 min  | 6 | Extension | Override des classes bootstrap pour la charte de l'ITU | Documentation bootstrap |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Meta viewport : Le viewport est la zone visible de la page. Sans cette ligne, un téléphone affiche généralement la page comme sur un écran d'environ 980 px, puis la rétrécit : tout devient minuscule. On sépare thead et tbody pour séparé les en tête de la table à son contenu.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Id c'est l'identifiant de la balise dans la page, name est le nom de l'attribut qui sera enregistré. Name servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replier à 510 px environ.  Classe : navbar-expand-sm".

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 Niveau 1
- **Essai seul avant le prompt** (durée, résultat) : Utilisation de ! pour voir les valeurs par défaut
- **Prompt envoyé** : A quoi sert Quels sont les valeurs possibles de  : <!DOCTYPE html> <html lang="___">  <meta charset="___">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>

Pas seulement cel en ___ mais explique bien tout.
- **Réponse retenue** (résumé) : <!DOCTYPE html> toujours html ou html5; <html lang="___"> langue-RÉGION ou langue seulement fr; <meta charset="___"> généralement utf-8 encoding;  <meta name="viewport" ...> Le viewport est la zone visible de la page. content="width=device-width, initial-scale=1.0"
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : Partie 2 - Niveau 1
- **Essai seul avant le prompt** : Input type mail 
- **Prompt envoyé** : Quels est l input type pour les email ? 
- **Réponse retenue** : input type=email
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** : Demande à l'IA comment override une classe de boottstrap
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : 

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : marque la section de navigation de la page,
  main : marque la section de contenu pricipale de la page
  titre : titre/description de la page vue sur le navigateur
  label : marque un libélé pour faire savoir un input, assigné 


**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Sur label il faut mettre for=x et sur le input on met id=x.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, les colonnes sont empilées et prennent toute la largeur. À 900 px, elles sont côte à côte et occupent chacune la moitié de la ligne.

**4. Différence entre `container` et `container-fluid`**

> container a une largeur maximale qui varie selon l'écran et centre le contenu, alors que container-fluid occupe toujours toute la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Le css mis en dernier est toujours cel qui est pris en compte au final.

**6. Intérêt et coût d'un framework CSS**

> Refactorisation, réutilisation des classes déja préfaites.

---

## 7. Bilan

- **Une notion maintenant claire** : git, l'usage/compréhension des balises principales de html : charsert , lang, link
- **Une notion encore floue** : bootstrap et les class
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : ligne 15 formulaire.html
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | X |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | X | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
