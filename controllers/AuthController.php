<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class AuthController extends AbstractController
{
    public function login() : void
    {   
        
        $this->render("login", []);
    }

    public function checkLogin() : void
    {    
        if(!isset($_POST['csrf-token'], $_POST['email'], $_POST['password'])) {
            $this->redirect('index.php?route=login');
            return;
        }

        $csrfTokenManager = new CSRFTokenManager();
        if(!$csrfTokenManager->validateCSRFToken($_POST['csrf-token'])) {
        $this->redirect("index.php?route=login");
        return; }

        $email = htmlspecialchars($_POST['email']);
        $password = $_POST['password'];
        
        
        $userManager = new UserManager();
        $user = $userManager->findByEmail($email);

        if($user !== null && password_verify($password, $user->getPassword()) === true) {
        $_SESSION['user_id'] = $user->getId();    
        $this->redirect('index.php');
        	} else {
            $this->redirect("index.php?route=login");
        }
    }

    public function register() : void
    {   
        
        $this->render("register", []);
    }

    public function checkRegister() : void
    {   
        
    if(!isset($_POST['csrf-token'], $_POST['password'], $_POST['confirm-password'], $_POST['username'], $_POST['email'])) {
        $this->redirect('index.php?route=register');
        return;
    }
    $csrfTokenManager = new CSRFTokenManager();
    if(!$csrfTokenManager->validateCSRFToken($_POST['csrf-token'])) {
        $this->redirect('index.php?route=register');
        return;
    }
    
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    if($password !== $confirmPassword) {
        $this->redirect('index.php?route=register');
        return;
    }
    if(!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/' , $password)) {
        $this->redirect('index.php?route=register');
        return;
    }
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $userManager = new UserManager();
    $existinguser = $userManager->findByEmail($email);
    if($existinguser !== null) {
        $this->redirect('index.php?route=register');
        return;
    }
     $user = new User($username, $email, $hashedPassword , 'user' , date('Y-m-d H:i:s'));
     $userManager->create($user);
     
    
     $_SESSION['user_id'] = $user->getId();
     $this->redirect('index.php');

    }

    public function logout() : void
    {
        session_destroy();

        $this->redirect("index.php");
    }
}