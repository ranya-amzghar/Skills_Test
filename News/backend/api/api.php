
<?php

require_once dirname(__DIR__) . '/router/Router.php';
require_once dirname(__DIR__) . '/controllers/SectionController.php';
require_once dirname(__DIR__) . '/controllers/ArticleController.php';

header('Content-Type: application/json; charset=utf-8');

$router = new Router();

$sectionController = new SectionController();
$articleController = new ArticleController();

// SECTION ROUTES
$router->add('GET', '/sections', [$sectionController, 'index']);

$router->add('POST', '/sections', [$sectionController, 'store']);

$router->add('GET', '/sections/{id}', [$sectionController, 'show']);

// ARTICLE ROUTES
$router->add('GET', '/articles', [$articleController, 'index']);

$router->add('POST', '/articles', [$articleController, 'store']);

$router->add('GET', '/articles/{id}', [$articleController, 'show']);

// EXECUTE ROUTING
$router->dispatch();

?>