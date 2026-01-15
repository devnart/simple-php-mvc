<?php

require_once __DIR__ . '/../app/core/Router.php';

$router = new Router();

$router->get('/', ['HomeController', 'index']);
$router->get('/students', ['HomeController', 'students']);
$router->get('/students/add', ['HomeController', 'addStudentForm']);
$router->get('/student', ['HomeController', 'showStudent']);
$router->post('/students', ['HomeController', 'storeStudent']);

$router->dispatch($_SERVER['REQUEST_URI']);
