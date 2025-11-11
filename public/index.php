<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require __DIR__ . '/../vendor/autoload.php';

use App\Router;

$router = Router::getInstance();

// Load routes
require __DIR__ . '/../routes/web.php';

// Handle the current request
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$router->dispatch($method, $path);