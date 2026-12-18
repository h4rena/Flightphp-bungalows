# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIAMAHAZOSON Obadia Fifaliana
**Numéro étudiant :** ETU3945
**Binôme avec :** RAKOTOARISON Harena (ETU3958)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Expliquer le rôle de `POST /devis`, le découpage route courte et classes dans `src/`, et l'autoload Composer | Gardée | J'ai ajouté `use Bungalows\Verificateur;` et la route `POST /devis` dans `public/index.php` | Formulaire `action="/devis"` ; page réaffichée avec `saisie`, `resultat`, `jour` | `c6dd09a` |
| 2 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Expliquer le chevauchement de deux séjours avec un exemple, puis donner la condition avec deux comparaisons | Gardée | J'ai noté `arrivee1 < depart2 ET arrivee2 < depart1` dans `NOTES.md` | Tableau Question 1 : 4 cas sur 4 ; Ylang 14→16 accepté, 13→15 refusé | `0337ccd` |
| 3 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Identifier pourquoi `POST /devis` renvoie 500 quand je teste une capacité dépassée | Modifiée | J'ai corrigé `FORM` → `FROM`, `adultles` → `adultes` et inversé les comparaisons de dates | `php -l` sans erreur ; Vanille 2 adultes + 5 enfants = refus capacité, plus de 500 | `c6dd09a` |
| 4 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Expliquer R13/R14 et compléter la table de décision d'annulation pour les deux saisons | Modifiée | J'ai collé la table des 4 paliers dans `NOTES.md` avec les seuils doublés entre parenthèses | Rakoto annulé le 3 janvier : 7 jours → 30 % de 456 000 = 136 800, remboursement 200 | `681e7f3` |
| 5 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Expliquer clairement R15, la transaction `BEGIN IMMEDIATE` et le script de concurrence | Modifiée | J'ai écrit `Reservation.php` avec `BEGIN IMMEDIATE` / `COMMIT` / `ROLLBACK` | Seconde réservation identique refusée ; concurrence : 2 réservations sans verrou, 1 seule avec verrou | `5ff00a8` |
| 6 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Donner un exemple fonctionnel complet de code pour le devis, la réservation et l'annulation | Modifiée | J'ai remplacé le `Regles.php` proposé par mon `Tarif.php` existant et ajouté `sejoursTermines()` | Vanille 4→7 fév 2027 : 612 000 / 12 000 / 184 000 ; versé 184 000 après réservation | `5ff00a8` |
| 7 |  | OpenCode, Big Pickle (`opencode/big-pickle`) | Écrire le script `concurrence.php` oublié : deux connexions sur le même fichier, preuve (a) sans verrou et (b) avec la méthode protégée | Modifiée | J'ai créé `concurrence.php` à la racine avec une base de démo séparée `data/concurrence.sqlite` et `PRAGMA busy_timeout = 0` | `php concurrence.php` : (a) 2 réservations ; (b) B refusée « database is locked » puis « Bungalow indisponible » après commit, 1 seule réservation |  |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
    sur la regle du projet: la date d'arriver doit etre dans le futur il a dit mais non c'est dans le passer.
    j'ai bien relus le tp-etudiant.md.
2. Une chose comprise grâce à elle :
    la fonction intdiv, la haute saison, et le chevauchement.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :
r1 -> r4, r13->r15

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
