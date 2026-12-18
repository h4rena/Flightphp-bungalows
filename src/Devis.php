<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    public static function calculer(PDO $db, array $d, string $jour): array
    {
        
        $erreurs = Verificateur::erreurs($db, $d, $jour);

        if ($erreurs !== []) {
            return [
                'reservable' => false,
                'erreurs' => $erreurs,
                'detail' => [],
                'lignes' => [],
            ];
        }

        $bungalow = Verificateur::findBungalowsById(
            $db,
            (int) $d['id_bungalow']
        );

        $prixBase = (int) $bungalow['prix_base'];

        $nuits = Dates::nuits($d['arrivee'], $d['depart']);
        $nbNuits = count($nuits);

        $dureeMinimale = Tarif::dureeMinimale($nuits);

        if ($nbNuits < $dureeMinimale) {
            return [
                'reservable' => false,
                'erreurs' => [
                    "La durée minimale est de $dureeMinimale nuit(s)."
                ],
                'detail' => [],
                'lignes' => [],
                'nbNuits' => $nbNuits,
                'dureeMinimale' => $dureeMinimale,
            ];
        }

        $calculNuits = Tarif::detailNuits(
            $prixBase,
            $d['arrivee'],
            $d['depart']
        );

        $detail = $calculNuits['detail'];
        $sousTotal = $calculNuits['sousTotal'];
        $hauteSaison = $calculNuits['hauteSaison'];

        $remiseDuree = Tarif::remiseDuree($nbNuits);

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND statut = 'CONFIRMEE'
              AND depart <= :jour
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'email' => $d['email'],
            'jour' => $jour,
        ]);

        $nbSejoursTermines = (int) $stmt->fetchColumn();

        $remiseFidelite = Tarif::remiseFidelite(
            $nbSejoursTermines,
            $hauteSaison
        );

        $remise = Tarif::meilleureRemise(
            $remiseDuree,
            $remiseFidelite,
            $sousTotal
        );

        $montantRemise = $remise['montant'];
        $net = $sousTotal - $montantRemise;

        $taxe = Tarif::calculerTaxe(
            (int) $d['adultes'],
            $nbNuits
        );

        $total = $net + $taxe;

        $acompte = Tarif::calculerAcompte(
            $net,
            $d['arrivee'],
            $jour
        );

        $lignes = [
            ['Sous-total', $sousTotal],
            ['Remise (' . $remise['type'] . ')', -$montantRemise],
            ['Net hors taxe', $net],
            ['Taxe de séjour', $taxe],
            ['Total à payer', $total],
            ['Acompte à verser', $acompte],
            ['Reste à payer', $total - $acompte],
        ];

        return [
            'reservable' => true,
            'erreurs' => [],
            'detail' => $detail,
            'lignes' => $lignes,
            'nbNuits' => $nbNuits,
            'dureeMinimale' => $dureeMinimale,
            'hauteSaison' => $hauteSaison,
            'nbSejoursTermines' => $nbSejoursTermines,
            'sousTotal' => $sousTotal,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'resteAPayer' => $total - $acompte,
        ];
    }
}
