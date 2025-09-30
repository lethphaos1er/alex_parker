<?php
namespace App\controllers\postsController;
use \PDO;
function homeAction(PDO $conn) {
    //demande de données au model
    include_once '../app/models/post.php';
    $posts = \App\models\post\findAll($conn);

    include_once '../app/models/category.php';
    $categories = \App\models\category\findAll($conn);
    //je charge la vue "home" dans $content
    global $content, $title;
    $title = "home page";
    ob_start();
    include '../app/views/pages/home.php';
    $content = ob_get_clean();

}