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

 $routes->post('EventsApi/createEvent', 'EventsApi::createEvent');
$routes->post('EventsApi/showMyEvents', 'EventsApi::showMyEvents');
// Route pour la modification : PUT /api/events/12
$routes->put('events/(:num)', 'EventController::update/$1'); 
// Route pour la suppression : DELETE /api/events/12
$routes->delete('events/(:num)', 'EventController::delete/$1'); 
// (:num) capture l'ID numérique et le passe à la fonction delete($eventId)




// $routes->post('Api/createEvent', 'Api::createEvent');
