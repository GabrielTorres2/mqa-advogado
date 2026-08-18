<?php

declare(strict_types=1);

$twig = require dirname(__DIR__) . '/src/bootstrap.php';

$navItems = require dirname(__DIR__) . '/data/nav.php';
$practiceAreas = require dirname(__DIR__) . '/data/areas.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rtrim($requestPath, '/');
if ($requestPath === '') {
    $requestPath = '/';
}

$routes = [
    '/' => [
        'template' => 'pages/home.twig',
        'title' => 'MQA Advogados | Michel Queiroz de Assis',
        'description' => 'Advocacia com seriedade e compromisso. Atendimento jurídico para pessoas físicas, com análise cuidadosa, comunicação clara e acompanhamento responsável.',
    ],
    '/quem-somos' => [
        'template' => 'pages/quem-somos.twig',
        'title' => 'Quem Somos | MQA Advogados',
        'description' => 'Conheça o escritório Michel Queiroz de Assis Advogados Associados: propósito, princípios e a equipe por trás do atendimento.',
    ],
    '/areas-de-atuacao' => [
        'template' => 'pages/areas-de-atuacao.twig',
        'title' => 'Áreas de Atuação | MQA Advogados',
        'description' => 'Conheça as áreas de atuação do escritório: Direito Civil, Trabalhista, Previdenciário, Tributário, de Família, do Consumidor, Imobiliário e Contratos.',
    ],
    '/localizacao' => [
        'template' => 'pages/localizacao.twig',
        'title' => 'Localização | MQA Advogados',
        'description' => 'O escritório está localizado na região central da Avenida Paulista, em São Paulo.',
    ],
    '/contato' => [
        'template' => 'pages/contato.twig',
        'title' => 'Contato | MQA Advogados',
        'description' => 'Entre em contato com o escritório Michel Queiroz de Assis Advogados Associados.',
    ],
];

$formSubmitted = false;
$formErrors = [];

if ($requestPath === '/contato' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['nome', 'email', 'mensagem', 'privacidade'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $formErrors[] = $field;
        }
    }
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = 'email';
    }
    if (empty($formErrors)) {
        // Estrutura pronta para integração futura (envio de e-mail / API do escritório).
        // Nenhum endpoint de envio foi configurado neste ambiente.
        $formSubmitted = true;
    }
}

if (!isset($routes[$requestPath])) {
    http_response_code(404);
    echo $twig->render('pages/404.twig', [
        'navItems' => $navItems,
        'currentPath' => $requestPath,
        'title' => 'Página não encontrada | MQA Advogados',
    ]);
    exit;
}

$route = $routes[$requestPath];

echo $twig->render($route['template'], [
    'navItems' => $navItems,
    'currentPath' => $requestPath,
    'title' => $route['title'],
    'description' => $route['description'],
    'practiceAreas' => $practiceAreas,
    'formSubmitted' => $formSubmitted,
    'formErrors' => $formErrors,
    '_POST' => $_POST,
]);
