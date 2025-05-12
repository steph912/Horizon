<?php

require_once '../dev.php';

$port="4306";
$db = new PDO("mysql:host=localhost;port=$port;dbname=horizon", $db_user, $db_password);

