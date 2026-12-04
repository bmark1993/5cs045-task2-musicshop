<?php
session_start();
// Points to library
require_once 'vendor/autoload.php'; 
require_once 'db.php';

// Set up Environment
$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);


$pageTitle = 'The Music Shop';



echo $twig->render('services.html.twig', [
    'pageTitle' => $pageTitle,
]);
