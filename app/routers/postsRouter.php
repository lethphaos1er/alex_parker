<?php
use App\controllers\postsController;
include_once '../app/controllers/postsController.php';

$post = $_GET['posts'];

switch ($post) {
    case 'show':
        // PATTERN : /post/:id
        postsController\showAction($conn, (int)$_GET['id']);
        break;

    case 'form':
        // PATTERN : /form
        postsController\formAction($conn);
        break;
    case 'newFromAdd':
        // PATTERN : /newFromAdd
        postsController\newFromAddAction($conn);

    default:
        // PATTERN : /
        postsController\homeAction($conn);
        break;
}
