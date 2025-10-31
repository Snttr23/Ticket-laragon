<?php

use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->post('Api/register', 'Api::register');
$routes->post('Api/registerOrg', 'Api::registerOrg');
$routes->post('Api/loginUsr', 'Api::loginUsr');
$routes->post('Api/loginOrg', 'Api::loginOrg');

 $routes->post('EventsApi/createEvent', 'EventsApi::createEvent');//route pour la creation d'evênements 
$routes->get('EventsApi/getAllEvents', 'EventsApi::getAllEvents');//Route pour l'affichage de toutes les evênements
$routes->get('EventsApi/getEventByOrganizer', 'EventsApi::getEventByOrganizer');//Route pour l'affichage des evênements d'un organisateur



    
    // Routes pour les réservations
    $routes->post('ReservationApi/create', 'ReservationApi::create');
    $routes->post('ReservationApi/userReservations', 'ReservationApi::userReservations');
    $routes->post('ReservationApi/organizerReservations', 'ReservationApi::organizerReservations');
    $routes->post('ReservationApi/show/(:num)', 'ReservationApi::show/$1');
    $routes->post('ReservationApi/cancel/(:num)', 'ReservationApi::cancel/$1');
    



// $routes->get('ReservationApi/eventReservations/(:num)', 'ReservationApi::eventReservations/$1');

$routes->post('Api/updateProfile', 'Api::updateProfile');
$routes->get('Api/getProfile', 'Api::getProfile');


// Route pour la modification : PUT /api/events/12
$routes->post('EventsApi/update/(:num)', 'EventsApi::update/$1'); 
// Route pour la suppression : DELETE /api/events/12
$routes->delete('EventsApi/delete/(:num)', 'EventsApi::delete/$1'); 
// (:num) capture l'ID numérique et le passe à la fonction delete($eventId)




// $routes->post('Api/createEvent', 'Api::createEvent');




