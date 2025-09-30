<?php
use App\controllers\postsController;
include_once '../app/controllers/postsController.php';

if (isset($_GET['posts'])):
    include_once '../app/routers/postsRouter.php';

else:
      postsController\homeAction($conn);
endif;
