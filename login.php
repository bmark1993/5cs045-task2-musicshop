<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION); /* Creating a view for the templates pages */

$pageTitle = "The Music Shop Login Page";
$errors= [];

$username= ='';

// Only run when user presses submit
if($_SERVER['REQUEST_METHOD'] === 'POST') { //using post instead of GET so does not showcase information on the URL
//checking what was typed
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
//making sure both fields are typed/added
    if ($username === '' || $password === '') {
        $errors[] = 'Please fill in both fields.';
    }

if (empty($errors)) {
    //gather ALL the user data 
        $stmt = $conn->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?'); //using correct connection for Mysqli, was using PDO before (saw wrong examples)
        $stmt->bind_param('s', $username); //creating the variables with "s"
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    //Check if the username & password is found on the database 
        if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true); // new sessions ID on LOGIN --https://www.php.net/manual/en/function.session-regenerate-id.php GO TO xampp/tmp folder to showcase this working (OR through inspect - application then cookies on the left)
    //Make sure Session superglobal remebers the user while transfering with different pages.  
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
    //To showcase that the person is loged in, sends you to the homepage instead of "prompting errors" 
                header('Location: index.php'); // https://www.php.net/manual/en/function.header.php
                exit;
            }
            else {
                 $errors[] = 'The username or password is incorrect.';
            }
     }
}
echo $twig->render('login.html.twig', [
                   'error' => $error
                  'pageTitle' => $pageTitle,
                   'username' => $username,
                  ]);
