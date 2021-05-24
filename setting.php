<?php
try{
    $db = new PDO('mysql:host=localhost;dbname=numerixgab', 'root', '');
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
//on demarre l'autoloading 
include_once 'model/autoload.php';
//on inclut une fonction de décomposition d'addresse email
include_once 'controller/tools/decomposeCourriel.php';