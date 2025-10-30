<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{
    protected $table = 'users'; //This name must be the same as into the db 
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'nom', 'prenom', 'password', 'telephone', 'pays', 'code_postale', 'ville', 'domicile'];

    public function getUserByEmail($email){
        return $this->where(['email' => $email])->first();
    }
}