<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'app/Controllers/HomeController.php';
require_once 'app/Controllers/BuildController.php';
require_once 'app/Controllers/ResultController.php';

$page = $_GET['page'] ?? 'home';

switch($page)
{
    case 'builder':

        $controller = new BuildController();
        $controller->index();

        break;

    case 'result':

        $controller = new ResultController();
        $controller->index();

        break;

    default:

        $controller = new HomeController();
        $controller->index();

        break;
}