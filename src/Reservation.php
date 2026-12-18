<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

final class Reservation
{
    
    public static function reserver(PDO $db, array $d, string $jour): array
    {
        $erreurs = Verificateur::erreurs($db, $d, $jour);
        if ($erreurs !== []) {
            throw new RuntimeException(implode(' ', $erreurs));
        }
        $devis = Devis::calculer($db, $d, $jour);

        $db->exec('BEGIN IMMEDIATE');
        try {
            if (Verificateur::occupe($db, (int) $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
                throw new RuntimeException('Bungalow indisponible.');
            }

            $st = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id, :nom, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :jour)"
            );
            $st->execute([
                'id'       => (int) $d['id_bungalow'],
                'nom'      => $d['nom_client'],
                'email'    => $d['email'],
                'arrivee'  => $d['arrivee'],
                'depart'   => $d['depart'],
                'adultes'  => (int) $d['adultes'],
                'enfants'  => (int) $d['enfants'],
                'net'      => $devis['net'],
                'taxe'     => $devis['taxe'],
                'verse'    => $devis['acompte'],
                'jour'     => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->commit();

            return [
                'id' => $id,
                'net' => $devis['net'],
                'taxe' => $devis['taxe'],
                'acompte' => $devis['acompte'],
            ];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}