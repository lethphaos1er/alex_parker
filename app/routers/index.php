<?php

use App\controllers\postsController;

require_once '../app/controllers/postsController.php';

if (isset($_GET['posts'])) {
    require_once '../app/routers/postsRouter.php';
} else {
    postsController\homeAction($conn);
}
