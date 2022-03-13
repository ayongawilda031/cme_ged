<?php
try{
	mb_internal_encoding('UTF-8');
	$db = new PDO('mysql:host=localhost;dbname=numerixgab;charset=utf8mb4', 'root', '');
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
//on demarre l'autoloading 
include_once 'model/autoload.php';
//include_once 'autoload.php';
//on inclut une fonction de décomposition d'addresse email
include_once 'controller/tools/decomposeCourriel.php';