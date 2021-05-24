<?php 
if (isset($_SESSION['id_personne'])) {
    include_once 'view/nav/nav_inside.php';
} 
else include_once 'view/nav/nav.php';  