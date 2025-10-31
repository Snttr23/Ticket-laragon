<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\EventModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class ReservationApi extends ResourceController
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

        if (!$userId || $userType !== 'user') { // ✅ Changé de 'client' à 'user'
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté en tant que client.');
        }

        // Récupérer les données depuis POST (FormData)
        $idEvent = $this->request->getPost('id_event');
        $paymentMethod = $this->request->getPost('payment_method');
        $phone = $this->request->getPost('phone');
        $placesReserved = $this->request->getPost('places_reserved') ?? 1;
        $mobileMoneyAccount = $this->request->getPost('mobile_money_account');
        $mobileMoneyCode = $this->request->getPost('mobile_money_code');
        $mobileMoneyPassword = $this->request->getPost('mobile_money_password');

        // Validation de base
        if (empty($idEvent) || empty($paymentMethod) || empty($phone)) {
            return $this->failValidationErrors('Certains champs obligatoires sont manquants.');
        }

        $eventModel = new EventModel();
        $event = $eventModel->find($idEvent);

        if (!$event) {
            return $this->failNotFound('Événement introuvable.');
        }

        // Vérifie la disponibilité
        if (isset($event['available_places']) && $event['available_places'] < $placesReserved) {
            return $this->fail('Nombre de places insuffisant.');
        }

        // Montant total
        $amount = (float) $event['price'] * (int) $placesReserved;

        // Données à insérer
        $reservationData = [
            'id_event' => $idEvent,
            'id_user' => $userId,
            'payment_method' => $paymentMethod,
            'phone' => $phone,
            'places_reserved' => $placesReserved,
            'amount' => $amount,
            'status' => 'pending'
        ];

        // Ajouter les champs optionnels
        if (!empty($mobileMoneyAccount)) {
            $reservationData['mobile_money_account'] = $mobileMoneyAccount;
        }
        if (!empty($mobileMoneyCode)) {
            $reservationData['mobile_money_code'] = $mobileMoneyCode;
        }
        if (!empty($mobileMoneyPassword)) {
            // ✅ Crypter le mot de passe
            $reservationData['mobile_money_password'] = password_hash($mobileMoneyPassword, PASSWORD_DEFAULT);
        }

        // Enregistrer
        $reservationModel = new ReservationModel();
        $insertId = $reservationModel->insert($reservationData);
        
        if ($insertId) {
            // Déduire les places restantes
            if (isset($event['available_places'])) {
                $eventModel->update($idEvent, [
                    'available_places' => $event['available_places'] - $placesReserved
                ]);
            }

            $reservationData['id'] = $insertId;

            return $this->respondCreated([
                'message' => 'Réservation effectuée avec succès.',
                'reservation' => $reservationData
            ]);
        }

        return $this->failValidationErrors($reservationModel->errors());
    }

    /**
     * Voir les réservations d'un utilisateur (client)
     */
    public function userReservations()
    {
        $userId = $this->request->getPost('userId');
        if (!$userId) {
            return $this->failUnauthorized('Non connecté.');
        }

        $reservationModel = new ReservationModel();
        $eventModel = new EventModel();
        $userModel = new UserModel();

        // Récupérer les infos du client
        $user = $userModel->find($userId);

        // Récupérer les réservations
        $reservations = $reservationModel->where('id_user', $userId)->findAll();

        // Joindre les informations des événements
        foreach ($reservations as &$reservation) {
            $event = $eventModel->find($reservation['id_event']);
            if ($event) {
                $reservation['event'] = [
                    'title' => $event['title'],
                    'date' => $event['date'],
                    'time' => $event['time'],
                    'location' => $event['location'],
                    'price' => $event['price'],
                    'image' => $event['image'],
                    'characteristic' => $event['characteristic']
                ];
            }
            
            // Ajouter les infos du client
            if ($user) {
                $reservation['client'] = [
                    'nom' => $user['nom'] ?? 'N/A',
                    'prenom' => $user['prenom'] ?? 'N/A',
                    'email' => $user['email'] ?? 'N/A'
                ];
            }
        }

        return $this->respond([
            'total' => count($reservations),
            'reservations' => $reservations
        ]);
    }

    /**
     * Voir toutes les réservations des événements d'un organisateur
     */
    public function organizerReservations()
    {
        $organizerId = $this->request->getPost('userId');
        $userType = $this->request->getPost('userType');

        // Vérifier si c'est bien un organisateur connecté
        if (!$organizerId || $userType !== 'organizer') {
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté en tant qu\'organisateur.');
        }

        $eventModel = new EventModel();
        $reservationModel = new ReservationModel();
        $userModel = new UserModel();

        // Récupérer tous les événements de cet organisateur
        $events = $eventModel->where('id_organizer', $organizerId)->findAll();

        if (empty($events)) {
            return $this->respond([
                'total' => 0,
                'reservations' => [],
                'message' => 'Aucun événement trouvé pour cet organisateur.'
            ]);
        }

        // Extraire les IDs de ces événements
        $eventIds = array_column($events, 'id_event');

        // Récupérer les réservations liées à ces événements
        $reservations = $reservationModel
            ->whereIn('id_event', $eventIds)
            // ->orderBy('created_at', 'DESC')
            ->findAll();

        // Créer une map des événements
        $eventMap = [];
        foreach ($events as $ev) {
            $eventMap[$ev['id_event']] = [
                'title' => $ev['title'],
                'date' => $ev['date'],
                'time' => $ev['time'],
                'location' => $ev['location'],
                'price' => $ev['price'],
                'image' => $ev['image'],
                'characteristic' => $ev['characteristic']
            ];
        }

        // Joindre les infos d'événement et d'utilisateur pour chaque réservation
        foreach ($reservations as &$res) {
            $eventId = $res['id_event'];
            $res['event'] = $eventMap[$eventId] ?? null;

            // Ajouter les infos du client qui a réservé
            $user = $userModel->find($res['id_user']);
            if ($user) {
                $res['client'] = [
                    'nom' => $user['nom'] ?? 'N/A',
                    'prenom' => $user['prenom'] ?? 'N/A',
                    'email' => $user['email'] ?? 'N/A',
                    'telephone' => $user['telephone'] ?? 'N/A'
                ];
            }
        }

        return $this->respond([
            'total' => count($reservations),
            'reservations' => $reservations
        ]);
    }

    /**
     * Obtenir les détails d'une réservation spécifique
     */
    public function show($id = null)
    {
        $userId = $this->request->getPost('userId');
        if (!$userId) {
            return $this->failUnauthorized('Non connecté.');
        }

        $reservationModel = new ReservationModel();
        $reservation = $reservationModel->find($id);

        if (!$reservation) {
            return $this->failNotFound('Réservation introuvable.');
        }

        // Vérifier que l'utilisateur a le droit de voir cette réservation
        if ($reservation['id_user'] != $userId) {
            return $this->failUnauthorized('Accès non autorisé.');
        }

        // Joindre les infos de l'événement
        $eventModel = new EventModel();
        $event = $eventModel->find($reservation['id_event']);
        
        if ($event) {
            $reservation['event'] = $event;
        }

        return $this->respond($reservation);
    }

    /**
     * Annuler une réservation
     */
    public function cancel($id = null)
    {
        $userId = $this->request->getPost('userId');
        if (!$userId) {
            return $this->failUnauthorized('Non connecté.');
        }

        $reservationModel = new ReservationModel();
        $reservation = $reservationModel->find($id);

        if (!$reservation) {
            return $this->failNotFound('Réservation introuvable.');
        }

        // Vérifier que l'utilisateur a le droit d'annuler cette réservation
        if ($reservation['id_user'] != $userId) {
            return $this->failUnauthorized('Accès non autorisé.');
        }

        // Mettre à jour le statut
        $reservationModel->update($id, ['status' => 'cancelled']);

        // Remettre les places disponibles
        $eventModel = new EventModel();
        $event = $eventModel->find($reservation['id_event']);
        
        if ($event && isset($event['available_places'])) {
            $eventModel->update($reservation['id_event'], [
                'available_places' => $event['available_places'] + $reservation['places_reserved']
            ]);
        }

        return $this->respond([
            'message' => 'Réservation annulée avec succès.'
        ]);
    }
}