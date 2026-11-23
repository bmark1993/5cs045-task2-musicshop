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
$q = trim($_GET['q'] ?? ''); //using GET to assist with the search in search.js
$words = ($q === '') ? [] : preg_split('/\s+/', $q); // Creating the Word Variable and spliting any word chosen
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

if ($words) {
    $products = array_filter($products, function ($product) use ($words) { //getting all data from the products table for the search. 
        $text = $product['name'] . ' ' . $product['type'] . ' '
              . $product['branch_name'] . ' ' . $product['date_manufactured'];
foreach ($words as $word) {
            /* stripos = find text, ignoring capitals. false = not found
               https://www.php.net/manual/en/function.stripos.php */
            if (stripos($text, $word) === false) {
                return false;    //one word missing = drop this product 
            }
        }
        return true;             //all words found = keep it 
    });
}

echo $twig->render('index.html.twig', [
    'pageTitle' => $pageTitle,
    'products' => $products,
    'q' => $q,
    ]);
// above connection works correctly to check if should this needs to be replicated for 
//e ach page or extended/included in some way in the other pages

