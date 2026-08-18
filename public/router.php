<?php

// Router usado apenas pelo servidor embutido do PHP (php -S) em desenvolvimento.
// Em produção (Apache), o public/.htaccess cumpre este mesmo papel.

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // deixa o servidor embutido servir o arquivo estático diretamente
}

require __DIR__ . '/index.php';
