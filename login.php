<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION); /* Creating a view for the templates pages */

$error = '';

if ($_POST) {
    $pdo = new PDO('mysql:host=localhost;dbname=musicshop', 'root', '');

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Wrong username or password';
}

echo $twig->render('login.html.twig', ['error' => $error]);
