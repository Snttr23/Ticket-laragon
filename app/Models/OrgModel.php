<?php
namespace App\Models;

use CodeIgniter\Model;

class OrgModel extends Model{
    protected $table = 'organizers'; //This name must be the same as into the db 
    protected $primaryKey = 'id_o';
    protected $allowedFields = ['email', 'nom', 'prenom', 'password'];

    public function getUserByEmail($email){
        return $this->where(['email' => $email])->first();
    }

    public function getEvents(int $organizerId){
        $event = new EventModel();

        return $event->where('organizer_id_o',$organizerId)->findAll();
    }
}