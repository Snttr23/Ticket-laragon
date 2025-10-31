<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'id_event', 
        'id_user', 
        'payment_method', 
        'phone',
        'places_reserved',
        'amount',
        'status',
        'mobile_money_account',
        'mobile_money_code',
        'mobile_money_password'
    ];
}