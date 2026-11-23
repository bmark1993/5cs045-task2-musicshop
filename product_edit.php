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

//validate role
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

//Variables
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if  (!$id) {
    header('Location: index.php');
    exit;
}
//the below only runs when forms "saved" since saving it takes through POST method instead of GET
if($_SERVER['REQUEST_METHOD'] === 'POST') {
//The below must be added to remove any spaces from anythng the Admin adds/edits. 
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $date = trim($_POST['date_manufactured'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $shopId = trim($_POST['shop_id'] ?? '');
    //rules required when updating the variables below. shopId table starts from 1 so cannot have anything below. 
    $price = filter_var($price, FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]);
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $shopId = filter_var($shopId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    // catching errors and saving in the $errors[] section.
    if($name === '') $errors[] = 'Please input a name.';
    if($type === '') $errors[] = 'Please input a type.';
    if($date === '') $errors[] = 'Please update the date';
    if($price === false) $errors[] = 'Please make sure the price is updated.';
    if($quantity === false) $errors[] = 'Please update the quantity';
    if($shopId === false) $errors[] = 'Please Choose one of the Shops available';
//only capture new data if the $errors = [] variable is empty
    if(empty($errors)) {
        try {
            $conn->begin_transaction();
            //only update if all fields CAN update.

            //products table
            $stmt = $conn->prepare('UPDATE products SET name = ?/*removing SQL injection by "?" */, type = ?, date_manufactured = ? where id = ?');
            $stmt->bind_param('sssi', $name, $type, $date, $id);
            $stmt->execute();
            //prices table
            $stmt = $conn->prepare('UPDATE prices SET price = ?, updated_date = NOW() where product_id = ?');
            $stmt->bind_param('di', $price, $id);
            $stmt->execute();
            //stock table
            $stmt = $conn->prepare('UPDATE stock SET quantity = ?, shop_id = ? where product_id = ?');
            $stmt->bind_param('iii', $quantity, $shopId, $id);
            $stmt->execute();
            //if all the above can be updated, then allow the update.
            $conn->commit();

            // Loading the main page with the products list again. 
            header('Location: index.php');
            exit;
        } catch(mysqli_sql_exception $e) {
            //if anything failed to go back to before the update.
            $conn->rollback();
            $errors[] = 'Something went wrong, please try again.';
        }
    }

}

try {
    $stmt = $conn->prepare(
        'Select p.id, p.name, p.type, p.date_manufactured, pr.price, s.quantity, s.shop_id
        FROM products p
        Join prices pr 
        ON pr.product_id = p.id
        Join stock s
        ON s.product_id = p.id
        where p.id = ?'
    );
    $stmt->bind_param('i',$id);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();

    $shops = $conn->query('SELECT id, branch_name FROM shops ORDER BY branch_name')->fetch_all(MYSQLI_ASSOC);

} catch (mysqli_sql_exception $e) {
    exit('Could not load the product: ' . $e->getMessage());
    //exit('Could not load the product. <a href="index.php">Back to products</a>');
}   
if (!$product) {
    header('Location: index.php?error=invalid');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = array_merge($product, $_POST);
}

echo $twig->render('product_edit.html.twig', [
    'pageTitle' => $pageTitle,
    'product' => $product,
    'shops' => $shops,
    'errors' => $errors,
    ]);

