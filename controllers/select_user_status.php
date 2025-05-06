<?php

function select_user_status(){
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['type'])) {
            if ($_POST['type'] == 'user') {
                header('Location: views/user_connection_view.php');
                exit();
            } elseif ($_POST['type'] == 'entreprise') {
                header('Location: views/company_connection_view.php');
                exit();
            } 
        }
    }
    require_once __DIR__ . '/../views/user_status.php';
}
?>