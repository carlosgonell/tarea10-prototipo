<?php
$routes = [
  'home' => 'pages/home.php',
  'list' => 'pages/list.php',
  'report' => 'pages/report.php',
  'login' => 'pages/login.php',
  'register' => 'pages/register.php',
  'panel_validador' => 'pages/panel_validador.php' // nuevo nombre
];


$page = $_GET['p'] ?? 'home';
if (!isset($routes[$page])) {
  header('Location: index.php?p=home');
  exit;
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/' . $routes[$page];
include __DIR__ . '/includes/footer.php';
