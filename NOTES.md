# Notes du binôme

**Binôme :** Obadia Fifaliana ANDRIAMAHAZOSON (A) et Harena RAKOTOARISON (B)
**Groupe / classe :** À compléter

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation et disponibilité (R1-R4) | Relecture croisée et essais du niveau 1 |
| 2 | Relecture croisée du devis | Tarification et devis (R5-R12) |
| 3 | Annulation et réservation sûre (R13-R15) | Relecture croisée et essais du niveau 3 |

## Architecture choisie

- Classes créées dans `src/` et rôle de chacune (une ligne par classe).
Verificateur.php -> contient les fonctions de verifications de r1->r4

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible, par exemple `2027-02-30` | Refuser uniquement avec l'erreur de date invalide | À retester avec une requête POST après correction : actuellement `ecartJours()` est appelé avant le contrôle des dates invalides. |
| 2 | R2 | Ylang du 13 au 15 janvier 2027 : une nuit recoupe Rakoto et une nuit recoupe Rasoa | Refuser, car il y a au moins une nuit commune | Essai consigné par A dans son journal (R2). |
| 3 | R2 | Ylang du 16 au 18 janvier 2027, après le départ de Rasoa le 16 | Accepter : le jour du départ n'est pas une nuit du séjour précédent | Essai consigné par A lors du contrôle de disponibilité dans la réservation (R15). |
| 4 | R3 | Bungalow de capacité 2, 1 adulte et 4 enfants | Refuser : `1 + plafond(4 / 2) = 3` places nécessaires | Essai 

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

- Symptôme : une date invalide peut provoquer une erreur PHP au lieu d'afficher le seul refus « Dates invalides ».
- Cause : `Verificateur::erreurs()` appelle `Dates::ecartJours()` avant de vérifier si `Dates::lire()` a renvoyé `null`.
- Correction à faire : retourner immédiatement le refus de date invalide avant tout calcul d'écart ou de durée.
- Vérification après correction : envoyer une demande avec `2027-02-30` et vérifier qu'aucun calcul de durée n'est tenté.
- Résultat attendu : la page affiche le refus de date invalide, sans erreur fatale ni autres refus.

## Points restant à terminer

- Corriger puis retester l'ordre de validation des dates dans `Verificateur::erreurs()`.
- Ajouter et exécuter `concurrence.php`, demandé au niveau 3; aucun fichier de ce nom n'est actuellement présent.
- Remplacer « À compléter » par le groupe ou la classe.

