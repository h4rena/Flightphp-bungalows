<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;

final class Annulation
{
    /** @return array{type:string,texte:string} */
    public static function executer(PDO $db, int $id, string $jour): array
    {
        $st = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();

        if ($r === false) {
            throw new RuntimeException('Réservation inconnue.');
        }
        if ($r['statut'] === 'ANNULEE') {
            throw new RuntimeException('Réservation déjà annulée.');
        }
        if ($jour >= $r['depart']) {
            throw new RuntimeException('Séjour terminé : annulation impossible.');
        }

        $jours = Dates::ecartJours($jour, $r['arrivee']);

        // R14 : SEULE la nuit d’arrivée compte.
        $haute = Tarif::estHauteSaison($r['arrivee']);

        if ($haute) {
            if ($jours >= 28)       $pct = 0;
            elseif ($jours >= 14)   $pct = 30;
            elseif ($jours >= 4)    $pct = 70;
            else                    $pct = 100;
        } else {
            if ($jours >= 14)       $pct = 0;
            elseif ($jours >= 7)    $pct = 30;
            elseif ($jours >= 2)    $pct = 70;
            else                    $pct = 100;
        }

        $net = (int) $r['net'];
        $verse = (int) $r['verse'];

        $penalite = intdiv($net * $pct + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        $up = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :jour
             WHERE id = :id"
        );
        $up->execute([
            'penalite'      => $penalite,
            'remboursement' => $remboursement,
            'jour'          => $jour,
            'id'            => $id,
        ]);

        $ar = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ar';

        return [
            'type' => 'ok',
            'texte' => sprintf(
                'Annulation n°%d : pénalité %s (%d %%), remboursement %s, reste dû %s.',
                $id,
                $ar($penalite),
                $pct,
                $ar($remboursement),
                $ar($resteDu)
            ),
        ];
    }
}