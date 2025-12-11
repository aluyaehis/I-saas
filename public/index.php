<?php
require_once "../config/database.php";
require_once "../app/controllers/AuthController.php";

$auth = new AuthController($conn);

$action = $_GET['action'] ?? 'home';

switch ($action) {

    case "register":
        require "../auth/register.php";
        break;

    case "register_user":
        $auth->register();
        break;

    case "verify":
        $auth->verifyEmail();
        break;

    case "login":
        require "../auth/login.php";
        break;

    case "login_user":
        $auth->login();
        break;

    case "logout":
        $auth->logout();
        break;

    case "forgot_password":
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->forgotPassword();
        } else {
            require "../auth/forgot_password.php";
        }
        break;

    case "reset_password_form":
        $auth->showResetForm();
        break;

    case "reset_password":
        $auth->resetPassword();
        break;

    case "clients":
        require "./clients/index.php";
        break;

    default:
        echo "<h1>Welcome to Invoicing SaaS!</h1>";
        echo "<p><a href='index.php?action=register'>Register</a> | <a href='index.php?action=login'>Login</a></p>";
        break;
}
