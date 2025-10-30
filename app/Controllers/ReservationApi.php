<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\EventModel;
use CodeIgniter\RESTful\ResourceController;

class ReservationController extends ResourceController
{
    protected $modelName = 'App\Models\ReservationModel';
    protected $format    = 'json';

    /**
     * Créer une réservation
     */
    public function create()
    {
        // Vérifier que l'utilisateur est bien connecté en tant que "client"
        $userType = $this->request->getPost('userType');
        $userId = $this->request->getPost('userId');

        if (!$userId || $userType !== 'client') {
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté en tant que client.');
        }

        $data = $this->request->getJSON(true);

        // Validation de base
        if (empty($data['id_event']) || empty($data['payment_method']) || empty($data['phone'])) {
            return $this->failValidationErrors('Certains champs obligatoires sont manquants.');
        }

        $eventModel = new EventModel();
        $event = $eventModel->find($data['id_event']);

        if (!$event) {
            return $this->failNotFound('Événement introuvable.');
        }

        // Vérifie la disponibilité (si tu as un champ "available_places" ou similaire)
        // if (isset($event['available_places']) && $event['available_places'] < $data['places_reserved']) {
        //     return $this->fail('Nombre de places insuffisant.');
        // }

        // Montant total
        // $amount = (float) $event['price'] * (int) $data['places_reserved'];

        // Données à insérer
        $reservationData = [
            'id_event' => $data['id_event'],
            'id_user' => $userId,
            'payment_method' => $data['payment_method'],
            'phone' => $data['phone'],
            'places_reserved' => $data['places_reserved'] ?? 1,
            // 'amount' => $amount,
            // 'status' => 'pending'
        ];

        // Enregistrer
        $reservationModel = new ReservationModel();
        if ($reservationModel->insert($reservationData)) {

            // Optionnel : déduire les places restantes
            if (isset($event['available_places'])) {
                $eventModel->update($data['id_event'], [
                    'available_places' => $event['available_places'] - $data['places_reserved']
                ]);
            }

            return $this->respondCreated([
                'message' => 'Réservation effectuée avec succès.',
                'reservation' => $reservationData
            ]);
        }

        return $this->failValidationErrors($reservationModel->errors());
    }

    /**
     * Voir les réservations d’un utilisateur
     */
    public function userReservations()
    {
        $userId = $this->request->getPost('userId');
        if (!$userId) {
            return $this->failUnauthorized('Non connecté.');
        }

        $reservationModel = new ReservationModel();
        $reservations = $reservationModel->where('id_user', $userId)->findAll();

        return $this->respond($reservations);
    }


    /**
 * Voir toutes les réservations des événements d’un organisateur
 */
public function organizerReservations()
{
    $organizerId = $this->request->getPost('userId');
    $userType =$this->request->getPost('userType');

    // 1️⃣ Vérifier si c’est bien un organisateur connecté
    if (!$organizerId || $userType !== 'organizer') {
        return $this->failUnauthorized('Accès refusé. Vous devez être connecté en tant qu’organisateur.');
    }

    $eventModel = new \App\Models\EventModel();
    $reservationModel = new \App\Models\ReservationModel();

    // 2️⃣ Récupérer tous les événements de cet organisateur
    $events = $eventModel->where('id_organizer', $organizerId)->findAll();

    if (empty($events)) {
        return $this->respond(['message' => 'Aucun événement trouvé pour cet organisateur.']);
    }

    // 3️⃣ Extraire les IDs de ces événements
    $eventIds = array_column($events, 'id');

    // 4️⃣ Récupérer les réservations liées à ces événements
    $reservations = $reservationModel
        ->whereIn('id_event', $eventIds)
        // ->orderBy('created_at', 'DESC')
        ->findAll();

    // 5️⃣ Optionnel : joindre les infos d’événement pour chaque réservation
    $eventMap = [];
    foreach ($events as $ev) {
        $eventMap[$ev['id']] = [
            'title' => $ev['title'],
            'date' => $ev['date'],
            'location' => $ev['location'],
            'price' => $ev['price']
        ];
    }

    foreach ($reservations as &$res) {
        $eventId = $res['id_event'];
        $res['event'] = $eventMap[$eventId] ?? null;
    }

    return $this->respond([
        'total' => count($reservations),
        'reservations' => $reservations
    ]);
}

}
