<?php
declare(strict_types=1);

// -------------------------------------------------
// Carga de configuración y autoload
// -------------------------------------------------
require __DIR__ . '/../app/Config/config.php';
require __DIR__ . '/../app/Core/Autoload.php';

use App\Core\Router;
use App\Core\Session;

// -------------------------------------------------
// Sesión (DEBE ir antes de cualquier salida)
// -------------------------------------------------
Session::start();

// -------------------------------------------------
// Router
// -------------------------------------------------
$router = new Router();

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
$router->get('/', 'Home@index');
$router->get('/health', 'Home@health');
$router->get('/login', 'Auth@loginForm');
$router->post('/login', 'Auth@login');

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/
$router->get('/dashboard', 'Home@dashboard');
$router->get('/logout', 'Auth@logout');

// -------------------------------------------------
// Dispatch
// -------------------------------------------------
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
