<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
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

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Core\Router;
use App\Repository\ProductRepository;
use App\Service\CartService;

$productRepository = new ProductRepository(
    BASE_PATH . '/dataset/products.json',
    BASE_PATH . '/dataset/categories.json'
);

$cartService = new CartService($productRepository);

$router = new Router();
$router->registerFactory(
    'CatalogController',
    fn(): CatalogController => new CatalogController($productRepository)
);
$router->registerFactory(
    'CartController',
    fn(): CartController => new CartController($cartService)
);

$router->loadFromCsv(BASE_PATH . '/dataset/routes.csv');
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
