<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Verificateur;
use Bungalows\Devis;
use Bungalows\Reservation;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation
 Flight::route('POST /devis', function(){
    $d = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $erreurs = Verificateur::erreurs($db, $d, $jour);

    if ($erreurs !== []) {
        page(['saisie' => $d,
        'jour' => $jour,
        'resultat' => ['erreurs' => $erreurs]]);
        return;
    }

    page([
        'saisie' => $d,
        'jour' => $jour,
        'resultat' => [
            'lignes' => [['Statut', 'Demande acceptable']],
            'reservable' => false, // passer à true au niveau 2/3 quand /reserver existe
        ],
    ]);

 });
//  Flight::route('POST /reserver', reserver());

    Flight::route('POST /reserver', function (): void {
        $d = demande();
        $jour = jourDuFormulaire();

        try {
            $r = Reservation::reserver(Base::ouvrir(), $d, $jour);
            $ar = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ar';
            page([
                'saisie' => $d,
                'jour' => $jour,
                'message' => [
                    'type' => 'ok',
                    'texte' => "Réservation n°{$r['id']} enregistrée. Acompte versé : " . $ar($r['acompte']) . '.',
                ],
            ]);
        } catch (Throwable $e) {
            page([
                'saisie' => $d,
                'jour' => $jour,
                'message' => ['type' => 'erreur', 'texte' => $e->getMessage()],
            ]);
        }
    });
//  Flight::route('POST /annuler/@id', annuler());

    Flight::route('POST /annuler/@id', function (string $id): void {
        $jour = jourDuFormulaire();

        try {
            $message = Annulation::executer(Base::ouvrir(), (int) $id, $jour);
            page(['jour' => $jour, 'message' => $message]);
        } catch (Throwable $e) {
            page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => $e->getMessage()]]);
        }
    });




Flight::start();
