<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{
    protected $table = 'users'; //This name must be the same as into the db 
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'nom', 'prenom', 'password'];

    public function getUserById($id){
        return $this->find($id);
    }
}