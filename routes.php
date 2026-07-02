<?php

//$router->get('/', function() { echo 'Dit is de index vanuit de route'; });
$router->setNamespace('\App\Controllers');
$router->get('/', 'HomeController@index');
$router->get('/heros','HeroController@list');

$router->get('/heros/(\d+)', 'HeroController@detail');
$router->get('/heros/add', 'HeroController@add');
$router->post('/heros/add', 'HeroController@save');