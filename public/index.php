<?php
/**
 * Front controller: semua request masuk lewat file ini (Week 7: MVC).
 * Alur: index.php -> Router -> Controller -> Model -> View
 */
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

require APP_PATH . '/helpers.php';

// Autoload sederhana: cari class di folder core, models, controllers
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers', 'controllers/admin'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

$router = new Router();
require APP_PATH . '/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], request_path());
