<?php

require_once "app/controllers/AuthController.php";

$controller = new AuthController();

$page = isset($_GET['page']) ? $_GET['page'] : 'register';

switch($page) {

    case 'register':
        $controller->register();
        break;

    case 'login':
        $controller->login();
        break;

    case 'dashboard':
        $controller->dashboard();
        break;

    case 'logout':
        $controller->logout();
        break;

    default:
        echo "Page Not Found";
}
?>
