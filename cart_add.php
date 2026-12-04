<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
//this is only a redirection page.... 
session_start();

//if person is not logged in to transfer to login page. (Back up)
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if($id) {
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}


header('Location: index.php');
exit;
