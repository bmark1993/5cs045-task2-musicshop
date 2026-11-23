<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'vendor/autoload.php'; 
require_once 'db.php';
// Set up Environment
$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);

$pageTitle = 'Your Cart';
$errors = [];

if(empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

if($cart)
    {
        $ids = array_keys($cart);

        $marks = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $conn->prepare("Select A.id, A.name, B.price
                                From products A
                                left join prices B ON B.product_ID = A.id
                                where A.id in ($marks)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt -> execute();
        
        foreach ($stmt-> get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
            $row['qty'] = $cart[$row['id']];
            $row['subtotal'] = $row['qty'] * $row['price'];
            $total += $row['subtotal'];
            $items[] = $row;
        }
    }



echo $twig->render('cart.html.twig', [
    'pageTitle' => $pageTitle,
    'errors' => $errors,
    'total' => $total,
    'items' => $items,
    ]);
