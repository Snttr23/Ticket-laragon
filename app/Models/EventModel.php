<?php
namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model{
    protected $table = 'event'; //This name must be the same as into the db 
    protected $primaryKey = 'id_event';
    protected $allowedFields = ['id_organizer','title','image','date','time','location','NbPlace','price','characteristic'];

    
}