<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION); /* Creating a view for the templates pages */

$pageTitle = "The Music Shop Login Page";
$errors = [];

$username ='';
$email = '';



// Only run when user presses submit
if($_SERVER['REQUEST_METHOD'] === 'POST') {
//checking what was typed
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
//making sure both fields are typed/added
    if ($email === '' || $password === '') {
        $errors[] = 'Please fill in both fields.';
    }
$typed = $_POST['captcha'] ?? '';       /* what the user typed */
$correct = $_SESSION['answer'] ?? '';   /* what PHP remembered */

if ($typed != $correct) {
    $errors[] = 'Captcha answer is wrong.';
}

 if (empty($errors)) {
    //gather ALL the user data 
        $stmt = $conn->prepare('SELECT id, email, first_name, password_hash, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    //Check if the username & password is found on the database 
        if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true); // new sessions ID on LOGIN --https://www.php.net/manual/en/function.session-regenerate-id.php GO TO xampp/tmp folder to showcase this working (OR through inspect - application then cookies on the left)
    //Make sure Session superglobal remebers the user while transfering with different pages.  
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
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

//captcha before each login to ensure Sessions is more secure. 
$a = random_int(1,9);
$b = random_int(1,9);
$_SESSION['answer'] = $a +$b;
$question = $a . '+' . $b;

echo $twig->render('login.html.twig', [
    'errors' => $errors,
    'pageTitle' => $pageTitle,
    'username' => $username,
    'question' => $question,
    ]);
