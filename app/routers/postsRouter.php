<?php
use App\controllers\postsController;
require_once '../app/controllers/postsController.php';

$action = $_GET['posts'] ?? 'home';

switch ($action) {
    case 'add':        // index.php?posts=add
        postsController\formAction($conn);
        break;

    case 'show':
        postsController\showAction($conn, (int)($_GET['id'] ?? 0));
        break;

    case 'insert':
        postsController\insertAction($conn);
        break;

    case 'edit':
        postsController\editFormAction($conn, (int)($_GET['id'] ?? 0));
        break;

    case 'update':
        postsController\updateAction($conn, (int)($_GET['id'] ?? 0));
        break;

    case 'delete':
        postsController\deleteAction($conn, (int)($_GET['id'] ?? 0));
        break;

    default:
        postsController\homeAction($conn);
        break;
}
