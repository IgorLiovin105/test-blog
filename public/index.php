<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$router = new Router();

$router->add('GET', '/', [new HomeController(), 'index']);
$router->add('GET', '/category/{id}', [new CategoryController(), 'show']);
$router->add('GET', '/post/{id}', [new PostController(), 'show']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
