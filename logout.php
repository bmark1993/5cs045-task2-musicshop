<?php

session_start();
require_once 'vendor/autoload.php'; 

$loader = new \Twig\Loader\FilesystemLoader('templates'); 
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);   

session_unset(); //empties the session(stops recording)
session_destroy();//delete's it from xampp/tmp folders.

header('Location: index.php');
exit;
