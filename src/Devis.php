<?php

namespace Bungalows;

final class Devis
{
    
    public static function calculer(int $prixBase, string $arrivee, string $depart, int $nbAdultes,int $nbSejoursTermines,string $dateDuJour): array {

        $nuits = Dates::nuits($arrivee, $depart);

        $dureeMinimale = Tarif::dureeMinimale($nuits);
        $nbNuits = count($nuits);

        if ($nbNuits < $dureeMinimale) {
            return [
                'reservable' => false,
                'errors' => [
                    "La durée minimale est de $dureeMinimale nuit(s)."
                ],
                'detail' => [],
                'lignes' => [],
                'nbNuits' => $nbNuits,
                'dureeMinimale' => $dureeMinimale,
            ];
        }

        $calculNuits = Tarif::detailNuits($prixBase,$arrivee,$depart);

        $detail = $calculNuits['detail'];
        $sousTotal = $calculNuits['sousTotal'];
        $hauteSaison = $calculNuits['hauteSaison'];

        $remiseDuree = Tarif::remiseDuree($nbNuits);

        $remiseFidelite = Tarif::remiseFidelite($nbSejoursTermines,$hauteSaison);

        $remise = Tarif::meilleureRemise( $remiseDuree,$remiseFidelite,$sousTotal);

        $montantRemise = $remise['montant'];

        $net = $sousTotal - $montantRemise;

        $taxe = Tarif::calculerTaxe($nbAdultes, $nbNuits);

        $total = $net + $taxe;

        $acompte = Tarif::calculerAcompte($net,$arrivee,$dateDuJour);
        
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
            'errors' => [],
            'detail' => $detail,
            'lignes' => $lignes,

            'nbNuits' => $nbNuits,
            'dureeMinimale' => $dureeMinimale,
            'hauteSaison' => $hauteSaison,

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
