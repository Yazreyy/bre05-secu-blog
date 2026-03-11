<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */

session_start();



require "config/autoload.php";

if(!isset($_SESSION['csrf_token'])) {
    $csrfToken = new CSRFTokenManager();
    $_SESSION['csrf_token'] = $csrfToken->generateCSRFToken();
}

$router = new Router();

$router->handleRequest($_GET);