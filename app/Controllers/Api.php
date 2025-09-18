<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

 class Api extends BaseController{
//This function create/use all method here to transfert data between codeigniter and react
   public function login(){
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
      $user = $userModel->getUserById($id);

      if($user && password_verify($password, $user['password']))
      {
         $session = session(); //Create a session if ok
         $session->set([
            'isLoggedIn'=> true,
            'userId' => $user['id'],
            'email' => $user['email']
         ]);
         return $this->response->setStatusCode(200)->setJSON(['success'=> true, 'message'=> 'Connexion validées.']);        
      }
      else{
         return $this->response->setStatusCode(401)->setJSON(['success'=> false, 'message'=> 'Identifiants invalides.']);
      }
    }

    public function register(){
      // $input = $this->request->getJSON(true);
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

      //Check if the email is using yet
      if($userModel->where('email',$email)->first()){
         return $this->response->setStatusCode(409)->setJSON(['success'=> false, 'message'=> 'Cette email est deja utilisé par une autre personne. Choisisser en une autre. ']);     
      }

      //Prepare data to insert into db
      $data = [
         'email'=> $email,
         'password'=>$password,
         'nom'=>$nom,
         'prenom'=>$prenom
      ];

      //insert data into db 
      if ($userModel->insert($data))
      {
         return $this->response->setStatusCode(201)->setJSON(['success'=> true, 'message'=> 'Inscription validées.']);        
      }
      else
      {
         
         return $this->response->setStatusCode(500)->setJSON(['success'=> false, 'message'=> 'Erreur lors de la connexion au serveur.']);        
      }
   }  
 } 