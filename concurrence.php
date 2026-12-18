<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (R15).
 *
 * Lancer depuis la racine du projet :  php concurrence.php
 *
 * Deux connexions indépendantes pointent sur le MEME fichier SQLite.
 *  (a) vérification + insertion sans verrou  -> double réservation
 *  (b) méthode protégée Reservation::reserver() (BEGIN IMMEDIATE)
 *      -> la seconde demande est refusée pendant que la première est en cours
 *
 * La base de démonstration est data/concurrence.sqlite : le fichier de
 * l'application (data/bungalows.sqlite) n'est pas modifié.
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Devis;
use Bungalows\Reservation;

$fichier = __DIR__ . '/data/concurrence.sqlite';
$jour = '2026-12-18';

/** Recrée la base de démonstration (schéma + données de seed). */
function nouvelleBase(string $fichier): void
{
    @unlink($fichier);
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

/**
 * Ouvre deux connexions sur le même fichier.
 * $refusImmediat fixe busy_timeout à 0 : par défaut PDO attend 60 secondes
 * avant d'échouer, ce qui masquerait le refus immédiat attendu en (b).
 */
function connexions(string $fichier, bool $refusImmediat = false): array
{
    $ouvrir = function () use ($fichier, $refusImmediat): PDO {
        $db = new PDO('sqlite:' . $fichier);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        if ($refusImmediat) {
            $db->exec('PRAGMA busy_timeout = 0');
        }
        return $db;
    };

    return [$ouvrir(), $ouvrir()];
}

/** La même demande pour les deux clients : Ylang, 10 -> 12 avril 2027. */
function demande(string $client): array
{
    return [
        'id_bungalow' => 1,
        'nom_client'  => $client,
        'email'       => strtolower($client) . '@exemple.mg',
        'arrivee'     => '2027-04-10',
        'depart'      => '2027-04-12',
        'adultes'     => 2,
        'enfants'     => 0,
    ];
}

/** INSERT utilisé dans les deux scénarios (mêmes colonnes que Reservation). */
function inserer(PDO $db, array $d, array $devis, string $jour): int
{
    $st = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES
            (:id, :nom, :email, :arrivee, :depart, :adultes, :enfants,
             'CONFIRMEE', :net, :taxe, :verse, :jour)"
    );
    $st->execute([
        'id'      => (int) $d['id_bungalow'],
        'nom'     => $d['nom_client'],
        'email'   => $d['email'],
        'arrivee' => $d['arrivee'],
        'depart'  => $d['depart'],
        'adultes' => (int) $d['adultes'],
        'enfants' => (int) $d['enfants'],
        'net'     => $devis['net'],
        'taxe'    => $devis['taxe'],
        'verse'   => $devis['acompte'],
        'jour'    => $jour,
    ]);

    return (int) $db->lastInsertId();
}

/** Nombre de réservations sur le créneau contesté. */
function nombreReservations(string $fichier): int
{
    $db = new PDO('sqlite:' . $fichier);
    return (int) $db->query(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1
           AND arrivee = '2027-04-10' AND depart = '2027-04-12'"
    )->fetchColumn();
}

$verification = "SELECT COUNT(*) FROM reservation
                 WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
                   AND arrivee < '2027-04-12' AND '2027-04-10' < depart";

// ---------------------------------------------------------------------------
// (a) SANS verrou : les deux vérifient, puis les deux insèrent.
// ---------------------------------------------------------------------------
echo "(a) SANS verrou\n";
nouvelleBase($fichier);
[$a, $b] = connexions($fichier);

$libre = [];
$devis = [];
foreach (['A' => $a, 'B' => $b] as $nom => $db) {
    $libre[$nom] = (int) $db->query($verification)->fetchColumn() === 0;
    echo "  $nom vérifie : " . ($libre[$nom] ? 'libre' : 'occupé') . "\n";
    // Le devis est calculé AVANT les insertions : les deux voient le créneau libre.
    $devis[$nom] = Devis::calculer($db, demande($nom), $jour);
}

foreach (['A' => $a, 'B' => $b] as $nom => $db) {
    if (!$libre[$nom]) {
        continue;
    }
    inserer($db, demande($nom), $devis[$nom], $jour);
    echo "  $nom insère sans re-vérifier\n";
}

echo '  résultat : ' . nombreReservations($fichier)
    . " réservation(s)  <- double réservation\n\n";

// ---------------------------------------------------------------------------
// (b) AVEC la méthode protégée : A garde BEGIN IMMEDIATE ouvert,
//     B tente Reservation::reserver() pendant que A est en cours.
// ---------------------------------------------------------------------------
echo "(b) AVEC Reservation::reserver() (BEGIN IMMEDIATE)\n";
nouvelleBase($fichier);
[$a, $b] = connexions($fichier, true);

// A : même séquence que la méthode protégée, mais on ne commit pas tout de suite.
$a->exec('BEGIN IMMEDIATE');
$dA = demande('A');
inserer($a, $dA, Devis::calculer($a, $dA, $jour), $jour);
echo "  A a pris le verrou (BEGIN IMMEDIATE) et n'a pas encore commité\n";

// B : on appelle la VRAIE méthode de réservation pendant que A est en cours.
try {
    Reservation::reserver($b, demande('B'), $jour);
    echo "  B a réussi (inattendu)\n";
} catch (Throwable $e) {
    echo '  B refusée pendant que A est en cours : ' . $e->getMessage() . "\n";
}

$a->commit();
echo "  A commit : le verrou est libéré\n";

// B retente après le commit : elle voit maintenant la ligne de A.
try {
    Reservation::reserver($b, demande('B'), $jour);
    echo "  B après commit : réussi (inattendu)\n";
} catch (Throwable $e) {
    echo '  B après commit de A : ' . $e->getMessage() . "\n";
}

echo '  résultat : ' . nombreReservations($fichier)
    . " réservation(s)  <- pas de double réservation\n";
