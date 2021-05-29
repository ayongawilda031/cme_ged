<?php 
if (!isset($_SESSION['id_personne'])) {
    include_once 'view/main/main.php';
}
else {
    if($outil1->check_name($_GET)!='error404'){
        include_once 'view/main/main_inside.php';
    }
    else{include_once 'view/main/main_check.php';}
}