<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_event', 'id_user', 'payment_method', 'phone',
        'places_reserved' //'status'
    ];
}
