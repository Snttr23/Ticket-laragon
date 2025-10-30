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
$routes->post('EventsApi/getAllEvents', 'EventsApi::getAllEvents');//Route pour l'affichage de toutes les evênements
$routes->get('EventsApi/getEventByOrganizer', 'EventsApi::getEventByOrganizer');//Route pour l'affichage des evênements d'un organisateur

$routes->post('ReservationApi/create', 'ReservationApi::create');//Creation d'un reservation
$routes->get('ReservationApi/userReservations', 'ReservationApi::userReservations');//Afficher liste des reservation d'un client
$routes->get('ReservationApi/organizerReservations', 'ReservationApi::organizerReservations');

// $routes->get('ReservationApi/eventReservations/(:num)', 'ReservationApi::eventReservations/$1');

$routes->put('Api/updateProfile', 'Api::updateProfile');
// Route pour la modification : PUT /api/events/12
$routes->put('events/(:num)', 'EventController::update/$1'); 
// Route pour la suppression : DELETE /api/events/12
$routes->delete('events/(:num)', 'EventController::delete/$1'); 
// (:num) capture l'ID numérique et le passe à la fonction delete($eventId)




// $routes->post('Api/createEvent', 'Api::createEvent');
