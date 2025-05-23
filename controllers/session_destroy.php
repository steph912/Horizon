<?php
session_start();

session_destroy();
header("location: ./hotel_find_controller.php");