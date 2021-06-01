<?php 
//var_dump($outil1->check_img($_GET), $_GET, $_SESSION);
if (!isset($_SESSION['id_personne'])) {
    include_once 'view/main/main.php';
}
else {
    if(isset($_GET['page'], $_GET['section']) AND $_GET['page']=='service' OR !($outil1->check_name($_GET)!='error404' OR $_SESSION['fonction_personne']!='exclu')){
        include_once 'view/main/main_inside.php';
    }
    else include_once 'view/main/main_check.php';
}
