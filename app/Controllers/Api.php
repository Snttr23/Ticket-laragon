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
     * Mettre à jour le profil de l'utilisateur connecté
     */
    public function updateProfile()
    {
       $userId = $this->request->getPost('userId');
       
        if (!$userId) {
            return $this->failUnauthorized('Vous devez être connecté.');
        }

        $data = $this->request->getJSON(true);

        $userModel = new UserModel();

        // Vérifier si l’utilisateur existe
        $user = $userModel->find($userId);
        if (!$user) {
            return $this->failNotFound('Utilisateur introuvable.');
        }

        // Champs autorisés à être modifiés
        $updateData = [
            'nom' => $data['nom'] ?? $user['nom'],
            'prenom' => $data['prenom'] ?? $user['prenom'],
            'telephone' => $data['telephone'] ?? $user['telephone'],
            'email' => $data['email'] ?? $user['email'],
            'pays' => $data['pays'] ?? $user['pays'],
            'ville' => $data['ville'] ?? $user['ville'],
            'code_postal' => $data['codePostal'] ?? $user['code_postal'],
            'domicile' => $data['domicile'] ?? $user['domicile'],
        ];

        if ($userModel->update($userId, $updateData)) {
            return $this->respondUpdated([
                'message' => 'Profil mis à jour avec succès.',
                'user' => $userModel->find($userId)
            ]);
        }

        return $this->failValidationErrors($userModel->errors());
    }

 } 