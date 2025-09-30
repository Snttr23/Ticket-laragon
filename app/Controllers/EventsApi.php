<?php namespace App\Controllers;

use App\Models\EventModel;
use CodeIgniter\API\ResponseTrait;
class EventsApi extends BaseController
{
    use ResponseTrait;

    
   // Méthode pour créer un nouvel événement
public function createEvent()
{
    $organizerId = session()->get('userId');

    // Vérifie si l’utilisateur est bien connecté
    if (!$organizerId) {
        return $this->failUnauthorized('Veuillez vous connecter.');
    }

    // Récupère tous les champs textes
    $input = $this->request->getPost();

    // Gestion de l’image uploadée
    $file = $this->request->getFile('image');
    $imgPath = null;

    $pathRoot = ROOTPATH . 'public/ImgEvent/';

    // Création du dossier s’il n’existe pas
    if (!is_dir($pathRoot)) {
        mkdir($pathRoot, 0777, true);
    }

    // Vérification du fichier
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move($pathRoot, $newName);
        $imgPath = 'ImgEvent/' . $newName; 
    }

    // Préparation des données pour insertion
    $data = array_merge($input, [
        'organizer_id' => $organizerId,
        'img_path'     => $imgPath,
    ]);

    $eventModel = new EventModel();
    \var_dump($data);die;

    if ($eventModel->insert($data)) {
        return $this->respondCreated([
            'message' => 'Événement créé avec succès!',
            'data'    => $data
        ]);
    } else {
        return $this->failValidationErrors($eventModel->errors());
    }
}



    // Méthode pour afficher TOUS les événements de l'organisateur
    public function showMyEvents()
    {
        // 1. Vérifiez si l'utilisateur est connecté et récupérez son ID (depuis la session)
        $organizerId = session()->get('userId'); 

        if (!$organizerId || session()->get('userType') !== 'organizer') {
            return $this->failUnauthorized('Accès refusé.');
        }

        // 2. Utilisez la relation définie dans OrganizerModel pour trouver les événements
        $organizerModel = new \App\Models\OrganizerModel();
        $events = $organizerModel->getEvents($organizerId);
        return $this->respond($events);

    }


    public function update($eventId = null)
    {
        // 1. VÉRIFICATION DE SÉCURITÉ ET D'AUTHENTIFICATION
        $organizerId = session()->get('userId');
        
        if (!$organizerId || session()->get('userType') !== 'organizer') {
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté comme organisateur.');
        }

        $eventModel = new EventModel();
        $data = $this->request->getJSON(true); // Récupère les données JSON envoyées

        // 2. VÉRIFICATION DE LA PROPRIÉTÉ
        $event = $eventModel->find($eventId);
        
        if (!$event) {
            return $this->failNotFound('Événement non trouvé.');
        }
        
        // Assurez-vous que l'organisateur connecté est bien celui qui a créé l'événement
        if ((int)$event['organizer_id'] !== (int)$organizerId) {
            return $this->failForbidden('Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        // 3. PRÉPARATION ET MISE À JOUR DES DONNÉES
        
        // Si la mise à jour contient des données d'image, le traitement du fichier se fera ici.
        // Pour l'exemple, nous nous concentrons sur les champs texte :
        
        // La fonction update() de CodeIgniter requiert l'ID comme premier paramètre
        if ($eventModel->update($eventId, $data)) {
            
            // Si la mise à jour réussit, renvoyer une réponse de succès
            return $this->respondUpdated(['message' => 'Événement mis à jour avec succès.']);
        } 
        
        // Si la validation échoue
        return $this->failValidationErrors($eventModel->errors());
    }


    public function delete($eventId = null)
    {
        // 1. VÉRIFICATION DE SÉCURITÉ ET D'AUTHENTIFICATION
        $organizerId = session()->get('userId');
        
        if (!$organizerId || session()->get('userType') !== 'organizer') {
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté comme organisateur.');
        }

        $eventModel = new EventModel();

        // 2. VÉRIFICATION DE LA PROPRIÉTÉ
        $event = $eventModel->find($eventId);
        
        if (!$event) {
            return $this->failNotFound('Événement non trouvé.');
        }
        
        // Assurez-vous que l'organisateur connecté est bien celui qui a créé l'événement
        if ((int)$event['organizer_id'] !== (int)$organizerId) {
            return $this->failForbidden('Vous n\'êtes pas autorisé à supprimer cet événement.');
        }

        // 3. SUPPRESSION DE L'ÉVÉNEMENT
        if ($eventModel->delete($eventId)) {
            // Si la suppression réussit, renvoyer une réponse 200 OK (ou 204 No Content, qui est typique)
            return $this->respondDeleted(['message' => 'Événement supprimé avec succès.']);
        } 
        
        // Si pour une raison inconnue la suppression échoue
        return $this->failServerError('Échec de la suppression de l\'événement.');
    }




//     $routes->group('api', ['namespace' => 'App\Controllers'], static function ($routes) {
//       // Route pour la création : POST /api/events
//       $routes->post('events', 'EventController::create'); 
      
//       // Route pour la modification : PUT /api/events/12
//       $routes->put('events/(:num)', 'EventController::update/$1'); 
      
//       // Route pour la suppression : DELETE /api/events/12
//       $routes->delete('events/(:num)', 'EventController::delete/$1'); 
//       // (:num) capture l'ID numérique et le passe à la fonction delete($eventId)
//   });

   }
