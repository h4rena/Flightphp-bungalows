# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
Verificateur.php -> contient les fonctions de verifications de r1->r4

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0% | 0% |
| 7 à 13 (14 à 27) | 30% | 30% |
| 2 à 6 (4 à 13) | 70% | 70% |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100% | 100% |


## Réponses aux questions

1.Deux periode [a1,b1] et [a2,b2] se chevauche si et seulement si :
    a1< b2 et a2 < b1.
2.On peut accepter un jour de depart car on part le jour pas la nuit, sonc l'arriver de meme jours ne pose pas de probleme.Le sejour est accepter si aucune nuit se cheuvauche.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

