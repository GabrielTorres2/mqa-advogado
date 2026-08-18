<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(dirname(__DIR__) . '/templates');

$twig = new Environment($loader, [
    'cache' => dirname(__DIR__) . '/cache/twig',
    'auto_reload' => true,
]);

return $twig;
