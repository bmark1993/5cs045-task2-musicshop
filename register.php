<?php

session_start();
// Point to library
require_once 'vendor/autoload.php'; 
require_once 'db.php';

// Set up Environment
$loader = new \Twig\Loader\FilesystemLoader('templates'); 
$twig = new \Twig\Environment($loader);      
$twig->addGlobal('session', $_SESSION);

$pageTitle = 'The Music Shop Registration';
$errors = [];

$username = '';
$first_name = '';
$last_name = '';
$email = '';

$typed = $_POST['captcha'] ?? '';       /* what the user typed */
$correct = $_SESSION['answer'] ?? '';   /* what PHP remembered */
//captcha
if ($typed != $correct) {
    $errors[] = 'Captcha answer is wrong.';
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? ''); /* "?? ''" should allow the cell to be "empty" if not filled*/
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if($username === '' || $first_name === '' || $last_name === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = 'Please fill in all fields'; 
    } /*to ensure if anything is missing to prompt the user */

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($username) < 3 || strlen($username) > 20) {
        $errors[] = 'Username must be between 3 and 20 characters.';
    }

    if (!ctype_alnum($username)) {
        $errors[] = 'Username can only contain letters and numbers.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

        if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = 'That username or email is already taken.';
        }

        
    }

        if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'customer';
        $stmt = $conn->prepare('INSERT INTO users (username, first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)'); 
        $stmt->bind_param('ssssss', $username, $first_name, $last_name, $email, $hash, $role);/*ssssss.... binds the "values" entered before for the appropriate variable */
        $stmt->execute();

        header('Location: login.php');
        exit;
    }

}

//captcha -- a little simple, prefered to add the Captcha from Google systems which checks the background instead. But ran out of time. 
$a = random_int(1,9);
$b = random_int(1,9);
$_SESSION['answer'] = $a +$b;
$question = $a . '+' . $b;

echo $twig->render('register.html.twig', [
    'pageTitle' => $pageTitle,
'errors' => $errors,
'username' => $username,
'first_name' => $first_name,
'last_name' => $last_name,
'email' => $email,
'question' => $question,
]);
