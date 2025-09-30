<?php
namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model{
    protected $table = 'event'; //This name must be the same as into the db 
    protected $primaryKey = 'id_event';
    protected $allowedFields = ['id_organizer','titre_ev','img_ev','date_ev','heure_ev','lieu_ev','place_ev','prix_ev','descri_ev'];

    
}