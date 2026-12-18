# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOARISON Harena
**Numéro étudiant :** ETU3958
**Binôme avec :** ANDRIAMAHAZOSON Obadia Fifaliana (ETU3945)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 14h20 | ChatGPT, GPT-6 | Aide à déterminer la durée minimale d'un séjour selon les périodes (R7) | gardee apres verification |Implémentation de dureeMinimale() |Tests en basse saison, haute saison et période de Noël | `6aa95be` |
| 2 | 14h56 |ChatGPT, GPT-6 | Aide à calculer la taxe de séjour et l'acompte de réservation (R11-R12) | gardee apres verification | Implémentation de calculerTaxe() et calculerAcompte() | Tests avec plusieurs nombres d'adultes, durées et délais avant arrivée |`f743dff, bc91cc5` |
| 3 | | ChatGPT, GPT-6 | Aide à implémenter les remises longue durée, fidélité et sélection de la meilleure remise (R8-R10) | gardee apres verification  | Adaptation des fonctions et intégration des règles de priorité |Tests des seuils de 7 et 14 nuits, fidélité et non-cumul des remises | `ffdf79d, 99fe7ab, 0509db3` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Une premiere formule d'arrondi de l'acompte etait incorrecte... J'ai verifie le calcul manuellement avec 30 % du montant net et corrige la formule
2. Une chose comprise grâce à elle : J'ai compris comment separer les fonctions de calcul du tarif et comment les utiliser ensemble pour calculer un devis
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R5.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
