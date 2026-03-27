<?php
// AUTO-COMMENT: Fichier controllers\ReservationController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Reservation.php';

class ReservationController extends BaseController
{
    public function reservationForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour reserver une table.');

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('reservation/form', [
            'title' => 'Reservation - LA VIGNE',
        ]);
    }

    public function create()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour reserver une table.');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('reservation'));
        }

        $type = trim($_POST['type_r'] ?? '');
        $place = (int) ($_POST['place'] ?? 0);
        $occasion = trim($_POST['occasion'] ?? '');
        $jours = trim($_POST['date'] ?? '');
        $heure = trim($_POST['heure'] ?? '');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($type === '' || $place <= 0 || $occasion === '' || $jours === '' || $heure === '') {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('reservation/form', [
                'title' => 'Reservation - LA VIGNE',
                'error' => 'Tous les champs sont obligatoires.',
                'old' => [
                    'type_r' => $type,
                    'place' => $place,
                    'occasion' => $occasion,
                    'date' => $jours,
                    'heure' => $heure,
                ],
            ]);
            return;
        }

        $today = date('Y-m-d');
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($jours < $today) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('reservation/form', [
                'title' => 'Reservation - LA VIGNE',
                'error' => 'La date doit etre aujourd hui ou future.',
                'old' => [
                    'type_r' => $type,
                    'place' => $place,
                    'occasion' => $occasion,
                    'date' => $jours,
                    'heure' => $heure,
                ],
            ]);
            return;
        }

        $hour = (int) substr($heure, 0, 2);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($hour < 11 || $hour >= 23) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('reservation/form', [
                'title' => 'Reservation - LA VIGNE',
                'error' => 'Reservations entre 11h et 23h uniquement.',
                'old' => [
                    'type_r' => $type,
                    'place' => $place,
                    'occasion' => $occasion,
                    'date' => $jours,
                    'heure' => $heure,
                ],
            ]);
            return;
        }

        $reservationModel = new Reservation();
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$reservationModel->checkAvailability($jours, $heure, $type, $place)) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('reservation/form', [
                'title' => 'Reservation - LA VIGNE',
                'error' => 'Aucune place disponible pour ce creneau.',
                'old' => [
                    'type_r' => $type,
                    'place' => $place,
                    'occasion' => $occasion,
                    'date' => $jours,
                    'heure' => $heure,
                ],
            ]);
            return;
        }

        $user = $this->getSession('user');
        $created = $reservationModel->create((int) $user['id'], $type, $place, $occasion, $jours, $heure);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$created) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('reservation/form', [
                'title' => 'Reservation - LA VIGNE',
                'error' => 'Erreur lors de la reservation.',
                'old' => [
                    'type_r' => $type,
                    'place' => $place,
                    'occasion' => $occasion,
                    'date' => $jours,
                    'heure' => $heure,
                ],
            ]);
            return;
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('reservation/success', [
            'title' => 'Reservation enregistree - LA VIGNE',
            'type' => $type,
            'place' => $place,
            'occasion' => $occasion,
            'date' => $jours,
            'heure' => $heure,
        ]);
    }

    public function myReservations()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour voir vos reservations.');

        $user = $this->getSession('user');
        $reservationModel = new Reservation();
        $reservations = $reservationModel->getByUser((int) $user['id']);

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('reservation/my_reservations', [
            'title' => 'Mes reservations - LA VIGNE',
            'reservations' => $reservations,
        ]);
    }
}
