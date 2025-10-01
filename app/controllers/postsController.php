<?php
namespace App\controllers\postsController;
use \PDO;

function homeAction(PDO $conn) {
    //demande de données au model
    include_once '../app/models/post.php';
    $posts = \App\models\post\findAll($conn);
    //je charge la vue "home" dans $content
    global $content, $title;
    $title = "home page";
    ob_start();
    include '../app/views/pages/home.php';
    $content = ob_get_clean();
}
function showAction(PDO $conn, int $id) {
    //demande le post au model
    include_once '../app/models/post.php';
    $posts = \App\models\post\findOneById($conn, $id);
    global $content, $title;
    $title = $posts['title'];
    ob_start();
    include '../app/views/pages/show.php';
    $content = ob_get_clean();
}

function formAction(PDO $conn) {
    include_once '../app/models/post.php';
    include_once '../app/models/category.php';
    global $content, $title;

    $categories = \App\models\category\findAll($conn);

    $title = "Post Form";
    ob_start();
    include '../app/views/pages/newForm.php';
    $content = ob_get_clean();
}

function newFromAddAction(PDO $conn) {
    include_once '../app/models/post.php';

    $data = [
        'title' => $_POST['title'] ?? '',
        'text' => $_POST['text'] ?? '',
        'image' => '',
        'quote' => $_POST['quote'] ?? '',
        'category_id' => isset($_POST['category_id']) ? (int)$_POST['category_id'] : null,
    ];

    // Handle file upload for image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../public/images/uploads/'; // Adjust path as needed
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $data['image'] = $fileName;
        }
    }

    $success = \App\models\post\create($conn, $data);
    if ($success) {
        header('Location: index.php');
        exit;
    } else {
        // Handle error, perhaps redirect back or show message
        header('Location: index.php?posts=form&error=1');
        exit;
    }
}

function findOneByIDandDelete(PDO $conn, int $id) {
    include_once '../app/models/post.php';
    $return1 = \App\models\post\deletePostHasCategoriesByPostId($conn, $id);
    $return = \App\models\post\deleteOneById($conn, $id);
    header('Location: index.php');
}

function findOneByIdAndEdit(PDO $conn, int $id): array {
    include_once '../app/models/post.php';
    return \App\models\post\findOneById($conn, $id);
}