<?php namespace App\Controllers;

use App\Models\EventModel;
use CodeIgniter\API\ResponseTrait;
class EventsApi extends BaseController
{
    use ResponseTrait;

    
   // Méthode pour créer un nouvel événement
       public function createEvent()
       {
           // Log pour débogage
           log_message('info', '=== Début création événement ===');
           
           // Récupérer le header Authorization
           $userId = $this->request->getPost('userId');
           
           if (!$userId) {
               log_message('error', 'userId manquant');
               return $this->failUnauthorized('Token d\'authentification manquant');
           }
   
           log_message('info', 'userId  reçu ' . $userId );
   

           // Récupère tous les champs textes depuis POST
           $input = $this->request->getPost();
           log_message('info', 'Données POST reçues: ' . json_encode($input));
   
           // Gestion de l'image uploadée
           $file = $this->request->getFile('image');
           $imgPath = null;
   
           $pathRoot = ROOTPATH . 'public/ImgEvent/';
   
           // Création du dossier s'il n'existe pas
           if (!is_dir($pathRoot)) {
               mkdir($pathRoot, 0777, true);
           }
   
           // Vérification et upload du fichier
           if ($file && $file->isValid() && !$file->hasMoved()) {
               // Valider le type d'image
               if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'])) {
                   return $this->fail('Type de fichier non autorisé. Utilisez JPG, PNG, GIF ou WEBP.');
               }
   
               // Valider la taille (max 5MB)
               if ($file->getSize() > 5 * 1024 * 1024) {
                   return $this->fail('L\'image est trop volumineuse. Maximum 5MB.');
               }
   
               $newName = $file->getRandomName();
               $file->move($pathRoot, $newName);
               $imgPath = 'ImgEvent/' . $newName;
               log_message('info', 'Image uploadée: ' . $imgPath);
           }
   
           // Préparation des données pour insertion
           // Mapper les noms de champs React vers la base de données
           $data = [
               'id_organizer' => $userId,
               'title'        => $input['title'] ?? null,
               'date'         => $input['date'] ?? null,
               'time'        => $input['time'] ?? null,
               'location'         => $input['location'] ?? null,
               'NbPlace' => $input['NbPlace'] ?? null, // Adaptez selon votre DB
               'price'         => $input['price'] ?? null,
               'characteristic'  => $input['characteristic'] ?? null, // Adaptez selon votre DB
               'image'     => $imgPath,
           ];
   
           log_message('info', 'Données à insérer: ' . json_encode($data));
   
           $eventModel = new EventModel();
   
        if((empty($data['title'] || $data['date'] || $data['location']))){
            \log_message('error',"champ manquant requises");
            return $this->fail('Veuiller remplir toutes les champs obligatoires(Titre, Lieu, Date)');
        }
        try{
            // Insertion en base de données
            $insertId = $eventModel->insert($data);

            if ($insertId) {
                log_message('info', 'Événement créé avec succès - ID: ' . $insertId);
                
                //Recuperation de l'event créer
                $createdEvent= $eventModel->find($insertId);
                \log_message('info',"Données insérer: " . json_encode($createdEvent));
                return $this->respondCreated([
                    'status'  => 'success',
                    'message' => 'Événement créé avec succès!',
                    'data'    => [
                        'id_event' => $insertId,
                        'event'    => $createdEvent
                    ]
                ]);

            } else {
                log_message('error', 'Erreur insertion: ');           
                \log_message('error',"Erreurs" . json_encode($eventModel->errors()));   
                
                return $this->fail("Erreur lors de la création de l' événement",500);                
            }
        } catch(Exception $e){
            \log_message('error','Exception: ' . $e->getMessage());
            \log_message('error','Trace' . $e->getTraceAsString());
            return $this-> fail('Erreur serveur: ' . $e->getMessage(),500);        }
    }
   



public function update($eventId = null)
{
    // 1. VÉRIFICATION DE SÉCURITÉ ET D'AUTHENTIFICATION
    $organizerId = $this->request->getPost('userId');
    $userType = $this->request->getPost('userType');

    if (!$organizerId || $userType !== 'organizer') {
        return $this->failUnauthorized('Accès refusé. Vous devez être connecté comme organisateur.');
    }

    $eventModel = new EventModel();

    // 2. VÉRIFICATION DE L'ÉVÉNEMENT EXISTANT
    $event = $eventModel->find($eventId);

    if (!$event) {
        return $this->failNotFound('Événement non trouvé.');
    }

    // Vérifie si l’organisateur connecté est bien celui du créateur
    if ((int)$event['id_organizer'] !== (int)$organizerId) {
        return $this->failForbidden('Vous n\'êtes pas autorisé à modifier cet événement.');
    }

    // 3. RÉCUPÉRATION DES DONNÉES
    $data = $this->request->getPost(); // on utilise getPost() pour gérer à la fois texte + fichier (multipart)

    // 4. GESTION DU FICHIER IMAGE (si envoyé)
    $file = $this->request->getFile('image');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        // Dossier de destination
        $uploadPath = ROOTPATH . 'public/uploads/events/';

        // Crée le dossier s’il n’existe pas
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Nom aléatoire + déplacement
        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        // Supprime l’ancienne image si elle existe
        if (!empty($event['image'])) {
            $oldPath = str_replace(base_url(), ROOTPATH . 'public/', $event['image']);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Ajoute la nouvelle URL de l’image dans les données à mettre à jour
        $data['image'] = base_url('uploads/events/' . $newName);
    }

    // 5. MISE À JOUR DES DONNÉES
    if ($eventModel->update($eventId, $data)) {
        return $this->respondUpdated([
            'message' => 'Événement mis à jour avec succès.',
            'event'   => $eventModel->find($eventId)
        ]);
    }

    // 6. ERREUR DE VALIDATION
    return $this->failValidationErrors($eventModel->errors());
}






    public function delete($eventId = null)
    {
        // 1. VÉRIFICATION DE SÉCURITÉ ET D'AUTHENTIFICATION
        $organizerId = $this->request->getPost('userId');
        $userType = $this->request->getPost('userType');
        
        if (!$organizerId || $userType !== 'organizer') {
            return $this->failUnauthorized('Accès refusé. Vous devez être connecté comme organisateur.');
        }

        $eventModel = new EventModel();

        // 2. VÉRIFICATION DE LA PROPRIÉTÉ
        $event = $eventModel->find($eventId);
        
        if (!$event) {
            return $this->failNotFound('Événement non trouvé.');
        }
        
        // s'assurer que l'organisateur connecté est bien celui qui a créé l'événement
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





    

    //Créer une fonction qui importe tous les evénements dans la bd 
    public function getAllEvents(){
        \log_message('info', '==== Récuperation de tous les evénements====');
        
        $eventModel = new EventModel();

        try{
            //Récuperer tous les evènements
            $events = $eventModel->findAll();

            \log_message('info', "Nombre d'envents trouvés: " . count($eventss));

            return $this->respond([
                'status' => 'success',
                'message' => 'Evènements récupérer avec succés',
                'data' => $events,
                'count' => count($events)
            ]);
        } catch(Exception $e){
            \log_message('error', "Erreur: " . $e->getMessage());
            return $this->fail("Erreur lors de récupération de l' evènement",500);
        }
    }

    //Récupérer un event par son ID 
    public function getEventById($id){
        \log_message('info', "==== Récuperation d'un evénement par son id ====");
        
        $eventModel = new EventModel();

        try{
            //Récuperer tous les evènements
            $events = $eventModel->find($id);

            if(!$events){
                return $this->failNotFound('Evènement non trouvé');
            }
            return $this->respond([
                'status' => 'success',
                'message' => 'Evènements récupérer avec succés',
                'data' => $events,
            ]);
        } catch(Exception $e){
            \log_message('error', "Erreur: " . $e->getMessage());
            return $this->fail("Erreur lors de récupération de l' evènement",500);
        }
    }

        //Récupérer un event propre a un organisateur
        public function getEventByOrganizer(){
            $userId = $this->request->getGet('userId');

            if(!$userId){
                return $this->fail('userId manquant',400);
            }

            \log_message('info', "==== Récuperation d'un evénement par son id ====");
            
            $eventModel = new EventModel();
    
            try{
                $events = $eventModel->where('id_organizer',$userId)->findAll();
    
                \log_message('info','Evénement trouvés: ' .count($events) );
                if(!$events){
                    return $this->failNotFound('Aucun evènement trouvé');
                }
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Evènements récupérer avec succés',
                    'data' => $events,
                    'count' => count($events)

                ]);
            } catch(Exception $e){
                \log_message('error', "Erreur: " . $e->getMessage());
                return $this->fail("Erreur lors de récupération de l' evènement",500);
            }
        }

   }
