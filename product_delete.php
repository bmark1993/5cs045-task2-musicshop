<?php
session_start();

require_once 'vendor/autoload.php';
require_once 'db.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);


if (($_SESSION['role'] ?? '') !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

//creating array for deleting data
if  ($id) {
    $tables = ['stock' => 'product_id', 'prices' => 'product_id', 'products' => 'id'];

    try {
        $conn->begin_transaction();

        foreach($tables as $table => $column) {
            $stmt = $conn->prepare("DELETE FROM $table WHERE $column = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
        }
        $conn->commit();
    } catch(mysqli_sql_exception $e) {
        $conn->rollback();
    }
}

header('Location: index.php');
exit;
    

