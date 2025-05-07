<?php

require_once '../dev.php';

$port="3306"; // Pour clara
$db = new PDO("mysql:host=localhost;port=$port;dbname=horizon", $db_user, $db_password);


?>