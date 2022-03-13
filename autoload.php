<?php
/*function chargerClasse($classe)
{

    $elements = explode("Controller", $classe);
    if (is_array($elements)) {
        $file = 'controller/'. $classe . '.class.php';
         // On inclut la classe correspondante au paramètre passé.
        if (!file_exists ($file)) {
        
            require $file;
            
        }
        else {
            $file = 'model/'. $classe . '.class.php';
            require $file;
        }
    }
    else{
        require 'model/'. $classe . '.class.php'; // On inclut la classe correspondante au paramètre passé.

    }
    
} 
spl_autoload_register('chargerClasse'); // On enregistre la fonction en autoload pour qu'elle soit appelée dès qu'on instanciera une classe non déclarée.*/

function loadClasses($class){
    $wayClasses[0] = 'controller/'. $class . '.class.php';
    $wayClasses[1] = 'model/'. $class . '.class.php';
    $wayClasses[2] = $class . '.class.php';
    $wayClasses[3] = $class . '.class.php';
    $wayClasses[4] = './../controller/'. $class . '.class.php';
    $wayClasses[5] = './../model/'. $class . '.class.php';
    /*$wayClasses[2] = '../troisieme/chemin/'.$aClass.'.php';*/
    $size = count($wayClasses);
    for($i=0; $i<$size; $i++){
        if(is_file($wayClasses[$i])){
            require $wayClasses[$i];
            $i = $size;
            break;
        }
    }  
}
spl_autoload_register('loadClasses');