# Journal de bord individuel

**Nom et prénom :** RAKOTOARISON Harena
**Numéro étudiant :** ETU3958
**Binôme avec :** ANDRIAMAHAZOSON Obadia Fifaliana (ETU3945)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 13h00 | 2 | Création de la fonction coefficientSaison (R5) | `5d8f7a8` | 15/07 : 150 ; 05/05 : 120 ; 10/02 : 100 | Coefficients saisonniers |
| 1 | 18/12 13h20 | 2 | Création de la fonction estHauteSaison (R5, utilisée aussi par R7 et R9) | `5d8f7a8` | 20/07 : true ; 10/02 : false | Détection de la haute saison |
| 2 | 18/12 13h30 | 2 | Création de la fonction estWeekend (R6) | `5d8f7a8` | Vendredi : true ; samedi : true ; dimanche : false | Détection des nuits majorées |
| 3 | 18/12 13h50 | 2 | Création de la fonction prixNuit (R5, R6) | `5d8f7a8` | Base 180 000 Ar, vendredi en basse saison : 216 000 Ar | Application des coefficients saison et week-end |
| 4 | 18/12 14h00 | 2 | Création de la fonction detailNuits (R5, R6 ; données utiles à R8-R10) | `5d8f7a8` | Vanille, 04/02 au 07/02 : 3 nuits, sous-total 612 000 Ar | Détail des nuits, sous-total et détection de haute saison |
| 5 | 18/12 14h20 | 2 | Création de la fonction dureeMinimale (R7) | `6aa95be` | Basse saison : 1 ; haute saison : 3 ; Noël : 5 | Détermination de la durée minimale |
| 6 | 18/12 14h25 | 2 | Création de la fonction remiseDuree (R8) | `ffdf79d` | 6 nuits : 0 % ; 7 nuits : 10 % ; 14 nuits : 15 % | Remise pour séjour longue durée |
| 7 | 18/12 14h35 | 2 | Création de la fonction remiseFidelite (R9) | `99fe7ab` | 1 séjour : 0 % ; 3 séjours : 5 % ; 6 séjours : 8 % ; haute saison : 0 % | Remise fidélité |
| 8 | 18/12 14h45 | 2 | Création de la fonction meilleureRemise (R10) | `0509db3` | R8 : 10 %, R9 : 5 % ; remise retenue : 180 000 Ar sur 1 800 000 Ar | Remises non cumulables ; priorité à la longue durée en cas d'égalité |
| 9 | 18/12 14h50 | 2 | Création de la fonction calculerTaxe (R11) | `f743dff` | 2 adultes, 10 nuits : 28 000 Ar | Taxe limitée aux 7 premières nuits |
| 10 | 18/12 14h56 | 2 | Création de la fonction calculerAcompte (R12) | `bc91cc5` | Net 1 198 800 Ar ; arrivée dans 7 jours : 360 000 Ar ; dans 6 jours : 1 198 800 Ar | Acompte de 30 % ou totalité selon la date d'arrivée |
| 11 | 18/12 15h36 | 2 | Création et intégration de Devis.php dans index.php (R5-R12) | `2d97def` | Séjour du 04/02 au 11/02/2027 : 7 nuits, sous-total 1 332 000 Ar, net 1 198 800 Ar, taxe 28 000 Ar | Centralisation des contrôles et calculs du devis |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `5ff00a8` | À signaler au binôme : `ecartJours()` est appelé avant le contrôle des dates invalides; une date incorrecte peut donc provoquer une erreur au lieu d'afficher le refus prévu. | À confirmer après retour du binôme |
| 3 | `498573f`, `5ff00a8` | Le contrôle de disponibilité est refait après `BEGIN IMMEDIATE` et avant l'insertion; l'annulation conserve la réservation et passe son statut à `ANNULEE`. | Aucune correction relevée |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | - |
| 2 | `niveau-2` | 33ae304109e3853ba74cc92e8872bf80afbc07ec |
| 3 | `niveau-3` | - |
