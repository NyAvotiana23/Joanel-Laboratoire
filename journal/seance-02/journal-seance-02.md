# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003155|
| **Nom et prénom** | RAKOTONDRAMANANA Ny Avotiana Joanël |
| **Date** | 23/12/2026 |
| **Durée réelle** | environ 2 h 35 |
| **Dépôt public** | https://github.com/NyAvotiana23/Joanel-Laboratoire |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | celui du tag `seance-02` |
| **Système et version de PHP** | Windows 11, PHP 8.2.10 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | X | ☐ |
| Connexion et requêtes avec PDO | ☐ | X | ☐ | ☐ |
| Requêtes préparées | ☐ | X | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | X | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 30 min | 1 | Remplissage des ___ du schema, de db.php et de init.php puis création de la base | Syntaxe de pdo | Utilisation de l'IA pour l'explication des ___ |
| 20 min | 2 | Tableau de la liste alimenté par la base, pastille et message si vide | Erreur de syntaxe sur le if else mélangé avec le html | `<?php } else { ?>` dans un seul bloc |
| 55 min | 3 | Formulaire : validation, transaction et redirection | Post sur la même page | Utilisation de $_SERVER['REQUEST_METHOD'] |
| 10 min | 4 | Page détail avec l'historique des prêts et le 404 | Structure de la page et requettes pdo | Ecriture des requettes sql puis IA pour completer |
| 10 min | 5 | Création de header.php et footer.php | Titre et lien actif qui changent selon la page | Variables $titre et $page, refactor avec l'IA |
| 15 min | 6 | Recherche, puis injection SQL et XSS avec leur correction | Comprendre la requette obtenue avec le LIKE | Requette préparée et e() |
| 15 min | 7 | Défi A : retour de prêt | Mettre à jour le prêt et l'équipement ensemble | Transaction |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : aucune différence visible : le message annonce 4 équipements les deux fois, le script drop d'abord au début puis recréer les même data.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse  : aucune différence de résultat, l'un est le raccourci. (int) garantit que seul un nombre est écrit dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse  : après la redirection, F5 recharge une page en GET : rien n'est renvoyé. Sans redirection, le navigateur propose de renvoyer le POST. Ici le second envoi serait refusé car l'équipement est déjà prêté, mais en général on risque un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse  : 22 lignes identiques entre les 4 pages . Si le fichier manque, include affiche un avertissement et continue, require arrête le script. Fragilité : header.php dépend de $titre et $page, qui doivent exister. 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse  : non. La requête préparée protège la base : la valeur n'est jamais lue comme du SQL. L'échappement HTML protège la page à l'affichage. Les deux ne sont pas interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | 5 erreurs affichées : nom, e-mail, équipement, date de sortie, date de retour | Oui |
| E-mail invalide | « L'adresse e-mail n'est pas valide. », saisie conservée | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas être antérieur à la sortie. », saisie conservée | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection 302, prêt présent dans la base, RP-003 passe à « Prêté » | Oui |
| Actualisation (F5) après enregistrement | La page détail se recharge en GET, un seul prêt dans l'historique, pas de doublon | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Simulé en envoyant `equipement=2` avec `curl` : « L'équipement choisi n'est pas disponible. » | Oui |

---

## 4. Expériences de sécurité (partie 6)


### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Cam` : une ligne, CA-007
- **Recherche `' OR '1'='1`** : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les 4 équipements s'affichent. L'apostrophe saisie ferme la chaîne et la suite devient du SQL. Avec `LIKE`, c'est `LIKE '%'` qui accepte toutes les lignes, car `'1'='1%'` est faux. Avec `zzz' OR '1'='1' --`, c'est bien la condition `'1'='1'` qui affiche tout, et `ORDER BY` est mis en commentaire.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : « Aucun équipement » : la saisie est cherchée comme un simple texte

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : la balise `<script>` arrive intacte dans le HTML. Le navigateur l'exécute et ouvre une alerte « XSS » (`captures/p6B_xss_avant_correction.png`)
- **Explication** : le navigateur ne distingue pas le HTML de la page du texte saisi par un utilisateur
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>` : la page contient `&lt;script&gt;`, affiché comme du texte

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.


### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : Le sql et les syntaxes de bases
- **Prompt envoyé** : Quels sont les valeurs possibles de ___ et avec une explication ?
- **Réponse retenue** : Réponse mis dans un .md
- **Réponse rejetée ou modifiée**, 
- **Vérification effectuée** : php init.php
- **Apprentissage** (une phrase, avec vos mots) : Base de php et de pdo

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : Remplissage des ___
- **Prompt envoyé** : Mapping de table sur php
- **Réponse retenue** : utilisation des tables clés valeurs [""]
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Base de récupération des donnés par $_GET et le formulaire validation
- **Prompt envoyé** : Post sur la même page et redirection
- **Réponse retenue** : Utilisation de $_SERVER['REQUEST_METHOD']
- **Réponse rejetée ou modifiée** : trop de validation , else if innutile 
- **Vérification effectuée** :
- **Apprentissage** : Revue des manipulations de tableau sur php
  
### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Ecriture des requettes sql  à utiliser et les conditions
- **Prompt envoyé** : Completer la structure restante de detail
- **Réponse retenue** : Transaction et manipulation des requettes pdo
- **Réponse rejetée ou modifiée** : Validation inutile
- **Vérification effectuée** : Transactions qui passent ou rollback
- **Apprentissage** (une phrase, avec vos mots) : 


---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| [Wed Dec 23 20:39:09 2026] [::1]:50922 [500]: GET /liste.php - syntax error, unexpected token "else", expecting end of file in D:\Master 1\Joanel-Laboratoire\seance-02\liste.php on line 36 | if { et le } séparé de else | utilisation dans un seul <?php } else { ?> | Revoir les bases des php avec html |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** :  Bouton en POST dans l'historique. `retour.php` vérifie que le prêt est en cours, puis met à jour le prêt et l'équipement dans une transaction
- **Résultat** (captures dans `journal/seance-02/captures/`) : GET refusé (405), prêt inconnu ou déjà rendu (404), prêt valide : date enregistrée et équipement « Disponible ». Capture : `p7_defiA_apres_retour.png`
- **Limites constatées** : aucune connexion utilisateur ni protection CSRF ; la date de retour est toujours celle du jour

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET récupère les donnés dans l'url , les queries, et POST les données dans le contenu même de la requette dans les body

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour éviter les injections SQL , préparé n'execute pas les sql dans les ""

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Evite d'appler directement s'il y a du code dans le echo , evite les faille xss.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour actualiser la liste car ce n'est pas dynamique.

**5. Différence entre `include` et `require`**

> Même résultat juste dans les erreurs : include peut tolérer s'il n'y a pas ou mauvais url, require lance une erreur et arreête le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Redondance des codes : les includes de inc db, header,  et footer.

---

## 9. Bilan

- **Une notion maintenant claire** : Base de Php et Pdo
- **Une notion encore floue** : Pdo sur les transactions et requettes lourdes (sql)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : detail.php ligne 8 
- **Part du travail assistée par l'IA** (estimation en %) : 40 % Génrération de tout le refactor et les html
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Les includes 
  2. Les fonctions
  3. Les requettes : select, insert toujours natif
- **Question à poser en début de séance 3** : Comment séparer les requettes sql du html, et où mettre les transactions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | X | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
