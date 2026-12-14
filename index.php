<?php

declare(strict_types=1);

use App\TaskRepository;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$repository = new TaskRepository(new PDO('sqlite:' . __DIR__ . '/../data/todo.sqlite'));

$app = AppFactory::create();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(false, true, true)
    ->getDefaultErrorHandler()
    ->forceContentType('application/json');

(require __DIR__ . '/../src/routes.php')($app, $repository);

$app->run();
