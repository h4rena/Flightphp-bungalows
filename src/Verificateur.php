<?php 
namespace Bungalows;
use PDO;

final class Verificateur
{
    public static function findBungalowsById(PDO $db, int $id): ?array {
        $statement = $db-> prepare('SELECT * FORM bungalow WHERE id = ?');
        $statement -> execute([$id]);
        $result = $statement -> fetch() ?: null;
        return $result;
    }

    public static function erreurs(PDO $db, array $d, string $jour): array {
        $arrivee = Dates::lire($d['arrivee']);
        $depart = Dates::lire($d['depart']);
        $erreurs = [];

        if ($arrivee === null || $depart === null) {
            return ['Dates invalides'];
        }

        if ($d['arrivee'] > $jour ){
            return ["L'arrivee ne peut pas etre dans le future"];
        }

        if ($d['arrivee'] > $d['depart']){
            return ["La date de depart doit etre apres la date d'arriver"];
        }

        $nuit = Dates::ecartJours($d['arrivee'],$d['depart']);

        if ($d['adultles'] < 1) {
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

        return $erreurs;
    }
}