<?php
function chargerClasse($classe)
{
    //on teste si la classe est dans le repertoire courant
        require ucfirst($classe).'.class.php';
    // On inclut la classe correspondante au paramètre passé. 
} 
spl_autoload_register('chargerClasse'); // On enregistre la fonction en autoload pour qu'elle soit appelée dès qu'on instanciera une classe non déclarée.
?>