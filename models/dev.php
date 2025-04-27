<?php
$host = 'localhost';
$dbname = 'horizon';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;port=4306;dbname=$dbname;charset=utf8", $user, $pass);
