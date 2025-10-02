<?php
namespace App\controllers\postsController;
use \PDO;

function homeAction(PDO $conn) {
    include_once '../app/models/post.php';
    $posts = \App\models\post\findAll($conn, 10); // 10 derniers, DESC
    global $content, $title;
    $title = "Alex Parker - Blog";
    ob_start();
    include '../app/views/pages/home.php';
    $content = ob_get_clean();
}

function showAction(PDO $conn, int $id) {
    include_once '../app/models/post.php';
    $post = \App\models\post\findOneById($conn, $id);
    global $content, $title;
    $title = "Alex Parker - " . ($post['title'] ?? 'Post');
    ob_start();
    include '../app/views/pages/show.php';
    $content = ob_get_clean();
}

function formAction(PDO $conn) {
    // Charger les catégories pour le <select>
    include_once '../app/models/category.php';
    $categories = \App\models\category\findAll($conn);

    global $content, $title;
    $title = "Alex Parker - Add a post";
    ob_start();
    include '../app/views/pages/newForm.php';
    $content = ob_get_clean();
}

function insertAction(PDO $conn) {
    include_once '../app/models/post.php';
    $data = [
        'title'       => $_POST['title'] ?? '',
        'text'        => $_POST['text'] ?? '',
        'image'       => $_FILES['image']['name'] ?? '',
        'quote'       => $_POST['quote'] ?? '',
        'category_id' => (int)($_POST['category_id'] ?? 0),
    ];
    // upload simple (sans vérif “sécu”)
    if (!empty($_FILES['image']['tmp_name'])) {
        @move_uploaded_file($_FILES['image']['tmp_name'], '../public/images/uploads/' . $data['image']);
    }
    \App\models\post\create($conn, $data);
    header('Location: index.php');
    exit;
}

function editFormAction(PDO $conn, int $id) {
    include_once '../app/models/post.php';
    $post = \App\models\post\findOneById($conn, $id);

    // Charger aussi les catégories pour l’édition
    include_once '../app/models/category.php';
    $categories = \App\models\category\findAll($conn);

    global $content, $title;
    $title = "Alex Parker - Edit a post";
    ob_start();
    include '../app/views/pages/editPost.php';
    $content = ob_get_clean();
}
function updateAction(PDO $conn, int $id) {
    include_once '../app/models/post.php';
    $data = [
        'title'       => $_POST['title'] ?? '',
        'text'        => $_POST['text'] ?? '',
        'image'       => $_FILES['image']['name'] ?? ($_POST['image_current'] ?? ''),
        'quote'       => $_POST['quote'] ?? '',
        'category_id' => (int)($_POST['category_id'] ?? 0),
    ];
    if (!empty($_FILES['image']['tmp_name'])) {
        @move_uploaded_file($_FILES['image']['tmp_name'], '../public/images/uploads/' . $data['image']);
    }
    \App\models\post\update($conn, $id, $data);
    header('Location: index.php?posts=show&id=' . $id);
    exit;
}

function deleteAction(PDO $conn, int $id) {
    include_once '../app/models/post.php';
    \App\models\post\delete($conn, $id);
    header('Location: index.php');
    exit;
}
