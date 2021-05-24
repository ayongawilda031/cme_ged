<?php
    session_start(); 
    include_once 'setting.php';
    $chemin='assets/';
    //En-tête du Site 
    include('assets/include/header.php');
    //Corps du Site
    include('view/index_view.php'); 
    //Pied du Site
    include('assets/include/footer.php');
    //var_dump($_SESSION);
?>