<?php
require_once './controllers/acceuil_controller.php';

$controller = new AcceuilController();
$controller->index();

//require_once __DIR__ . '/views/user_register_view.php';
require_once __DIR__ . '/controllers/select_user_status.php';
select_user_status();

?>
