<?php
session_start();
// Point to library
require_once 'vendor/autoload.php';
require_once 'db.php';

// Set up Environment
$loader = new \Twig\Loader\FilesystemLoader('templates'); 
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);

$pageTitle = 'The Music Shop';

echo $twig->render('index.html.twig', ['pageTitle' => $pageTitle] ); 
// above connection works correctly to check if should this needs to be replicated for 
//e ach page or extended/included in some way in the other pages

