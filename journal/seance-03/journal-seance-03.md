# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003155 |
| **Nom et prénom** | RAKOTONDRAMANANA Ny Avotiana Joanël |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2 h 43, prévu 2 h 30 (dont 9 min de mise en place) |
| **Dépôt public** | https://github.com/NyAvotiana23/Joanel-Laboratoire |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | celui du tag `seance-03` |
| **Système et version de PHP** | Windows 11, PHP 8.2.10 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | X | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | X | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | X | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Les `include` répétés dans chaque page : réglé, `public/index.php` charge les fichiers une seule fois et `vue()` applique la mise en page.
2. Les fonctions dispersées dans les pages : réglé, elles sont dans `src/helpers.php`.
3. Les requêtes SQL écrites à la main : pas encore réglé, elles sont maintenant dans `src/actions.php`, au milieu de la logique.

---

## 2. Journal des étapes

| Durée | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 23 min | 1 | Observation de la requête, `chemin_courant()`, `config.php`, connexion unique avec `static` |  |  |
| 23 min | 2 | Table des routes, routeur, erreurs 404 et 405 |  |  |
| 44 min | 3 | Migration des pages en actions et gabarits, `vue()` et `layout.php`, `init.php` adapté |  |  |
| 14 min | 4 | Tests des routes avec `curl` |  |  |
| 17 min | 5 | Base exposée dans une copie du projet, puis tests des adresses hors de `public/` |  |  |
| 33 min | 6 | Défi B : message de confirmation en session |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse  : avant `rtrim`, `/equipements/` ne correspond pas au motif `#^/equipements$#` et répond 404, alors que `/equipements` répond 200. Après, les deux adresses donnent la même page. `public/` est la racine pour que le serveur ne puisse pas envoyer le reste : code source, gabarits, `init.php` et base de données. Observation de la requête : la méthode reste `GET`, l'URI et le chemin changent. La requête (`q=cam`) n'est remplie que pour `/equipements/3?q=cam`, et le chemin ne la contient pas.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse  : `...` déballe le tableau : chaque élément devient un argument de la fonction (`[3]` donne `action_detail(3)`, un tableau vide donne `action_liste()`). 404 indique que l'adresse n'existe pas. 405 indique qu'elle existe, mais pas pour cette méthode, et l'en-tête `Allow` donne les méthodes acceptées. Les captures de `preg_match` sont des chaînes : les convertir dans le routeur évite de le refaire dans chaque action, qui reçoit directement un `int`.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse  : un seul, `public/index.php`. Chaque ancienne page répétait l'inclusion de la connexion, l'appel à `connecter()`, l'inclusion de l'en-tête et du pied de page. Les couleurs des états étaient aussi écrites deux fois (liste et détail). La lecture de l'identifiant et le contrôle de la méthode sont maintenant faits par le routeur.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse  : aucun de ces fichiers ne doit se trouver dans le dossier exposé par le serveur. `public/` ne contient que `index.php` et les fichiers destinés au navigateur (CSS, images).

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, même page que `/equipements` | Oui |
| `GET /equipements/3?q=x` | 200, fiche de RP-003, le paramètre est ignoré | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » (route trouvée, fiche absente de la base) | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » (`\d+` refuse les lettres) | Oui |
| `POST /equipements` | 405, en-tête `Allow: GET` | Oui |
| `GET /prets/3/retour` | 405, en-tête `Allow: POST` | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 404, « Prêt en cours introuvable. » (le premier envoi répond 302 vers `/equipements/2`) | Oui |
| `GET /index.php` | 404 : le fichier est exécuté, mais `/index.php` n'est pas une route | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8124/pret.sqlite` répond 200 et envoie le fichier complet (20 480 octets, il commence par `SQLite format 3`). L'adresse `rakoto@example.com` y est lisible en clair. Test fait sur une copie du projet, donc la vraie base n'a pas bougé.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois. La réponse vient du serveur intégré et non de notre page d'erreur : il n'envoie pas à `index.php` une adresse avec une extension quand le fichier n'existe pas.
- **Explication du risque** : n'importe qui peut télécharger la base sans passer par l'application, donc lire les noms et les e-mails de tous les emprunteurs.
- **Règle d'architecture retenue** : seul ce que le navigateur doit recevoir va dans `public/`. La configuration, les mots de passe et la base restent en dehors.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

L'IA a servi pour les détails de PHP que je n'utilise pas tous les jours (constantes, options, comportement exact d'une fonction) et pour le HTML répétitif. La logique métier (actions, validations, routeur, session) est écrite par moi.

### Échange n° 1

- **Partie / niveau** : partie 1 (1.2) / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'avais écrit `parse_url($_SERVER['REQUEST_URI'])['path']`, qui marche mais génère un avertissement si la clé manque. Je ne me souvenais plus du nom de la constante pour ne demander qu'une partie.
- **Prompt envoyé** : « Quelle constante passer à `parse_url` pour obtenir seulement le chemin ? Que renvoie-t-elle si l'URI est vide ? »
- **Réponse retenue (résumé)** : `PHP_URL_PATH` renvoie une chaîne, ou `null` si le chemin est absent ; d'où le `?: '/'`. `rtrim($chemin, '/')` retire les barres finales, mais transformerait `/` en chaîne vide, d'où le cas particulier.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait `trim()`. Je l'ai remplacé par `rtrim()` : `trim` retire aussi la barre du début, et les motifs commencent tous par `^/`.
- **Vérification effectuée (documentation, test, relecture du code)** : page `parse_url` du manuel PHP ; test de `/`, `/equipements`, `/equipements/` et `/equipements/3?q=cam` avec le `index.php` d'observation.
- **Apprentissage (une phrase, avec vos mots)** : `parse_url` prend une constante pour ne renvoyer qu'un morceau, ce qui évite de passer par le tableau complet.

### Échange n° 2

- **Partie / niveau** : partie 1 (1.3) / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min. L'idée d'une variable `static` dans `connecter()` était claire ; j'avais un doute sur les noms exacts des attributs PDO et sur la durée de vie de `static`.
- **Prompt envoyé** : « Noms exacts des attributs PDO pour lever des exceptions et récupérer des tableaux associatifs par défaut ? Une variable `static` dans une fonction garde-t-elle sa valeur d'une requête HTTP à l'autre ? »
- **Réponse retenue (résumé)** : `PDO::ATTR_ERRMODE` avec `PDO::ERRMODE_EXCEPTION`, et `PDO::ATTR_DEFAULT_FETCH_MODE` avec `PDO::FETCH_ASSOC`. Une variable `static` vit le temps du script, donc d'une seule requête : la connexion est ouverte une fois par requête, comme le demande le TP.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait aussi une classe singleton. Je l'ai refusée : une fonction suffit ici, et les objets sont le sujet de la séance 4.
- **Vérification effectuée (documentation, test, relecture du code)** : manuel PHP (`PDO::setAttribute`, variables statiques) ; un `echo` provisoire dans le `if ($pdo === null)` ne s'affichait qu'une fois sur la page de détail, qui appelle `connecter()` deux fois.
- **Apprentissage (une phrase, avec vos mots)** : `static` dans une fonction donne un cache limité à la requête, sans variable globale.

### Échange n° 3

- **Partie / niveau** : partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 15 min. Routeur complété seul (`preg_match`, `intval`, `\d+`). Je savais qu'un 405 devait accompagner quelque chose, sans me rappeler quoi.
- **Prompt envoyé** : « Une réponse 405 doit-elle obligatoirement envoyer un en-tête particulier ? Et que renvoie `preg_match` en cas d'erreur dans le motif ? »
- **Réponse retenue (résumé)** : la norme HTTP impose l'en-tête `Allow` avec la liste des méthodes acceptées. `preg_match` renvoie `1`, `0` ou `false` en cas d'erreur, d'où la comparaison stricte `!== 1`.
- **Réponse rejetée ou modifiée, avec la raison** : j'ai adapté le squelette du TP. Le booléen `$chemin_connu` est devenu un tableau `$methodes_permises`, qui sert à la fois de test et de contenu pour `Allow`.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl -i -X POST` sur `/equipements` renvoie `405` et `Allow: GET` ; `GET /prets/3/retour` renvoie `Allow: POST`.
- **Apprentissage (une phrase, avec vos mots)** : un 405 sans `Allow` est incomplet, le client doit savoir quelle méthode utiliser.

### Échange n° 4

- **Partie / niveau** : partie 3 (fonction `vue()`) / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min. `vue()` écrite avec `extract`, `ob_start`, `ob_get_clean`. Je me suis demandé ce qui se passe si une donnée s'appelle `titre` ou `gabarit`.
- **Prompt envoyé** : « Quels drapeaux d'`extract()` empêchent d'écraser une variable locale déjà définie ? »
- **Réponse retenue (résumé)** : `EXTR_SKIP` ignore les clés déjà présentes ; le mode par défaut `EXTR_OVERWRITE` les écrase.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait aussi `EXTR_PREFIX_ALL`. Je l'ai écarté : il faudrait écrire `$d_nom` partout dans les gabarits.
- **Vérification effectuée (documentation, test, relecture du code)** : manuel PHP `extract` ; test avec une clé `titre` dans les données : le titre de la page reste correct.
- **Apprentissage (une phrase, avec vos mots)** : `extract` est pratique pour les gabarits, mais il faut choisir le mode pour ne pas écraser les paramètres de la fonction.

### Échange n° 5

- **Partie / niveau** : partie 3 (gabarits) / niveau 3, brouillon
- **Essai seul avant le prompt (durée, résultat)** : 20 min. Actions écrites seules : requêtes, validations reprises de la séance 2, redirections. `liste.php` converti à la main pour fixer le modèle.
- **Prompt envoyé** : « Voici mon gabarit `liste.php` et les anciennes pages `detail.php` et `formulaire.php` de la séance 2. Convertis ces deux pages au même modèle : uniquement du HTML et des affichages, variables reçues de `vue()`, liens avec `url()`. »
- **Réponse retenue (résumé)** : brouillons de `templates/detail.php` et `templates/formulaire.php`, avec `e()` sur chaque valeur et le bouton de retour en POST vers `/prets/{id}/retour`.
- **Réponse rejetée ou modifiée, avec la raison** : le brouillon du formulaire relisait `$_POST['nom'] ?? ''` pour ré-afficher la saisie, ce que l'exigence 2 interdit. J'ai fait passer les valeurs (`nom`, `email`...) par l'action. Il lisait aussi `equipement` dans `$_GET`, déplacé dans `action_formulaire`.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture ligne par ligne ; recherche de `_POST`, `_GET`, `connecter` et `.php"` dans `templates/` : aucun résultat ; formulaire envoyé avec des erreurs, valeurs bien ré-affichées.
- **Apprentissage (une phrase, avec vos mots)** : l'IA va vite pour le HTML répétitif, mais elle ne connaît pas les règles du TP : il faut relire chaque gabarit.

### Échange n° 6

- **Partie / niveau** : partie 4 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min. Dans PowerShell, `curl -i -X POST ...` répondait par une erreur de paramètre.
- **Prompt envoyé** : « Sous PowerShell, `curl -i -X POST localhost:8000/equipements` donne une erreur de paramètre `-i`. Pourquoi ? »
- **Réponse retenue (résumé)** : dans Windows PowerShell 5.1, `curl` est un alias de `Invoke-WebRequest`. Il faut appeler `curl.exe` explicitement.
- **Réponse rejetée ou modifiée, avec la raison** : rien de rejeté.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl.exe -i` renvoie bien le code et les en-têtes ; les neuf lignes du tableau de la section 3 sont faites ainsi.
- **Apprentissage (une phrase, avec vos mots)** : sous Windows, écrire `curl.exe` pour éviter l'alias de PowerShell.

### Échange n° 7

- **Partie / niveau** : partie 6, défi B / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 15 min. `deposer_message()` et `lire_message()` écrites seules, le message s'affichait bien une fois. Je ne connaissais pas les options de cookie de `session_start()`.
- **Prompt envoyé** : « Quelles options passer à `session_start()` pour que le cookie de session ne soit pas lisible en JavaScript et ne soit pas envoyé par les requêtes d'autres sites ? »
- **Réponse retenue (résumé)** : `['cookie_httponly' => true, 'cookie_samesite' => 'Lax']`. `Lax` laisse passer les liens normaux vers le site, mais bloque le cookie dans un POST venu d'un autre site.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait `cookie_secure => true`. Non retenu : le serveur de développement est en HTTP, le cookie ne serait plus envoyé et la session ne fonctionnerait pas.
- **Vérification effectuée (documentation, test, relecture du code)** : outils de développement du navigateur, onglet *Cookies* : `PHPSESSID` est marqué `HttpOnly` et `SameSite=Lax` ; captures `p6B_*.png`.
- **Apprentissage (une phrase, avec vos mots)** : `SameSite=Lax` limite le CSRF, mais ne remplace pas un jeton dans le formulaire.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|  (aucune erreur PHP pendant les tests) | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation
- **Démarche suivie** : `session_start()` dans `index.php`. L'action appelle `deposer_message()` avant la redirection. `vue()` appelle `lire_message()`, qui renvoie le message et le supprime de la session, puis `layout.php` l'affiche. La session est nécessaire car la redirection crée une nouvelle requête : une variable PHP serait perdue
- **Résultat** (captures dans `journal/seance-03/captures/`) : message affiché après un prêt (`p6B_pret_enregistre.png`) et un retour (`p6B_retour_enregistre.png`), disparu après F5 (`p6B_apres_F5.png`)
- **Limites constatées** : un seul message à la fois ; si deux onglets sont ouverts, il peut s'afficher dans le mauvais ; toujours pas de protection CSRF

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le proint d'entré unique est l'index.php , il resout le problème ou l'utilisateur pouvait accéder aux autres fichier directement via l'url : donc possible de vol de donné s'il y a des donné sensibles.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour n'exposer que les fichiers et dossier indispensables au navigateur.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'url passé lors d'une requette, on isole le chemin en fesant des manipulations de trim et rtrim et les regex.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 Dit que l'url n'est pas trouvé, n'existe pas tandis que 405 dit que l'url existe mais que la methode n'est pas autorisé.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() démarre une mise en tampon : tout ce que le gabarit affiche (echo, HTML) est gardé en mémoire au lieu d'être envoyé tout de suite au navigateur. ob_get_clean() récupère ce contenu sous forme de chaîne, la place dans $contenu, puis arrête le tampon et le vide.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** : Le flux d'un serveur web
- **Une notion encore floue** : Réflexion sur PHP
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : router.php , 17
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. 
  2. 
  3. 
- **Question à poser en début de séance 4** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | X | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | X | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
