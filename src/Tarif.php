<?php 

namespace Bungalows;

final class Tarif
{
    public static function coefficientSaison(string $date): int 
    {
        $moisJour = substr($date, 5); // MM-DD

        // Haute saison
        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15') ||
            ($moisJour >= '12-15' || $moisJour <= '01-05')
        ) {
            return 150;
        }

        // Moyenne saison
        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14') ||
            ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        // Basse saison
        return 100;
    }

    public static function estHauteSaison(string $nuit): bool {
        return self::coefficientSaison($nuit) === 150;
    }

    public static function estWeekend(string $nuit): bool {
        $jourSemaine = (int)Dates::lire($nuit)->format('N');
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    public static function prixNuit(int $prixBase, string $nuit): int {
        $saison = self::coefficientSaison($nuit);
        $weekend = self::estWeekend($nuit) ? 120 : 100;

        return intdiv($prixBase* $saison * $weekend +5000, 10000);
    }

    public static function detailNuits(int $prixBase,string $arrivee, string $depart): array {
        
        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit){

        $prix = self::prixNuit($prixBase, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            if (self::estHauteSaison($nuit)) {
                $hauteSaison = true;
            }
        }

        return [
            'detail' => $detail,
            'sousTotal' => $sousTotal,
            'nbNuits' => count($detail),
            'hauteSaison' => $hauteSaison,
        ];       
    
    }

    public static function dureeMinimale(array $nuits): int
    {
        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5);

            // Periode speciale : Noël et Nouvel An
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
        }

        foreach ($nuits as $nuit) {
            if (self::estHauteSaison($nuit)) {
                return 3;
            }
        }

        return 1;
    }

    public static function remiseDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }

        if ($nbNuits >= 7) {
            return 10;
        }

        return 0;
    }

    public static function remiseFidelite( int $nbSejoursTermines,bool $hauteSaison): int {

        if ($hauteSaison) {
            return 0;
        }

        if ($nbSejoursTermines >= 5) {
            return 8;
        }

        if ($nbSejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }

    public static function meilleureRemise( int $remiseDuree,int $remiseFidelite,int $sousTotal): array {

    if ($remiseDuree >= $remiseFidelite) {
        $pourcentage = $remiseDuree;
        $type = 'longue durée';
    } else {
        $pourcentage = $remiseFidelite;
        $type = 'fidélité';
    }

    $montant = intdiv($sousTotal * $pourcentage + 50, 100);

    return [
        'pourcentage' => $pourcentage,
        'type' => $type,
        'montant' => $montant,
    ];
    }

    public static function calculerTaxe(int $nbAdultes, int $nbNuits): int
    {
        $nuitsTaxables = min($nbNuits, 7);

        return $nbAdultes * $nuitsTaxables * 2000;
    }

    public static function calculerAcompte(int $net,string $arrivee,string $dateDuJour): int {
        $dateArrivee = Dates::lire($arrivee);
        $aujourdHui = Dates::lire($dateDuJour);

        $joursAvantArrivee = (int) $aujourdHui
            ->diff($dateArrivee)
            ->format('%r%a');

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $acompte30 = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($acompte30, $net);
    }
    
     public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $st = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND lower(trim(email)) = lower(trim(:email))"
        );
        $st->execute(['jour' => $jour, 'email' => $email]);
        return (int) $st->fetchColumn();
    }
}