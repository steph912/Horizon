<?php
session_start();
session_destroy();
header('location : /../views/user_connection_view.php');
?>
