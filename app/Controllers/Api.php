<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\OrgModel;
use App\Models\EventModel;
use CodeIgniter\API\ResponseTrait;

 class Api extends BaseController{
//This function create/use all method here to transfert data between codeigniter and react
   public function loginUsr(){
      $input = $this->request->getBody();//Pour obtenir la requete sous forme de texte brute
      $data = json_decode($input,true);//Converti l'input sous forme JSon
      if(json_last_error()!== JSON_ERROR_NONE){
         return $this->response->setStatusCode(400)->setJSON(['message'=> 'Format JSON invalide.']);        
      }
      $email = $data['email'] ?? '';
      $password = $data['password'] ?? '';

      if(empty($email) || empty($password))
      {
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Veuiller remplir tous les champs vides.']);
      }
      $userModel = new UserModel();
      $user = $userModel->getUserByEmail($email);

      if($user && password_verify($password, $user['password']))
      {
         session()->set([
            'isLoggedIn'=> true,
            'userId' => $user['id'],
            'userType' => 'user'
         ]);
         return $this->response->setStatusCode(200)->setJSON(['success'=> true, 'message'=> 'Connexion validées.','user_id' => $user['id']]);        
      }
      else{
         return $this->response->setStatusCode(401)->setJSON(['success'=> false, 'message'=> 'Identifiants invalides.']);
      }
    }

    public function loginOrg(){
      $input = $this->request->getBody();//Pour obtenir la requete sous forme de texte brute
      $data = json_decode($input,true);//Converti l'input sous forme JSon
      if(json_last_error()!== JSON_ERROR_NONE){
         return $this->response->setStatusCode(400)->setJSON(['message'=> 'Format JSON invalide.']);        
      }
      $email = $data['email'] ?? '';
      $password = $data['password'] ?? '';

      if(empty($email) || empty($password))
      {
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Veuiller remplir tous les champs vides.']);
      }
      $userModel = new OrgModel();
      $user = $userModel->getUserByEmail($email);

      if($user && password_verify($password, $user['password']))
      {
         session()->set([
            'isLoggedIn'=> true,
            'userId' => $user['id_o'],
            'userType' => 'organizer'
         ]);
         return $this->response->setStatusCode(200)->setJSON(['success'=> true, 'message'=> 'Connexion validées.','user_id' => $user['id_o']]);        
      }
      else{
         return $this->response->setStatusCode(401)->setJSON(['success'=> false, 'message'=> 'Identifiants invalides.']);
      }
    }



    public function register(){
      $input = $this->request->getBody();//Pour obtenir la requete sous forme de texte brute
      $data = json_decode($input,true);//Converti l'input sous forme JSon
      if(json_last_error()!== JSON_ERROR_NONE){
         return $this->response->setStatusCode(400)->setJSON(['message'=> 'Format JSON invalide.']);        
      }

      $email = $data['email'] ?? null;
      $password = $data['password'] ?? null;
      $nom = $data['nom'] ?? null;
      $prenom = $data['prenom'] ?? null;
      $confirmpassword = $data['confirmPassword'] ?? null;

      if(empty($email) || empty($password) || empty($confirmpassword) || empty($nom) || empty($prenom)){
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Veuiller remplir tous les champs vides']);   
      }

      if($password!==$confirmpassword){
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Vérifier votre mot de passe.']);
      }

      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $userModel = new UserModel();

      //Check if the email is available
      if($userModel->where('email',$email)->first()){
         return $this->response->setStatusCode(409)->setJSON(['success'=> false, 'message'=> 'Cette email est deja utilisé par une autre personne. Choisisser en une autre. ']);     
      }

      //Prepare data to insert into db
      $data = [
         'email'=> $email,
         'password'=>$hashedPassword,
         'nom'=>$nom,
         'prenom'=>$prenom
      ];

      //insert data into db 
      if ($userModel->insert($data))
      {
         $newUser = $userModel->where('email', $email)->first();
         if($newUser)
         {
            return $this->response->setStatusCode(201)->setJSON(['success'=> true, 'message'=> 'Inscription validées.','user_id' => $newUser['id']]);        
         }
      }
      else
      {
         
         return $this->response->setStatusCode(500)->setJSON(['success'=> false, 'message'=> 'Erreur lors de la connexion au serveur.']);        
      }
   }  

   public function registerOrg(){
      $input = $this->request->getBody();//Pour obtenir la requete sous forme de texte brute
      $data = json_decode($input,true);//Converti l'input sous forme JSon
      if(json_last_error()!== JSON_ERROR_NONE){
         return $this->response->setStatusCode(400)->setJSON(['message'=> 'Format JSON invalide.']);        
      }

      $email = $data['email'] ?? null;
      $password = $data['password'] ?? null;
      $nom = $data['nom'] ?? null;
      $prenom = $data['prenom'] ?? null;
      $confirmpassword = $data['confirmPassword'] ?? null;

      if(empty($email) || empty($password) || empty($confirmpassword) || empty($nom) || empty($prenom)){
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Veuiller remplir tous les champs vides']);   
      }

      if($password!==$confirmpassword){
         return $this->response->setStatusCode(400)->setJSON(['success'=> false, 'message'=> 'Vérifier votre mot de passe.']);
      }

      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $userModel = new OrgModel();

      //Check if the email is available
      if($userModel->where('email',$email)->first()){
         return $this->response->setStatusCode(409)->setJSON(['success'=> false, 'message'=> 'Cette email est deja utilisé par une autre personne. Choisisser en une autre. ']);     
      }

      //Prepare data to insert into db
      $data = [
         'email'=> $email,
         'password'=>$hashedPassword,
         'nom'=>$nom,
         'prenom'=>$prenom
      ];

      //insert data into db 
      if ($userModel->insert($data))
      {
         $newUser = $userModel->where('email', $email)->first();
         if($newUser)
         {
            return $this->response->setStatusCode(201)->setJSON(['success'=> true, 'message'=> 'Inscription validées.','user_id' => $newUser['id_o']]);        
         }
      }
      else
      {
         
         return $this->response->setStatusCode(500)->setJSON(['success'=> false, 'message'=> 'Erreur lors de la connexion au serveur.']);        
      }
   }  

    /**
     * Récupérer le profil de l'utilisateur connecté
     * Utilise le userType pour savoir dans quelle table chercher
     */
    public function getProfile()
    {
        $userId = $this->request->getGet('userId');
        $userType = $this->request->getGet('userType'); // IMPORTANT: récupérer le userType
        
        log_message('info', '=== GET PROFILE ===');
        log_message('info', 'userId reçu: ' . $userId);
        log_message('info', 'userType reçu: ' . $userType);
        
        if (!$userId) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Vous devez être connecté.'
            ]);
        }

        // Chercher dans la bonne table selon le userType
        if ($userType === 'organizer') {
            // C'est un organisateur
            $orgModel = new OrgModel();
            $user = $orgModel->find($userId);
            
            if ($user) {
                log_message('info', 'Organisateur trouvé');
                unset($user['password']);
                
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'success',
                    'message' => 'Profil récupéré avec succès.',
                    'user' => $user,
                    'user_type' => 'organizer'
                ]);
            }
        } else {
            // C'est un client (user)
            $userModel = new UserModel();
            $user = $userModel->find($userId);
            
            if ($user) {
                log_message('info', 'Client trouvé');
                unset($user['password']);
                
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'success',
                    'message' => 'Profil récupéré avec succès.',
                    'user' => $user,
                    'user_type' => 'user'
                ]);
            }
        }
        
        // Pas trouvé
        log_message('error', 'Utilisateur NON trouvé avec ID: ' . $userId . ' et type: ' . $userType);
        return $this->response->setStatusCode(404)->setJSON([
            'success' => false,
            'message' => 'Utilisateur introuvable.'
        ]);
    }

    /**
     * Mettre à jour le profil de l'utilisateur connecté
     * Utilise le userType pour savoir dans quelle table mettre à jour
     */
    public function updateProfile()
    {
        $input = $this->request->getBody();
        $data = json_decode($input, true);
        
        log_message('info', '=== UPDATE PROFILE ===');
        log_message('info', 'Données reçues: ' . print_r($data, true));
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Format JSON invalide.'
            ]);
        }
        
        $userId = $data['userId'] ?? null;
        $userType = $data['userType'] ?? null; // IMPORTANT: récupérer le userType
        
        if (!$userId) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Vous devez être connecté.'
            ]);
        }

        log_message('info', 'userId: ' . $userId . ', userType: ' . $userType);

        // Sélectionner le bon modèle selon le userType
        $userModel = null;
        $user = null;
        
        if ($userType === 'organizer') {
            $userModel = new OrgModel();
            $user = $userModel->find($userId);
            log_message('info', 'Recherche dans organizers');
        } else {
            $userModel = new UserModel();
            $user = $userModel->find($userId);
            log_message('info', 'Recherche dans users');
        }
        
        if (!$user || !$userModel) {
            log_message('error', 'Utilisateur introuvable');
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Utilisateur introuvable.'
            ]);
        }

        // Préparer les données à mettre à jour
        $updateData = [];
        
        if (isset($data['nom'])) {
            $updateData['nom'] = $data['nom'];
        }
        if (isset($data['prenom'])) {
            $updateData['prenom'] = $data['prenom'];
        }
        if (isset($data['telephone'])) {
            $updateData['telephone'] = $data['telephone'];
        }
        if (isset($data['email'])) {
            // Vérifier que l'email n'est pas déjà utilisé
            $tableName = ($userType === 'organizer') ? 'organizers' : 'users';
            $primaryKey = ($userType === 'organizer') ? 'id_o' : 'id';
            
            $existingUser = $userModel->where('email', $data['email'])
                                      ->where($primaryKey . ' !=', $userId)
                                      ->first();
            
            if ($existingUser) {
                return $this->response->setStatusCode(409)->setJSON([
                    'success' => false,
                    'message' => 'Cet email est déjà utilisé.'
                ]);
            }
            $updateData['email'] = $data['email'];
        }
        if (isset($data['pays'])) {
            $updateData['pays'] = $data['pays'];
        }
        if (isset($data['ville'])) {
            $updateData['ville'] = $data['ville'];
        }
        if (isset($data['codePostal'])) {
            $updateData['code_postal'] = $data['codePostal'];
        }
        if (isset($data['domicile'])) {
            $updateData['domicile'] = $data['domicile'];
        }

        log_message('info', 'Données à mettre à jour: ' . print_r($updateData, true));

        // Effectuer la mise à jour
        if ($userModel->update($userId, $updateData)) {
            $updatedUser = $userModel->find($userId);
            unset($updatedUser['password']);
            
            log_message('info', 'Profil mis à jour avec succès');
            
            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'success',
                'message' => 'Profil mis à jour avec succès.',
                'user' => $updatedUser,
                'user_type' => $userType
            ]);
        }

        // Si la mise à jour échoue
        $errors = $userModel->errors();
        log_message('error', 'Erreur de mise à jour: ' . print_r($errors, true));
        
        return $this->response->setStatusCode(500)->setJSON([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour du profil.',
            'errors' => $errors
        ]);
    }

 } 