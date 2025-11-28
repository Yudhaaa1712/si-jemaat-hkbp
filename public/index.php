<?php

declare(strict_types=1);

/**
 * SI Jemaat HKBP - Entry Point
 * Sistem Informasi Pengelolaan Data Jemaat & Kegiatan
 */

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoload
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load helpers
require BASE_PATH . '/src/Helpers/functions.php';

// Load config
$appConfig = require BASE_PATH . '/config/app.php';

// Set timezone
date_default_timezone_set($appConfig['timezone']);

// Error handling
if ($appConfig['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Session
session_name($appConfig['session']['name']);
session_start();

// Routes
$router = new App\Core\Router();

// Auth routes (no middleware)
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/logout', ['AuthController', 'logout']);

// Protected routes (with AuthMiddleware)
$router->get('/', ['DashboardController', 'index'], ['AuthMiddleware']);
$router->get('/dashboard', ['DashboardController', 'index'], ['AuthMiddleware']);

// Jemaat
$router->get('/jemaat', ['JemaatController', 'index'], ['AuthMiddleware']);
$router->get('/jemaat/create', ['JemaatController', 'create'], ['AuthMiddleware']);
$router->post('/jemaat', ['JemaatController', 'store'], ['AuthMiddleware']);
$router->get('/jemaat/{id}', ['JemaatController', 'show'], ['AuthMiddleware']);
$router->get('/jemaat/{id}/edit', ['JemaatController', 'edit'], ['AuthMiddleware']);
$router->put('/jemaat/{id}', ['JemaatController', 'update'], ['AuthMiddleware']);
$router->delete('/jemaat/{id}', ['JemaatController', 'destroy'], ['AuthMiddleware']);

// Keluarga
$router->get('/keluarga', ['KeluargaController', 'index'], ['AuthMiddleware']);
$router->get('/keluarga/create', ['KeluargaController', 'create'], ['AuthMiddleware']);
$router->post('/keluarga', ['KeluargaController', 'store'], ['AuthMiddleware']);
$router->get('/keluarga/{id}', ['KeluargaController', 'show'], ['AuthMiddleware']);
$router->get('/keluarga/{id}/edit', ['KeluargaController', 'edit'], ['AuthMiddleware']);
$router->put('/keluarga/{id}', ['KeluargaController', 'update'], ['AuthMiddleware']);
$router->delete('/keluarga/{id}', ['KeluargaController', 'destroy'], ['AuthMiddleware']);

// Kegiatan
$router->get('/kegiatan', ['KegiatanController', 'index'], ['AuthMiddleware']);
$router->get('/kegiatan/create', ['KegiatanController', 'create'], ['AuthMiddleware']);
$router->post('/kegiatan', ['KegiatanController', 'store'], ['AuthMiddleware']);
$router->get('/kegiatan/{id}', ['KegiatanController', 'show'], ['AuthMiddleware']);
$router->get('/kegiatan/{id}/edit', ['KegiatanController', 'edit'], ['AuthMiddleware']);
$router->put('/kegiatan/{id}', ['KegiatanController', 'update'], ['AuthMiddleware']);
$router->delete('/kegiatan/{id}', ['KegiatanController', 'destroy'], ['AuthMiddleware']);

// Sakramen
$router->get('/sakramen', ['SakramenController', 'index'], ['AuthMiddleware']);
$router->get('/sakramen/create', ['SakramenController', 'create'], ['AuthMiddleware']);
$router->post('/sakramen', ['SakramenController', 'store'], ['AuthMiddleware']);
$router->get('/sakramen/{id}', ['SakramenController', 'show'], ['AuthMiddleware']);
$router->get('/sakramen/{id}/edit', ['SakramenController', 'edit'], ['AuthMiddleware']);
$router->put('/sakramen/{id}', ['SakramenController', 'update'], ['AuthMiddleware']);
$router->delete('/sakramen/{id}', ['SakramenController', 'destroy'], ['AuthMiddleware']);

// Laporan
$router->get('/laporan', ['LaporanController', 'index'], ['AuthMiddleware']);
$router->get('/laporan/jemaat', ['LaporanController', 'jemaat'], ['AuthMiddleware']);
$router->get('/laporan/keluarga', ['LaporanController', 'keluarga'], ['AuthMiddleware']);
$router->get('/laporan/sakramen', ['LaporanController', 'sakramen'], ['AuthMiddleware']);
$router->get('/laporan/kegiatan', ['LaporanController', 'kegiatan'], ['AuthMiddleware']);

// Dispatch
$router->dispatch();
