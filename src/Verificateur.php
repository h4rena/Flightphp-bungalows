<?php 
namespace Bungalows;
use PDO;

final class Verificateur
{
    public static function findBungalowsById(PDO $db, int $id): ?array {
        $statement = $db-> prepare('SELECT * FROM bungalow WHERE id = ?');
        $statement -> execute([$id]);
        $result = $statement -> fetch() ?: null;
        return $result;
    }

    public static function erreurs(PDO $db, array $d, string $jour): array {
        $arrivee = Dates::lire($d['arrivee']);
        $depart = Dates::lire($d['depart']);
        $erreurs = [];
        $nbNuits = Dates::ecartJours($d['arrivee'], $d['depart']);

        if ($arrivee === null || $depart === null) {
            return ['Dates invalides'];
        }

        if ($d['arrivee'] < $jour ){
            return ["L'arrivee ne peut pas etre dans le passe"];
        }

        if ($d['arrivee'] >= $d['depart']){
            return ["La date de depart doit etre apres la date d'arriver"];
        }

        $nuit = Dates::ecartJours($d['arrivee'],$d['depart']);

        if ($d['adultes'] < 1) {
            $erreurs[] = 'il faut au moins un adultes';
        }

        if ($nuit > 30) {
            $erreurs[] = 'un sejouts dure 30 nuit au maximum';
        }

        $bungalow = self::findBungalowsById($db, (int) $d['id_bungalow']);

        if ($bungalow === null) {
            return ['Bungalow inexistant.'];
        }

        $personnes = $d['adultes'] + intdiv($d['enfants'] + 1, 2);
        if ($personnes > (int) $bungalow['capacite']) {
            $erreurs[] = 'Capacité dépassée.';
        }

        if($erreurs !== []){
            return $erreurs;
        }

        if (self::occupe($db, (int) $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Bungalow indisponible sur cette période.';
        }

        $nuits = Dates::nuits($d['arrivee'], $d['depart']);
        if ($nbNuits < Tarif::dureeMinimale($nuits)) {
            $erreurs[] = 'Séjour trop court pour cette période.';
        }

        return $erreurs;
    }

    public static function occupe(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerReservation = null): bool
    {
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :id AND statut = 'CONFIRMEE'
                  AND arrivee < :depart AND :arrivee < depart"
                  . ($ignorerReservation !== null ? " AND id != :ignorer" : "");
        $st = $db->prepare($sql);
        $params = ['id' => $idBungalow, 'arrivee' => $arrivee, 'depart' => $depart];
        if ($ignorerReservation !== null) $params['ignorer'] = $ignorerReservation;
        $st->execute($params);
        if ((int) $st->fetchColumn() > 0) return true;

        $st = $db->prepare("SELECT COUNT(*) FROM fermeture
                            WHERE id_bungalow = :id AND debut < :depart AND :arrivee < fin");
        $st->execute(['id' => $idBungalow, 'arrivee' => $arrivee, 'depart' => $depart]);
        return (int) $st->fetchColumn() > 0;
    }
}