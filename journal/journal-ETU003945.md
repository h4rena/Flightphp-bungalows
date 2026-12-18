# Journal de bord individuel

**Nom et prénom :** ANDRIAMAHAZOSON Obadia Fifaliana
**Numéro étudiant :** ETU3945
**Binôme avec :** RAKOTOARISON Harena (ETU3958)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 13h 17 | 1 | R1 | `eeda524` | ne rien enter dans les champ dates: Dates invalides|  |
| 2 | 18/12 13h 24 | 1 | R1 | `eeda524` | mettre la date d'arriver au 19: la date d'arriver ne doit pas etre dans le futur | erreur hors sujet |
| 3 | 18/12 13h 37 | 1 | R1 | `eeda524` | mettre la date d'arriver au apres la date de depart: la date de peart doit etre apres la date d'arrivee | . |
| 4 | 18/12 13h 37 | 1 | R3 | `eeda524` | mettre 1 adulte et 4 enfant sur un bungalow de capacite 2: capacite depasse | |
| 5 | 18/12 13h 38 | 1 | R4 | `eeda524` | mettre adulte sur 0: il faut au moins un adultes, mettre la date de depart a 24 fevrier 2027: 30 nuit maximum | |
| 6 | 18/12 13h 54 | 1 | R4 | `14684d4` | mettre la date au 17: la date d'arriver ne doit pas etre dans le passer | |
| 7 | 18/12 14h 12 | 1 | R2 | `0337ccd` | mettre la date arriver sur 14/01/2027 sur lr bungalow ylang: reservation indisponnible sur cette periode | |
| 8 | 18/12 14h 31 | 1 | R2 | `0337ccd` | Ylang 13 → 15/01/2027 : refus, nuit 13 avec Rakoto et nuit 14 avec Rasoa  | |
| 9 | 18/12 15h 15 | 3 | R15 | `5ff00a8` | INSERT avec `net`, `taxe`, `verse` et statut `CONFIRMEE` | L'acompte devient la somme versée |
| 10 | 18/12 15h 18 | 3 | R15 | `5ff00a8` | `BEGIN IMMEDIATE` puis `COMMIT`/`ROLLBACK` ; 2ᵉ demande refusée | |
| 11 | 18/12 15h 22 | 3 | R15 | `5ff00a8` |  Re-contrôle disponibilité dans la transaction ; Ylang 16 → 18/01 accepté, 14 → 16 refusé | |
| 12 | 18/12 16h 12 | 3 | R13 | `5ff00a8` | Annulation : dans la liste, annule Rakoto (Ylang 10 → 14 janvier 2027, id=3) avec la date 2027-01-03. 7 jours avant l'arrivée → 30 % de 456 000 = 136 800. Versé 137 000 → remboursement 200, reste dû 0. | |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `8fad38a` | Les routes `POST /devis`, `/reserver`, `/annuler/@id` appellent `devis()`, `reserver()`, `annuler()` : ces fonctions n'existent pas, donc 500. Les remplacer par des closures qui appellent `Verificateur::erreurs()` et transmettent `resultat` à la vue. | `c6dd09a` |
| 2 | `4b0e671` | La classe `Devis` est créée mais `calculer()` ne renvoie pas encore le contrat complet (`detail`, `net`, `taxe`, `acompte`) et la route ne l'utilise pas. Relecture fonction par fonction ci-dessous. | `2d97def` |
| 3 | `2d97def` | Le `COUNT(*)` de fidélité est dupliqué dans `Devis::calculer()` au lieu d'appeler `Tarif::sejoursTermines()`. J'ai ajouté la méthode dans `Tarif.php`, mais il manque `use PDO;` : `TypeError` attendue si on l'appelle (namespace `Bungalows`). À mutualiser et corriger. | `5ff00a8` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 0337ccd653c3e95e5f603a78d4874320e0d1cef6 |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | df6d80f14af6b08cb827e9bd7c4f0151df22a348 |
