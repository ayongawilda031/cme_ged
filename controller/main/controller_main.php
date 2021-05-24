<?php 
if (!isset($_SESSION['id_personne'])) {
    include_once 'view/main/main.php';
}
else {
    if(isset($_GET['page']) AND $_GET['page']=='service'){
        include_once 'view/main/main_inside.php';
    }
    else{include_once 'view/main/main_check.php';}
}