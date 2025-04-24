<?php

require_once __DIR__."/../dev.php";

$db = new PDO("mysql:host=$host;port=$port;dbname=horizon", $db_user, $db_password);
