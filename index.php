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
$errors = [];
//https://cheatsheetseries.owasp.org/cheatsheets/Query_Parameterization_Cheat_Sheet.html the PHP example show case the prepare statment to prevent SQL injection. 
$stmt = $conn->prepare('Select A.id, A.name, A.type, A.date_manufactured,
                                       B.price, C.quantity, D.branch_name
                                      from products A
                                      left join prices B
                                        on B.product_id = A.id
                                        AND B.updated_date = (select MAX(updated_date)
                                                                from prices
                                                                where product_id = A.id)
                                      left join stock C
                                      ON C.product_id = A.id 
                                      left join shops D
                                      on D.id  = C.shop_id
                                     order by A.name');
$stmt -> execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo $twig->render('index.html.twig', [
    'pageTitle' => $pageTitle,
    'products' => $products,
    ]);
// above connection works correctly to check if should this needs to be replicated for 
//e ach page or extended/included in some way in the other pages

